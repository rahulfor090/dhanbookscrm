<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Manages subscription upgrade invoices, payment transaction tracking,
 * server-side gateway verification, idempotent activation, refunds, and gateway status.
 */
class Dhanbooks_payment_model extends App_Model
{
    const STATUSES = ['Unpaid', 'Pending', 'Paid', 'Failed', 'Cancelled', 'Refunded'];

    public function __construct()
    {
        parent::__construct();
        $this->ensure_tables();
    }

    /**
     * Master PDO connection.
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
     * Ensure payment transaction and subscription order tables exist on master DB.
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

        $ordersTable = $prefix . 'dhanbooks_subscription_orders';
        $txTable     = $prefix . 'dhanbooks_payment_transactions';

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$ordersTable}` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `invoice_id` INT UNSIGNED NOT NULL,
            `client_id` INT UNSIGNED NOT NULL,
            `from_package_id` INT UNSIGNED NULL DEFAULT NULL,
            `target_package_id` INT UNSIGNED NOT NULL,
            `billing_cycle` VARCHAR(32) NOT NULL DEFAULT 'monthly',
            `amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `currency` VARCHAR(16) NOT NULL DEFAULT 'INR',
            `status` ENUM('Unpaid','Pending','Paid','Failed','Cancelled','Refunded') NOT NULL DEFAULT 'Unpaid',
            `superseded_invoice_id` INT UNSIGNED NULL DEFAULT NULL,
            `activated_at` DATETIME NULL DEFAULT NULL,
            `created_at` DATETIME NOT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_invoice_id` (`invoice_id`),
            KEY `idx_client_status` (`client_id`, `status`),
            KEY `idx_target_pkg` (`target_package_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$txTable}` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `invoice_id` INT UNSIGNED NOT NULL,
            `client_id` INT UNSIGNED NOT NULL DEFAULT 0,
            `package_id` INT UNSIGNED NULL DEFAULT NULL,
            `gateway` VARCHAR(50) NOT NULL,
            `order_id` VARCHAR(120) NOT NULL,
            `gateway_transaction_id` VARCHAR(150) NULL DEFAULT NULL,
            `attempt_reference` VARCHAR(120) NULL DEFAULT NULL,
            `amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `currency` VARCHAR(16) NOT NULL DEFAULT 'INR',
            `payment_method_type` VARCHAR(100) NULL DEFAULT NULL,
            `status` ENUM('Unpaid','Pending','Paid','Failed','Cancelled','Refunded') NOT NULL DEFAULT 'Pending',
            `failure_reason` VARCHAR(255) NULL DEFAULT NULL,
            `raw_gateway_status` VARCHAR(64) NULL DEFAULT NULL,
            `raw_response` TEXT NULL DEFAULT NULL,
            `verified_at` DATETIME NULL DEFAULT NULL,
            `refund_id` VARCHAR(120) NULL DEFAULT NULL,
            `refund_amount` DECIMAL(15,2) NULL DEFAULT NULL,
            `refunded_at` DATETIME NULL DEFAULT NULL,
            `ip_address` VARCHAR(45) NULL DEFAULT NULL,
            `created_at` DATETIME NOT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_order_id` (`order_id`),
            KEY `idx_invoice_status` (`invoice_id`, `status`),
            KEY `idx_gateway_tx` (`gateway`, `gateway_transaction_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        $ensured = true;
    }

    /**
     * Supported capabilities metadata per integrated gateway.
     *
     * @return array<string,array>
     */
    public function get_gateway_capabilities_map()
    {
        return [
            'cashfree' => [
                'methods'         => ['UPI', 'Debit Card', 'Credit Card', 'Net Banking'],
                'required_fields' => ['app_id', 'secret_key'],
                'supports_refund' => true,
            ],
            'payu_money' => [
                'methods'         => ['UPI', 'Debit Card', 'Credit Card', 'Net Banking'],
                'required_fields' => ['key', 'salt'],
                'supports_refund' => false,
            ],
            'instamojo' => [
                'methods'         => ['UPI', 'Debit Card', 'Credit Card', 'Net Banking'],
                'required_fields' => ['api_key', 'auth_token'],
                'supports_refund' => false,
            ],
            'stripe' => [
                'methods'         => ['Credit Card', 'Debit Card'],
                'required_fields' => ['api_publishable_key', 'api_secret_key'],
                'supports_refund' => false,
            ],
            'paypal' => [
                'methods'         => ['PayPal', 'Credit Card', 'Debit Card'],
                'required_fields' => ['username', 'password', 'signature'],
                'supports_refund' => false,
            ],
            'paypal_checkout' => [
                'methods'         => ['PayPal', 'Credit Card', 'Debit Card'],
                'required_fields' => ['client_id', 'secret'],
                'supports_refund' => false,
            ],
            'mollie' => [
                'methods'         => ['Credit Card', 'Debit Card', 'Bank Transfer'],
                'required_fields' => ['api_key'],
                'supports_refund' => false,
            ],
            'paypal_braintree' => [
                'methods'         => ['PayPal', 'Credit Card', 'Debit Card'],
                'required_fields' => ['merchant_id', 'api_public_key', 'api_private_key'],
                'supports_refund' => false,
            ],
            'authorize_acceptjs' => [
                'methods'         => ['Credit Card', 'Debit Card'],
                'required_fields' => ['api_login_id', 'api_transaction_key', 'public_key'],
                'supports_refund' => false,
            ],
            'two_checkout' => [
                'methods'         => ['Credit Card', 'Debit Card'],
                'required_fields' => ['merchant_code', 'secret_key'],
                'supports_refund' => false,
            ],
        ];
    }

