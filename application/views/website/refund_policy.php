<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container" style="max-width:960px;">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span> <span>Refund and Cancellation Policy</span>
        </div>
        <h1>Refund and Cancellation Policy</h1>
        <p>Clear and transparent terms regarding free trials, subscription cancellations, and refund requests on Dhan Books.</p>
    </div>
</section>

<section class="db-section">
    <div class="db-container" style="max-width:960px;">
        <div class="db-card" style="padding:36px;">
            <p style="font-size:0.9rem; color:#64748B; margin-top:0;">
                <strong>Effective Date:</strong> <?= date('F Y'); ?> &middot; <strong>Entity:</strong> DhanBooks Technologies Private Limited
            </p>

            <h2 style="color:#0B3558; font-size:1.35rem; margin:24px 0 10px;">1. Free Trial &amp; Evaluation</h2>
            <p>
                Where a SaaS package includes a trial period, you may evaluate Dhan Books features before a recurring paid invoice becomes due. During an active trial, you can switch packages or cancel without being billed for the next cycle.
            </p>

            <h2 style="color:#0B3558; font-size:1.35rem; margin:24px 0 10px;">2. Subscription Cancellation</h2>
            <p>
                You may cancel your active Dhan Books subscription anytime from your <strong>Client Portal &rarr; My Account</strong> or by contacting our support team at <a href="mailto:support@dhanbooks.in" style="color:#0284C7; font-weight:600;">support@dhanbooks.in</a> prior to your next renewal date.
            </p>
            <ul class="db-feature-list" style="margin-top:10px;">
                <li><i class="fa-solid fa-circle-check"></i><span>Cancellations stop all future automatic renewals immediately.</span></li>
                <li><i class="fa-solid fa-circle-check"></i><span>Your workspace remains accessible until the end of the currently paid billing period unless immediate deletion is requested.</span></li>
            </ul>

            <h2 style="color:#0B3558; font-size:1.35rem; margin:24px 0 10px;">3. Refund Eligibility</h2>
            <p>
                Because Dhan Books provisions dedicated cloud resources and software modules immediately upon payment, subscription fees are generally non-refundable once a billing cycle begins, except in the following cases:
            </p>
            <ul class="db-feature-list" style="margin-top:10px;">
                <li><i class="fa-solid fa-circle-check"></i><span><strong>Duplicate or Accidental Double Billing:</strong> Verified duplicate charges for the same invoice are refunded 100%.</span></li>
                <li><i class="fa-solid fa-circle-check"></i><span><strong>Failed Provisioning / Extended Service Disruption:</strong> If a newly subscribed workspace fails to provision and cannot be resolved within 48 business hours.</span></li>
                <li><i class="fa-solid fa-circle-check"></i><span><strong>Unauthorized Charge:</strong> Verified unauthorized transactions reported promptly with supporting invoice details.</span></li>
            </ul>

            <h2 style="color:#0B3558; font-size:1.35rem; margin:24px 0 10px;">4. Refund Processing Timeline</h2>
            <p>
                Approved refunds are initiated back to the original payment method within <strong>5 to 7 business days</strong>. Depending on your bank or card issuer, settlement may take an additional 3–5 business days to reflect on your statement.
            </p>

            <h2 style="color:#0B3558; font-size:1.35rem; margin:24px 0 10px;">5. Contact for Billing &amp; Cancellation Support</h2>
            <p style="margin-bottom:24px;">
                For any billing, GSTIN invoice, cancellation, or refund inquiry, write to <a href="mailto:support@dhanbooks.in" style="color:#0284C7; font-weight:700;">support@dhanbooks.in</a> with your registered email address and invoice number.
            </p>

            <div style="padding-top:20px; border-top:1px solid #E2E8F0; display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                <a href="<?= site_url(); ?>" class="db-btn db-btn-outline">&larr; Back to Home</a>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="<?= site_url('privacy-policy'); ?>" class="db-btn db-btn-outline">Privacy Policy</a>
                    <a href="<?= site_url('terms-and-conditions'); ?>" class="db-btn db-btn-outline">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </div>
</section>
