<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Admin Security & Single-Session Monitoring Controller.
 */
class Session_security extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        if (!is_admin() && staff_cant('view', 'session_security') && staff_cant('manage', 'session_security')) {
            access_denied('Session Security');
        }
        $this->load->model('dhanbooks_security_model');
        $this->load->model('dhanbooks_subscription_model');
    }

    /**
     * Render Active Sessions, Login History, Suspicious IP Alerts & Audit Logs.
     *
     * @return void
     */
    public function index()
    {
        $isTenant   = function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant();
        $tenantSlug = $isTenant ? $this->dhanbooks_security_model->current_tenant_slug() : null;
        $roleSlug   = $this->dhanbooks_subscription_model->get_staff_role_slug();

        // Master Super Admin sees platform-wide sessions; tenant/business owners see their tenant only
        $scopeSlug = ($isTenant || $roleSlug !== 'super_admin') ? ($tenantSlug ?: '') : null;

        $filterStatus     = trim((string) $this->input->get('status', true));
        $onlySuspicious   = $this->input->get('suspicious') === '1';

        $data['title']            = 'Login Sessions & IP Security';
        $data['active_sessions']  = $this->dhanbooks_security_model->get_active_sessions($scopeSlug);
        $data['login_history']    = $this->dhanbooks_security_model->get_login_history([
            'tenant_slug'     => $scopeSlug,
            'status'          => $filterStatus,
            'only_suspicious' => $onlySuspicious,
            'limit'           => 200,
        ]);
        $data['suspicious_count'] = count($this->dhanbooks_security_model->get_login_history([
            'tenant_slug'     => $scopeSlug,
            'only_suspicious' => true,
            'limit'           => 200,
        ]));
        $data['audit_logs']       = $this->dhanbooks_security_model->get_audit_logs($scopeSlug, 100);
        $data['filter_status']    = $filterStatus;
        $data['only_suspicious']  = $onlySuspicious;
        $data['current_hash']     = (string) $this->session->userdata('db_session_token_hash');

        $this->load->view('admin/session_security/manage', $data);
    }

    /**
     * Terminate an active session immediately.
     *
     * @param int $sessionId
     * @return void
     */
    public function revoke($sessionId)
    {
        if (!is_admin() && staff_cant('manage', 'session_security')) {
            access_denied('Session Security');
        }

        $isTenant   = function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant();
        $tenantSlug = $isTenant ? $this->dhanbooks_security_model->current_tenant_slug() : null;
        $roleSlug   = $this->dhanbooks_subscription_model->get_staff_role_slug();
        $scopeSlug  = ($isTenant || $roleSlug !== 'super_admin') ? ($tenantSlug ?: '') : null;

        if ($this->dhanbooks_security_model->revoke_session_by_id((int) $sessionId, get_staff_user_id(), $scopeSlug)) {
            set_alert('success', 'Active session has been terminated. That device will be logged out immediately.');
        } else {
            set_alert('warning', 'Session could not be found or was already inactive.');
        }

        redirect(admin_url('session_security'));
    }
}
