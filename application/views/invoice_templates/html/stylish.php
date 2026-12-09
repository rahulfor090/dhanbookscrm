<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_blocks.php';
$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];
?>
<div class="db-stylish-header">
    <div><?= $c['logo_html']; ?></div>
    <div class="db-stylish-brand">
        <div class="db-stylish-doc-label"><?= e(_l('invoice_pdf_heading')); ?> &nbsp;<span class="db-inv-status-badge status-<?= (int) $tpl['status']; ?>"><?= e($tpl['status_label']); ?></span></div>
        <div class="db-stylish-company"><?= e($c['name']); ?></div>
        <div class="db-inv-muted" style="font-size:11.5px;"><?= $c['details_html']; ?></div>
    </div>
</div>
<div class="db-stylish-rule"></div>
<div class="db-stylish-meta-bar">
    <div><?= e(_l('invoice')); ?> #: <strong><?= e($tpl['invoice_number']); ?></strong></div>
    <div><?= e(_l('invoice_data_date')); ?> <strong><?= e($d['date']); ?></strong></div>
    <?php if ($d['duedate'] !== '') { ?>
        <div><?= e(_l('invoice_data_duedate')); ?> <strong><?= e($d['duedate']); ?></strong></div>
    <?php } ?>
</div>

<div class="db-stylish-addr-grid">
    <div>
        <div class="db-stylish-addr-title"><?= e(_l('invoice_bill_to')); ?></div>
        <div><?= $tpl['customer']['billing_html']; ?></div>
    </div>
    <div>
        <?php if ($tpl['customer']['shipping_html'] !== '') { ?>
            <div class="db-stylish-addr-title"><?= e(_l('ship_to')); ?></div>
            <div><?= $tpl['customer']['shipping_html']; ?></div>
        <?php } ?>
    </div>
    <div>
        <?php if ($d['sale_agent'] !== '' || $d['project_name'] !== '' || !empty($d['custom_fields'])) { ?>
            <div class="db-stylish-addr-title"><?= e(_l('details', 'Details')); ?></div>
            <?php if ($d['sale_agent'] !== '') { ?>
                <div><strong><?= e(_l('sale_agent_string')); ?>:</strong> <?= e($d['sale_agent']); ?></div>
            <?php } ?>
            <?php if ($d['project_name'] !== '') { ?>
                <div><strong><?= e(_l('project')); ?>:</strong> <?= e($d['project_name']); ?></div>
            <?php } ?>
            <?php foreach ($d['custom_fields'] as $cf) { ?>
                <div><strong><?= e($cf['name']); ?>:</strong> <?= $cf['value']; ?></div>
            <?php } ?>
        <?php } ?>
    </div>
</div>

<table class="db-inv-table db-stylish-table">
    <thead>
        <tr>
            <th width="6%" class="db-inv-text-center">#</th>
            <th width="42%"><?= e(_l('invoice_table_item_heading')); ?></th>
            <th width="12%" class="db-inv-text-right"><?= e($tpl['qty_heading']); ?></th>
            <th width="14%" class="db-inv-text-right"><?= e(_l('invoice_table_rate_heading')); ?></th>
            <th width="12%" class="db-inv-text-right"><?= e(_l('invoice_table_tax_heading')); ?></th>
            <th width="14%" class="db-inv-text-right"><?= e(_l('invoice_table_amount_heading')); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php db_tpl_render_items_rows($tpl, 6); ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="2" class="db-inv-text-right"><?= e(_l('invoice_subtotal')); ?></td>
            <td class="db-inv-text-right"></td>
            <td class="db-inv-text-right"></td>
            <td class="db-inv-text-right"></td>
            <td class="db-inv-text-right"><?= e($t['subtotal_formatted']); ?></td>
        </tr>
    </tfoot>
</table>

<div class="db-stylish-footer">
    <div>
        <?php db_tpl_render_payment_and_notes($tpl, false); ?>
    </div>
    <div>
        <table class="db-stylish-summary-table">
            <?php db_tpl_render_summary_rows($tpl, 'is-grand'); ?>
        </table>
        <?php if (!empty($t['total_in_words'])) { ?>
            <div style="margin-top:10px;text-align:right;font-size:11.5px;">
                <strong><?= e(_l('num_word')); ?>:</strong>
                <span class="db-inv-muted"><?= e($t['total_in_words']); ?></span>
            </div>
        <?php } ?>
        <div class="db-stylish-sign-box">
            <div class="db-stylish-sign-frame"></div>
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;"><?= e(_l('authorized_signature_text')); ?></div>
            <div class="db-inv-muted" style="font-size:11px;"><?= e($c['name']); ?></div>
        </div>
    </div>
</div>
