<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="panel_s db-portal-card mtop20 mbot20">
    <div class="panel-body">
        <h2 class="terms-and-conditions-heading" style="color:#0B3558; font-weight:800; margin-top:0;">
            <?= _l('terms_and_conditions'); ?> &mdash; Dhan Books
        </h2>
        <hr />
        <div class="tc-content terms-and-conditions-content">
            <?php if (!empty(trim(strip_tags((string)$terms)))) { ?>
                <?= $terms; ?>
            <?php } else { ?>
                <p>By accessing or registering on <strong>Dhan Books</strong> (operated by DhanBooks Technologies Private Limited), you agree to use the platform in accordance with applicable accounting, tax, and data protection laws.</p>
                <h4>1. Account &amp; Workspace Usage</h4>
                <p>You are responsible for maintaining the confidentiality of your login credentials and all activity conducted inside your organization workspace.</p>
                <h4>2. Subscriptions &amp; Packages</h4>
                <p>Paid plans, trial durations, and resource allowances follow the package terms published on our Pricing page at the time of subscription.</p>
                <h4>3. Data Ownership</h4>
                <p>You retain full ownership of all financial, invoicing, customer, and project records stored inside your workspace.</p>
            <?php } ?>
        </div>
    </div>
</div>
