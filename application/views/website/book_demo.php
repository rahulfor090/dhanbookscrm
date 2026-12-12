<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> &rsaquo; <span>Book Free Demo</span>
        </div>
        <h1>Book a Free Live CRM Demo</h1>
        <p>Experience how Dhan Books simplifies GST invoicing, multi-warehouse stock, accounting, and team workflows in a personalized 30-minute session.</p>
    </div>
</section>

<section class="db-section db-section-alt">
    <div class="db-container">
        <div class="db-card" style="padding:28px;">
            <?php $this->load->view('website/partials/demo_booking_widget', ['widget_id' => 'db-demo-widget-page']); ?>
        </div>
    </div>
</section>
