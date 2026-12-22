<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property-read Announcements_model  $announcements_model
 * @property-read Authentication_model $Authentication_model
 * @property-read App_Form_validation  $form_validation
 */
class Authentication extends App_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->app->is_db_upgrade_required()) {
            redirect(admin_url());
        }

        load_admin_language();
        $this->load->model('Authentication_model');
        $this->load->library('form_validation');

        $this->form_validation->set_message('required', _l('form_validation_required'));
        $this->form_validation->set_message('valid_email', _l('form_validation_valid_email'));
        $this->form_validation->set_message('matches', _l('form_validation_matches'));

        hooks()->do_action('admin_auth_init');
    }

    public function index()
    {
        $this->admin();
    }

    public function admin()
    {
        if (is_staff_logged_in()) {
            redirect(admin_url());
        }

        $this->form_validation->set_rules('password', _l('admin_auth_login_password'), 'required');
        $this->form_validation->set_rules('email', _l('admin_auth_login_email'), 'trim|required|valid_email');
        if (show_recaptcha()) {
            $this->form_validation->set_rules('g-recaptcha-response', 'Captcha', 'callback_recaptcha');
        }
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $email    = $this->input->post('email');
                $password = $this->input->post('password', false);
                $remember = $this->input->post('remember');

                $data = $this->Authentication_model->login($email, $password, $remember, true);

                if (is_array($data) && isset($data['memberinactive'])) {
                    set_alert('danger', _l('admin_auth_inactive_account'));
                    redirect(admin_url('authentication'));
                } elseif (is_array($data) && isset($data['two_factor_auth'])) {
                    $this->session->set_userdata('_two_factor_auth_established', true);
                    if ($data['user']->two_factor_auth_enabled == 1) {
                        $this->Authentication_model->set_two_factor_auth_code($data['user']->staffid);
                        $sent = send_mail_template('staff_two_factor_auth_key', $data['user']);

                        if (! $sent) {
                            set_alert('danger', _l('two_factor_auth_failed_to_send_code'));
                            redirect(admin_url('authentication'));
                        } else {
                            $this->session->set_userdata('_two_factor_auth_staff_email', $email);
                            set_alert('success', _l('two_factor_auth_code_sent_successfully', $email));
                            redirect(admin_url('authentication/two_factor'));
                        }
                    } else {
                        set_alert('success', _l('enter_two_factor_auth_code_from_mobile'));
                        redirect(admin_url('authentication/two_factor/app'));
                    }
                } elseif ($data == false) {
                    if (!function_exists('perfex_saas_is_tenant') || !perfex_saas_is_tenant()) {
                        $this->load->model('dhanbooks_sso_model');
                        $tenantAuth = $this->dhanbooks_sso_model->find_tenant_staff_by_credentials($email, $password);

                        if (is_array($tenantAuth) && isset($tenantAuth['memberinactive'])) {
                            set_alert('danger', _l('admin_auth_inactive_account'));
                            redirect(admin_url('authentication'));
                        } elseif (is_array($tenantAuth) && !empty($tenantAuth['company']) && !empty($tenantAuth['staff'])) {
                            $ssoToken = $this->dhanbooks_sso_model->create_token(
                                $tenantAuth['company']->slug,
                                $tenantAuth['staff']->staffid,
                                (bool) $remember
                            );
                            $ssoUrl = $this->dhanbooks_sso_model->get_tenant_sso_url($tenantAuth['company'], $ssoToken);
                            redirect($ssoUrl);
                        }
                    }

                    set_alert('danger', _l('admin_auth_invalid_email_or_password'));
                    redirect(admin_url('authentication'));
                }

                $this->load->model('announcements_model');
                $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

                // is logged in
                if (function_exists('dhanbooks_is_blogger_only') && dhanbooks_is_blogger_only()) {
                    hooks()->do_action('after_staff_login');
                    redirect(admin_url('website_content/blogs'));
                }
                maybe_redirect_to_previous_url();

                hooks()->do_action('after_staff_login');
                redirect(admin_url());
            }
        }

        $data['title'] = _l('admin_auth_login_heading');
        $this->load->view('authentication/login_admin', $data);
    }

    /**
     * Dedicated Blog CMS Login page (/blog-login) for Blogger-only and Admin authors.
     *
     * @return void
     */
    public function blog_login()
    {
        if (is_staff_logged_in()) {
            if (function_exists('dhanbooks_can_manage_blogs') && dhanbooks_can_manage_blogs()) {
                redirect(admin_url('website_content/blogs'));
            }
            redirect(admin_url());
        }

        $this->form_validation->set_rules('password', _l('admin_auth_login_password'), 'required');
        $this->form_validation->set_rules('email', _l('admin_auth_login_email'), 'trim|required|valid_email');
        if (show_recaptcha()) {
            $this->form_validation->set_rules('g-recaptcha-response', 'Captcha', 'callback_recaptcha');
        }

        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $email    = $this->input->post('email');
                $password = $this->input->post('password', false);
                $remember = $this->input->post('remember');

                $data = $this->Authentication_model->login($email, $password, $remember, true);

                if (is_array($data) && isset($data['memberinactive'])) {
                    set_alert('danger', _l('admin_auth_inactive_account'));
                    redirect(site_url('blog-login'));
                } elseif (is_array($data) && isset($data['two_factor_auth'])) {
                    $this->session->set_userdata('_two_factor_auth_established', true);
                    $this->session->set_userdata('_blog_login_redirect', '1');
                    if ($data['user']->two_factor_auth_enabled == 1) {
                        $this->Authentication_model->set_two_factor_auth_code($data['user']->staffid);
                        $sent = send_mail_template('staff_two_factor_auth_key', $data['user']);
                        if (! $sent) {
                            set_alert('danger', _l('two_factor_auth_failed_to_send_code'));
                            redirect(site_url('blog-login'));
                        }
                        $this->session->set_userdata('_two_factor_auth_staff_email', $email);
                        set_alert('success', _l('two_factor_auth_code_sent_successfully', $email));
                        redirect(admin_url('authentication/two_factor'));
                    } else {
                        set_alert('success', _l('enter_two_factor_auth_code_from_mobile'));
                        redirect(admin_url('authentication/two_factor/app'));
                    }
                } elseif ($data == false) {
                    set_alert('danger', _l('admin_auth_invalid_email_or_password'));
                    redirect(site_url('blog-login'));
                }

                if (function_exists('dhanbooks_can_manage_blogs') && !dhanbooks_can_manage_blogs()) {
                    $this->Authentication_model->logout();
                    set_alert('danger', 'This login is restricted to DhanBooks Blog Editor accounts.');
                    redirect(site_url('blog-login'));
                }

                hooks()->do_action('after_staff_login');
                redirect(admin_url('website_content/blogs'));
            }
        }

        $data['title'] = 'DhanBooks Blog CMS Login';
        $this->load->view('authentication/login_blogger', $data);
    }

    /**
     * Complete cross-domain single-use SSO login inside the target tenant context.
     *
     * @return void
     */
    public function sso()
    {
        if (is_staff_logged_in()) {
            redirect(admin_url());
        }

        if (!function_exists('perfex_saas_is_tenant') || !perfex_saas_is_tenant()) {
            redirect(admin_url('authentication'));
        }

        $token = (string) $this->input->get('token', true);
        $this->load->model('dhanbooks_sso_model');
        $record = $this->dhanbooks_sso_model->consume_token($token, perfex_saas_tenant_slug());

        if (!$record) {
            set_alert('danger', _l('admin_auth_invalid_email_or_password'));
            redirect(admin_url('authentication'));
        }

        $data = $this->Authentication_model->login_by_staff_id((int) $record->staff_id, (bool) $record->remember);

        if (is_array($data) && isset($data['memberinactive'])) {
            set_alert('danger', _l('admin_auth_inactive_account'));
            redirect(admin_url('authentication'));
        } elseif (is_array($data) && isset($data['two_factor_auth'])) {
            $this->session->set_userdata('_two_factor_auth_established', true);
            if ($data['user']->two_factor_auth_enabled == 1) {
                $this->Authentication_model->set_two_factor_auth_code($data['user']->staffid);
                $sent = send_mail_template('staff_two_factor_auth_key', $data['user']);

                if (! $sent) {
                    set_alert('danger', _l('two_factor_auth_failed_to_send_code'));
                    redirect(admin_url('authentication'));
                } else {
                    $this->session->set_userdata('_two_factor_auth_staff_email', $data['user']->email);
                    set_alert('success', _l('two_factor_auth_code_sent_successfully', $data['user']->email));
                    redirect(admin_url('authentication/two_factor'));
                }
            } else {
                set_alert('success', _l('enter_two_factor_auth_code_from_mobile'));
                redirect(admin_url('authentication/two_factor/app'));
            }
        } elseif ($data == false) {
            set_alert('danger', _l('admin_auth_invalid_email_or_password'));
            redirect(admin_url('authentication'));
        }

        $this->load->model('announcements_model');
        $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

        hooks()->do_action('after_staff_login');
        redirect(admin_url());
    }

    public function two_factor($type = 'email')
    {
        if (! $this->session->has_userdata('_two_factor_auth_established')) {
            show_404();
        }

        $this->form_validation->set_rules('code', _l('two_factor_authentication_code'), 'required');

        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $code  = $this->input->post('code');
                $code  = trim($code);
                $email = $this->session->userdata('_two_factor_auth_staff_email');
                if ($this->Authentication_model->is_two_factor_code_valid($code, $email) && $type = 'email') {
                    $this->session->unset_userdata('_two_factor_auth_staff_email');

                    $user = $this->Authentication_model->get_user_by_two_factor_auth_code($code);
                    $this->Authentication_model->clear_two_factor_auth_code($user->staffid);
                    $this->Authentication_model->two_factor_auth_login($user);
                    $this->session->unset_userdata('_two_factor_auth_established');
                    $this->load->model('announcements_model');
                    $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

                    maybe_redirect_to_previous_url();

                    hooks()->do_action('after_staff_login');
                    if (function_exists('dhanbooks_is_blogger_only') && dhanbooks_is_blogger_only()) {
                        redirect(admin_url('website_content/blogs'));
                    }
                    redirect(admin_url());
                } elseif ($this->Authentication_model->is_google_two_factor_code_valid($code) && $type = 'app') {
                    $user = get_staff($this->session->userdata('tfa_staffid'));
                    $this->Authentication_model->two_factor_auth_login($user);
                    $this->session->unset_userdata('_two_factor_auth_established');
                    $this->load->model('announcements_model');
                    $this->announcements_model->set_announcements_as_read_except_last_one(get_staff_user_id(), true);

                    maybe_redirect_to_previous_url();

                    hooks()->do_action('after_staff_login');
                    if (function_exists('dhanbooks_is_blogger_only') && dhanbooks_is_blogger_only()) {
                        redirect(admin_url('website_content/blogs'));
                    }
                    redirect(admin_url());
                } else {
                    log_activity('Failed Two factor authentication attempt [Staff Name: ' . get_staff_full_name() . ', IP: ' . $this->input->ip_address() . ']');

                    set_alert('danger', _l('two_factor_code_not_valid'));
                    redirect(admin_url('authentication/two_factor/' . $type));
                }
            }
        }

        $this->load->view('authentication/set_two_factor_auth_code');
    }

    public function forgot_password()
    {
        if (is_staff_logged_in()) {
            redirect(admin_url());
        }
        $this->form_validation->set_rules('email', _l('admin_auth_login_email'), 'trim|required|valid_email|callback_email_exists');
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $success = $this->Authentication_model->forgot_password($this->input->post('email'), true);
                if (is_array($success) && isset($success['memberinactive'])) {
                    set_alert('danger', _l('inactive_account'));
                    redirect(admin_url('authentication/forgot_password'));
                } elseif ($success == true) {
                    set_alert('success', _l('check_email_for_resetting_password'));
                    redirect(admin_url('authentication'));
                } else {
                    set_alert('danger', _l('error_setting_new_password_key'));
                    redirect(admin_url('authentication/forgot_password'));
                }
            }
        }
        $this->load->view('authentication/forgot_password');
    }

    public function reset_password($staff, $userid, $new_pass_key)
    {
        if (! $this->Authentication_model->can_reset_password($staff, $userid, $new_pass_key)) {
            set_alert('danger', _l('password_reset_key_expired'));
            redirect(admin_url('authentication'));
        }
        $this->form_validation->set_rules('password', _l('admin_auth_reset_password'), 'required');
        $this->form_validation->set_rules('passwordr', _l('admin_auth_reset_password_repeat'), 'required|matches[password]');
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                hooks()->do_action('before_user_reset_password', [
                    'staff'  => $staff,
                    'userid' => $userid,
                ]);
                $success = $this->Authentication_model->reset_password($staff, $userid, $new_pass_key, $this->input->post('passwordr', false));
                if (is_array($success) && $success['expired'] == true) {
                    set_alert('danger', _l('password_reset_key_expired'));
                } elseif ($success == true) {
                    hooks()->do_action('after_user_reset_password', [
                        'staff'  => $staff,
                        'userid' => $userid,
                    ]);
                    set_alert('success', _l('password_reset_message'));
                } else {
                    set_alert('danger', _l('password_reset_message_fail'));
                }
                redirect(admin_url('authentication'));
            }
        }
        $this->load->view('authentication/reset_password');
    }

    public function set_password($staff, $userid, $new_pass_key)
    {
        if (! $this->Authentication_model->can_set_password($staff, $userid, $new_pass_key)) {
            set_alert('danger', _l('password_reset_key_expired'));
            if ($staff == 1) {
                redirect(admin_url('authentication'));
            } else {
                redirect(site_url('authentication'));
            }
        }
        $this->form_validation->set_rules('password', _l('admin_auth_set_password'), 'required');
        $this->form_validation->set_rules('passwordr', _l('admin_auth_set_password_repeat'), 'required|matches[password]');
        if ($this->input->post()) {
            if ($this->form_validation->run() !== false) {
                $success = $this->Authentication_model->set_password($staff, $userid, $new_pass_key, $this->input->post('passwordr', false));
                if (is_array($success) && $success['expired'] == true) {
                    set_alert('danger', _l('password_reset_key_expired'));
                } elseif ($success == true) {
                    set_alert('success', _l('password_reset_message'));
                } else {
                    set_alert('danger', _l('password_reset_message_fail'));
                }
                if ($staff == 1) {
                    redirect(admin_url('authentication'));
                } else {
                    redirect(site_url());
                }
            }
        }
        $this->load->view('authentication/set_password');
    }

    public function logout()
    {
        $wasBlogger = function_exists('dhanbooks_is_blogger_only') && dhanbooks_is_blogger_only();
        $this->Authentication_model->logout();
        hooks()->do_action('after_user_logout');
        redirect($wasBlogger ? site_url('blog-login') : admin_url('authentication'));
    }

    public function email_exists($email)
    {
        $total_rows = total_rows(db_prefix() . 'staff', [
            'email' => $email,
        ]);
        if ($total_rows == 0) {
            $this->form_validation->set_message('email_exists', _l('auth_reset_pass_email_not_found'));

            return false;
        }

        return true;
    }

    public function recaptcha($str = '')
    {
        return do_recaptcha_validation($str);
    }

    public function get_qr()
    {
        if (! is_staff_logged_in()) {
            ajax_access_denied();
        }

        // Check if imagick extension is available
        if (! extension_loaded('imagick')) {
            echo '<div class="alert alert-danger">';
            echo '<i class="fa fa-exclamation-triangle"></i> ';
            echo '<strong>Error:</strong> The PHP imagick extension is required for Google Two-Factor Authentication but is not installed on this server. Please contact your system administrator to install the imagick extension.';
            echo '</div>';

            return;
        }

        $company_name = preg_replace('/:/', '-', get_option('companyname'));

        if ($company_name == '') {
            // Colons is not allowed in the issuer name
            $company_name = rtrim(preg_replace('/^https?:\/\//', '', site_url()), '/') . ' - CRM';
        }

        $data = $this->Authentication_model->get_qr($company_name);
        $this->load->view('admin/includes/google_two_factor', $data);
    }
}
