<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo dhanbooks_is_public_saas_site() ? 'Dhan Books' : e(get_option('companyname')); ?> - <?php echo _l('admin_auth_login_heading'); ?>
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo app_compile_css('admin-auth'); ?>
    <style>
    body,
    html {
        font-size: 16px;
        min-height: 100%;
    }

    body>* {
        font-size: 14px;
    }

    body.db-auth-body {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        color: #334155;
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #07223B 0%, #0B3558 55%, #124873 100%);
        min-height: 100vh;
    }

    .db-auth-shell {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 36px 16px;
        background:
            radial-gradient(circle at 85% 15%, rgba(245, 196, 67, 0.16), transparent 40%),
            radial-gradient(circle at 12% 85%, rgba(13, 148, 136, 0.22), transparent 45%);
    }

    .db-auth-container {
        width: 100%;
        max-width: 960px;
        display: grid;
        grid-template-columns: 1fr 1.05fr;
        background: #FFFFFF;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(2, 16, 32, 0.42);
    }

    .db-auth-brand-pane {
        background: linear-gradient(160deg, #07223B 0%, #0B3558 100%);
        color: #FFFFFF;
        padding: 44px 38px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .db-auth-logo-row {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 800;
        font-size: 1.35rem;
        color: #FFFFFF;
        text-decoration: none !important;
    }

    .db-auth-logo-row img {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(245, 196, 67, 0.6);
    }

    .db-auth-form-pane {
        padding: 44px 40px;
        background: #FFFFFF;
    }

    .db-auth-form-pane .form-control {
        height: 46px;
        border-radius: 10px;
        border: 1.5px solid #CBD5E1;
        padding: 10px 14px;
        font-size: 14px;
        box-shadow: none;
    }

    .db-auth-form-pane .form-control:focus {
        border-color: #0B3558;
        box-shadow: 0 0 0 3px rgba(11, 53, 88, 0.12);
    }

    .db-auth-submit {
        background: #0B3558 !important;
        border-color: #0B3558 !important;
        color: #FFFFFF !important;
        height: 46px;
        border-radius: 10px !important;
        font-weight: 700 !important;
        font-size: 15px !important;
        transition: all 0.2s ease;
    }

    .db-auth-submit:hover {
        background: #07223B !important;
        transform: translateY(-1px);
    }

    .company-logo {
        padding: 20px 10px;
        display: block;
    }

    .company-logo img {
        margin: 0 auto;
        display: block;
        max-height: 76px;
        border-radius: 50%;
    }

    @media (max-width: 820px) {
        .db-auth-container {
            grid-template-columns: 1fr;
            max-width: 460px;
        }
        .db-auth-brand-pane {
            padding: 28px 24px;
        }
        .db-auth-form-pane {
            padding: 28px 24px;
        }
    }

    @media screen and (max-height: 575px),
    screen and (min-width: 992px) and (max-width:1199px) {
        #rc-imageselect,
        .g-recaptcha {
            transform: scale(0.83);
            -webkit-transform: scale(0.83);
            transform-origin: 0 0;
            -webkit-transform-origin: 0 0;
        }
    }
    </style>
    <?php if (show_recaptcha()) { ?>
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <?php } ?>
    <?php if (file_exists(FCPATH . 'assets/css/custom.css')) { ?>
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet" id="custom-css">
    <?php } ?>
    <?php hooks()->do_action('app_admin_authentication_head'); ?>
</head>
