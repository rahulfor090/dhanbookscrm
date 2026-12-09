<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_blocks.php';
$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];
?>
<div class="db-simple-header">
    <div>
        <?php if ($c['logo_html'] !== '') { ?>
            <div style="margin-bottom:8px;"><?= $c['logo_html']; ?></div>
        <?php } ?>
        <div style="font-size:13px;"><?= $c['formatted_html']; ?></div>
    </div>
    <div class="db-inv-text-right">
        <div style="font-size:22px;font-weight:800;color:#0f172a;letter-spacing:0.02em;"><?= e(_l('invoice_pdf_heading')); ?></div>
        <div style="font-size:14px;font-weight:700;color:#334155;margin-bottom:5px;"># <?= e($tpl['invoice_number']); ?></div>
        <div><span class="db-inv-status-badge status-<?= (int) $tpl['status']; ?>"><?= e($tpl['status_label']); ?></span></div>
    </div>
</div>

<div class="db-modern-addr-grid" style="margin-bottom:16px;">
    <div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#64748b;margin-bottom:3px;"><?= e(_l('invoice_bill_to')); ?></div>
        <div><?= $tpl['customer']['billing_html']; ?></div>
        <?php if ($tpl['customer']['shipping_html'] !== '') { ?>
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#64748b;margin:8px 0 3px;"><?= e(_l('ship_to')); ?></div>
            <div><?= $tpl['customer']['shipping_html']; ?></div>
        <?php } ?>
    </div>
    <div class="db-inv-text-right">
        <div><strong><?= e(_l('invoice_data_date')); ?></strong> <?= e($d['date']); ?></div>
        <?php if ($d['duedate'] !== '') { ?>
            <div><strong><?= e(_l('invoice_data_duedate')); ?></strong> <?= e($d['duedate']); ?></div>
        <?php } ?>
        <?php if ($d['sale_agent'] !== '') { ?>
            <div><strong><?= e(_l('sale_agent_string')); ?>:</strong> <?= e($d['sale_agent']); ?></div>
        <?php } ?>
        <?php if ($d['project_name'] !== '') { ?>
            <div><strong><?= e(_l('project')); ?>:</strong> <?= e($d['project_name']); ?></div>
        <?php } ?>
        <?php foreach ($d['custom_fields'] as $cf) { ?>
            <div><strong><?= e($cf['name']); ?>:</strong> <?= $cf['value']; ?></div>
        <?php } ?>
    </div>
</div>

<table class="db-inv-table db-simple-table">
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
</table>

<table class="db-simple-totals">
    <?php db_tpl_render_summary_rows($tpl, 'is-total'); ?>
</table>

<?php if (!empty($t['total_in_words'])) { ?>
<div style="margin-top:12px;text-align:center;font-size:12px;">
    <strong><?= e(_l('num_word')); ?>:</strong> <span class="db-inv-muted"><?= e($t['total_in_words']); ?></span>
</div>
<?php } ?>

<div style="margin-top:18px;padding-top:14px;border-top:1px solid #e2e8f0;">
    <?php db_tpl_render_payment_and_notes($tpl, false); ?>
</div>