    /**
     * Check whether an online payment gateway is BOTH active and has non-empty credentials configured.
     *
     * @param string $gatewayId
     * @param object $instance
     * @return bool
     */
    public function is_gateway_configured($gatewayId, $instance = null)
    {
        if (get_option('paymentmethod_' . $gatewayId . '_active') != '1') {
            return false;
        }

        $caps           = $this->get_gateway_capabilities_map();
        $requiredFields = $caps[$gatewayId]['required_fields'] ?? [];
        if (empty($requiredFields)) {
            return true;
        }

        if ($instance === null) {
            $this->load->model('payment_modes_model');
            $mode     = $this->payment_modes_model->get($gatewayId, [], true, true);
            $instance = $mode->instance ?? null;
        }
        if (!$instance) {
            return false;
        }

        $settingsMeta = [];
        foreach ($instance->getSettings(false) as $s) {
            $settingsMeta[$s['name']] = $s;
        }

        foreach ($requiredFields as $field) {
            $meta = $settingsMeta[$field] ?? [];
            $val  = !empty($meta['encrypted'])
                ? (string) $instance->decryptSetting($field)
                : (string) $instance->getSetting($field);
            if (trim($val) === '') {
                return false;
            }
        }

        return true;
    }

    /**
     * Return all actually active & configured online payment gateways (never exposing secret keys).
     *
     * @param string|null $currencyName
     * @return array
     */
    public function get_configured_online_gateways($currencyName = null)
    {
        $this->load->model('payment_modes_model');
        $gateways = $this->payment_modes_model->get_payment_gateways(false);
        $caps     = $this->get_gateway_capabilities_map();
        $result   = [];

        foreach ($gateways as $gw) {
            $id = (string) ($gw['id'] ?? '');
            if ($id === '' || !$this->is_gateway_configured($id, $gw['instance'] ?? null)) {
                continue;
            }

            $currenciesRaw = (string) get_option('paymentmethod_' . $id . '_currencies');
            $currencies    = array_filter(array_map('trim', explode(',', strtoupper($currenciesRaw))));
            if ($currencyName !== null && $currencyName !== '' && !empty($currencies)) {
                if (!in_array(strtoupper(trim($currencyName)), $currencies, true)) {
                    continue;
                }
            }

            $result[] = [
                'id'              => $id,
                'name'            => (string) ($gw['name'] ?: $gw['instance']->getName()),
                'methods'         => $caps[$id]['methods'] ?? ['Online Payment'],
                'supports_refund' => !empty($caps[$id]['supports_refund']),
                'currencies'      => $currencies,
                'test_mode'       => get_option('paymentmethod_' . $id . '_test_mode_enabled') == '1',
            ];
        }

        return $result;
    }

