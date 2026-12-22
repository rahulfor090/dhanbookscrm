<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Dynamic Subscription, Role-Based Access, Usage Tracking & Package Limit Enforcement Model.
 * Reads package definitions and limits exclusively from the database (tblperfex_saas_packages).
 */
class Dhanbooks_subscription_model extends App_Model
{
    const ROLE_SUPER_ADMIN    = 'Super Admin';
    const ROLE_ADMIN          = 'Admin';
    const ROLE_BUSINESS_OWNER = 'Business Owner';
    const ROLE_BUSINESS_USER  = 'Business User';
    const ROLE_ACCOUNTANT     = 'Accountant';
    const ROLE_BLOGGER        = 'Blogger';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Return master DB PDO connection.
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
     * Master DB prefix.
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
     * Ensure subscription tracking tables and warehouses table exist.
     *
     * @return void
     */
    public function ensure_tables()
    {
        static $masterEnsured = false;
        static $tenantEnsured = [];

        $charset = defined('APP_DB_CHARSET') ? APP_DB_CHARSET : 'utf8mb4';
        $collate = defined('APP_DB_COLLATION') ? APP_DB_COLLATION : 'utf8mb4_unicode_ci';

        if (!$masterEnsured) {
            $pdo    = $this->get_master_pdo();
            $prefix = $this->get_master_prefix();

            $subsTable  = $prefix . 'dhanbooks_user_subscriptions';
            $usageTable = $prefix . 'dhanbooks_subscription_usage';

            $pdo->exec("CREATE TABLE IF NOT EXISTS `{$subsTable}` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `client_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `tenant_slug` VARCHAR(150) NOT NULL DEFAULT '',
                `package_id` INT UNSIGNED NOT NULL,
                `billing_cycle` ENUM('monthly','yearly','trial','lifetime') NOT NULL DEFAULT 'yearly',
                `status` ENUM('active','trial','past_due','cancelled','expired') NOT NULL DEFAULT 'active',
                `starts_at` DATETIME NOT NULL,
                `ends_at` DATETIME NULL DEFAULT NULL,
                `custom_limits` TEXT NULL DEFAULT NULL,
                `assigned_by` INT UNSIGNED NULL DEFAULT NULL,
                `created_at` DATETIME NOT NULL,
                `updated_at` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_client_status` (`client_id`, `status`),
                KEY `idx_tenant_status` (`tenant_slug`, `status`)
            ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

            $pdo->exec("CREATE TABLE IF NOT EXISTS `{$usageTable}` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `client_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `tenant_slug` VARCHAR(150) NOT NULL DEFAULT '',
                `package_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `business_users_used` INT NOT NULL DEFAULT 0,
                `accountants_used` INT NOT NULL DEFAULT 0,
                `company_profiles_used` INT NOT NULL DEFAULT 0,
                `annual_invoices_used` INT NOT NULL DEFAULT 0,
                `warehouses_used` INT NOT NULL DEFAULT 0,
                `period_start` DATE NULL DEFAULT NULL,
                `period_end` DATE NULL DEFAULT NULL,
                `updated_at` DATETIME NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_scope` (`client_id`, `tenant_slug`)
            ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

            $masterEnsured = true;
        }

        // Warehouses table in the active workspace DB (master or tenant)
        $ctxPrefix = db_prefix();
        if (!isset($tenantEnsured[$ctxPrefix])) {
            $whTable = $ctxPrefix . 'dhanbooks_warehouses';
            if (!$this->db->table_exists($whTable)) {
                $this->db->query("CREATE TABLE IF NOT EXISTS `{$whTable}` (
                    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `name` VARCHAR(150) NOT NULL,
                    `code` VARCHAR(50) NOT NULL,
                    `address` VARCHAR(255) NULL DEFAULT NULL,
                    `city` VARCHAR(100) NULL DEFAULT NULL,
                    `state` VARCHAR(100) NULL DEFAULT NULL,
                    `country` VARCHAR(100) NULL DEFAULT 'India',
                    `pincode` VARCHAR(20) NULL DEFAULT NULL,
                    `contact_person` VARCHAR(150) NULL DEFAULT NULL,
                    `phone` VARCHAR(30) NULL DEFAULT NULL,
                    `email` VARCHAR(150) NULL DEFAULT NULL,
                    `is_default` TINYINT(1) NOT NULL DEFAULT 0,
                    `active` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_by` INT UNSIGNED NULL DEFAULT NULL,
                    `created_at` DATETIME NOT NULL,
                    `updated_at` DATETIME NULL DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_wh_code` (`code`)
                ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");
            }

            // Ensure role_slug column on roles table for reliable RBAC role mapping
            $rolesTable = $ctxPrefix . 'roles';
            if ($this->db->table_exists($rolesTable) && !$this->db->field_exists('role_slug', $rolesTable)) {
                $this->db->query("ALTER TABLE `{$rolesTable}` ADD COLUMN `role_slug` VARCHAR(64) NULL DEFAULT NULL AFTER `name`");
            }

            $tenantEnsured[$ctxPrefix] = true;
        }
    }

    /**
     * Ensure the 5 canonical DhanBooks roles exist in the current workspace's tblroles.
     * Preserves any existing custom roles.
     *
     * @return array<string,int> Map of role_slug => roleid
     */
    public function ensure_standard_roles()
    {
        $this->ensure_tables();

        $rolesTable = db_prefix() . 'roles';
        $definitions = [
            'super_admin' => [
                'name'        => self::ROLE_SUPER_ADMIN,
                'permissions' => [
                    'customers'             => ['view', 'create', 'edit', 'delete'],
                    'invoices'              => ['view', 'create', 'edit', 'delete'],
                    'estimates'             => ['view', 'create', 'edit', 'delete'],
                    'proposals'             => ['view', 'create', 'edit', 'delete'],
                    'credit_notes'          => ['view', 'create', 'edit', 'delete'],
                    'payments'              => ['view', 'create', 'edit', 'delete'],
                    'expenses'              => ['view', 'create', 'edit', 'delete'],
                    'items'                 => ['view', 'create', 'edit', 'delete'],
                    'leads'                 => ['view', 'delete'],
                    'projects'              => ['view', 'create', 'edit', 'delete'],
                    'tasks'                 => ['view', 'create', 'edit', 'delete'],
                    'reports'               => ['view'],
                    'staff'                 => ['view', 'create', 'edit', 'delete'],
                    'roles'                 => ['view', 'create', 'edit', 'delete'],
                    'settings'              => ['view', 'edit'],
                    'warehouses'            => ['view', 'create', 'edit', 'delete'],
                    'subscription_management' => ['view', 'edit'],
                    'session_security'      => ['view', 'manage'],
                    'demo_bookings'         => ['view', 'edit', 'delete'],
                ],
            ],
            'admin' => [
                'name'        => self::ROLE_ADMIN,
                'permissions' => [
                    'customers'             => ['view', 'create', 'edit', 'delete'],
                    'invoices'              => ['view', 'create', 'edit', 'delete'],
                    'estimates'             => ['view', 'create', 'edit', 'delete'],
                    'proposals'             => ['view', 'create', 'edit', 'delete'],
                    'credit_notes'          => ['view', 'create', 'edit', 'delete'],
                    'payments'              => ['view', 'create', 'edit', 'delete'],
                    'expenses'              => ['view', 'create', 'edit', 'delete'],
                    'items'                 => ['view', 'create', 'edit', 'delete'],
                    'leads'                 => ['view', 'delete'],
                    'projects'              => ['view', 'create', 'edit', 'delete'],
                    'tasks'                 => ['view', 'create', 'edit', 'delete'],
                    'reports'               => ['view'],
                    'staff'                 => ['view', 'create', 'edit', 'delete'],
                    'roles'                 => ['view', 'create', 'edit', 'delete'],
                    'settings'              => ['view', 'edit'],
                    'warehouses'            => ['view', 'create', 'edit', 'delete'],
                    'subscription_management' => ['view', 'edit'],
                    'session_security'      => ['view', 'manage'],
                    'demo_bookings'         => ['view', 'edit', 'delete'],
                ],
            ],
            'business_owner' => [
                'name'        => self::ROLE_BUSINESS_OWNER,
                'permissions' => [
                    'customers'             => ['view', 'create', 'edit', 'delete'],
                    'invoices'              => ['view', 'create', 'edit', 'delete'],
                    'estimates'             => ['view', 'create', 'edit', 'delete'],
                    'proposals'             => ['view', 'create', 'edit', 'delete'],
                    'credit_notes'          => ['view', 'create', 'edit', 'delete'],
                    'payments'              => ['view', 'create', 'edit', 'delete'],
                    'expenses'              => ['view', 'create', 'edit', 'delete'],
                    'items'                 => ['view', 'create', 'edit', 'delete'],
                    'leads'                 => ['view', 'delete'],
                    'projects'              => ['view', 'create', 'edit', 'delete'],
                    'tasks'                 => ['view', 'create', 'edit', 'delete'],
                    'reports'               => ['view'],
                    'staff'                 => ['view', 'create', 'edit'],
                    'roles'                 => ['view'],
                    'warehouses'            => ['view', 'create', 'edit', 'delete'],
                    'subscription_management' => ['view', 'edit'],
                    'session_security'      => ['view', 'manage'],
                ],
            ],
            'business_user' => [
                'name'        => self::ROLE_BUSINESS_USER,
                'permissions' => [
                    'customers'    => ['view', 'create', 'edit'],
                    'invoices'     => ['view', 'create', 'edit'],
                    'estimates'    => ['view', 'create', 'edit'],
                    'proposals'    => ['view', 'create', 'edit'],
                    'credit_notes' => ['view', 'create'],
                    'payments'     => ['view', 'create'],
                    'expenses'     => ['view', 'create', 'edit'],
                    'items'        => ['view', 'create', 'edit'],
                    'leads'        => ['view'],
                    'projects'     => ['view', 'create', 'edit'],
                    'tasks'        => ['view', 'create', 'edit'],
                    'warehouses'   => ['view', 'create'],
                ],
            ],
            'accountant' => [
                'name'        => self::ROLE_ACCOUNTANT,
                'permissions' => [
                    'customers'    => ['view'],
                    'invoices'     => ['view', 'create', 'edit'],
                    'credit_notes' => ['view', 'create', 'edit'],
                    'payments'     => ['view', 'create', 'edit'],
                    'expenses'     => ['view', 'create', 'edit'],
                    'items'        => ['view'],
                    'reports'      => ['view'],
                    'warehouses'   => ['view'],
                ],
            ],
            'blogger' => [
                'name'        => self::ROLE_BLOGGER,
                'permissions' => [
                    'website_blogs' => ['view', 'create', 'edit', 'delete'],
                ],
            ],
        ];

        $map = [];
        foreach ($definitions as $slug => $def) {
            $row = $this->db->where('role_slug', $slug)->get($rolesTable)->row();
            if (!$row) {
                $row = $this->db->where('LOWER(name)', strtolower($def['name']))->get($rolesTable)->row();
            }

            if ($row) {
                if (empty($row->role_slug) || empty($row->permissions)) {
                    $updateData = ['role_slug' => $slug];
                    if (empty($row->permissions)) {
                        $updateData['permissions'] = serialize($def['permissions']);
                    }
                    $this->db->where('roleid', $row->roleid)->update($rolesTable, $updateData);
                }
                $map[$slug] = (int) $row->roleid;
            } else {
                $this->db->insert($rolesTable, [
                    'name'        => $def['name'],
                    'role_slug'   => $slug,
                    'permissions' => serialize($def['permissions']),
                ]);
                $map[$slug] = (int) $this->db->insert_id();
            }
        }

        return $map;
    }

    /**
     * Resolve a staff member's canonical role slug.
     *
     * @param int|object $staff
     * @return string
     */
    public function get_staff_role_slug($staff = null)
    {
        if ($staff === null) {
            $staffId = function_exists('get_staff_user_id') ? (int) get_staff_user_id() : 0;
            if ($staffId <= 0) {
                return '';
            }
            $staff = $this->db->select('staffid, admin, role')->where('staffid', $staffId)->get(db_prefix() . 'staff')->row();
        } elseif (is_numeric($staff)) {
            $staff = $this->db->select('staffid, admin, role')->where('staffid', (int) $staff)->get(db_prefix() . 'staff')->row();
        }

        if (!$staff) {
            return '';
        }

        if (!empty($staff->role)) {
            $this->ensure_tables();
            $role = $this->db->select('roleid, name, role_slug')->where('roleid', (int) $staff->role)->get(db_prefix() . 'roles')->row();
            if ($role) {
                if (!empty($role->role_slug)) {
                    return (string) $role->role_slug;
                }
                $nameSlug = strtolower(str_replace(' ', '_', trim((string) $role->name)));
                if (in_array($nameSlug, ['super_admin', 'admin', 'business_owner', 'business_user', 'accountant', 'blogger'], true)) {
                    return $nameSlug;
                }
            }
        }

        if ((int) ($staff->admin ?? 0) === 1) {
            $isTenant = function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant();
            return $isTenant ? 'business_owner' : 'super_admin';
        }

        return 'business_user';
    }

    /**
     * Check if a role ID corresponds to Accountant.
     *
     * @param int|null $roleId
     * @return bool
     */
    public function is_accountant_role_id($roleId)
    {
        $roleId = (int) $roleId;
        if ($roleId <= 0) {
            return false;
        }
        $this->ensure_tables();
        $role = $this->db->select('name, role_slug')->where('roleid', $roleId)->get(db_prefix() . 'roles')->row();
        if (!$role) {
            return false;
        }
        return $role->role_slug === 'accountant' || strtolower(trim((string) $role->name)) === 'accountant';
    }

    /**
     * Fetch all packages directly from master tblperfex_saas_packages.
     *
     * @param bool $include_private
     * @return array
     */
    public function get_all_packages($include_private = false)
    {
        $pdo    = $this->get_master_pdo();
        $table  = $this->get_master_prefix() . 'perfex_saas_packages';
        $sql    = "SELECT * FROM `{$table}` WHERE `status` = 1";
        if (!$include_private) {
            $sql .= " AND `is_private` = 0";
        }
        $sql .= " ORDER BY `price` ASC, `id` ASC";

        $rows = $pdo->query($sql)->fetchAll();
        foreach ($rows as $row) {
            $row->metadata = is_string($row->metadata) ? (json_decode($row->metadata) ?: new stdClass()) : ($row->metadata ?: new stdClass());
            $row->modules  = is_string($row->modules) ? (json_decode($row->modules, true) ?: []) : (array) $row->modules;
        }

        return $rows;
    }

    /**
     * Fetch a single package by ID or slug from master DB.
     *
     * @param int|string $idOrSlug
     * @return object|null
     */
    public function get_package($idOrSlug)
    {
        if ($idOrSlug === '' || $idOrSlug === null) {
            return null;
        }
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'perfex_saas_packages';
        $col   = is_numeric($idOrSlug) ? 'id' : 'slug';
        $stmt  = $pdo->prepare("SELECT * FROM `{$table}` WHERE `{$col}` = ? LIMIT 1");
        $stmt->execute([$idOrSlug]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row->metadata = is_string($row->metadata) ? (json_decode($row->metadata) ?: new stdClass()) : ($row->metadata ?: new stdClass());
        $row->modules  = is_string($row->modules) ? (json_decode($row->modules, true) ?: []) : (array) $row->modules;
        return $row;
    }

    /**
     * Extract all configurable limits from package metadata (never hardcoded in UI).
     *
     * @param object|null $package
     * @param object|null $custom_limits
     * @return array
     */
    public function get_package_limits($package, $custom_limits = null)
    {
        if (!$package) {
            return [
                'business_users'      => -1,
                'accountants'         => -1,
                'accountant_included' => true,
                'company_profiles'    => -1,
                'annual_invoices'     => -1,
                'warehouses'          => -1,
                'warehouse_mode'      => 'multiple',
                'support_tier'        => 'Priority support',
                'comparison'          => [],
            ];
        }

        $meta       = $package->metadata ?? new stdClass();
        $limitsObj  = $meta->limitations ?? new stdClass();
        $comparison = json_decode(json_encode($meta->pricing_ui->comparison ?? []), true) ?: [];
        $custom     = is_object($custom_limits) ? (array) $custom_limits : (is_array($custom_limits) ? $custom_limits : []);

        $addExtra = function ($base, $key) use ($custom) {
            $base = (int) $base;
            if ($base === -1) {
                return -1;
            }
            return $base + (int) ($custom[$key] ?? 0);
        };

        // Business users limit (limitations->staff)
        $bizUsers = isset($limitsObj->staff) && $limitsObj->staff !== '' ? (int) $limitsObj->staff : -1;
        $bizUsers = $addExtra($bizUsers, 'staff');

        // Accountant login allowance (configurable in package metadata)
        $accountantIncluded = !isset($limitsObj->accountant_included) || (string) $limitsObj->accountant_included === '1';
        if (isset($comparison['accountant_access']) && stripos($comparison['accountant_access'], 'not included') !== false && !isset($limitsObj->accountant_included)) {
            $accountantIncluded = false;
        }
        $accountants = 0;
        if ($accountantIncluded) {
            $accountants = isset($limitsObj->accountants) && $limitsObj->accountants !== '' ? (int) $limitsObj->accountants : 1;
            $accountants = $addExtra($accountants, 'accountants');
        }

        // Company profiles limit (max_instance_limit)
        $companyProfiles = isset($meta->max_instance_limit) && $meta->max_instance_limit !== '' ? (int) $meta->max_instance_limit : 1;
        $companyProfiles = $addExtra($companyProfiles, 'tenant_instance');

        // Annual invoices limit (limitations->invoices)
        $annualInvoices = isset($limitsObj->invoices) && $limitsObj->invoices !== '' ? (int) $limitsObj->invoices : -1;
        $annualInvoices = $addExtra($annualInvoices, 'invoices');

        // Warehouse limit & mode
        $whMode = strtolower(trim((string) ($limitsObj->warehouse_mode ?? '')));
        if ($whMode === '') {
            $compWh = strtolower(trim((string) ($comparison['warehouse_management'] ?? '')));
            if ($compWh === 'single') {
                $whMode = 'single';
            } elseif (strpos($compWh, 'not') !== false) {
                $whMode = 'none';
            } else {
                $whMode = 'multiple';
            }
        }

        if (isset($limitsObj->warehouses) && $limitsObj->warehouses !== '') {
            $warehouses = (int) $limitsObj->warehouses;
        } else {
            $warehouses = $whMode === 'single' ? 1 : ($whMode === 'none' ? 0 : -1);
        }
        if ($warehouses > 0) {
            $warehouses = $addExtra($warehouses, 'warehouses');
        }

        return [
            'business_users'      => $bizUsers,
            'accountants'         => $accountants,
            'accountant_included' => $accountantIncluded,
            'company_profiles'    => $companyProfiles,
            'annual_invoices'     => $annualInvoices,
            'warehouses'          => $warehouses,
            'warehouse_mode'      => $whMode,
            'support_tier'        => (string) ($comparison['customer_support'] ?? 'Email'),
            'comparison'          => $comparison,
        ];
    }

    /**
     * Resolve the active subscription context (package, invoice, limits, tenant/client scope).
     *
     * @param int|null $client_id Optional explicit client ID (used in client portal)
     * @return array
     */
    public function get_active_subscription_context($client_id = null)
    {
        $this->ensure_tables();

        $isTenant   = function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant();
        $tenantSlug = $isTenant && function_exists('perfex_saas_tenant_slug') ? (string) perfex_saas_tenant_slug() : '';
        $staffId    = function_exists('get_staff_user_id') && is_staff_logged_in() ? (int) get_staff_user_id() : 0;
        $roleSlug   = $staffId > 0 ? $this->get_staff_role_slug($staffId) : '';

        $package      = null;
        $invoice      = null;
        $customLimits = new stdClass();
        $enforced     = false;
        $resolvedCid  = (int) ($client_id ?: 0);

        if ($isTenant && function_exists('perfex_saas_tenant')) {
            $tenant       = perfex_saas_tenant();
            $resolvedCid  = (int) ($tenant->clientid ?? 0);
            $invoice      = $tenant->package_invoice ?? null;
            $pkgId        = $invoice->{perfex_saas_column('packageid')} ?? ($invoice->trial_package_id ?? null);
            if ($pkgId) {
                $package = $this->get_package((int) $pkgId);
            }
            $customLimits = $invoice->custom_limits ?? new stdClass();
            $enforced     = $package !== null;
        } elseif ($resolvedCid > 0 || (function_exists('is_client_logged_in') && is_client_logged_in())) {
            $resolvedCid = $resolvedCid > 0 ? $resolvedCid : (int) get_client_user_id();
            if ($resolvedCid > 0 && isset($this->perfex_saas_model)) {
                $invoice = $this->perfex_saas_model->get_company_invoice($resolvedCid);
                $pkgId   = $invoice->{perfex_saas_column('packageid')} ?? ($invoice->trial_package_id ?? null);
                if ($pkgId) {
                    $package = $this->get_package((int) $pkgId);
                }
                $customLimits = $invoice->custom_limits ?? new stdClass();
                $enforced     = $package !== null;
            }
        } elseif ($staffId > 0) {
            // Master CRM context: check if a workspace subscription package is assigned
            $workspacePkgId = (int) get_option('dhanbooks_workspace_package_id');
            if ($workspacePkgId > 0) {
                $package = $this->get_package($workspacePkgId);
                // Super Admin on master platform is unrestricted unless explicitly simulating/testing via non-super-admin
                $enforced = ($package !== null) && ($roleSlug !== 'super_admin');
            }
        }

        // Check custom dhanbooks_user_subscriptions override if present
        if (!$package && ($resolvedCid > 0 || $tenantSlug !== '')) {
            $subRow = $this->get_user_subscription_record($resolvedCid, $tenantSlug);
            if ($subRow && !empty($subRow->package_id)) {
                $package = $this->get_package((int) $subRow->package_id);
                if (!empty($subRow->custom_limits)) {
                    $decoded = json_decode($subRow->custom_limits);
                    if (is_object($decoded)) {
                        $customLimits = $decoded;
                    }
                }
                $enforced = $package !== null;
            }
        }

        $limits = $this->get_package_limits($package, $customLimits);

        return [
            'is_tenant'    => $isTenant,
            'tenant_slug'  => $tenantSlug,
            'client_id'    => $resolvedCid,
            'staff_id'     => $staffId,
            'role_slug'    => $roleSlug,
            'package'      => $package,
            'invoice'      => $invoice,
            'limits'       => $limits,
            'enforced'     => $enforced,
            'is_super_admin' => !$isTenant && $roleSlug === 'super_admin',
        ];
    }

    /**
     * Fetch user subscription row from master dhanbooks_user_subscriptions.
     *
     * @param int    $client_id
     * @param string $tenant_slug
     * @return object|null
     */
    public function get_user_subscription_record($client_id = 0, $tenant_slug = '')
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_user_subscriptions';

        if ($tenant_slug !== '') {
            $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE `tenant_slug` = ? ORDER BY `id` DESC LIMIT 1");
            $stmt->execute([$tenant_slug]);
            $row = $stmt->fetch();
            if ($row) {
                return $row;
            }
        }

        if ((int) $client_id > 0) {
            $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE `client_id` = ? ORDER BY `id` DESC LIMIT 1");
            $stmt->execute([(int) $client_id]);
            return $stmt->fetch() ?: null;
        }

        return null;
    }

    /**
     * Compute live resource usage in the current workspace / client scope.
     *
     * @param array|null $ctx
     * @return array<string,int>
     */
    public function get_live_usage(?array $ctx = null)
    {
        if ($ctx === null) {
            $ctx = $this->get_active_subscription_context();
        }
        $this->ensure_tables();

        $prefix     = db_prefix();
        $staffTable = $prefix . 'staff';
        $rolesTable = $prefix . 'roles';

        // Count active business users (exclude Accountant role)
        $bizQuery = $this->db->query(
            "SELECT COUNT(*) AS cnt
             FROM `{$staffTable}` s
             LEFT JOIN `{$rolesTable}` r ON r.roleid = s.role
             WHERE s.active = 1
               AND (r.role_slug IS NULL OR r.role_slug != 'accountant')
               AND (r.name IS NULL OR LOWER(r.name) != 'accountant')"
        );
        $bizUsersUsed = (int) ($bizQuery->row()->cnt ?? 0);

        // Count active accountants
        $accQuery = $this->db->query(
            "SELECT COUNT(*) AS cnt
             FROM `{$staffTable}` s
             INNER JOIN `{$rolesTable}` r ON r.roleid = s.role
             WHERE s.active = 1
               AND (r.role_slug = 'accountant' OR LOWER(r.name) = 'accountant')"
        );
        $accountantsUsed = (int) ($accQuery->row()->cnt ?? 0);

        // Count annual invoices (past 365 days or current subscription year)
        $invTable  = $prefix . 'invoices';
        $yearStart = date('Y-m-d H:i:s', strtotime('-1 year'));
        $invWhere  = "`datecreated` >= ? AND `status` != 5"; // exclude cancelled
        if (!$ctx['is_tenant']) {
            // On master, exclude internal SaaS billing invoices when measuring CRM business invoices
            $saasCol = function_exists('perfex_saas_column') ? perfex_saas_column('packageid') : 'perfex_saas_packageid';
            if ($this->db->field_exists($saasCol, $invTable)) {
                $invWhere .= " AND (`{$saasCol}` IS NULL OR `{$saasCol}` = 0)";
            }
        }
        $invQuery   = $this->db->query("SELECT COUNT(*) AS cnt FROM `{$invTable}` WHERE {$invWhere}", [$yearStart]);
        $invoicesUsed = (int) ($invQuery->row()->cnt ?? 0);

        // Count active warehouses
        $whTable        = $prefix . 'dhanbooks_warehouses';
        $whQuery        = $this->db->query("SELECT COUNT(*) AS cnt FROM `{$whTable}` WHERE `active` = 1");
        $warehousesUsed = (int) ($whQuery->row()->cnt ?? 0);

        // Count company profiles (SaaS companies for client)
        $companiesUsed = 0;
        if ((int) ($ctx['client_id'] ?? 0) > 0) {
            $pdo       = $this->get_master_pdo();
            $compTable = $this->get_master_prefix() . 'perfex_saas_companies';
            $stmt      = $pdo->prepare("SELECT COUNT(*) FROM `{$compTable}` WHERE `clientid` = ? AND `status` != 'pending-delete'");
            $stmt->execute([(int) $ctx['client_id']]);
            $companiesUsed = (int) $stmt->fetchColumn();
        }

        $usage = [
            'business_users'   => $bizUsersUsed,
            'accountants'      => $accountantsUsed,
            'company_profiles' => $companiesUsed,
            'annual_invoices'  => $invoicesUsed,
            'warehouses'       => $warehousesUsed,
        ];

        // Persist snapshot in dhanbooks_subscription_usage
        $this->sync_usage_snapshot($ctx, $usage);

        return $usage;
    }

    /**
     * Persist latest usage snapshot in master DB.
     *
     * @param array $ctx
     * @param array $usage
     * @return void
     */
    private function sync_usage_snapshot(array $ctx, array $usage)
    {
        try {
            $pdo        = $this->get_master_pdo();
            $usageTable = $this->get_master_prefix() . 'dhanbooks_subscription_usage';
            $clientId   = (int) ($ctx['client_id'] ?? 0);
            $tenantSlug = (string) ($ctx['tenant_slug'] ?? '');
            $pkgId      = (int) ($ctx['package']->id ?? 0);
            $now        = gmdate('Y-m-d H:i:s');

            $stmt = $pdo->prepare(
                "INSERT INTO `{$usageTable}`
                (`client_id`, `tenant_slug`, `package_id`, `business_users_used`, `accountants_used`,
                 `company_profiles_used`, `annual_invoices_used`, `warehouses_used`, `period_start`, `period_end`, `updated_at`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 `package_id` = VALUES(`package_id`),
                 `business_users_used` = VALUES(`business_users_used`),
                 `accountants_used` = VALUES(`accountants_used`),
                 `company_profiles_used` = VALUES(`company_profiles_used`),
                 `annual_invoices_used` = VALUES(`annual_invoices_used`),
                 `warehouses_used` = VALUES(`warehouses_used`),
                 `updated_at` = VALUES(`updated_at`)"
            );
            $stmt->execute([
                $clientId,
                $tenantSlug,
                $pkgId,
                $usage['business_users'],
                $usage['accountants'],
                $usage['company_profiles'],
                $usage['annual_invoices'],
                $usage['warehouses'],
                date('Y-m-d', strtotime('-1 year')),
                date('Y-m-d'),
                $now,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Dhanbooks_subscription_model::sync_usage_snapshot error: ' . $e->getMessage());
        }
    }

    /**
     * Validate a resource limit (optionally with an atomic MySQL advisory lock to prevent race conditions).
     *
     * @param string   $resource  business_users|accountants|company_profiles|annual_invoices|warehouses
     * @param int|null $client_id Optional client ID
     * @param bool     $withLock  Acquire advisory lock during check
     * @return array
     */
    public function check_resource_limit($resource, $client_id = null, $withLock = false)
    {
        $ctx = $this->get_active_subscription_context($client_id);

        if (!$ctx['enforced'] || empty($ctx['package'])) {
            $usage = $this->get_live_usage($ctx);
            return [
                'allowed'         => true,
                'enforced'        => false,
                'resource'        => $resource,
                'limit'           => -1,
                'usage'           => (int) ($usage[$resource] ?? 0),
                'remaining'       => -1,
                'package'         => $ctx['package'],
                'upgrade_options' => [],
                'title'           => '',
                'message'         => '',
                'upgrade_message' => '',
            ];
        }

        $lockName = null;
        if ($withLock) {
            $lockName = 'db_limit_' . md5(($ctx['tenant_slug'] ?: 'master') . '_' . $ctx['client_id'] . '_' . $resource);
            $this->db->query('SELECT GET_LOCK(?, 5) AS lck', [$lockName]);
        }

        try {
            $usage     = $this->get_live_usage($ctx);
            $limit     = (int) ($ctx['limits'][$resource] ?? -1);
            $used      = (int) ($usage[$resource] ?? 0);
            $allowed   = ($limit === -1) || ($used < $limit);
            $remaining = ($limit === -1) ? -1 : max(0, $limit - $used);

            $upgradeOptions = $allowed ? [] : $this->get_upgrade_options($ctx['package']);
            $copy           = $this->build_limit_messages($resource, $ctx['package'], $limit, $used, $upgradeOptions);

            return [
                'allowed'         => $allowed,
                'enforced'        => true,
                'resource'        => $resource,
                'limit'           => $limit,
                'usage'           => $used,
                'remaining'       => $remaining,
                'package'         => $ctx['package'],
                'upgrade_options' => $upgradeOptions,
                'title'           => $copy['title'],
                'message'         => $copy['message'],
                'upgrade_message' => $copy['upgrade_message'],
            ];
        } finally {
            if ($lockName !== null) {
                $this->db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
            }
        }
    }

    /**
     * Release any held advisory lock manually if needed.
     *
     * @param string $resource
     * @param array  $ctx
     * @return void
     */
    public function release_resource_lock($resource, array $ctx)
    {
        $lockName = 'db_limit_' . md5(($ctx['tenant_slug'] ?: 'master') . '_' . ($ctx['client_id'] ?? 0) . '_' . $resource);
        $this->db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
    }

    /**
     * Build dynamic, non-hardcoded limit exceeded messages from the active DB package.
     *
     * @param string $resource
     * @param object $package
     * @param int    $limit
     * @param int    $used
     * @param array  $upgradeOptions
     * @return array{title:string,message:string,upgrade_message:string}
     */
    public function build_limit_messages($resource, $package, $limit, $used, array $upgradeOptions = [])
    {
        $pkgName  = $package->name ?? 'Current';
        $nextName = !empty($upgradeOptions[0]->name) ? $upgradeOptions[0]->name : 'a higher';

        $labels = [
            'business_users'   => ['title' => 'User Limit Reached!',            'singular' => 'business user',   'plural' => 'business users',   'action' => 'add more users'],
            'accountants'      => ['title' => 'Accountant Login Limit Reached!', 'singular' => 'accountant login', 'plural' => 'accountant logins', 'action' => 'add more accountant logins'],
            'company_profiles' => ['title' => 'Company Profile Limit Reached!',  'singular' => 'company profile',  'plural' => 'company profiles',  'action' => 'create more company profiles'],
            'annual_invoices'  => ['title' => 'Annual Invoice Limit Reached!',   'singular' => 'annual invoice',   'plural' => 'annual invoices',   'action' => 'create more invoices'],
            'warehouses'       => ['title' => 'Warehouse Limit Reached!',        'singular' => 'warehouse',        'plural' => 'warehouses',        'action' => 'manage multiple warehouses'],
        ];

        $meta = $labels[$resource] ?? ['title' => 'Plan Limit Reached!', 'singular' => 'item', 'plural' => 'items', 'action' => 'unlock higher limits'];
        $unit = ((int) $limit === 1) ? $meta['singular'] : $meta['plural'];

        if ($limit === 0) {
            $message        = "Your current {$pkgName} subscription does not include {$meta['plural']}.";
            $upgradeMessage = "Your {$pkgName} Plan does not allow {$meta['plural']}. Upgrade to {$nextName} to {$meta['action']}.";
        } else {
            $formattedLimit = number_format((int) $limit);
            $onlyWord       = ($limit === 1) ? 'only ' : '';
            $message        = "Your current {$pkgName} subscription allows {$onlyWord}{$formattedLimit} {$unit}.";
            $upgradeMessage = "You have reached your maximum limit of {$formattedLimit} {$unit} under the {$pkgName} Plan. Upgrade to {$nextName} to {$meta['action']}.";
        }

        return [
            'title'           => $meta['title'],
            'message'         => $message,
            'upgrade_message' => $upgradeMessage,
        ];
    }

    /**
     * Fetch upgrade options higher than the current package from DB.
     *
     * @param object|null $currentPackage
     * @return array
     */
    public function get_upgrade_options($currentPackage)
    {
        $all          = $this->get_all_packages(false);
        $currentPrice = $currentPackage ? (float) ($currentPackage->price ?? 0) : 0;
        $currentId    = $currentPackage ? (int) ($currentPackage->id ?? 0) : 0;
        $options      = [];

        get_instance()->load->helper('dhanbooks_pricing');

        foreach ($all as $pkg) {
            if ((int) $pkg->id === $currentId) {
                continue;
            }
            if ((float) $pkg->price > $currentPrice || $currentPrice == 0) {
                $pkg->limits = $this->get_package_limits($pkg);
                $pkg->ui     = function_exists('dhanbooks_extract_package_ui_meta')
                    ? dhanbooks_extract_package_ui_meta($pkg)
                    : [];
                $options[] = $pkg;
            }
        }

        return $options;
    }

    /**
     * Check if a named feature (from comparison matrix or disabled_default_modules) is enabled on active package.
     *
     * @param string $featureKey
     * @return array{allowed:bool,package:object|null,message:string,upgrade_options:array}
     */
    public function check_feature_access($featureKey)
    {
        $ctx = $this->get_active_subscription_context();
        if (!$ctx['enforced'] || empty($ctx['package'])) {
            return ['allowed' => true, 'package' => $ctx['package'], 'message' => '', 'upgrade_options' => []];
        }

        $pkg        = $ctx['package'];
        $disabled   = (array) ($pkg->metadata->disabled_default_modules ?? []);
        $comparison = $ctx['limits']['comparison'] ?? [];

        $blocked = false;
        if (in_array($featureKey, $disabled, true)) {
            $blocked = true;
        } elseif (isset($comparison[$featureKey])) {
            $val = strtolower(trim((string) $comparison[$featureKey]));
            if ($val === 'not included' || $val === 'no' || $val === 'none') {
                $blocked = true;
            }
        }

        if (!$blocked) {
            return ['allowed' => true, 'package' => $pkg, 'message' => '', 'upgrade_options' => []];
        }

        $upgradeOptions = $this->get_upgrade_options($pkg);
        $nextName       = !empty($upgradeOptions[0]->name) ? $upgradeOptions[0]->name : 'a higher';
        $label          = ucwords(str_replace('_', ' ', $featureKey));

        return [
            'allowed'         => false,
            'package'         => $pkg,
            'title'           => 'Feature Upgrade Required',
            'message'         => "{$label} is not included in your current {$pkg->name} subscription.",
            'upgrade_message' => "Upgrade to {$nextName} to unlock {$label} and additional business tools.",
            'upgrade_options' => $upgradeOptions,
        ];
    }

    /**
     * Upgrade or downgrade a client/tenant/workspace subscription safely with downgrade usage check.
     *
     * @param int      $package_id
     * @param int      $client_id
     * @param string   $tenant_slug
     * @param string   $billing_cycle
     * @param int|null $actor_staff_id
     * @return array{success:bool,message:string}
     */
    public function change_subscription_package($package_id, $client_id = 0, $tenant_slug = '', $billing_cycle = 'yearly', $actor_staff_id = null)
    {
        $this->ensure_tables();
        $targetPkg = $this->get_package((int) $package_id);
        if (!$targetPkg) {
            return ['success' => false, 'message' => 'Selected subscription package was not found.'];
        }

        $targetLimits = $this->get_package_limits($targetPkg);
        $ctx          = $this->get_active_subscription_context($client_id ?: null);
        $usage        = $this->get_live_usage($ctx);

        // Validate downgrade doesn't violate current usage
        foreach (['business_users', 'accountants', 'company_profiles', 'warehouses'] as $res) {
            $lim = (int) ($targetLimits[$res] ?? -1);
            if ($lim !== -1 && (int) ($usage[$res] ?? 0) > $lim) {
                $nice = ucwords(str_replace('_', ' ', $res));
                return [
                    'success' => false,
                    'message' => "Cannot switch to {$targetPkg->name}: current {$nice} usage ({$usage[$res]}) exceeds the plan limit ({$lim}). Please reduce usage first.",
                ];
            }
        }

        $pdo       = $this->get_master_pdo();
        $subsTable = $this->get_master_prefix() . 'dhanbooks_user_subscriptions';
        $now       = gmdate('Y-m-d H:i:s');
        $endsAt    = $billing_cycle === 'monthly'
            ? gmdate('Y-m-d H:i:s', strtotime('+1 month'))
            : gmdate('Y-m-d H:i:s', strtotime('+1 year'));

        $pdo->beginTransaction();
        try {
            // Cancel prior active rows for this scope
            if ($tenant_slug !== '') {
                $stmt = $pdo->prepare("UPDATE `{$subsTable}` SET `status` = 'cancelled', `updated_at` = ? WHERE `tenant_slug` = ? AND `status` IN ('active','trial')");
                $stmt->execute([$now, $tenant_slug]);
            } elseif ((int) $client_id > 0) {
                $stmt = $pdo->prepare("UPDATE `{$subsTable}` SET `status` = 'cancelled', `updated_at` = ? WHERE `client_id` = ? AND `status` IN ('active','trial')");
                $stmt->execute([$now, (int) $client_id]);
            }

            $ins = $pdo->prepare(
                "INSERT INTO `{$subsTable}`
                (`client_id`, `tenant_slug`, `package_id`, `billing_cycle`, `status`, `starts_at`, `ends_at`, `assigned_by`, `created_at`)
                 VALUES (?, ?, ?, ?, 'active', ?, ?, ?, ?)"
            );
            $ins->execute([
                (int) $client_id,
                (string) $tenant_slug,
                (int) $targetPkg->id,
                in_array($billing_cycle, ['monthly', 'yearly', 'trial', 'lifetime'], true) ? $billing_cycle : 'yearly',
                $now,
                $endsAt,
                $actor_staff_id ? (int) $actor_staff_id : null,
                $now,
            ]);

            // Sync Perfex SaaS package invoice if client_id > 0 and perfex_saas_model is available
            if ((int) $client_id > 0 && isset($this->perfex_saas_model) && method_exists($this->perfex_saas_model, 'generate_company_invoice')) {
                $this->perfex_saas_model->generate_company_invoice((int) $client_id, (int) $targetPkg->id);
            } elseif (!$ctx['is_tenant']) {
                update_option('dhanbooks_workspace_package_id', (string) $targetPkg->id);
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['success' => false, 'message' => 'Failed to update subscription: ' . $e->getMessage()];
        }

        if (class_exists('Dhanbooks_security_model', false) || file_exists(APPPATH . 'models/Dhanbooks_security_model.php')) {
            $this->load->model('dhanbooks_security_model');
            $this->dhanbooks_security_model->log_audit(
                'staff',
                $actor_staff_id,
                'subscription_changed',
                'package',
                (string) $targetPkg->id,
                ['package_name' => $targetPkg->name, 'billing_cycle' => $billing_cycle, 'client_id' => $client_id, 'tenant_slug' => $tenant_slug],
                $tenant_slug
            );
        }

        return [
            'success' => true,
            'message' => "Subscription updated to {$targetPkg->name} successfully.",
        ];
    }
}
