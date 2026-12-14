<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Manages BillBook-compatible Party details, extended Item fields (HSN/SAC, stock, GST, discount, barcode),
 * invoice line-item HSN/discount extensions, and default GST tax seeding.
 */
class Dhanbooks_billbook_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensure_schema();
    }

    /**
     * Ensure extended BillBook columns, party table, and default GST slabs exist on active DB.
     *
     * @return void
     */
    public function ensure_schema()
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        $ensured = true;

        $prefix  = db_prefix();
        $charset = $this->db->char_set ?: 'utf8mb4';

        // 1. Extended columns on tblitems
        $itemsTable   = $prefix . 'items';
        $itemCols     = $this->db->list_fields($itemsTable);
        $missingItems = [];

        if (!in_array('hsn_sac', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `hsn_sac` VARCHAR(30) NULL DEFAULT NULL AFTER `description`';
        }
        if (!in_array('item_type', $itemCols, true)) {
            $missingItems[] = "ADD COLUMN `item_type` ENUM('product','service') NOT NULL DEFAULT 'product' AFTER `hsn_sac`";
        }
        if (!in_array('purchase_price', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `purchase_price` DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER `rate`';
        }
        if (!in_array('tax_inclusive', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `tax_inclusive` TINYINT(1) NOT NULL DEFAULT 0 AFTER `purchase_price`';
        }
        if (!in_array('discount_percent', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `discount_percent` DECIMAL(5,2) NOT NULL DEFAULT 0.00 AFTER `tax_inclusive`';
        }
        if (!in_array('discount_amount', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `discount_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER `discount_percent`';
        }
        if (!in_array('opening_stock', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `opening_stock` DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER `discount_amount`';
        }
        if (!in_array('minimum_stock', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `minimum_stock` DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER `opening_stock`';
        }
        if (!in_array('barcode', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `barcode` VARCHAR(100) NULL DEFAULT NULL AFTER `minimum_stock`';
        }
        if (!in_array('show_in_online_store', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `show_in_online_store` TINYINT(1) NOT NULL DEFAULT 0 AFTER `barcode`';
        }
        if (!in_array('party_wise_prices', $itemCols, true)) {
            $missingItems[] = 'ADD COLUMN `party_wise_prices` TEXT NULL DEFAULT NULL AFTER `show_in_online_store`';
        }

        if (!empty($missingItems)) {
            $this->db->query("ALTER TABLE `{$itemsTable}` " . implode(', ', $missingItems));
        }

        // 2. Extended columns on tblitemable (invoice/estimate line items)
        $itemableTable   = $prefix . 'itemable';
        $itemableCols    = $this->db->list_fields($itemableTable);
        $missingItemable = [];

        if (!in_array('hsn_sac', $itemableCols, true)) {
            $missingItemable[] = 'ADD COLUMN `hsn_sac` VARCHAR(30) NULL DEFAULT NULL AFTER `long_description`';
        }
        if (!in_array('discount_percent', $itemableCols, true)) {
            $missingItemable[] = 'ADD COLUMN `discount_percent` DECIMAL(5,2) NOT NULL DEFAULT 0.00 AFTER `rate`';
        }
        if (!in_array('discount_amount', $itemableCols, true)) {
            $missingItemable[] = 'ADD COLUMN `discount_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER `discount_percent`';
        }

        if (!empty($missingItemable)) {
            $this->db->query("ALTER TABLE `{$itemableTable}` " . implode(', ', $missingItemable));
        }

        // 3. Extended Party profile table linked to tblclients.userid
        $partyTable = $prefix . 'dhanbooks_party_details';
        if (!$this->db->table_exists($partyTable)) {
            $this->db->query("CREATE TABLE `{$partyTable}` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `client_id` INT NOT NULL,
                `party_type` ENUM('customer','supplier') NOT NULL DEFAULT 'customer',
                `mobile_number` VARCHAR(30) NULL DEFAULT NULL,
                `gstin` VARCHAR(30) NULL DEFAULT NULL,
                `pan_number` VARCHAR(20) NULL DEFAULT NULL,
                `email` VARCHAR(150) NULL DEFAULT NULL,
                `opening_balance` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                `balance_type` ENUM('to_collect','to_pay') NOT NULL DEFAULT 'to_collect',
                `credit_period_days` INT NOT NULL DEFAULT 0,
                `credit_limit` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                `bank_account_holder` VARCHAR(150) NULL DEFAULT NULL,
                `bank_account_number` VARCHAR(50) NULL DEFAULT NULL,
                `bank_ifsc` VARCHAR(25) NULL DEFAULT NULL,
                `bank_name` VARCHAR(120) NULL DEFAULT NULL,
                `bank_branch` VARCHAR(120) NULL DEFAULT NULL,
                `upi_id` VARCHAR(120) NULL DEFAULT NULL,
                `contact_person_name` VARCHAR(150) NULL DEFAULT NULL,
                `contact_person_phone` VARCHAR(30) NULL DEFAULT NULL,
                `contact_person_email` VARCHAR(150) NULL DEFAULT NULL,
                `created_at` DATETIME NOT NULL,
                `updated_at` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_client_id` (`client_id`),
                KEY `idx_party_type` (`party_type`),
                KEY `idx_gstin` (`gstin`)
            ) ENGINE=InnoDB DEFAULT CHARSET={$charset}");
        }

        // 4. Seed default Indian GST rates if tbltaxes has zero entries
        $taxesTable = $prefix . 'taxes';
        if ((int) $this->db->count_all($taxesTable) === 0) {
            $defaultTaxes = [
                ['name' => 'GST 0%', 'taxrate' => '0.00'],
                ['name' => 'GST 5%', 'taxrate' => '5.00'],
                ['name' => 'GST 12%', 'taxrate' => '12.00'],
                ['name' => 'GST 18%', 'taxrate' => '18.00'],
                ['name' => 'GST 28%', 'taxrate' => '28.00'],
            ];
            $this->db->insert_batch($taxesTable, $defaultTaxes);
        }
    }

    /**
     * Save or update extended BillBook Party details for a client.
     *
     * @param int   $clientId
     * @param array $data
     * @return bool
     */
    public function save_party_details($clientId, array $data)
    {
        $clientId = (int) $clientId;
        if ($clientId <= 0) {
            return false;
        }
        $this->ensure_schema();

        $table = db_prefix() . 'dhanbooks_party_details';
        $now   = date('Y-m-d H:i:s');

        $record = [
            'client_id'            => $clientId,
            'party_type'           => ($data['party_type'] ?? 'customer') === 'supplier' ? 'supplier' : 'customer',
            'mobile_number'        => trim((string) ($data['mobile_number'] ?? '')),
            'gstin'                => strtoupper(trim((string) ($data['gstin'] ?? ''))),
            'pan_number'           => strtoupper(trim((string) ($data['pan_number'] ?? ''))),
            'email'                => trim((string) ($data['email'] ?? '')),
            'opening_balance'      => round((float) ($data['opening_balance'] ?? 0), 2),
            'balance_type'         => ($data['balance_type'] ?? 'to_collect') === 'to_pay' ? 'to_pay' : 'to_collect',
            'credit_period_days'   => max(0, (int) ($data['credit_period_days'] ?? 0)),
            'credit_limit'         => round((float) ($data['credit_limit'] ?? 0), 2),
            'bank_account_holder'  => trim((string) ($data['bank_account_holder'] ?? '')),
            'bank_account_number'  => trim((string) ($data['bank_account_number'] ?? '')),
            'bank_ifsc'            => strtoupper(trim((string) ($data['bank_ifsc'] ?? ''))),
            'bank_name'            => trim((string) ($data['bank_name'] ?? '')),
            'bank_branch'          => trim((string) ($data['bank_branch'] ?? '')),
            'upi_id'               => trim((string) ($data['upi_id'] ?? '')),
            'contact_person_name'  => trim((string) ($data['contact_person_name'] ?? '')),
            'contact_person_phone' => trim((string) ($data['contact_person_phone'] ?? '')),
            'contact_person_email' => trim((string) ($data['contact_person_email'] ?? '')),
            'updated_at'           => $now,
        ];

        $existing = $this->db->where('client_id', $clientId)->get($table)->row();
        if ($existing) {
            $this->db->where('client_id', $clientId)->update($table, $record);
        } else {
            $record['created_at'] = $now;
            $this->db->insert($table, $record);
        }

        return true;
    }

    /**
     * Fetch BillBook party details for a client.
     *
     * @param int $clientId
     * @return object|null
     */
    public function get_party_details($clientId)
    {
        $this->ensure_schema();
        return $this->db->where('client_id', (int) $clientId)
            ->get(db_prefix() . 'dhanbooks_party_details')
            ->row();
    }

    /**
     * Look up an item by barcode, HSN/SAC, exact ID, or item name for Scan Barcode on invoices.
     *
     * @param string $code
     * @return object|null
     */
    public function find_item_by_barcode($code)
    {
        $this->ensure_schema();
        $code = trim((string) $code);
        if ($code === '') {
            return null;
        }

        $itemsTable = db_prefix() . 'items';
        $this->db->select('id')
            ->from($itemsTable)
            ->group_start()
                ->where('barcode', $code)
                ->or_where('hsn_sac', $code)
                ->or_where('description', $code);
        if (ctype_digit($code)) {
            $this->db->or_where('id', (int) $code);
        }
        $this->db->group_end()->limit(1);

        $row = $this->db->get()->row();
        if (!$row) {
            return null;
        }

        $this->load->model('invoice_items_model');
        return $this->invoice_items_model->get($row->id);
    }
}
