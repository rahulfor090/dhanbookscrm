<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Subscription Usage, Dynamic Plan Comparison, Upgrade/Downgrade & Package Configuration Bridge.
 */
class Subscription extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('dhanbooks_subscription_model');
        $this->load->model('dhanbooks_payment_model');
        $this->load->helper('dhanbooks_pricing');
    }

    /**
     * Subscription overview: current package, usage bars, dynamic Silver/Gold/Platinum cards, and upgrade/downgrade.
     *
     * @return void
     */
    public function index()
    {
        if (!is_admin() && staff_cant('view', 'subscription_management')) {
            access_denied('Subscription');
        }

        $ctx   = $this->dhanbooks_subscription_model->get_active_subscription_context();
        $usage = $this->dhanbooks_subscription_model->get_live_usage($ctx);

        $allPackages = $this->dhanbooks_subscription_model->get_all_packages(false);
        foreach ($allPackages as $pkg) {
            $pkg->limits = $this->dhanbooks_subscription_model->get_package_limits($pkg);
            $pkg->ui     = dhanbooks_extract_package_ui_meta($pkg);
        }

        // Filter to primary website-visible packages (Silver, Gold, Platinum, etc.)
        $visiblePackages = array_values(array_filter($allPackages, function ($p) {
            return !empty($p->ui['show_on_website']);
        }));
        if (empty($visiblePackages)) {
            $visiblePackages = $allPackages;
        }
        usort($visiblePackages, function ($a, $b) {
            return ((int) ($a->ui['sort_order'] ?? 10)) <=> ((int) ($b->ui['sort_order'] ?? 10));
        });

        $activeTab    = trim((string) ($this->input->get('tab') ?: 'overview'));
        $statusFilter = trim((string) ($this->input->get('status') ?: ''));
        $isMasterAdmin = !$ctx['is_tenant'] && (is_admin() || staff_can('edit', 'perfex_saas_packages'));

        $data['title']            = 'Subscription & Package Usage';
        $data['ctx']              = $ctx;
        $data['usage']            = $usage;
        $data['packages']         = $visiblePackages;
        $data['all_packages']     = $allPackages;
        $data['can_manage_plans'] = $isMasterAdmin;
        $data['active_tab']       = in_array($activeTab, ['overview', 'payments', 'gateways'], true) && ($activeTab === 'overview' || $isMasterAdmin) ? $activeTab : 'overview';
        $data['status_filter']    = $statusFilter;
        $data['subscription_payments'] = [];
        $data['payment_gateways']      = [];

        if ($isMasterAdmin) {
            if ($data['active_tab'] === 'payments') {
                $data['subscription_payments'] = $this->dhanbooks_payment_model->get_admin_subscription_payments($statusFilter);
            } elseif ($data['active_tab'] === 'gateways') {
                $this->load->model('payment_modes_model');
                $rawGateways = $this->payment_modes_model->get_payment_gateways(true);
                $capsMap     = $this->dhanbooks_payment_model->get_gateway_capabilities_map();
                $prepared    = [];
                foreach ($rawGateways as $gw) {
                    $gwObj      = $gw['instance'];
                    $gwId       = $gw['id'];
                    $settings   = $gwObj->getSettings(false);
                    $safeFields = [];
                    foreach ($settings as $field) {
                        if (($field['name'] ?? '') === 'active') {
                            continue;
                        }
                        $optName     = 'paymentmethod_' . $gwId . '_' . $field['name'];
                        $rawVal      = get_option($optName);
                        $isEncrypted = !empty($field['encrypted']);
                        $safeFields[] = [
                            'name'          => $field['name'],
                            'label'         => strpos($field['label'], 'settings_') === 0 ? _l($field['label']) : $field['label'],
                            'type'          => $field['type'] ?? 'input',
                            'encrypted'     => $isEncrypted,
                            'is_configured' => trim((string) $rawVal) !== '',
                            'value'         => $isEncrypted ? '' : $rawVal,
                            'default_value' => $field['default_value'] ?? '',
                        ];
                    }
                    $prepared[] = [
                        'id'            => $gwId,
                        'name'          => $gw['name'],
                        'active'        => get_option('paymentmethod_' . $gwId . '_active') == '1',
                        'is_configured' => $this->dhanbooks_payment_model->is_gateway_configured($gwId, $gwObj),
                        'methods'       => $capsMap[$gwId]['methods'] ?? ['Online Payment'],
                        'fields'        => $safeFields,
                    ];
                }
                $data['payment_gateways'] = $prepared;
            }
        }

        $this->load->view('admin/subscription/manage', $data);
    }

    /**
     * Upgrade or downgrade subscription package.
     *
     * @return void
     */
    public function change_plan()
    {
        if (!is_admin() && staff_cant('edit', 'subscription_management')) {
            access_denied('Subscription');
        }

        if (!$this->input->post()) {
            redirect(admin_url('subscription'));
        }

        $packageId    = (int) $this->input->post('package_id');
        $billingCycle = trim((string) ($this->input->post('billing_cycle') ?: 'yearly'));
        $ctx          = $this->dhanbooks_subscription_model->get_active_subscription_context();

        $res = $this->dhanbooks_subscription_model->change_subscription_package(
            $packageId,
            (int) ($ctx['client_id'] ?? 0),
            (string) ($ctx['tenant_slug'] ?? ''),
            $billingCycle,
            (int) get_staff_user_id()
        );

        set_alert($res['success'] ? 'success' : 'danger', $res['message']);
        redirect(admin_url('subscription'));
    }

    /**
     * JSON endpoint returning live limits & usage for a resource (for proactive UI checks).
     *
     * @param string $resource
     * @return void
     */
    public function check_limit($resource = 'business_users')
    {
        header('Content-Type: application/json; charset=utf-8');
        $lc = $this->dhanbooks_subscription_model->check_resource_limit($resource);
        echo json_encode(dhanbooks_format_limit_popup_payload($lc));
    }

    /**
     * Admin: Save online payment gateway credentials & activation state (secrets encrypted at rest).
     *
     * @return void
     */
    public function save_gateway()
    {
        $ctx = $this->dhanbooks_subscription_model->get_active_subscription_context();
        if ($ctx['is_tenant'] || !is_admin()) {
            access_denied('Subscription Gateways');
        }
        if (!$this->input->post()) {
            redirect(admin_url('subscription?tab=gateways'));
        }

        $gatewayId = trim((string) $this->input->post('gateway_id'));
        $this->load->model('payment_modes_model');
        $this->load->library('encryption');

        $targetGw = null;
        foreach ($this->payment_modes_model->get_payment_gateways(true) as $gw) {
            if ($gw['id'] === $gatewayId) {
                $targetGw = $gw;
                break;
            }
        }
        if (!$targetGw) {
            set_alert('danger', 'Unknown payment gateway.');
            redirect(admin_url('subscription?tab=gateways'));
        }

        $settings = $targetGw['instance']->getSettings(false);
        $activeVal = $this->input->post('active') ? '1' : '0';
        update_option('paymentmethod_' . $gatewayId . '_active', $activeVal);

        $postedSettings = $this->input->post('settings', false);
        if (!is_array($postedSettings)) {
            $postedSettings = [];
        }

        foreach ($settings as $field) {
            $fname = $field['name'];
            if ($fname === 'active') {
                continue;
            }
            $optName = 'paymentmethod_' . $gatewayId . '_' . $fname;
            $type    = $field['type'] ?? 'input';
            $isEnc   = !empty($field['encrypted']);

            if ($type === 'yes_no') {
                $val = isset($postedSettings[$fname]) && (string) $postedSettings[$fname] === '1' ? '1' : '0';
                update_option($optName, $val);
                continue;
            }

            if (!array_key_exists($fname, $postedSettings)) {
                continue;
            }

            $val = trim((string) $postedSettings[$fname]);
            if ($isEnc) {
                if ($val !== '') {
                    update_option($optName, $this->encryption->encrypt($val));
                }
            } else {
                update_option($optName, $val);
            }
        }

        $this->dhanbooks_payment_model->sync_packages_allowed_payment_modes();
        set_alert('success', $targetGw['name'] . ' settings saved successfully.');
        redirect(admin_url('subscription?tab=gateways'));
    }

    /**
     * Admin: Re-verify a pending subscription invoice against Cashfree gateway API.
     *
     * @return void
     */
    public function verify_payment()
    {
        $ctx = $this->dhanbooks_subscription_model->get_active_subscription_context();
        if ($ctx['is_tenant'] || (!is_admin() && staff_cant('edit', 'perfex_saas_packages'))) {
            access_denied('Subscription Payments');
        }
        if (!$this->input->post()) {
            redirect(admin_url('subscription?tab=payments'));
        }

        $invoiceId = (int) $this->input->post('invoice_id');
        $orderId   = trim((string) $this->input->post('gateway_order_id'));
        $gateway   = trim((string) ($this->input->post('gateway') ?: 'cashfree'));

        if ($gateway === 'cashfree' && $orderId !== '') {
            $this->load->library('gateways/cashfree_gateway');
            $res = $this->cashfree_gateway->verifyAndRecordOrderPayment($orderId, $invoiceId, 'admin_verify');
            set_alert(!empty($res['ok']) ? 'success' : 'info', $res['message'] ?? 'Verification checked.');
        } else {
            set_alert('warning', 'Live status verification is not available for this transaction.');
        }

        redirect(admin_url('subscription?tab=payments'));
    }

    /**
     * Admin: Process refund for a verified subscription payment where supported.
     *
     * @return void
     */
    public function refund_payment()
    {
        $ctx = $this->dhanbooks_subscription_model->get_active_subscription_context();
        if ($ctx['is_tenant'] || !is_admin()) {
            access_denied('Subscription Refunds');
        }
        if (!$this->input->post()) {
            redirect(admin_url('subscription?tab=payments'));
        }

        $invoiceId = (int) $this->input->post('invoice_id');
        $orderId   = trim((string) $this->input->post('gateway_order_id'));
        $amount    = (float) $this->input->post('amount');
        $note      = trim((string) ($this->input->post('refund_note') ?: 'Admin refund'));
        $gateway   = trim((string) ($this->input->post('gateway') ?: 'cashfree'));

        if ($gateway === 'cashfree' && $orderId !== '' && $amount > 0) {
            $this->load->library('gateways/cashfree_gateway');
            $res = $this->cashfree_gateway->refundOrder($orderId, $amount, $note);
            set_alert(!empty($res['ok']) ? 'success' : 'danger', $res['message'] ?? 'Refund failed.');
        } else {
            set_alert('danger', 'Invalid refund request or unsupported gateway.');
        }

        redirect(admin_url('subscription?tab=payments'));
    }
}