    /**
     * Ensure a subscription invoice's allowed_payment_modes includes all active & configured online gateways
     * compatible with the invoice's currency. Never exposes unconfigured gateways.
     *
     * @param int $invoiceId
     * @return array Updated allowed_payment_modes array
     */
    public function sync_subscription_invoice_payment_modes($invoiceId)
    {
        $invoiceId = (int) $invoiceId;
        if ($invoiceId <= 0) {
            return [];
        }

        $invTable = db_prefix() . 'invoices';
        $curTable = db_prefix() . 'currencies';
        $row      = $this->db->select("{$invTable}.id, {$invTable}.allowed_payment_modes, {$curTable}.name AS currency_name")
            ->from($invTable)
            ->join($curTable, "{$curTable}.id = {$invTable}.currency", 'left')
            ->where("{$invTable}.id", $invoiceId)
            ->get()
            ->row();

        if (!$row) {
            return [];
        }

        $allowed = @unserialize((string) $row->allowed_payment_modes);
        if (!is_array($allowed)) {
            $allowed = [];
        }

        $configured = $this->get_configured_online_gateways($row->currency_name ?: 'INR');
        $changed    = false;

        foreach ($configured as $gw) {
            if (!in_array($gw['id'], $allowed, true)) {
                $allowed[] = $gw['id'];
                $changed   = true;
            }
        }

        if ($changed) {
            $this->db->where('id', $invoiceId)->update($invTable, [
                'allowed_payment_modes' => serialize(array_values(array_unique($allowed))),
            ]);
        }

        return $allowed;
    }

    /**
     * Sync active configured online payment gateways into all SaaS packages' allowed_payment_modes.
     *
     * @return void
     */
    public function sync_packages_allowed_payment_modes()
    {
        $pdo      = $this->get_master_pdo();
        $pkgTable = $this->get_master_prefix() . 'perfex_saas_packages';
        $rows     = $pdo->query("SELECT `id`, `metadata` FROM `{$pkgTable}`")->fetchAll();

        $configured   = $this->get_configured_online_gateways();
        $onlineIds    = array_map(function ($g) {
            return $g['id'];
        }, $configured);

        $upd = $pdo->prepare("UPDATE `{$pkgTable}` SET `metadata` = ? WHERE `id` = ?");
        foreach ($rows as $row) {
            $meta = json_decode((string) $row->metadata, true);
            if (!is_array($meta)) {
                $meta = [];
            }
            $invMeta = isset($meta['invoice']) && is_array($meta['invoice']) ? $meta['invoice'] : [];
            $modes   = isset($invMeta['allowed_payment_modes']) && is_array($invMeta['allowed_payment_modes'])
                ? $invMeta['allowed_payment_modes']
                : ['1'];

            foreach ($onlineIds as $gid) {
                if (!in_array($gid, $modes, true)) {
                    $modes[] = $gid;
                }
            }
            $invMeta['allowed_payment_modes'] = array_values(array_unique($modes));
            $meta['invoice']                  = $invMeta;
            $upd->execute([json_encode($meta), (int) $row->id]);
        }
    }

    /**
     * Record or update a pending subscription upgrade order (does NOT activate the upgrade until paid).
     *
     * @param array $data
     * @return int|false
     */
    public function upsert_subscription_order(array $data)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_subscription_orders';
        $now   = gmdate('Y-m-d H:i:s');

