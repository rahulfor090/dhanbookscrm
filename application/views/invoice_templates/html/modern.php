<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_blocks.php';
$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];
?>
<div class="db-modern-header">
    <div>
        <div><?= $c['logo_html']; ?></div>
        <div class="db-modern-company"><?= e($c['name']); ?></div>
        <div class="db-inv-muted" style="font-size:11.5px;"><?= $c['details_html']; ?></div>
    </div>
    <div>
        <div class="db-modern-doc-title"><?= e(_l('invoice_pdf_heading')); ?></div>
        <table class="db-modern-meta-table">
            <tr>
                <td class="db-inv-muted"><?= e(_l('invoice')); ?> #</td>
                <td>:</td>
                <td><strong><?= e($tpl['invoice_number']); ?></strong></td>
            </tr>
            <tr>
                <td class="db-inv-muted"><?= e(_l('invoice_data_date')); ?></td>
                <td>:</td>
                <td><?= e($d['date']); ?></td>
            </tr>
            <?php if ($d['duedate'] !== '') { ?>
            <tr>
                <td class="db-inv-muted"><?= e(_l('invoice_data_duedate')); ?></td>
                <td>:</td>
                <td><?= e($d['duedate']); ?></td>
            </tr>
            <?php } ?>
            <?php if ($d['sale_agent'] !== '') { ?>
            <tr>
                <td class="db-inv-muted"><?= e(_l('sale_agent_string')); ?></td>
                <td>:</td>
                <td><?= e($d['sale_agent']); ?></td>
            </tr>
            <?php } ?>
            <?php if ($d['project_name'] !== '') { ?>
            <tr>
                <td class="db-inv-muted"><?= e(_l('project')); ?></td>
                <td>:</td>
                <td><?= e($d['project_name']); ?></td>
            </tr>
            <?php } ?>
            <?php foreach ($d['custom_fields'] as $cf) { ?>
            <tr>
                <td class="db-inv-muted"><?= e($cf['name']); ?></td>
                <td>:</td>
                <td><?= $cf['value']; ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td class="db-inv-muted"><?= e(_l('invoice_dt_table_heading_status')); ?></td>
                <td>:</td>
                <td><span class="db-inv-status-badge status-<?= (int) $tpl['status']; ?>"><?= e($tpl['status_label']); ?></span></td>
            </tr>
        </table>
    </div>
</div>

<div class="db-modern-addr-grid">
    <div>
        <div class="db-modern-pill-label"><?= e(_l('invoice_bill_to')); ?></div>
        <div><?= $tpl['customer']['billing_html']; ?></div>
    </div>
    <div>
        <?php if ($tpl['customer']['shipping_html'] !== '') { ?>
            <div class="db-modern-pill-label"><?= e(_l('ship_to')); ?></div>
            <div><?= $tpl['customer']['shipping_html']; ?></div>
        <?php } ?>
    </div>
</div>

<table class="db-inv-table db-modern-table">
    <thead>
        <tr>
            <th width="6%" class="db-inv-text-center">#</th>
            <th width="42%">ITEM</th>
            <th width="12%" class="db-inv-text-right"><?= e($tpl['qty_heading']); ?></th>
            <th width="14%" class="db-inv-text-right">RATE/ITEM</th>
            <th width="12%" class="db-inv-text-right">TAX</th>
            <th width="14%" class="db-inv-text-right">AMOUNT</th>
        </tr>
    </thead>
    <tbody>
        <?php db_tpl_render_items_rows($tpl, 6); ?>
    </tbody>
</table>

<div class="db-modern-total-pill-bar">
    <span><?= e(_l('invoice_subtotal')); ?></span>
    <span><?= e($t['subtotal_formatted']); ?></span>
</div>

<div class="db-modern-bottom">
    <div>
        <?php db_tpl_render_payment_and_notes($tpl, false); ?>
        <?php if (!empty($t['total_in_words'])) { ?>
            <div style="margin-top:10px;font-size:11.5px;">
                <strong><?= e(_l('num_word')); ?>:</strong>
                <span class="db-inv-muted"><?= e($t['total_in_words']); ?></span>
            </div>
        <?php } ?>
    </div>
    <div>
        <table class="db-stylish-summary-table">
            <?php db_tpl_render_summary_rows($tpl, 'is-grand'); ?>
        </table>
        <?php if ($t['show_amount_due']) { ?>
            <div class="db-modern-due-pill">
                <span><?= e(_l('invoice_amount_due')); ?></span>
                <span><?= e($t['amount_due_formatted']); ?></span>
            </div>
        <?php } ?>
        <div class="db-stylish-sign-box">
            <div class="db-stylish-sign-frame" style="border-radius:6px;"></div>
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;"><?= e(_l('authorized_signature_text')); ?></div>
            <div class="db-inv-muted" style="font-size:11px;"><?= e($c['name']); ?></div>
        </div>
    </div>
</div>
