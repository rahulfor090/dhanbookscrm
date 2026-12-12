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

        $data['title']            = 'Subscription & Package Usage';
        $data['ctx']              = $ctx;
        $data['usage']            = $usage;
        $data['packages']         = $visiblePackages;
        $data['all_packages']     = $allPackages;
        $data['can_manage_plans'] = !$ctx['is_tenant'] && (is_admin() || staff_can('edit', 'perfex_saas_packages'));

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
}