        $stmt = $pdo->prepare(
            "INSERT INTO `{$table}`
            (`invoice_id`, `client_id`, `from_package_id`, `target_package_id`, `billing_cycle`, `amount`, `currency`, `status`, `superseded_invoice_id`, `created_at`)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
             `target_package_id` = VALUES(`target_package_id`),
             `billing_cycle` = VALUES(`billing_cycle`),
             `amount` = VALUES(`amount`),
             `currency` = VALUES(`currency`),
             `status` = VALUES(`status`),
             `updated_at` = ?"
        );
        $stmt->execute([
            (int) $data['invoice_id'],
            (int) $data['client_id'],
            !empty($data['from_package_id']) ? (int) $data['from_package_id'] : null,
            (int) $data['target_package_id'],
            (string) ($data['billing_cycle'] ?? 'monthly'),
            (float) ($data['amount'] ?? 0),
            strtoupper((string) ($data['currency'] ?? 'INR')),
            (string) ($data['status'] ?? 'Unpaid'),
            !empty($data['superseded_invoice_id']) ? (int) $data['superseded_invoice_id'] : null,
            $now,
            $now,
        ]);

        return (int) $pdo->lastInsertId();
    }

    /**
     * Fetch subscription order record for an invoice ID.
     *
     * @param int $invoiceId
     * @return object|null
     */
    public function get_subscription_order_by_invoice($invoiceId)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_subscription_orders';
        $stmt  = $pdo->prepare("SELECT * FROM `{$table}` WHERE `invoice_id` = ? LIMIT 1");
        $stmt->execute([(int) $invoiceId]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Check whether an invoice is a SaaS subscription invoice (either direct or pending upgrade).
     *
     * @param object $invoice
     * @return bool
     */
    public function is_subscription_invoice($invoice)
    {
        if (!$invoice || empty($invoice->id)) {
            return false;
        }
        $saasCol = function_exists('perfex_saas_column') ? perfex_saas_column('packageid') : 'perfex_saas_packageid';
        if (!empty($invoice->{$saasCol})) {
            return true;
        }
        return $this->get_subscription_order_by_invoice((int) $invoice->id) !== null;
    }

    /**
     * Resolve package metadata for a subscription invoice.
     *
     * @param object $invoice
     * @return object|null
     */
    public function resolve_invoice_package($invoice)
    {
        if (!$invoice) {
            return null;
        }
        $this->load->model('dhanbooks_subscription_model');

        $order = $this->get_subscription_order_by_invoice((int) $invoice->id);
        if ($order && !empty($order->target_package_id)) {
            return $this->dhanbooks_subscription_model->get_package((int) $order->target_package_id);
        }

        $saasCol = function_exists('perfex_saas_column') ? perfex_saas_column('packageid') : 'perfex_saas_packageid';
        if (!empty($invoice->{$saasCol})) {
            return $this->dhanbooks_subscription_model->get_package((int) $invoice->{$saasCol});
        }

        return null;
    }

    /**
     * Record a new payment gateway checkout attempt before redirecting user.
     *
     * @param array $data
     * @return int
     */
    public function create_payment_transaction(array $data)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_payment_transactions';
        $now   = gmdate('Y-m-d H:i:s');

        $stmt = $pdo->prepare(
            "INSERT INTO `{$table}`
            (`invoice_id`, `client_id`, `package_id`, `gateway`, `order_id`, `attempt_reference`,
             `amount`, `currency`, `status`, `ip_address`, `created_at`)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?, ?)"
        );
        $stmt->execute([
            (int) $data['invoice_id'],
            (int) ($data['client_id'] ?? 0),
            !empty($data['package_id']) ? (int) $data['package_id'] : null,
            (string) $data['gateway'],
            (string) $data['order_id'],
            (string) ($data['attempt_reference'] ?? ''),
            (float) ($data['amount'] ?? 0),
            strtoupper((string) ($data['currency'] ?? 'INR')),
            (string) ($this->input->ip_address() ?: '127.0.0.1'),
            $now,
        ]);
        $txId = (int) $pdo->lastInsertId();

        // Update order status to Pending while checkout is in flight (if currently Unpaid/Failed)
        $ordersTable = $this->get_master_prefix() . 'dhanbooks_subscription_orders';
        $ordUpd      = $pdo->prepare(
            "UPDATE `{$ordersTable}` SET `status` = 'Pending', `updated_at` = ? WHERE `invoice_id` = ? AND `status` IN ('Unpaid','Failed','Cancelled')"
        );
        $ordUpd->execute([$now, (int) $data['invoice_id']]);

        return $txId;
    }

    /**
     * Fetch transaction by order_id.
     *
     * @param string $orderId
     * @return object|null
     */
    public function get_transaction_by_order_id($orderId)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_payment_transactions';
        $stmt  = $pdo->prepare("SELECT * FROM `{$table}` WHERE `order_id` = ? LIMIT 1");
        $stmt->execute([trim((string) $orderId)]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Fetch latest transaction for an invoice.
     *
     * @param int $invoiceId
     * @return object|null
     */
    public function get_latest_transaction_for_invoice($invoiceId)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_payment_transactions';
        $stmt  = $pdo->prepare("SELECT * FROM `{$table}` WHERE `invoice_id` = ? ORDER BY `id` DESC LIMIT 1");
        $stmt->execute([(int) $invoiceId]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Update transaction status (Pending / Failed / Cancelled / Paid / Refunded) and log audit event.
     *
     * @param string $orderId
     * @param array  $fields
     * @return void
     */
    public function update_transaction_by_order_id($orderId, array $fields)
    {
        $this->ensure_tables();
        $pdo     = $this->get_master_pdo();
        $txTable = $this->get_master_prefix() . 'dhanbooks_payment_transactions';
        $now     = gmdate('Y-m-d H:i:s');

        $allowedCols = [
            'gateway_transaction_id', 'payment_method_type', 'status',
            'failure_reason', 'raw_gateway_status', 'raw_response',
            'verified_at', 'refund_id', 'refund_amount', 'refunded_at',
        ];

        $sets   = ['`updated_at` = ?'];
        $params = [$now];
        foreach ($allowedCols as $col) {
            if (array_key_exists($col, $fields)) {
                $sets[]   = "`{$col}` = ?";
                $params[] = $fields[$col];
            }
        }
        $params[] = $orderId;

        $stmt = $pdo->prepare("UPDATE `{$txTable}` SET " . implode(', ', $sets) . " WHERE `order_id` = ?");
        $stmt->execute($params);

        // Sync subscription_orders status if applicable
        if (!empty($fields['status'])) {
            $tx = $this->get_transaction_by_order_id($orderId);
            if ($tx) {
                $ordersTable = $this->get_master_prefix() . 'dhanbooks_subscription_orders';
                $orderStatus = $fields['status'];
                $oUpd        = $pdo->prepare("UPDATE `{$ordersTable}` SET `status` = ?, `updated_at` = ? WHERE `invoice_id` = ?");
                $oUpd->execute([$orderStatus, $now, (int) $tx->invoice_id]);
            }
        }
    }

    /**
     * Determine display payment status across invoice + latest gateway transaction.
     * Returns one of: Unpaid, Pending, Paid, Failed, Cancelled, Refunded.
     *
     * @param object $invoice
     * @return string
     */
    public function resolve_invoice_payment_status($invoice)
    {
        if (!$invoice) {
            return 'Unpaid';
        }

        $latestTx = $this->get_latest_transaction_for_invoice((int) $invoice->id);
        if ($latestTx && $latestTx->status === 'Refunded') {
            return 'Refunded';
        }

        if ((int) $invoice->status === Invoices_model::STATUS_PAID) {
            return 'Paid';
        }
        if ((int) $invoice->status === Invoices_model::STATUS_CANCELLED) {
            return 'Cancelled';
        }

        if ($latestTx && in_array($latestTx->status, ['Pending', 'Failed', 'Cancelled'], true)) {
            return $latestTx->status;
        }

        return 'Unpaid';
    }

    /**
     * Activate the upgraded subscription ONLY after verified payment on the invoice.
     * Safe & idempotent under concurrent callback/webhook execution.
     *
     * @param int   $invoiceId
     * @param array $txInfo
     * @return bool
     */
    public function activate_subscription_for_paid_invoice($invoiceId, array $txInfo = [])
    {
        $invoiceId = (int) $invoiceId;
        if ($invoiceId <= 0) {
            return false;
        }

        $this->ensure_tables();
        $pdo      = $this->get_master_pdo();
        $lockName = 'db_sub_activate_' . $invoiceId;
        $pdo->prepare('SELECT GET_LOCK(?, 5)')->execute([$lockName]);

        try {
            $this->load->model('invoices_model');
            $this->load->model('dhanbooks_subscription_model');
            $this->load->model('dhanbooks_security_model');

            $invTable = $this->get_master_prefix() . 'invoices';
            $stmt     = $pdo->prepare("SELECT * FROM `{$invTable}` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$invoiceId]);
            $invoice = $stmt->fetch();
            if (!$invoice) {
                return false;
            }

            // Confirm invoice is actually Paid (status = 2)
            if ((int) $invoice->status !== Invoices_model::STATUS_PAID) {
                return false;
            }

            $order = $this->get_subscription_order_by_invoice($invoiceId);
            $saasCol = function_exists('perfex_saas_column') ? perfex_saas_column('packageid') : 'perfex_saas_packageid';
            $targetPkgId = $order && !empty($order->target_package_id)
                ? (int) $order->target_package_id
                : (int) ($invoice->{$saasCol} ?? 0);

            if ($targetPkgId <= 0) {
                return false;
            }

            // If already activated for this exact invoice, remain idempotent
            if ($order && !empty($order->activated_at) && $order->status === 'Paid') {
                return true;
            }

            $package = $this->dhanbooks_subscription_model->get_package($targetPkgId);
            if (!$package) {
                return false;
            }

            $clientId = (int) $invoice->clientid;
            $now      = gmdate('Y-m-d H:i:s');

            // 1. Cancel any older superseded subscription invoice for this client (except this newly paid one!)
            $oldInvStmt = $pdo->prepare(
                "SELECT `id` FROM `{$invTable}`
                 WHERE `clientid` = ? AND `id` != ? AND `{$saasCol}` IS NOT NULL AND `status` != 5"
            );
            $oldInvStmt->execute([$clientId, $invoiceId]);
            $oldInvoices = $oldInvStmt->fetchAll();
            foreach ($oldInvoices as $oldInv) {
                if (isset($this->perfex_saas_model)) {
                    $this->perfex_saas_model->cancel_company_invoice($clientId, 'immediately', (object) ['id' => (int) $oldInv->id]);
                } else {
                    $pdo->prepare("UPDATE `{$invTable}` SET `status` = 5, `recurring` = 0 WHERE `id` = ?")->execute([(int) $oldInv->id]);
                }
            }

            // 2. Attach target package ID to the newly paid invoice & mark recurring if package is recurring
            $recurring = (int) ($package->metadata->invoice->recurring ?? 1);
            $pdo->prepare("UPDATE `{$invTable}` SET `{$saasCol}` = ?, `recurring` = IF(`recurring` = 0, ?, `recurring`) WHERE `id` = ?")
                ->execute([$targetPkgId, $recurring, $invoiceId]);

            // 3. Update client metadata (mark trial ended/converted to paid plan)
            if (function_exists('perfex_saas_get_or_save_client_metadata')) {
                perfex_saas_get_or_save_client_metadata($clientId, [
                    'trial_cancelled'        => 'true',
                    'last_cancelled_invoice' => '',
                    'subscription_id'        => '',
                ]);
            }

            // 4. Determine billing cycle & validity dates from order / invoice first, then package metadata
            $invMeta      = $package->metadata->invoice ?? new stdClass();
            $repeatEvery  = (int) ($invMeta->recurring === 'custom' ? ($invMeta->repeat_every_custom ?? 1) : ($invMeta->recurring ?? 1));
            $repeatType   = (string) ($invMeta->recurring === 'custom' ? ($invMeta->repeat_type_custom ?? 'month') : 'month');
            $billingCycle = ($repeatType === 'year' || ($repeatType === 'month' && $repeatEvery >= 12)) ? 'yearly' : 'monthly';

            $invRecType = strtolower((string) ($invoice->recurring_type ?? ''));
            $invRecVal  = (int) ($invoice->recurring ?? 0);
            if (($order && strtolower((string) ($order->billing_cycle ?? '')) === 'yearly')
                || $invRecType === 'year'
                || ($invRecType === 'month' && $invRecVal >= 12)
                || ($invRecType === '' && $invRecVal >= 12)
            ) {
                $billingCycle = 'yearly';
                $repeatType   = 'year';
                $repeatEvery  = ($invRecType === 'year' && $invRecVal >= 1) ? $invRecVal : 1;
            }
            if ($repeatEvery < 1) {
                $repeatEvery = 1;
            }
            $endsAt       = gmdate('Y-m-d H:i:s', strtotime("+{$repeatEvery} {$repeatType}"));

            // 5. Update dhanbooks_user_subscriptions for client and all client's tenant companies
            $subsTable = $this->get_master_prefix() . 'dhanbooks_user_subscriptions';
            $compTable = $this->get_master_prefix() . 'perfex_saas_companies';

            $pdo->prepare("UPDATE `{$subsTable}` SET `status` = 'cancelled', `updated_at` = ? WHERE `client_id` = ? AND `status` IN ('active','trial')")
                ->execute([$now, $clientId]);

            $compStmt = $pdo->prepare("SELECT `slug` FROM `{$compTable}` WHERE `clientid` = ?");
            $compStmt->execute([$clientId]);
            $companies = $compStmt->fetchAll();

            $insSub = $pdo->prepare(
                "INSERT INTO `{$subsTable}`
                (`client_id`, `tenant_slug`, `package_id`, `billing_cycle`, `status`, `starts_at`, `ends_at`, `created_at`)
                 VALUES (?, ?, ?, ?, 'active', ?, ?, ?)"
            );
            if (!empty($companies)) {
                foreach ($companies as $comp) {
                    $insSub->execute([$clientId, (string) $comp->slug, $targetPkgId, $billingCycle, $now, $endsAt, $now]);
                }
            } else {
                $insSub->execute([$clientId, '', $targetPkgId, $billingCycle, $now, $endsAt, $now]);
            }

            // 6. Mark subscription order as Paid + activated
            $ordersTable = $this->get_master_prefix() . 'dhanbooks_subscription_orders';
            $pdo->prepare(
                "INSERT INTO `{$ordersTable}`
                (`invoice_id`, `client_id`, `target_package_id`, `billing_cycle`, `amount`, `currency`, `status`, `activated_at`, `created_at`, `updated_at`)
                 VALUES (?, ?, ?, ?, ?, ?, 'Paid', ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 `status` = 'Paid', `activated_at` = VALUES(`activated_at`), `updated_at` = VALUES(`updated_at`)"
            )->execute([
                $invoiceId,
                $clientId,
                $targetPkgId,
                $billingCycle,
                (float) $invoice->total,
                'INR',
                $now,
                $now,
                $now,
            ]);

            // 7. Audit log
            $this->dhanbooks_security_model->log_audit(
                'system',
                $clientId,
                'subscription_activated_on_payment',
                'invoice',
                (string) $invoiceId,
                [
                    'package_id'     => $targetPkgId,
                    'package_name'   => $package->name,
                    'amount'         => (float) $invoice->total,
                    'transaction_id' => $txInfo['transaction_id'] ?? null,
                    'payment_method' => $txInfo['payment_method'] ?? null,
                    'ends_at'        => $endsAt,
                ]
            );

            return true;
        } finally {
            $pdo->prepare('SELECT RELEASE_LOCK(?)')->execute([$lockName]);
        }
    }

    /**
     * Admin query: fetch all subscription invoices joined with client, package, and latest payment transaction.
     *
     * @param string $statusFilter
     * @return array
     */
    public function get_admin_subscription_payments($statusFilter = '')
    {
        $this->ensure_tables();
        $pdo         = $this->get_master_pdo();
        $prefix      = $this->get_master_prefix();
        $invTable    = $prefix . 'invoices';
        $clientsTbl  = $prefix . 'clients';
        $pkgTable    = $prefix . 'perfex_saas_packages';
        $ordersTable = $prefix . 'dhanbooks_subscription_orders';
        $txTable     = $prefix . 'dhanbooks_payment_transactions';
        $recTable    = $prefix . 'invoicepaymentrecords';
        $currTable   = $prefix . 'currencies';
        $saasCol     = function_exists('perfex_saas_column') ? perfex_saas_column('packageid') : 'perfex_saas_packageid';

        $sql = "SELECT
                    i.id AS invoice_id,
                    i.hash AS invoice_hash,
                    i.number,
                    i.prefix,
                    i.number_format,
                    i.formatted_number,
                    i.clientid,
                    c.company AS client_name,
                    i.total,
                    i.date AS invoice_date,
                    i.duedate,
                    i.status AS invoice_status,
                    cur.name AS currency_name,
                    cur.symbol AS currency_symbol,
                    COALESCE(o.target_package_id, i.`{$saasCol}`) AS package_id,
                    p.name AS package_name,
                    o.status AS order_status,
                    o.activated_at,
                    tx.id AS tx_row_id,
                    tx.gateway,
                    tx.order_id,
                    tx.gateway_transaction_id,
                    tx.payment_method_type,
                    tx.status AS tx_status,
                    tx.failure_reason,
                    tx.verified_at,
                    tx.refund_id,
                    tx.refund_amount,
                    tx.refunded_at,
                    pr.id AS record_payment_id,
                    pr.paymentmode AS record_paymentmode,
                    pr.paymentmethod AS record_paymentmethod,
                    pr.transactionid AS record_transactionid,
                    pr.daterecorded AS record_date
                FROM `{$invTable}` i
                INNER JOIN `{$clientsTbl}` c ON c.userid = i.clientid
                LEFT JOIN `{$currTable}` cur ON cur.id = i.currency
                LEFT JOIN `{$ordersTable}` o ON o.invoice_id = i.id
                LEFT JOIN `{$pkgTable}` p ON p.id = COALESCE(o.target_package_id, i.`{$saasCol}`)
                LEFT JOIN `{$txTable}` tx ON tx.id = (
                    SELECT t2.id FROM `{$txTable}` t2 WHERE t2.invoice_id = i.id ORDER BY t2.id DESC LIMIT 1
                )
                LEFT JOIN `{$recTable}` pr ON pr.id = (
                    SELECT r2.id FROM `{$recTable}` r2 WHERE r2.invoiceid = i.id ORDER BY r2.id DESC LIMIT 1
                )
                WHERE (i.`{$saasCol}` IS NOT NULL OR o.id IS NOT NULL)
                ORDER BY i.id DESC
                LIMIT 200";

        $rows = $pdo->query($sql)->fetchAll();
        $out  = [];
        foreach ($rows as $r) {
            $effStatus = 'Unpaid';
            if (!empty($r->tx_status) && $r->tx_status === 'Refunded') {
                $effStatus = 'Refunded';
            } elseif ((int) $r->invoice_status === 2) {
                $effStatus = 'Paid';
            } elseif ((int) $r->invoice_status === 5) {
                $effStatus = 'Cancelled';
            } elseif (!empty($r->tx_status)) {
                $effStatus = $r->tx_status;
            } elseif (!empty($r->order_status)) {
                $effStatus = $r->order_status;
            }

            if ($statusFilter !== '' && strcasecmp($effStatus, $statusFilter) !== 0) {
                continue;
            }

            $r->effective_status = $effStatus;
            $out[]               = $r;
        }

        return $out;
    }
}
