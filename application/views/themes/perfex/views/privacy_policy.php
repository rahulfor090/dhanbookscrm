<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="panel_s db-portal-card mtop20 mbot20">
    <div class="panel-body">
        <h2 class="privacy-policy-heading" style="color:#0B3558; font-weight:800; margin-top:0;">
            <?= _l('privacy_policy'); ?> &mdash; Dhan Books
        </h2>
        <hr />
        <div class="tc-content privacy-policy">
            <?php if (!empty(trim(strip_tags((string)$policy)))) { ?>
                <?= $policy; ?>
            <?php } else { ?>
                <p><strong>DhanBooks Technologies Private Limited</strong> respects your privacy and protects your business and financial data.</p>
                <h4>1. Information We Collect</h4>
                <p>We collect account registration details (name, email, company information) and workspace billing data strictly required to provision and operate your Dhan Books account.</p>
                <h4>2. Data Isolation &amp; Security</h4>
                <p>Tenant workspaces are logically isolated with role-based access controls, encrypted credentials, and CSRF/session protections.</p>
                <h4>3. Contact</h4>
                <p>For privacy inquiries, contact <a href="mailto:support@dhanbooks.in">support@dhanbooks.in</a>.</p>
            <?php } ?>
        </div>
    </div>
</div>
