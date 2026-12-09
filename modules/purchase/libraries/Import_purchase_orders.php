<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'libraries/import/App_import.php');

class Import_purchase_orders extends App_import
{
    protected $notImportableFields = [];

    protected $requiredFields = ['pur_order_name', 'vendor', 'order_date'];

    protected $vendors = [];

    /** Rows that were skipped and why — shown after import */
    protected $skippedRows = [];

    public function __construct()
    {
        $this->notImportableFields = [
            'id',
            'estimate',
            'pur_order_number',
            'number',
            'status',
            'approve_status',
            'datecreated',
            'addedfrom',
            'status_goods',
            'hash',
            'expense_convert',
            'sale_invoice',
            'order_status',
        ];

        parent::__construct();

        // Pre-load vendors for lookup
        $this->vendors = $this->ci->db->get(db_prefix() . 'pur_vendor')->result_array();
    }

    public function perform()
    {
        $this->initialize();

        $databaseFields      = $this->getImportableDatabaseFields();
        $totalDatabaseFields = count($databaseFields);

        foreach ($this->getRows() as $rowNumber => $row) {
            $insert = [];
            for ($i = 0; $i < $totalDatabaseFields; $i++) {
                $raw = $this->checkNullValueAddedByUser(isset($row[$i]) ? $row[$i] : '');

                if ($databaseFields[$i] === 'vendor') {
                    $raw = $this->resolveVendor($raw);

                } elseif (in_array($databaseFields[$i], ['order_date', 'delivery_date', 'dated'])) {
                    // Accept both Y-m-d and d/m/Y formats
                    $raw = $this->normaliseDate($raw);

                } elseif ($databaseFields[$i] === 'type') {
                    $raw = strtolower($raw);

                } elseif ($databaseFields[$i] === 'delivery_status') {
                    $raw = $this->resolveDeliveryStatus($raw);

                } elseif (in_array($databaseFields[$i], ['subtotal', 'total_tax', 'total',
                                                          'discount_percent', 'discount_total',
                                                          'tax_order_rate', 'tax_order_amount',
                                                          'shipping_fee'])) {
                    // Numeric — default to 0 if empty
                    $raw = ($raw !== '' && $raw !== null) ? (float) $raw : 0;

                } elseif ($databaseFields[$i] === 'days_owed') {
                    $raw = ($raw !== '' && $raw !== null) ? (int) $raw : 0;

                } elseif ($databaseFields[$i] === 'in_stock') {
                    $raw = ($raw !== '' && $raw !== null) ? (int) $raw : 0;
                }

                $row[$i]                     = $raw;
                $insert[$databaseFields[$i]] = $raw;
            }

            $insert = $this->trimInsertValues($insert);

            // --- Validate required fields and collect skip reasons ---
            $skipReasons = [];

            if (empty($insert['pur_order_name'])) {
                $skipReasons[] = 'Purchase Order Name is empty';
            }

            if (empty($insert['vendor'])) {
                // Try to show what value was in the CSV for a helpful message
                $rawVendorIdx = array_search('vendor', $databaseFields);
                $rawVendor    = isset($row[$rawVendorIdx]) ? $row[$rawVendorIdx] : '?';
                $skipReasons[] = 'Vendor "' . $rawVendor . '" not found in system';
            }

            if (empty($insert['order_date'])) {
                $skipReasons[] = 'Order Date is empty or invalid format (use Y-m-d or d/m/Y)';
            }

            if (!empty($skipReasons)) {
                $this->skippedRows[$rowNumber] = [
                    'row'     => $rowNumber,
                    'name'    => $insert['pur_order_name'] ?? '(empty)',
                    'reasons' => $skipReasons,
                ];
                continue;
            }

            $this->incrementImported();

            $id = null;

            if (!$this->isSimulation()) {
                $insert['datecreated']    = date('Y-m-d H:i:s');
                $insert['addedfrom']      = get_staff_user_id();
                $insert['approve_status'] = 1;
                $insert['status']         = 1;
                // estimate is NOT NULL — set to 0 as default (no linked estimate)
                if (!isset($insert['estimate']) || $insert['estimate'] === '') {
                    $insert['estimate'] = 0;
                }
                // days_owed is NOT NULL
                if (!isset($insert['days_owed']) || $insert['days_owed'] === '') {
                    $insert['days_owed'] = 0;
                }

                // Generate PO number
                $prefix = get_purchase_option('pur_order_prefix');
                if (empty($prefix)) {
                    $prefix = '#PO';
                }

                $next_number = (int) get_purchase_option('next_po_number');
                if ($next_number < 1) {
                    $next_number = 1;
                }

                $vendor_name = '';
                foreach ($this->vendors as $v) {
                    if ($v['userid'] == $insert['vendor']) {
                        $vendor_name = $v['company'];
                        break;
                    }
                }

                $pur_order_number = $prefix . '-' . str_pad($next_number, 5, '0', STR_PAD_LEFT)
                    . '-' . date('M-Y') . '-' . $vendor_name;
                if (get_option('po_only_prefix_and_number') == 1) {
                    $pur_order_number = $prefix . '-' . str_pad($next_number, 5, '0', STR_PAD_LEFT);
                }

                // Ensure unique PO number
                $this->ci->db->where('pur_order_number', $pur_order_number);
                while ($this->ci->db->get(db_prefix() . 'pur_orders')->row()) {
                    $next_number++;
                    $pur_order_number = $prefix . '-' . str_pad($next_number, 5, '0', STR_PAD_LEFT)
                        . '-' . date('M-Y') . '-' . $vendor_name;
                    if (get_option('po_only_prefix_and_number') == 1) {
                        $pur_order_number = $prefix . '-' . str_pad($next_number, 5, '0', STR_PAD_LEFT);
                    }
                    $this->ci->db->where('pur_order_number', $pur_order_number);
                }

                $insert['pur_order_number'] = $pur_order_number;
                $insert['number']           = $next_number;

                // Update next PO number option
                $this->ci->db->where('option_name', 'next_po_number');
                $this->ci->db->update(db_prefix() . 'purchase_option', ['option_val' => $next_number + 1]);

                $this->ci->db->insert(db_prefix() . 'pur_orders', $insert);
                $id = $this->ci->db->insert_id();

            } else {
                // Simulation — show vendor name instead of ID
                $vendorName = $insert['vendor'];
                foreach ($this->vendors as $v) {
                    if ($v['userid'] == $insert['vendor']) {
                        $vendorName = $v['company'];
                        break;
                    }
                }
                $insert['vendor']                 = $vendorName;
                $this->simulationData[$rowNumber] = $insert;
            }

            $this->handleCustomFieldsInsert($id, $row, $i, $rowNumber, 'pur_order');

            if ($this->isSimulation() && $rowNumber >= $this->maxSimulationRows) {
                break;
            }
        }

        // Surface skipped-row warnings as a session alert
        if (!empty($this->skippedRows) && !$this->isSimulation()) {
            $msg = count($this->skippedRows) . ' row(s) were skipped:<br>';
            foreach ($this->skippedRows as $sr) {
                $msg .= '&nbsp;&nbsp;• Row ' . $sr['row'] . ' ("' . $sr['name'] . '"): '
                    . implode('; ', $sr['reasons']) . '<br>';
            }
            set_alert('warning', $msg);
        }
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    /**
     * Accept Y-m-d  OR  d/m/Y  OR  m/d/Y  and always return Y-m-d (or null).
     */
    protected function normaliseDate($value)
    {
        if (empty($value)) {
            return null;
        }

        $value = trim($value);

        // Already Y-m-d
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        // d/m/Y  (e.g. 26/12/2022)
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $value, $m)) {
            $ts = mktime(0, 0, 0, (int)$m[2], (int)$m[1], (int)$m[3]);
            return $ts ? date('Y-m-d', $ts) : null;
        }

