<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Warehouse Management Controller with package-based Single/Multiple Warehouse enforcement.
 */
class Warehouses extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouses_model');
        $this->load->model('dhanbooks_subscription_model');
    }

    /**
     * List all warehouses and current package warehouse quota.
     *
     * @return void
     */
    public function index()
    {
        if (!is_admin() && staff_cant('view', 'warehouses')) {
            access_denied('Warehouses');
        }

        $ctx        = $this->dhanbooks_subscription_model->get_active_subscription_context();
        $limitCheck = $this->dhanbooks_subscription_model->check_resource_limit('warehouses');

        $data['title']       = 'Warehouse Management';
        $data['warehouses']  = $this->warehouses_model->get();
        $data['ctx']         = $ctx;
        $data['limit_check'] = $limitCheck;

        $this->load->view('admin/warehouses/manage', $data);
    }

    /**
     * Create or update a warehouse (enforces package limits on server side).
     *
     * @return void
     */
    public function save()
    {
        if (!$this->input->post()) {
            redirect(admin_url('warehouses'));
        }

        $id   = (int) $this->input->post('id');
        $isAjax = $this->input->is_ajax_request();

        if ($id > 0) {
            if (!is_admin() && staff_cant('edit', 'warehouses')) {
                if ($isAjax) {
                    $this->json_response(403, ['success' => false, 'message' => 'Access denied.']);
                }
                access_denied('Warehouses');
            }
        } else {
            if (!is_admin() && staff_cant('create', 'warehouses')) {
                if ($isAjax) {
                    $this->json_response(403, ['success' => false, 'message' => 'Access denied.']);
                }
                access_denied('Warehouses');
            }
        }

        $payload = [
            'name'           => $this->input->post('name', true),
            'code'           => $this->input->post('code', true),
            'address'        => $this->input->post('address', true),
            'city'           => $this->input->post('city', true),
            'state'          => $this->input->post('state', true),
            'country'        => $this->input->post('country', true),
            'pincode'        => $this->input->post('pincode', true),
            'contact_person' => $this->input->post('contact_person', true),
            'phone'          => $this->input->post('phone', true),
            'email'          => $this->input->post('email', true),
            'is_default'     => $this->input->post('is_default') ? 1 : 0,
            'active'         => $this->input->post('active') !== null ? (int) (bool) $this->input->post('active') : 1,
        ];

        if (trim((string) $payload['name']) === '') {
            if ($isAjax) {
                $this->json_response(422, ['success' => false, 'message' => 'Warehouse name is required.']);
            }
            set_alert('danger', 'Warehouse name is required.');
            redirect(admin_url('warehouses'));
        }

        $res = $id > 0
            ? $this->warehouses_model->update($id, $payload)
            : $this->warehouses_model->add($payload);

        if (!$res['success'] && !empty($res['limit_check'])) {
            $lc = $res['limit_check'];
            if (function_exists('dhanbooks_trigger_limit_exceeded_response')) {
                dhanbooks_trigger_limit_exceeded_response($lc, admin_url('warehouses'));
            }
        }

        if ($isAjax) {
            $this->json_response($res['success'] ? 200 : 422, $res);
        }

        set_alert($res['success'] ? 'success' : 'danger', $res['message']);
        redirect(admin_url('warehouses'));
    }

    /**
     * Delete a warehouse.
     *
     * @param int $id
     * @return void
     */
    public function delete($id)
    {
        if (!is_admin() && staff_cant('delete', 'warehouses')) {
            access_denied('Warehouses');
        }

        if ($this->warehouses_model->delete((int) $id)) {
            set_alert('success', 'Warehouse deleted.');
        } else {
            set_alert('warning', 'Unable to delete warehouse.');
        }

        redirect(admin_url('warehouses'));
    }

    /**
     * Emit JSON HTTP response and exit.
     *
     * @param int   $status
     * @param array $data
     * @return void
     */
    private function json_response($status, array $data)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}
