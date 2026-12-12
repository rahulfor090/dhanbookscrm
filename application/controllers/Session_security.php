<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Lightweight session heartbeat endpoint for real-time single-session enforcement.
 */
class Session_security extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('dhanbooks_security_model');
    }

    /**
     * Check whether the current session is still the single active session.
     * Does NOT extend activity timestamp when polling.
     *
     * @return void
     */
    public function check()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        $isStaff  = function_exists('is_staff_logged_in') && is_staff_logged_in();
        $isClient = function_exists('is_client_logged_in') && is_client_logged_in();

        if (!$isStaff && !$isClient) {
            echo json_encode([
                'valid'      => false,
                'logged_out' => true,
                'reason'     => 'unauthenticated',
                'message'    => '',
                'redirect'   => $this->input->get('area') === 'client' ? site_url('authentication/login') : admin_url('authentication'),
            ]);
            return;
        }

        // Skip client-side conflict check when staff is impersonating client
        if ($isStaff && $this->session->userdata('logged_in_as_client')) {
            echo json_encode(['valid' => true, 'logged_out' => false]);
            return;
        }

        $res = $this->dhanbooks_security_model->validate_current_session(false);
        if (!$res['valid']) {
            $area     = $isStaff ? 'admin' : 'client';
            $loginUrl = $area === 'admin' ? admin_url('authentication') : site_url('authentication/login');

            if (function_exists('dhanbooks_set_forced_logout_cookie')) {
                dhanbooks_set_forced_logout_cookie($res['message']);
            }
            $this->authentication_model->logout($area === 'admin', false);

            echo json_encode([
                'valid'      => false,
                'logged_out' => true,
                'reason'     => $res['reason'],
                'message'    => $res['message'],
                'redirect'   => $loginUrl,
            ]);
            return;
        }

        echo json_encode(['valid' => true, 'logged_out' => false]);
    }
}