        // d-m-Y  (e.g. 26-12-2022)
        if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $value, $m)) {
            $ts = mktime(0, 0, 0, (int)$m[2], (int)$m[1], (int)$m[3]);
            return $ts ? date('Y-m-d', $ts) : null;
        }

        // Fallback — let PHP try
        $ts = strtotime($value);
        return $ts ? date('Y-m-d', $ts) : null;
    }

    /**
     * Resolve vendor: accepts vendor ID or company name (case-insensitive).
     * Returns vendor ID (int) or '' if not found.
     */
    protected function resolveVendor($value)
    {
        if (empty($value)) {
            return '';
        }

        // Numeric — match by ID
        if (is_numeric($value)) {
            foreach ($this->vendors as $v) {
                if ($v['userid'] == $value) {
                    return (int) $v['userid'];
                }
            }
        }

        // Match by company name (case-insensitive, trimmed)
        $needle = strtolower(trim($value));
        foreach ($this->vendors as $v) {
            if (strtolower(trim($v['company'])) === $needle) {
                return (int) $v['userid'];
            }
        }

        return '';
    }

    /**
     * Resolve delivery status from text or numeric value.
     */
    protected function resolveDeliveryStatus($value)
    {
        $map = [
            'undelivered'          => 0,
            'completely delivered' => 1,
            'pending delivered'    => 2,
            'partially delivered'  => 3,
        ];

        if (is_numeric($value)) {
            return (int) $value;
        }

        $lower = strtolower(trim($value));
        return isset($map[$lower]) ? $map[$lower] : 0;
    }

    protected function failureRedirectURL()
    {
        return admin_url('purchase/import_purchase_order');
    }

    // -----------------------------------------------------------------------
    // Column heading labels
    // -----------------------------------------------------------------------

    public function formatFieldNameForHeading($field)
    {
        $labels = [
            'pur_order_name'   => 'Purchase Order Name',
            'vendor'           => 'Vendor (ID or Company Name)',
            'order_date'       => 'Order Date (Y-m-d or d/m/Y)',
            'delivery_date'    => 'Delivery Date (Y-m-d or d/m/Y)',
            'type'             => 'Type (capex/opex)',
            'delivery_status'  => 'Delivery Status (0=Undelivered,1=Completely,2=Pending,3=Partially)',
            'subtotal'         => 'Subtotal',
            'total_tax'        => 'Total Tax',
            'total'            => 'Total',
            'vendornote'       => 'Vendor Note',
            'terms'            => 'Terms',
            'discount_percent' => 'Discount %',
            'discount_total'   => 'Discount Total',
            'discount_type'    => 'Discount Type',
            'days_owed'        => 'Days Owed',
            'department'       => 'Department ID',
            'project'          => 'Project ID',
            'pur_request'      => 'Purchase Request ID',
            'clients'          => 'Clients',
            'currency'         => 'Currency ID',
            'shipping_fee'     => 'Shipping Fee',
            'shipping_address' => 'Shipping Address',
            'shipping_city'    => 'Shipping City',
            'shipping_state'   => 'Shipping State',
            'shipping_zip'     => 'Shipping Zip',
            'shipping_country' => 'Shipping Country',
            'shipping_note'    => 'Shipping Note',
            'buyer'            => 'Buyer (Staff ID)',
            'tax_order_rate'   => 'Tax Order Rate',
            'tax_order_amount' => 'Tax Order Amount',
            // Custom NIND / Incise fields
            'dated'            => 'Dated (Y-m-d or d/m/Y)',
            'nind_invoice_no'  => 'NIND Invoice No',
            'incise_po_to_nind'=> 'Incise PO to NIND',
            'part_no'          => 'Part No',
            'part_name'        => 'Part Name',
            'in_stock'         => 'In Stock',
        ];

        return isset($labels[$field]) ? $labels[$field] : parent::formatFieldNameForHeading($field);
    }

    // -----------------------------------------------------------------------
    // Sample data formatters
    // -----------------------------------------------------------------------

    protected function vendor_formatSampleData()          { return 'Vendor Company Name'; }
    protected function pur_order_name_formatSampleData()  { return 'PO#125'; }
    protected function order_date_formatSampleData()      { return date('d/m/Y'); }
    protected function delivery_date_formatSampleData()   { return date('d/m/Y', strtotime('+30 days')); }
    protected function type_formatSampleData()            { return 'opex'; }
    protected function subtotal_formatSampleData()        { return '1000.00'; }
    protected function total_formatSampleData()           { return '1100.00'; }
    protected function total_tax_formatSampleData()       { return '100.00'; }
    protected function days_owed_formatSampleData()       { return '0'; }
    protected function dated_formatSampleData()           { return date('d/m/Y'); }
    protected function nind_invoice_no_formatSampleData() { return '3050000134'; }
    protected function incise_po_to_nind_formatSampleData(){ return 'PO#214'; }
    protected function part_no_formatSampleData()         { return 'MXA23045'; }
    protected function part_name_formatSampleData()       { return 'LV-HL50W Halogen Lamp'; }
    protected function in_stock_formatSampleData()        { return '1'; }
}
