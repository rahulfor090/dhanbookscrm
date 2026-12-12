<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Warehouse Management model with transactional subscription-limit enforcement.
 */
class Warehouses_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('dhanbooks_subscription_model');
        $this->dhanbooks_subscription_model->ensure_tables();
    }

    /**
     * Get all warehouses or a single warehouse by ID.
     *
     * @param int|string $id
     * @return array|object|null
     */
    public function get($id = '')
    {
        $table = db_prefix() . 'dhanbooks_warehouses';
        if (is_numeric($id)) {
            return $this->db->where('id', (int) $id)->get($table)->row();
        }
        return $this->db->order_by('is_default', 'DESC')->order_by('id', 'ASC')->get($table)->result_array();
    }

    /**
     * Add a warehouse atomically with subscription package limit check.
     *
     * @param array $data
     * @return array{success:bool,id?:int,limit_check?:array,message:string}
     */
    public function add(array $data)
    {
        $table = db_prefix() . 'dhanbooks_warehouses';

        $ctx      = $this->dhanbooks_subscription_model->get_active_subscription_context();
        $lockName = 'db_limit_' . md5(($ctx['tenant_slug'] ?: 'master') . '_' . ($ctx['client_id'] ?? 0) . '_warehouses');
        $this->db->query('SELECT GET_LOCK(?, 5) AS lck', [$lockName]);

        try {
            $limitCheck = $this->dhanbooks_subscription_model->check_resource_limit('warehouses', null, false);
            if (!$limitCheck['allowed']) {
                return [
                    'success'     => false,
                    'limit_check' => $limitCheck,
                    'message'     => $limitCheck['message'],
                ];
            }

            $code = trim((string) ($data['code'] ?? ''));
            if ($code === '') {
                $code = 'WH-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
            }
            if ($this->db->where('code', $code)->count_all_results($table) > 0) {
                return [
                    'success' => false,
                    'message' => 'Warehouse code already exists. Please choose a unique code.',
                ];
            }

            $this->db->trans_begin();

            $isDefault = !empty($data['is_default']) ? 1 : 0;
            if ($this->db->where('active', 1)->count_all_results($table) === 0) {
                $isDefault = 1;
            }
            if ($isDefault === 1) {
                $this->db->update($table, ['is_default' => 0]);
            }

            $insert = [
                'name'           => trim((string) ($data['name'] ?? '')),
                'code'           => $code,
                'address'        => trim((string) ($data['address'] ?? '')),
                'city'           => trim((string) ($data['city'] ?? '')),
                'state'          => trim((string) ($data['state'] ?? '')),
                'country'        => trim((string) ($data['country'] ?? 'India')),
                'pincode'        => trim((string) ($data['pincode'] ?? '')),
                'contact_person' => trim((string) ($data['contact_person'] ?? '')),
                'phone'          => trim((string) ($data['phone'] ?? '')),
                'email'          => trim((string) ($data['email'] ?? '')),
                'is_default'     => $isDefault,
                'active'         => isset($data['active']) ? (int) (bool) $data['active'] : 1,
                'created_by'     => function_exists('get_staff_user_id') ? (int) get_staff_user_id() : null,
                'created_at'     => date('Y-m-d H:i:s'),
            ];

            $this->db->insert($table, $insert);
            $id = (int) $this->db->insert_id();

            if ($this->db->trans_status() === false || $id <= 0) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Unable to create warehouse.'];
            }

            $this->db->trans_commit();

            $this->load->model('dhanbooks_security_model');
            $this->dhanbooks_security_model->log_audit(
                'staff',
                function_exists('get_staff_user_id') ? (int) get_staff_user_id() : null,
                'warehouse_created',
                'warehouse',
                (string) $id,
                ['name' => $insert['name'], 'code' => $code]
            );

            return [
                'success' => true,
                'id'      => $id,
                'message' => 'Warehouse created successfully.',
            ];
        } finally {
            $this->db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
        }
    }

    /**
     * Update an existing warehouse.
     *
     * @param int   $id
     * @param array $data
     * @return array{success:bool,limit_check?:array,message:string}
     */
    public function update($id, array $data)
    {
        $table    = db_prefix() . 'dhanbooks_warehouses';
        $existing = $this->get((int) $id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Warehouse not found.'];
        }

        $newActive = isset($data['active']) ? (int) (bool) $data['active'] : (int) $existing->active;
        // If re-activating an inactive warehouse, enforce subscription limit
        if ((int) $existing->active === 0 && $newActive === 1) {
            $limitCheck = $this->dhanbooks_subscription_model->check_resource_limit('warehouses', null, true);
            if (!$limitCheck['allowed']) {
                return [
                    'success'     => false,
                    'limit_check' => $limitCheck,
                    'message'     => $limitCheck['message'],
                ];
            }
        }

        $code = trim((string) ($data['code'] ?? $existing->code));
        if ($this->db->where('code', $code)->where('id !=', (int) $id)->count_all_results($table) > 0) {
            return ['success' => false, 'message' => 'Warehouse code already exists.'];
        }

        $isDefault = isset($data['is_default']) ? (int) (bool) $data['is_default'] : (int) $existing->is_default;
        if ($isDefault === 1) {
            $this->db->update($table, ['is_default' => 0]);
        }

        $update = [
            'name'           => trim((string) ($data['name'] ?? $existing->name)),
            'code'           => $code,
            'address'        => trim((string) ($data['address'] ?? $existing->address)),
            'city'           => trim((string) ($data['city'] ?? $existing->city)),
            'state'          => trim((string) ($data['state'] ?? $existing->state)),
            'country'        => trim((string) ($data['country'] ?? $existing->country)),
            'pincode'        => trim((string) ($data['pincode'] ?? $existing->pincode)),
            'contact_person' => trim((string) ($data['contact_person'] ?? $existing->contact_person)),
            'phone'          => trim((string) ($data['phone'] ?? $existing->phone)),
            'email'          => trim((string) ($data['email'] ?? $existing->email)),
            'is_default'     => $isDefault,
            'active'         => $newActive,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        $this->db->where('id', (int) $id)->update($table, $update);
        return ['success' => true, 'message' => 'Warehouse updated successfully.'];
    }

    /**
     * Delete a warehouse by ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $table = db_prefix() . 'dhanbooks_warehouses';
        $this->db->where('id', (int) $id)->delete($table);
        return $this->db->affected_rows() > 0;
    }
}
