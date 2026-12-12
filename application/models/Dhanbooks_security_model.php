<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Manages single-active-session enforcement, HTTP-only session tokens,
 * login history, IP-based suspicious login monitoring, and security audit logs.
 */
class Dhanbooks_security_model extends App_Model
{
    const SESSION_COOKIE_NAME = 'db_session_token';
    const LOGOUT_REASON_ANOTHER_DEVICE = 'new_login_elsewhere';
    const LOGOUT_MESSAGE_ANOTHER_DEVICE = 'Your account has been logged in from another device or browser. You have been logged out for security reasons.';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get a PDO connection to the master database (works in both master and tenant contexts).
     *
     * @return PDO
     */
    private function get_master_pdo()
    {
        if (function_exists('perfex_saas_get_pdo_conn') && function_exists('perfex_saas_master_dsn')) {
            $pdo = perfex_saas_get_pdo_conn(perfex_saas_master_dsn(), true);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            return $pdo;
        }

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            APP_DB_HOSTNAME_DEFAULT,
            APP_DB_NAME_DEFAULT,
            APP_DB_CHARSET
        );

        return new PDO($dsn, APP_DB_USERNAME_DEFAULT, APP_DB_PASSWORD_DEFAULT, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ]);
    }

    /**
     * Get validated master DB table prefix.
     *
     * @return string
     */
    private function get_master_prefix()
    {
        $prefix = function_exists('perfex_saas_master_db_prefix')
            ? perfex_saas_master_db_prefix()
            : (defined('APP_DB_PREFIX') ? APP_DB_PREFIX : 'tbl');

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $prefix)) {
            $prefix = 'tbl';
        }

        return $prefix;
    }

    /**
     * Current tenant slug (empty string on master).
     *
     * @return string
     */
    public function current_tenant_slug()
    {
        if (function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant() && function_exists('perfex_saas_tenant_slug')) {
            return (string) perfex_saas_tenant_slug();
        }

        return '';
    }

    /**
     * Ensure security tables exist on the master database.
     *
     * @return void
     */
    public function ensure_tables()
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }

        $pdo     = $this->get_master_pdo();
        $prefix  = $this->get_master_prefix();
        $charset = defined('APP_DB_CHARSET') ? APP_DB_CHARSET : 'utf8mb4';
        $collate = defined('APP_DB_COLLATION') ? APP_DB_COLLATION : 'utf8mb4_unicode_ci';

        $sessionsTable = $prefix . 'dhanbooks_user_sessions';
        $historyTable  = $prefix . 'dhanbooks_login_history';
        $auditTable    = $prefix . 'dhanbooks_audit_logs';

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$sessionsTable}` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_type` ENUM('staff','contact') NOT NULL DEFAULT 'staff',
            `user_id` INT UNSIGNED NOT NULL,
            `email` VARCHAR(150) NOT NULL DEFAULT '',
            `tenant_slug` VARCHAR(150) NOT NULL DEFAULT '',
            `ci_session_id` VARCHAR(128) NOT NULL DEFAULT '',
            `session_token_hash` CHAR(64) NOT NULL,
            `ip_address` VARCHAR(45) NOT NULL DEFAULT '',
            `user_agent` VARCHAR(500) NULL DEFAULT NULL,
            `browser` VARCHAR(100) NULL DEFAULT NULL,
            `os` VARCHAR(100) NULL DEFAULT NULL,
            `device_type` VARCHAR(50) NULL DEFAULT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `invalidated_reason` VARCHAR(100) NULL DEFAULT NULL,
            `invalidated_at` DATETIME NULL DEFAULT NULL,
            `last_activity_at` DATETIME NOT NULL,
            `expires_at` DATETIME NOT NULL,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_session_token_hash` (`session_token_hash`),
            KEY `idx_user_active` (`user_type`, `user_id`, `tenant_slug`, `is_active`),
            KEY `idx_ci_session` (`ci_session_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$historyTable}` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_type` ENUM('staff','contact') NOT NULL DEFAULT 'staff',
            `user_id` INT UNSIGNED NULL DEFAULT NULL,
            `email` VARCHAR(150) NOT NULL DEFAULT '',
            `tenant_slug` VARCHAR(150) NOT NULL DEFAULT '',
            `session_token_hash` CHAR(64) NULL DEFAULT NULL,
            `status` ENUM('success','failed','blocked','forced_logout','suspicious') NOT NULL DEFAULT 'success',
            `is_suspicious` TINYINT(1) NOT NULL DEFAULT 0,
            `suspicious_reason` VARCHAR(255) NULL DEFAULT NULL,
            `ip_address` VARCHAR(45) NOT NULL DEFAULT '',
            `previous_ip` VARCHAR(45) NULL DEFAULT NULL,
            `user_agent` VARCHAR(500) NULL DEFAULT NULL,
            `browser` VARCHAR(100) NULL DEFAULT NULL,
            `os` VARCHAR(100) NULL DEFAULT NULL,
            `device_type` VARCHAR(50) NULL DEFAULT NULL,
            `login_time` DATETIME NOT NULL,
            `logout_time` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_user_history` (`user_type`, `user_id`, `tenant_slug`, `login_time`),
            KEY `idx_suspicious` (`is_suspicious`, `login_time`),
            KEY `idx_ip_time` (`ip_address`, `login_time`),
            KEY `idx_token_hash` (`session_token_hash`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$auditTable}` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `actor_type` VARCHAR(30) NOT NULL DEFAULT 'staff',
            `actor_id` INT UNSIGNED NULL DEFAULT NULL,
            `tenant_slug` VARCHAR(150) NOT NULL DEFAULT '',
            `action` VARCHAR(100) NOT NULL,
            `entity_type` VARCHAR(60) NULL DEFAULT NULL,
            `entity_id` VARCHAR(64) NULL DEFAULT NULL,
            `details` TEXT NULL DEFAULT NULL,
            `ip_address` VARCHAR(45) NULL DEFAULT NULL,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_tenant_action` (`tenant_slug`, `action`, `created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        $ensured = true;
    }

    /**
     * Parse browser, OS, and device type from user agent.
     *
     * @param string|null $ua
     * @return array{user_agent:string,browser:string,os:string,device_type:string}
     */
    public function parse_client_meta($ua = null)
    {
        if ($ua === null) {
            $ua = (string) ($this->input->user_agent() ?: ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        }
        $ua = substr((string) $ua, 0, 500);

        $browser = 'Unknown Browser';
        if (stripos($ua, 'Edg/') !== false || stripos($ua, 'Edge/') !== false) {
            $browser = 'Microsoft Edge';
        } elseif (stripos($ua, 'OPR/') !== false || stripos($ua, 'Opera') !== false) {
            $browser = 'Opera';
        } elseif (stripos($ua, 'Chrome/') !== false && stripos($ua, 'Chromium') === false) {
            $browser = 'Google Chrome';
        } elseif (stripos($ua, 'Firefox/') !== false) {
            $browser = 'Mozilla Firefox';
        } elseif (stripos($ua, 'Safari/') !== false && stripos($ua, 'Chrome/') === false) {
            $browser = 'Apple Safari';
        } elseif (stripos($ua, 'curl/') !== false) {
            $browser = 'cURL / CLI';
        } elseif (stripos($ua, 'Postman') !== false) {
            $browser = 'Postman';
        }

        $os = 'Unknown OS';
        if (stripos($ua, 'Windows') !== false) {
            $os = 'Windows';
        } elseif (stripos($ua, 'Android') !== false) {
            $os = 'Android';
        } elseif (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) {
            $os = 'iOS';
        } elseif (stripos($ua, 'Mac OS X') !== false || stripos($ua, 'Macintosh') !== false) {
            $os = 'macOS';
        } elseif (stripos($ua, 'Linux') !== false) {
            $os = 'Linux';
        }

        $device = 'Desktop';
        if (stripos($ua, 'iPad') !== false || stripos($ua, 'Tablet') !== false) {
            $device = 'Tablet';
        } elseif (stripos($ua, 'Mobile') !== false || stripos($ua, 'Android') !== false || stripos($ua, 'iPhone') !== false) {
            $device = 'Mobile';
        } elseif (stripos($ua, 'curl/') !== false || stripos($ua, 'Postman') !== false) {
            $device = 'API / Script';
        }

        return [
            'user_agent'  => $ua,
            'browser'     => $browser,
            'os'          => $os,
            'device_type' => $device,
        ];
    }

    /**
     * Resolve reliable client IP address.
     *
     * @return string
     */
    public function get_client_ip()
    {
        $ip = (string) $this->input->ip_address();
        if ($ip === '' || $ip === '0.0.0.0') {
            $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        }
        return substr($ip, 0, 45);
    }

    /**
     * Atomically invalidate all prior active sessions for this user and create a new active session.
     *
     * @param string $user_type   'staff' or 'contact'
     * @param int    $user_id
     * @param string $email
     * @param string $tenant_slug
     * @param bool   $remember
     * @return string Raw session token
     */
    public function start_single_session($user_type, $user_id, $email = '', $tenant_slug = null, $remember = false, $preserveAutologin = false)
    {
        $this->ensure_tables();

        $user_type   = $user_type === 'contact' ? 'contact' : 'staff';
        $user_id     = (int) $user_id;
        $tenant_slug = $tenant_slug === null ? $this->current_tenant_slug() : (string) $tenant_slug;
        $ip          = $this->get_client_ip();
        $meta        = $this->parse_client_meta();
        $now         = gmdate('Y-m-d H:i:s');

        $ttlSeconds = $remember
            ? (60 * 60 * 24 * 30)
            : max(3600, (int) $this->config->item('sess_expiration'));
        $expiresAt = gmdate('Y-m-d H:i:s', time() + $ttlSeconds);

        $rawToken  = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        // Rotate CI session ID cleanly on login to prevent session fixation
        if (method_exists($this->session, 'sess_regenerate')) {
            @$this->session->sess_regenerate(false);
        }
        $ciSessionId = session_id() ?: '';

        $pdo           = $this->get_master_pdo();
        $prefix        = $this->get_master_prefix();
        $sessionsTable = $prefix . 'dhanbooks_user_sessions';
        $historyTable  = $prefix . 'dhanbooks_login_history';

        $suspiciousInfo = $this->detect_suspicious_login($user_type, $user_id, $email, $ip, $tenant_slug);

        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        $invalidatedCount = 0;

        try {
            // Lock all active session rows for this account in this workspace
            $lockStmt = $pdo->prepare(
                "SELECT `id`, `session_token_hash`, `ci_session_id`, `ip_address`, `browser`
                 FROM `{$sessionsTable}`
                 WHERE `user_type` = ? AND `user_id` = ? AND `tenant_slug` = ? AND `is_active` = 1
                 FOR UPDATE"
            );
            $lockStmt->execute([$user_type, $user_id, $tenant_slug]);
            $priorSessions = $lockStmt->fetchAll();

            if (!empty($priorSessions)) {
                $invalidatedCount = count($priorSessions);
                $upd = $pdo->prepare(
                    "UPDATE `{$sessionsTable}`
                     SET `is_active` = 0, `invalidated_reason` = ?, `invalidated_at` = ?
                     WHERE `user_type` = ? AND `user_id` = ? AND `tenant_slug` = ? AND `is_active` = 1"
                );
                $upd->execute([self::LOGOUT_REASON_ANOTHER_DEVICE, $now, $user_type, $user_id, $tenant_slug]);

                // Mark prior login history entries as forced_logout if still open
                $histUpd = $pdo->prepare(
                    "UPDATE `{$historyTable}`
                     SET `logout_time` = ?, `status` = IF(`is_suspicious` = 1, 'suspicious', 'forced_logout')
                     WHERE `user_type` = ? AND `user_id` = ? AND `tenant_slug` = ? AND `logout_time` IS NULL"
                );
                $histUpd->execute([$now, $user_type, $user_id, $tenant_slug]);
            }

            // Insert new single active session
            $ins = $pdo->prepare(
                "INSERT INTO `{$sessionsTable}`
                (`user_type`, `user_id`, `email`, `tenant_slug`, `ci_session_id`, `session_token_hash`,
                 `ip_address`, `user_agent`, `browser`, `os`, `device_type`, `is_active`,
                 `last_activity_at`, `expires_at`, `created_at`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?)"
            );
            $ins->execute([
                $user_type,
                $user_id,
                (string) $email,
                $tenant_slug,
                $ciSessionId,
                $tokenHash,
                $ip,
                $meta['user_agent'],
                $meta['browser'],
                $meta['os'],
                $meta['device_type'],
                $now,
                $expiresAt,
                $now,
            ]);

            // Record login history
            $histIns = $pdo->prepare(
                "INSERT INTO `{$historyTable}`
                (`user_type`, `user_id`, `email`, `tenant_slug`, `session_token_hash`, `status`,
                 `is_suspicious`, `suspicious_reason`, `ip_address`, `previous_ip`,
                 `user_agent`, `browser`, `os`, `device_type`, `login_time`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $histIns->execute([
                $user_type,
                $user_id,
                (string) $email,
                $tenant_slug,
                $tokenHash,
                $suspiciousInfo['is_suspicious'] ? 'suspicious' : 'success',
                $suspiciousInfo['is_suspicious'] ? 1 : 0,
                $suspiciousInfo['reason'] ?: null,
                $ip,
                $suspiciousInfo['previous_ip'] ?: null,
                $meta['user_agent'],
                $meta['browser'],
                $meta['os'],
                $meta['device_type'],
                $now,
            ]);

            if ($startedTx) {
                $pdo->commit();
            }
        } catch (\Throwable $e) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            log_message('error', 'Dhanbooks_security_model::start_single_session error: ' . $e->getMessage());
            throw $e;
        }

        // Revoke previous autologin keys for this user in current DB so Browser A's remember-me cannot re-login
        if (!$preserveAutologin) {
            $this->revoke_prior_autologin_tokens($user_id, $user_type === 'staff');
        }

        // Persist token hash in CI session + secure HTTP-only cookie
        $this->session->set_userdata([
            'db_session_token_hash' => $tokenHash,
            'db_session_user_type'  => $user_type,
            'db_session_user_id'    => $user_id,
            'db_session_tenant'     => $tenant_slug,
        ]);

        $this->set_session_cookie($rawToken, $ttlSeconds);

        if ($invalidatedCount > 0) {
            $this->log_audit(
                $user_type,
                $user_id,
                'session_invalidated_new_login',
                'user_session',
                (string) $user_id,
                ['invalidated_count' => $invalidatedCount, 'new_ip' => $ip, 'browser' => $meta['browser']],
                $tenant_slug
            );
        }

        if ($suspiciousInfo['is_suspicious']) {
            $this->log_audit(
                $user_type,
                $user_id,
                'suspicious_login_detected',
                'login_history',
                (string) $user_id,
                ['reason' => $suspiciousInfo['reason'], 'ip' => $ip, 'previous_ip' => $suspiciousInfo['previous_ip']],
                $tenant_slug
            );
        }

        return $rawToken;
    }

    /**
     * Remove old remember-me autologin records for this user in the current workspace DB.
     *
     * @param int  $user_id
     * @param bool $is_staff
     * @return void
     */
    private function revoke_prior_autologin_tokens($user_id, $is_staff)
    {
        $table = db_prefix() . 'user_auto_login';
        if ($this->db->table_exists($table)) {
            $this->db->where('user_id', (int) $user_id);
            $this->db->where('staff', $is_staff ? 1 : 0);
            $this->db->delete($table);
        }
    }

    /**
     * Set HTTP-only session validation cookie.
     *
     * @param string $rawToken
     * @param int    $ttlSeconds
     * @return void
     */
    private function set_session_cookie($rawToken, $ttlSeconds = 28800)
    {
        $isSecure = (function_exists('is_https') && is_https())
            || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

        $cookiePath   = (string) ($this->config->item('cookie_path') ?: '/');
        $cookieDomain = (string) ($this->config->item('cookie_domain') ?: '');
        $sameSite     = (string) ($this->config->item('sess_cookie_samesite') ?: 'Lax');
        if (!in_array($sameSite, ['Lax', 'Strict', 'None'], true)) {
            $sameSite = 'Lax';
        }
        if ($sameSite === 'None' && !$isSecure) {
            $sameSite = 'Lax';
        }

        $cookieName = (defined('APP_COOKIE_PREFIX') ? APP_COOKIE_PREFIX : '') . self::SESSION_COOKIE_NAME;
        $expire     = time() + max(300, (int) $ttlSeconds);

        if (PHP_VERSION_ID >= 70300) {
            @setcookie($cookieName, $rawToken, [
                'expires'  => $expire,
                'path'     => $cookiePath,
                'domain'   => $cookieDomain,
                'secure'   => $isSecure,
                'httponly' => true,
                'samesite' => $sameSite,
            ]);
        } else {
            @setcookie($cookieName, $rawToken, $expire, $cookiePath, $cookieDomain, $isSecure, true);
        }
        $_COOKIE[$cookieName] = $rawToken;
    }

    /**
     * Clear the HTTP-only session validation cookie.
     *
     * @return void
     */
    public function clear_session_cookie()
    {
        $cookieName   = (defined('APP_COOKIE_PREFIX') ? APP_COOKIE_PREFIX : '') . self::SESSION_COOKIE_NAME;
        $cookiePath   = (string) ($this->config->item('cookie_path') ?: '/');
        $cookieDomain = (string) ($this->config->item('cookie_domain') ?: '');
        $isSecure     = (function_exists('is_https') && is_https())
            || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

        if (PHP_VERSION_ID >= 70300) {
            @setcookie($cookieName, '', [
                'expires'  => time() - 3600,
                'path'     => $cookiePath,
                'domain'   => $cookieDomain,
                'secure'   => $isSecure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            @setcookie($cookieName, '', time() - 3600, $cookiePath, $cookieDomain, $isSecure, true);
        }
        unset($_COOKIE[$cookieName]);
    }

    /**
     * Read current raw cookie token or session token hash.
     *
     * @return string
     */
    private function resolve_current_token_hash()
    {
        $cookieName = (defined('APP_COOKIE_PREFIX') ? APP_COOKIE_PREFIX : '') . self::SESSION_COOKIE_NAME;
        $rawCookie  = isset($_COOKIE[$cookieName]) ? trim((string) $_COOKIE[$cookieName]) : '';
        if ($rawCookie !== '' && preg_match('/^[a-f0-9]{64}$/', $rawCookie)) {
            return hash('sha256', $rawCookie);
        }

        $sessHash = (string) $this->session->userdata('db_session_token_hash');
        if ($sessHash !== '' && preg_match('/^[a-f0-9]{64}$/', $sessHash)) {
            return $sessHash;
        }

        return '';
    }

    /**
     * Validate that the currently authenticated user holds the single active session.
     *
     * @param bool $touchActivity Update last_activity_at when valid (false for background polling)
     * @return array{valid:bool,reason:string,message:string}
     */
    public function validate_current_session($touchActivity = true)
    {
        $isStaff  = function_exists('is_staff_logged_in') && is_staff_logged_in();
        $isClient = function_exists('is_client_logged_in') && is_client_logged_in();

        if (!$isStaff && !$isClient) {
            return ['valid' => true, 'reason' => 'guest', 'message' => ''];
        }

        $this->ensure_tables();

        $userType   = $isStaff ? 'staff' : 'contact';
        $userId     = $isStaff ? (int) get_staff_user_id() : (int) get_contact_user_id();
        $tenantSlug = $this->current_tenant_slug();
        $tokenHash  = $this->resolve_current_token_hash();

        if ($tokenHash === '') {
            // Check if a newer session exists for this user (e.g. legacy session before single-session or invalidated)
            $pdo           = $this->get_master_pdo();
            $sessionsTable = $this->get_master_prefix() . 'dhanbooks_user_sessions';
            $stmt          = $pdo->prepare(
                "SELECT `is_active`, `invalidated_reason`
                 FROM `{$sessionsTable}`
                 WHERE `user_type` = ? AND `user_id` = ? AND `tenant_slug` = ?
                 ORDER BY `id` DESC LIMIT 1"
            );
            $stmt->execute([$userType, $userId, $tenantSlug]);
            $latest = $stmt->fetch();

            if ($latest) {
                return [
                    'valid'   => false,
                    'reason'  => self::LOGOUT_REASON_ANOTHER_DEVICE,
                    'message' => self::LOGOUT_MESSAGE_ANOTHER_DEVICE,
                ];
            }

            // No session row yet (pre-upgrade logged-in session) — bootstrap one cleanly
            return ['valid' => true, 'reason' => 'legacy_ok', 'message' => ''];
        }

        $pdo           = $this->get_master_pdo();
        $sessionsTable = $this->get_master_prefix() . 'dhanbooks_user_sessions';
        $stmt          = $pdo->prepare(
            "SELECT `id`, `user_type`, `user_id`, `tenant_slug`, `is_active`, `invalidated_reason`, `expires_at`, `last_activity_at`
             FROM `{$sessionsTable}`
             WHERE `session_token_hash` = ?
             LIMIT 1"
        );
        $stmt->execute([$tokenHash]);
        $row = $stmt->fetch();

        if (!$row || (int) $row->user_id !== $userId || $row->user_type !== $userType || (string) $row->tenant_slug !== $tenantSlug) {
            return [
                'valid'   => false,
                'reason'  => 'session_not_found',
                'message' => self::LOGOUT_MESSAGE_ANOTHER_DEVICE,
            ];
        }

        if ((int) $row->is_active !== 1) {
            $reason = (string) ($row->invalidated_reason ?: self::LOGOUT_REASON_ANOTHER_DEVICE);
            $msg    = ($reason === 'admin_revoked')
                ? 'Your session was terminated by an administrator. Please log in again.'
                : self::LOGOUT_MESSAGE_ANOTHER_DEVICE;

            return [
                'valid'   => false,
                'reason'  => $reason,
                'message' => $msg,
            ];
        }

        if (strtotime($row->expires_at . ' UTC') < time()) {
            $upd = $pdo->prepare("UPDATE `{$sessionsTable}` SET `is_active` = 0, `invalidated_reason` = 'expired', `invalidated_at` = ? WHERE `id` = ?");
            $upd->execute([gmdate('Y-m-d H:i:s'), $row->id]);

            return [
                'valid'   => false,
                'reason'  => 'expired',
                'message' => 'Your session has expired. Please log in again.',
            ];
        }

        if ($touchActivity && (time() - strtotime($row->last_activity_at . ' UTC')) >= 60) {
            $upd = $pdo->prepare("UPDATE `{$sessionsTable}` SET `last_activity_at` = ?, `ip_address` = ? WHERE `id` = ?");
            $upd->execute([gmdate('Y-m-d H:i:s'), $this->get_client_ip(), $row->id]);
        }

        return ['valid' => true, 'reason' => 'active', 'message' => ''];
    }

    /**
     * Invalidate current session on explicit logout.
     *
     * @param string $reason
     * @return void
     */
    public function end_current_session($reason = 'logout')
    {
        $tokenHash = $this->resolve_current_token_hash();
        $this->clear_session_cookie();

        if ($tokenHash === '') {
            return;
        }

        try {
            $this->ensure_tables();
            $pdo           = $this->get_master_pdo();
            $prefix        = $this->get_master_prefix();
            $sessionsTable = $prefix . 'dhanbooks_user_sessions';
            $historyTable  = $prefix . 'dhanbooks_login_history';
            $now           = gmdate('Y-m-d H:i:s');

            $upd = $pdo->prepare(
                "UPDATE `{$sessionsTable}`
                 SET `is_active` = 0, `invalidated_reason` = COALESCE(`invalidated_reason`, ?), `invalidated_at` = COALESCE(`invalidated_at`, ?)
                 WHERE `session_token_hash` = ? AND `is_active` = 1"
            );
            $upd->execute([$reason, $now, $tokenHash]);

            $histUpd = $pdo->prepare(
                "UPDATE `{$historyTable}` SET `logout_time` = COALESCE(`logout_time`, ?) WHERE `session_token_hash` = ?"
            );
            $histUpd->execute([$now, $tokenHash]);
        } catch (\Throwable $e) {
            log_message('error', 'Dhanbooks_security_model::end_current_session error: ' . $e->getMessage());
        }
    }

    /**
     * Admin action: revoke an active session by ID.
     *
     * @param int    $session_id
     * @param int    $admin_staff_id
     * @param string $scope_tenant_slug Null for super-admin global revoke, or tenant slug to scope
     * @return bool
     */
    public function revoke_session_by_id($session_id, $admin_staff_id, $scope_tenant_slug = null)
    {
        $this->ensure_tables();
        $pdo           = $this->get_master_pdo();
        $sessionsTable = $this->get_master_prefix() . 'dhanbooks_user_sessions';
        $historyTable  = $this->get_master_prefix() . 'dhanbooks_login_history';
        $now           = gmdate('Y-m-d H:i:s');

        $sql    = "SELECT * FROM `{$sessionsTable}` WHERE `id` = ?";
        $params = [(int) $session_id];
        if ($scope_tenant_slug !== null) {
            $sql .= " AND `tenant_slug` = ?";
            $params[] = (string) $scope_tenant_slug;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        if (!$row) {
            return false;
        }

        $upd = $pdo->prepare(
            "UPDATE `{$sessionsTable}` SET `is_active` = 0, `invalidated_reason` = 'admin_revoked', `invalidated_at` = ? WHERE `id` = ?"
        );
        $upd->execute([$now, (int) $session_id]);

        $histUpd = $pdo->prepare(
            "UPDATE `{$historyTable}` SET `logout_time` = ?, `status` = 'forced_logout' WHERE `session_token_hash` = ? AND `logout_time` IS NULL"
        );
        $histUpd->execute([$now, $row->session_token_hash]);

        $this->log_audit(
            'staff',
            (int) $admin_staff_id,
            'admin_revoked_session',
            'user_session',
            (string) $session_id,
            ['target_user_type' => $row->user_type, 'target_user_id' => $row->user_id, 'target_email' => $row->email],
            (string) $row->tenant_slug
        );

        return true;
    }

    /**
     * Evaluate IP & failed-attempt history to flag suspicious logins without hard-blocking dynamic IPs.
     *
     * @param string $user_type
     * @param int    $user_id
     * @param string $email
     * @param string $current_ip
     * @param string $tenant_slug
     * @return array{is_suspicious:bool,reason:string,previous_ip:string}
     */
    public function detect_suspicious_login($user_type, $user_id, $email, $current_ip, $tenant_slug = '')
    {
        $pdo          = $this->get_master_pdo();
        $historyTable = $this->get_master_prefix() . 'dhanbooks_login_history';

        // Last successful login
        $stmt = $pdo->prepare(
            "SELECT `ip_address`, `login_time`
             FROM `{$historyTable}`
             WHERE `user_type` = ? AND `user_id` = ? AND `tenant_slug` = ? AND `status` IN ('success','suspicious','forced_logout')
             ORDER BY `id` DESC LIMIT 1"
        );
        $stmt->execute([$user_type, (int) $user_id, (string) $tenant_slug]);
        $lastLogin = $stmt->fetch();

        $reasons     = [];
        $previous_ip = $lastLogin ? (string) $lastLogin->ip_address : '';

        if ($lastLogin && $previous_ip !== '' && $previous_ip !== $current_ip) {
            $minutesSinceLast = (time() - strtotime($lastLogin->login_time . ' UTC')) / 60;
            $prevParts        = explode('.', $previous_ip);
            $currParts        = explode('.', $current_ip);
            $sameSlash16      = (count($prevParts) === 4 && count($currParts) === 4 && $prevParts[0] === $currParts[0] && $prevParts[1] === $currParts[1]);

            if ($minutesSinceLast <= 30 && !$sameSlash16) {
                $reasons[] = "Rapid IP change from {$previous_ip} to {$current_ip} within " . max(1, (int) round($minutesSinceLast)) . ' min';
            } else {
                // Check if this IP has ever been used successfully by this user
                $seenStmt = $pdo->prepare(
                    "SELECT COUNT(*) FROM `{$historyTable}`
                     WHERE `user_type` = ? AND `user_id` = ? AND `tenant_slug` = ? AND `ip_address` = ? AND `status` IN ('success','suspicious','forced_logout')"
                );
                $seenStmt->execute([$user_type, (int) $user_id, (string) $tenant_slug, $current_ip]);
                if ((int) $seenStmt->fetchColumn() === 0 && !$sameSlash16) {
                    $reasons[] = "Unusual new IP address ({$current_ip}; previous: {$previous_ip})";
                }
            }
        }

        // Recent failed attempts in the last 15 minutes
        $cutoff   = gmdate('Y-m-d H:i:s', time() - 900);
        $failStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM `{$historyTable}`
             WHERE `email` = ? AND `tenant_slug` = ? AND `status` = 'failed' AND `login_time` >= ?"
        );
        $failStmt->execute([(string) $email, (string) $tenant_slug, $cutoff]);
        $recentFailures = (int) $failStmt->fetchColumn();
        if ($recentFailures >= 3) {
            $reasons[] = "{$recentFailures} failed login attempts in the last 15 minutes";
        }

        return [
            'is_suspicious' => !empty($reasons),
            'reason'        => implode('; ', $reasons),
            'previous_ip'   => $previous_ip,
        ];
    }

    /**
     * Record a failed login attempt for security monitoring.
     *
     * @param string   $user_type
     * @param string   $email
     * @param int|null $user_id
     * @param string   $reason
     * @param string   $tenant_slug
     * @return void
     */
    public function record_failed_login($user_type, $email, $user_id = null, $reason = 'Invalid credentials', $tenant_slug = null)
    {
        try {
            $this->ensure_tables();
            $pdo          = $this->get_master_pdo();
            $historyTable = $this->get_master_prefix() . 'dhanbooks_login_history';
            $tenant_slug  = $tenant_slug === null ? $this->current_tenant_slug() : (string) $tenant_slug;
            $ip           = $this->get_client_ip();
            $meta         = $this->parse_client_meta();
            $now          = gmdate('Y-m-d H:i:s');

            $stmt = $pdo->prepare(
                "INSERT INTO `{$historyTable}`
                (`user_type`, `user_id`, `email`, `tenant_slug`, `status`, `is_suspicious`, `suspicious_reason`,
                 `ip_address`, `user_agent`, `browser`, `os`, `device_type`, `login_time`)
                 VALUES (?, ?, ?, ?, 'failed', 0, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $user_type === 'contact' ? 'contact' : 'staff',
                $user_id ? (int) $user_id : null,
                (string) $email,
                $tenant_slug,
                $reason,
                $ip,
                $meta['user_agent'],
                $meta['browser'],
                $meta['os'],
                $meta['device_type'],
                $now,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Dhanbooks_security_model::record_failed_login error: ' . $e->getMessage());
        }
    }

    /**
     * Log an important account, subscription, or demo booking audit event.
     *
     * @param string      $actor_type
     * @param int|null    $actor_id
     * @param string      $action
     * @param string|null $entity_type
     * @param string|null $entity_id
     * @param array       $details
     * @param string|null $tenant_slug
     * @return void
     */
    public function log_audit($actor_type, $actor_id, $action, $entity_type = null, $entity_id = null, array $details = [], $tenant_slug = null)
    {
        try {
            $this->ensure_tables();
            $pdo        = $this->get_master_pdo();
            $auditTable = $this->get_master_prefix() . 'dhanbooks_audit_logs';
            $stmt       = $pdo->prepare(
                "INSERT INTO `{$auditTable}`
                (`actor_type`, `actor_id`, `tenant_slug`, `action`, `entity_type`, `entity_id`, `details`, `ip_address`, `created_at`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                (string) $actor_type,
                $actor_id ? (int) $actor_id : null,
                $tenant_slug === null ? $this->current_tenant_slug() : (string) $tenant_slug,
                (string) $action,
                $entity_type,
                $entity_id,
                !empty($details) ? json_encode($details) : null,
                $this->get_client_ip(),
                gmdate('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Dhanbooks_security_model::log_audit error: ' . $e->getMessage());
        }
    }

    /**
     * Fetch active sessions for Admin monitoring.
     *
     * @param string|null $tenant_slug
     * @return array
     */
    public function get_active_sessions($tenant_slug = null)
    {
        $this->ensure_tables();
        $pdo           = $this->get_master_pdo();
        $sessionsTable = $this->get_master_prefix() . 'dhanbooks_user_sessions';
        $now           = gmdate('Y-m-d H:i:s');

        $sql    = "SELECT * FROM `{$sessionsTable}` WHERE `is_active` = 1 AND `expires_at` >= ?";
        $params = [$now];
        if ($tenant_slug !== null) {
            $sql .= " AND `tenant_slug` = ?";
            $params[] = (string) $tenant_slug;
        }
        $sql .= " ORDER BY `last_activity_at` DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Fetch login history entries for Admin monitoring.
     *
     * @param array $filters
     * @return array
     */
    public function get_login_history(array $filters = [])
    {
        $this->ensure_tables();
        $pdo          = $this->get_master_pdo();
        $historyTable = $this->get_master_prefix() . 'dhanbooks_login_history';

        $sql    = "SELECT * FROM `{$historyTable}` WHERE 1=1";
        $params = [];

        if (isset($filters['tenant_slug']) && $filters['tenant_slug'] !== null) {
            $sql .= " AND `tenant_slug` = ?";
            $params[] = (string) $filters['tenant_slug'];
        }
        if (!empty($filters['only_suspicious'])) {
            $sql .= " AND `is_suspicious` = 1";
        }
        if (!empty($filters['status'])) {
            $sql .= " AND `status` = ?";
            $params[] = (string) $filters['status'];
        }

        $limit = isset($filters['limit']) ? max(1, min(500, (int) $filters['limit'])) : 150;
        $sql .= " ORDER BY `id` DESC LIMIT {$limit}";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Fetch recent audit logs.
     *
     * @param string|null $tenant_slug
     * @param int         $limit
     * @return array
     */
    public function get_audit_logs($tenant_slug = null, $limit = 100)
    {
        $this->ensure_tables();
        $pdo        = $this->get_master_pdo();
        $auditTable = $this->get_master_prefix() . 'dhanbooks_audit_logs';

        $sql    = "SELECT * FROM `{$auditTable}` WHERE 1=1";
        $params = [];
        if ($tenant_slug !== null) {
            $sql .= " AND `tenant_slug` = ?";
            $params[] = (string) $tenant_slug;
        }
        $limit = max(1, min(300, (int) $limit));
        $sql .= " ORDER BY `id` DESC LIMIT {$limit}";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
