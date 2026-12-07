<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="<?= e($locale); ?>">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?= ($title ?? '') . (dhanbooks_is_public_saas_site() && stripos((string)($title ?? ''), 'Dhan Books') === false ? ' — Dhan Books' : ''); ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<?= compile_theme_css(); ?>
	<?php if (dhanbooks_is_public_saas_site()) { ?>
	<style>
	body.customers {
		font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
		background-color: #F8FAFC;
		color: #334155;
	}
	.navbar.header {
		background: rgba(255,255,255,0.96);
		border-bottom: 1px solid #E2E8F0;
		box-shadow: 0 4px 16px rgba(11, 53, 88, 0.05);
		min-height: 72px;
	}
	.navbar.header .navbar-brand.logo {
		display: inline-flex;
		align-items: center;
		gap: 10px;
		height: 72px;
		padding: 12px 15px;
		font-weight: 800;
		font-size: 20px;
		color: #0B3558;
	}
	.navbar.header .navbar-brand.logo img {
		height: 44px;
		width: auto;
		max-width: 190px;
		object-fit: contain;
		display: inline-block;
	}
	.navbar.header .navbar-nav > li > a {
		padding-top: 25px;
		padding-bottom: 25px;
		font-weight: 600;
		color: #334155;
	}
	.navbar.header .navbar-nav > li > a:hover {
		color: #0B3558;
	}
	.db-portal-card {
		background: #FFFFFF;
		border: 1px solid #E2E8F0;
		border-radius: 20px !important;
		box-shadow: 0 20px 50px -15px rgba(11, 53, 88, 0.14) !important;
		overflow: hidden;
	}
	.db-portal-card .panel-body {
		padding: 34px 34px 24px;
	}
	.db-portal-card .panel-footer {
		background: #F8FAFC;
		border-top: 1px solid #E2E8F0;
		padding: 20px 34px;
	}
	.db-portal-card .form-control {
		height: 44px;
		border-radius: 10px;
		border: 1.5px solid #CBD5E1;
		box-shadow: none;
	}
	.db-portal-card .form-control:focus {
		border-color: #0B3558;
		box-shadow: 0 0 0 3px rgba(11, 53, 88, 0.12);
	}
	.db-btn-navy {
		background: #0B3558 !important;
		border-color: #0B3558 !important;
		color: #FFFFFF !important;
		border-radius: 10px !important;
		padding: 11px 26px !important;
		font-weight: 700 !important;
	}
	.db-btn-navy:hover { background: #07223B !important; }
	.db-btn-gold {
		background: #F5C443 !important;
		border-color: #F5C443 !important;
		color: #07223B !important;
		border-radius: 10px !important;
		padding: 11px 28px !important;
		font-weight: 800 !important;
	}
	.db-btn-gold:hover { background: #EAB308 !important; }
	</style>
	<?php } ?>
	<script
		src="<?= base_url('assets/plugins/jquery/jquery.min.js'); ?>">
	</script>
	<?php app_customers_head(); ?>
</head>

<body
	class="customers <?= strtolower($this->agent->browser()); ?><?= is_mobile() ? ' mobile' : ''; ?><?= isset($bodyclass) ? ' ' . $bodyclass : ''; ?>"
	<?= $isRTL == 'true' ? 'dir="rtl"' : ''; ?>>

	<?php hooks()->do_action('customers_after_body_start'); ?>
