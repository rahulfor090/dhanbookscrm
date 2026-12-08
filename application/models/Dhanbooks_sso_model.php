<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Handles cross-domain single-use SSO token management and dynamic tenant
 * credential lookup for DhanBooks SaaS admin authentication.
 */
class Dhanbooks_sso_model extends App_Model
{
    /**
     * Token validity window in seconds.
     */
    const TOKEN_TTL_SECONDS = 120;

    /**
     * Return master PDO connection via Perfex SaaS pooled manager.
     *
     * @return PDO
     */
    private function get_master_pdo()
    {
        return perfex_saas_get_pdo_conn(perfex_saas_master_dsn(), true);
    }

    /**
     * Sanitize and return the validated master DB prefix.
     *
     * @return string
     */
    private function get_master_prefix()
    {
        $prefix = perfex_saas_master_db_prefix();
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $prefix)) {
            throw new \RuntimeException('Invalid master DB prefix.');
        }

        return $prefix;
    }

    /**
     * Ensure the master SSO token table exists.
     *
     * @return void
     */
    public function ensure_token_table()
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }

        $table = $this->get_master_prefix() . 'dhanbooks_sso_tokens';
        $sql   = "CREATE TABLE IF NOT EXISTS `{$table}` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `token_hash` CHAR(64) NOT NULL,
            `tenant_slug` VARCHAR(150) NOT NULL,
            `staff_id` INT UNSIGNED NOT NULL,
            `remember` TINYINT(1) NOT NULL DEFAULT 0,
            `expires_at` DATETIME NOT NULL,
            `used_at` DATETIME NULL DEFAULT NULL,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_token_hash` (`token_hash`),
            KEY `idx_tenant_expires` (`tenant_slug`, `expires_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->get_master_pdo()->exec($sql);
        $ensured = true;
    }

    /**
     * Create a short-lived, single-use SSO token bound to a tenant slug and staff ID.
     *
     * @param string $tenant_slug
     * @param int    $staff_id
     * @param bool   $remember
     * @param int    $ttl_seconds
     * @return string Raw hex token to pass once over HTTPS
     */
    public function create_token($tenant_slug, $staff_id, $remember = false, $ttl_seconds = self::TOKEN_TTL_SECONDS)
    {
        $this->ensure_token_table();

        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_sso_tokens';
        $now   = gmdate('Y-m-d H:i:s');

        // Clean up expired or already consumed tokens older than 1 day.
        $cutoff  = gmdate('Y-m-d H:i:s', time() - 86400);
        $cleanup = $pdo->prepare("DELETE FROM `{$table}` WHERE (`expires_at` < ? OR `used_at` IS NOT NULL) AND `created_at` < ?");
        $cleanup->execute([$now, $cutoff]);

        $rawToken  = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $expiresAt = gmdate('Y-m-d H:i:s', time() + max(30, (int) $ttl_seconds));

        $stmt = $pdo->prepare(
            "INSERT INTO `{$table}` (`token_hash`, `tenant_slug`, `staff_id`, `remember`, `expires_at`, `created_at`)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $tokenHash,
            (string) $tenant_slug,
            (int) $staff_id,
            $remember ? 1 : 0,
            $expiresAt,
            $now,
        ]);

        return $rawToken;
    }

    /**
     * Validate and atomically consume a single-use SSO token on the target tenant.
     *
     * @param string $raw_token
     * @param string $expected_slug
     * @return object|false Token payload object on success, false otherwise
     */
    public function consume_token($raw_token, $expected_slug)
    {
        $raw_token     = trim((string) $raw_token);
        $expected_slug = trim((string) $expected_slug);

        if (!preg_match('/^[a-f0-9]{64}$/', $raw_token) || $expected_slug === '') {
            return false;
        }

        $this->ensure_token_table();

        $pdo       = $this->get_master_pdo();
        $table     = $this->get_master_prefix() . 'dhanbooks_sso_tokens';
        $tokenHash = hash('sha256', $raw_token);
        $now       = gmdate('Y-m-d H:i:s');

        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        try {
            $stmt = $pdo->prepare(
                "SELECT `id`, `tenant_slug`, `staff_id`, `remember`, `expires_at`, `used_at`
                 FROM `{$table}`
                 WHERE `token_hash` = ?
                 LIMIT 1
                 FOR UPDATE"
            );
            $stmt->execute([$tokenHash]);
            $row = $stmt->fetch(PDO::FETCH_OBJ);

            if (
                !$row ||
                $row->used_at !== null ||
                $row->expires_at < $now ||
                !hash_equals((string) $row->tenant_slug, $expected_slug)
            ) {
                if ($startedTx && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return false;
            }

            $update = $pdo->prepare(
                "UPDATE `{$table}` SET `used_at` = ? WHERE `id` = ? AND `used_at` IS NULL"
            );
            $update->execute([$now, (int) $row->id]);

            if ($update->rowCount() !== 1) {
                if ($startedTx && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return false;
            }

            if ($startedTx && $pdo->inTransaction()) {
                $pdo->commit();
            }

            return $row;
        } catch (\Throwable $e) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            log_message('error', 'DhanBooks SSO consume_token error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Find a tenant staff account matching the supplied email & password across all deployed tenants.
     * If a matching contact has a pending tenant not yet deployed, deploy it on demand.
     *
     * @param string $email
     * @param string $password
     * @return array|false ['company' => object, 'staff' => object], ['memberinactive' => true], or false
     */
    public function find_tenant_staff_by_credentials($email, $password)
    {
        if (function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant()) {
            return false;
        }

        if (!function_exists('perfex_saas_raw_query') || !function_exists('perfex_saas_get_company_dsn')) {
            return false;
        }

        $email = trim((string) $email);
        if ($email === '' || $password === '') {
            return false;
        }

        $this->load->model('perfex_saas/perfex_saas_model');

        $pdo          = $this->get_master_pdo();
        $masterPrefix = $this->get_master_prefix();
        $contactsTbl  = $masterPrefix . 'contacts';
        $companiesTbl = $masterPrefix . 'perfex_saas_companies';

        // Prioritize companies owned by a contact with this email.
        $contactStmt = $pdo->prepare(
            "SELECT `id`, `userid`, `email`, `password`, `active`
             FROM `{$contactsTbl}`
             WHERE LOWER(`email`) = LOWER(?)
             ORDER BY `is_primary` DESC, `id` ASC"
        );
        $contactStmt->execute([$email]);
        $contacts = $contactStmt->fetchAll(PDO::FETCH_OBJ);

        $ownerClientIds = [];
        $verifiedOwner  = false;
        foreach ($contacts as $contact) {
            $ownerClientIds[] = (int) $contact->userid;
            if (!empty($contact->password) && app_hasher()->CheckPassword($password, $contact->password)) {
                $verifiedOwner = true;
            }
        }
        $ownerClientIds = array_values(array_unique(array_filter($ownerClientIds)));

        $activeCompanies = $this->fetch_companies_by_status($pdo, $companiesTbl, 'active', $ownerClientIds);
        $match           = $this->scan_companies_for_staff($activeCompanies, $email, $password);
        if ($match !== false) {
            return $match;
        }

        // If the registering contact's company is still pending deployment, deploy it now when credentials verify.
        if ($verifiedOwner && !empty($ownerClientIds) && function_exists('perfex_saas_deployer')) {
            $pendingCompanies = $this->fetch_companies_by_status($pdo, $companiesTbl, 'pending', $ownerClientIds, true);
            foreach ($pendingCompanies as $pending) {
                try {
                    perfex_saas_deployer((int) $pending->id, (int) $pending->clientid, 1);
                } catch (\Throwable $e) {
                    log_message('error', 'DhanBooks SSO pending tenant deploy error: ' . $e->getMessage());
                }
            }

            if (!empty($pendingCompanies)) {
                $newlyActive = $this->fetch_companies_by_status($pdo, $companiesTbl, 'active', $ownerClientIds, true);
                return $this->scan_companies_for_staff($newlyActive, $email, $password);
            }
        }

        return false;
    }

    /**
     * Query SaaS companies table by status, placing owner client companies first.
     *
     * @param PDO    $pdo
     * @param string $companies_table
     * @param string $status
     * @param int[]  $priority_client_ids
     * @param bool   $only_priority
     * @return object[]
     */
    private function fetch_companies_by_status($pdo, $companies_table, $status, array $priority_client_ids, $only_priority = false)
    {
        $sql    = "SELECT * FROM `{$companies_table}` WHERE `status` = ?";
        $params = [$status];

        if ($only_priority) {
            if (empty($priority_client_ids)) {
                return [];
            }
            $placeholders = implode(',', array_fill(0, count($priority_client_ids), '?'));
            $sql         .= " AND `clientid` IN ({$placeholders})";
            $params       = array_merge($params, $priority_client_ids);
        }

        $sql .= ' ORDER BY `id` ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        if (empty($priority_client_ids) || $only_priority || count($rows) <= 1) {
            return $rows;
        }

        $priorityLookup = array_flip($priority_client_ids);
        usort($rows, function ($a, $b) use ($priorityLookup) {
            $aPrio = isset($priorityLookup[(int) $a->clientid]) ? 0 : 1;
            $bPrio = isset($priorityLookup[(int) $b->clientid]) ? 0 : 1;
            if ($aPrio === $bPrio) {
                return (int) $a->id <=> (int) $b->id;
            }
            return $aPrio <=> $bPrio;
        });

        return $rows;
    }

    /**
     * Check staff credentials inside each candidate company's isolated table/database.
     *
     * @param object[] $companies
     * @param string   $email
     * @param string   $password
     * @return array|false
     */
    private function scan_companies_for_staff(array $companies, $email, $password)
    {
        $inactiveMatched = false;

        foreach ($companies as $company) {
            if (empty($company->slug)) {
                continue;
            }

            try {
                $company      = $this->perfex_saas_model->parse_company($company);
                $invoice      = $this->perfex_saas_model->get_company_invoice($company->clientid);
                $dsn          = perfex_saas_get_company_dsn($company, $invoice);
                $tenantPrefix = perfex_saas_tenant_db_prefix($company->slug);

                if (!preg_match('/^[a-zA-Z0-9_]+$/', $tenantPrefix)) {
                    continue;
                }

                $tenantPdo = perfex_saas_get_pdo_conn($dsn, true);
                $staffTbl  = $tenantPrefix . 'staff';
                $stmt      = $tenantPdo->prepare(
                    "SELECT `staffid`, `email`, `password`, `active`, `two_factor_auth_enabled`, `google_auth_secret`
                     FROM `{$staffTbl}`
                     WHERE LOWER(`email`) = LOWER(?)
                     LIMIT 1"
                );
                $stmt->execute([$email]);
                $staff = $stmt->fetch(PDO::FETCH_OBJ);

                if (!$staff || empty($staff->password)) {
                    continue;
                }

                if (app_hasher()->CheckPassword($password, $staff->password)) {
                    if ((int) $staff->active === 0) {
                        $inactiveMatched = true;
                        continue;
                    }

                    $company->package_invoice = $invoice;

                    return [
                        'company' => $company,
                        'staff'   => $staff,
                    ];
                }
            } catch (\Throwable $e) {
                log_message('error', 'DhanBooks SSO tenant credential lookup failed for ' . $company->slug . ': ' . $e->getMessage());
            }
        }

        if ($inactiveMatched) {
            return ['memberinactive' => true];
        }

        return false;
    }

    /**
     * Build the dynamic cross-domain SSO callback URL for a tenant company.
     * Uses subdomain (e.g. https://<slug>.dhanbooks.com/admin/authentication/sso?token=...)
     * on live hosts and path routing on localhost development setups.
     *
     * @param object $company
     * @param string $raw_token
     * @return string
     */
    public function get_tenant_sso_url($company, $raw_token)
    {
        $endpoint = 'admin/authentication/sso?token=' . rawurlencode($raw_token);
        $appHost  = function_exists('perfex_saas_get_saas_default_host') ? perfex_saas_get_saas_default_host() : ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $altHost  = function_exists('perfex_saas_get_saas_alternative_host') ? perfex_saas_get_saas_alternative_host() : '';
        if (!empty($altHost)) {
            $appHost = $altHost;
        }

        $isLocal = function_exists('perfex_saas_host_is_local') && perfex_saas_host_is_local($appHost, true);
        if ($isLocal) {
            return perfex_saas_tenant_base_url($company, $endpoint, 'path');
        }

        $url = perfex_saas_tenant_base_url($company, $endpoint, 'auto');

        // Ensure subdomain routing is used on production hosts even if package metadata omitted enable_subdomain.
        $parsedHost = parse_url($url, PHP_URL_HOST);
        $baseHost   = preg_replace('/^www\./i', '', (string) $appHost);
        if (empty($company->custom_domain) && (empty($parsedHost) || strcasecmp(preg_replace('/^www\./i', '', $parsedHost), $baseHost) === 0)) {
            $urlSlug = function_exists('perfex_saas_clean_slug') ? perfex_saas_clean_slug($company->slug, 'url') : str_replace('_', '-', $company->slug);
            $scheme  = (is_https() || (defined('APP_BASE_URL_DEFAULT') && stripos(APP_BASE_URL_DEFAULT, 'https://') === 0)) ? 'https://' : 'http://';
            $url     = $scheme . $urlSlug . '.' . $baseHost . '/' . ltrim($endpoint, '/');
        } elseif (defined('APP_BASE_URL_DEFAULT') && stripos(APP_BASE_URL_DEFAULT, 'https://') === 0 && stripos($url, 'http://') === 0) {
            $url = 'https://' . substr($url, 7);
        }

        return $url;
    }
}
