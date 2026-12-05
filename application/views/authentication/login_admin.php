<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('authentication/includes/head.php'); ?>

<body class="db-auth-body login_admin">

    <div class="db-auth-shell">
        <div class="db-auth-container">
            <div class="db-auth-brand-pane">
                <div>
                    <a href="<?= site_url(); ?>" class="db-auth-logo-row">
                        <img src="<?= e(dhanbooks_logo_url()); ?>" alt="Dhan Books Logo">
                        <span>Dhan <span style="color:#F5C443;">Books</span></span>
                    </a>
                    <h2 style="color:#FFFFFF; font-size:1.75rem; font-weight:800; line-height:1.25; margin:28px 0 12px;">
                        Welcome back to your business command center.
                    </h2>
                    <p style="color:rgba(255,255,255,0.8); font-size:0.95rem; line-height:1.6; margin:0 0 24px;">
                        Sign in to manage accounting, invoices, customers, SaaS packages, projects, and live financial reports.
                    </p>
                    <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px; font-size:0.88rem; color:rgba(255,255,255,0.88);">
                        <li><span style="color:#F5C443;">&#10003;</span>&nbsp; Invoicing, Expenses &amp; e-Invoice</li>
                        <li><span style="color:#F5C443;">&#10003;</span>&nbsp; Leads, Proposals &amp; Contracts</li>
                        <li><span style="color:#F5C443;">&#10003;</span>&nbsp; Dynamic SaaS Packages &amp; Analytics</li>
                    </ul>
                </div>

                <div style="margin-top:28px; padding-top:18px; border-top:1px solid rgba(255,255,255,0.15); font-size:0.84rem; color:rgba(255,255,255,0.75);">
                    <a href="<?= site_url(); ?>" style="color:#F5C443; font-weight:700;">&larr; Back to Dhan Books Website</a>
                </div>
            </div>

            <div class="db-auth-form-pane authentication-form-wrapper">
                <div style="margin-bottom:24px;">
                    <h1 style="margin:0 0 6px; font-size:1.6rem; font-weight:800; color:#0B3558;">
                        <?= _l('admin_auth_login_heading'); ?>
                    </h1>
                    <p style="margin:0; color:#64748B; font-size:0.92rem;">
                        <?= _l('welcome_back_sign_in'); ?>
                    </p>
                </div>

                <?php $this->load->view('authentication/includes/alerts'); ?>

                <?= form_open($this->uri->uri_string()); ?>

                <?= validation_errors('<div class="alert alert-danger text-center">', '</div>'); ?>

                <?php hooks()->do_action('after_admin_login_form_start'); ?>

                <div class="form-group">
                    <label for="email" class="control-label" style="font-weight:700; color:#1E293B; margin-bottom:8px; display:block;">
                        <?= _l('admin_auth_login_email'); ?>
                    </label>
                    <input type="email" id="email" name="email" class="form-control" autofocus="1" placeholder="admin@company.com">
                </div>

                <div class="form-group" style="margin-top:18px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <label for="password" class="control-label" style="font-weight:700; color:#1E293B; margin:0;">
                            <?= _l('admin_auth_login_password'); ?>
                        </label>
                        <a href="<?= admin_url('authentication/forgot_password'); ?>" style="font-size:0.85rem; color:#0284C7; font-weight:600;">
                            <?= _l('admin_auth_login_fp'); ?>
                        </a>
                    </div>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••">
                </div>

                <?php if (show_recaptcha()) { ?>
                <div class="g-recaptcha tw-mb-4"
                    data-sitekey="<?= get_option('recaptcha_site_key'); ?>">
                </div>
                <?php } ?>

                <div class="form-group" style="margin-top:14px;">
                    <div class="checkbox checkbox-inline">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember" style="color:#475569; font-weight:500;">
                            <?= _l('admin_auth_login_remember_me'); ?>
                        </label>
                    </div>
                </div>

                <div style="margin-top:22px;">
                    <button type="submit" class="btn btn-primary btn-block db-auth-submit">
                        <?= _l('admin_auth_login_button'); ?>
                    </button>
                </div>

                <?php hooks()->do_action('before_admin_login_form_close'); ?>

                <?= form_close(); ?>

                <div style="margin-top:22px; padding-top:18px; border-top:1px solid #E2E8F0; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:0.86rem; color:#64748B;">
                    <a href="<?= site_url('authentication/login'); ?>" style="color:#0B3558; font-weight:600;">Client Portal Login</a>
                    <a href="<?= site_url('authentication/register'); ?>" style="color:#0D9488; font-weight:700;">New to Dhan Books? Register &rarr;</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
