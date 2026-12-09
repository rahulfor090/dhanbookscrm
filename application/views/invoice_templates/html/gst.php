<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_blocks.php';
$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];
?>
<div class="db-boxed-caption">
    <span><?= e(_l('invoice_pdf_heading')); ?></span>
    <span class="db-inv-status-badge status-<?= (int) $tpl['status']; ?>"><?= e($tpl['status_label']); ?></span>
</div>

<div class="db-boxed-frame">
    <div class="db-boxed-row">
        <div class="db-boxed-cell db-boxed-header-left">
            <?php if ($c['logo_html'] !== '') { ?>
                <div style="flex-shrink:0;"><?= $c['logo_html']; ?></div>
            <?php } ?>
            <div>
                <div class="db-gst-company"><?= e($c['name']); ?></div>
                <div style="font-size:11.5px;margin-top:2px;"><?= $c['details_html']; ?></div>
            </div>
        </div>
        <div class="db-boxed-cell db-boxed-header-right">
            <div class="db-boxed-meta-grid">
                <div class="db-boxed-meta-item">
                    <div class="db-boxed-meta-label"><?= e(_l('invoice')); ?> No.</div>
                    <div class="db-boxed-meta-val"><?= e($tpl['invoice_number']); ?></div>
                </div>
                <div class="db-boxed-meta-item">
                    <div class="db-boxed-meta-label"><?= e(_l('invoice_data_date')); ?></div>
                    <div class="db-boxed-meta-val"><?= e($d['date']); ?></div>
                </div>
                <div class="db-boxed-meta-item">
                    <div class="db-boxed-meta-label"><?= e(_l('invoice_data_duedate')); ?></div>
                    <div class="db-boxed-meta-val"><?= e($d['duedate'] !== '' ? $d['duedate'] : '—'); ?></div>
                </div>
            </div>
            <?php if ($d['sale_agent'] !== '' || $d['project_name'] !== '' || !empty($d['custom_fields'])) { ?>
                <div style="padding:6px 8px;font-size:11px;border-top:1px solid #cbd5e1;">
                    <?php if ($d['sale_agent'] !== '') { ?>
                        <span style="margin-right:10px;"><strong><?= e(_l('sale_agent_string')); ?>:</strong> <?= e($d['sale_agent']); ?></span>
                    <?php } ?>
                    <?php if ($d['project_name'] !== '') { ?>
                        <span><strong><?= e(_l('project')); ?>:</strong> <?= e($d['project_name']); ?></span>
                    <?php } ?>
                    <?php foreach ($d['custom_fields'] as $cf) { ?>
                        <div><strong><?= e($cf['name']); ?>:</strong> <?= $cf['value']; ?></div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="db-boxed-row">
        <div class="db-boxed-cell">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:3px;"><?= e(_l('invoice_bill_to')); ?></div>
            <div><?= $tpl['customer']['billing_html']; ?></div>
            <?php if ($tpl['customer']['billing_state'] !== '') { ?>
                <div style="font-size:11px;margin-top:3px;"><strong>Place of Supply:</strong> <?= e($tpl['customer']['billing_state']); ?></div>
            <?php } ?>
        </div>
        <div class="db-boxed-cell">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:3px;"><?= e(_l('ship_to')); ?></div>
            <div><?= $tpl['customer']['shipping_html'] !== '' ? $tpl['customer']['shipping_html'] : $tpl['customer']['billing_html']; ?></div>
        </div>
    </div>

    <table class="db-inv-table db-boxed-table">
        <thead>
            <tr>
                <th width="6%" class="db-inv-text-center">S.No.</th>
                <th width="42%">ITEMS</th>
                <th width="12%" class="db-inv-text-right"><?= e($tpl['qty_heading']); ?></th>
                <th width="14%" class="db-inv-text-right">RATE/ITEM</th>
                <th width="12%" class="db-inv-text-right">TAX</th>
                <th width="14%" class="db-inv-text-right">AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            <?php db_tpl_render_items_rows($tpl, 6); ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4" class="db-inv-text-right"><strong><?= e(_l('invoice_subtotal')); ?></strong></td>
                <td class="db-inv-text-right"><strong><?= e($t['subtotal_formatted']); ?></strong></td>
            </tr>
            <?php if ($t['has_discount']) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4" class="db-inv-text-right"><?= e(_l('invoice_discount')); ?><?= $t['discount_is_percent'] ? ' (' . e(app_format_number($t['discount_percent'], true)) . '%)' : ''; ?></td>
                <td class="db-inv-text-right"><?= e($t['discount_formatted']); ?></td>
            </tr>
            <?php } ?>
            <?php foreach ($tpl['taxes'] as $tax) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4" class="db-inv-text-right"><?= e($tax['taxname']); ?> (<?= e(app_format_number($tax['taxrate'])); ?>%)</td>
                <td class="db-inv-text-right"><?= e($tax['total_tax_formatted']); ?></td>
            </tr>
            <?php } ?>
            <?php if ($t['has_adjustment']) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4" class="db-inv-text-right"><?= e(_l('invoice_adjustment')); ?></td>
                <td class="db-inv-text-right"><?= e($t['adjustment_formatted']); ?></td>
            </tr>
            <?php } ?>
            <tr class="db-total-highlight">
                <td></td>
                <td colspan="4">TOTAL AMOUNT</td>
                <td class="db-inv-text-right"><?= e($t['total_formatted']); ?></td>
            </tr>
            <?php if ($t['show_total_paid']) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4"><strong>RECEIVED AMOUNT</strong></td>
                <td class="db-inv-text-right"><strong><?= e($t['total_paid_formatted']); ?></strong></td>
            </tr>
            <?php } ?>
            <?php if ($t['show_amount_due']) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4"><strong>BALANCE AMOUNT</strong></td>
                <td class="db-inv-text-right"><strong><?= e($t['amount_due_formatted']); ?></strong></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php if (!empty($tpl['taxes'])) { ?>
<div class="db-gst-tax-wrap">
    <table class="db-inv-table db-gst-tax-table">
        <thead>
            <tr>
                <th>Tax Type</th>
                <th class="db-inv-text-right">Taxable Value</th>
                <th class="db-inv-text-right">Rate</th>
                <th class="db-inv-text-right">Tax Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tpl['taxes'] as $tax) { ?>
            <tr>
                <td><strong><?= e($tax['taxname']); ?></strong></td>
                <td class="db-inv-text-right"><?= e($t['subtotal_formatted']); ?></td>
                <td class="db-inv-text-right"><?= e(app_format_number($tax['taxrate'])); ?>%</td>
                <td class="db-inv-text-right"><strong><?= e($tax['total_tax_formatted']); ?></strong></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>

<?php if (!empty($t['total_in_words'])) { ?>
<div class="db-words-box">
    <div style="font-weight:700;font-size:11px;">Amount Chargeable (in words)</div>
    <div><?= e($t['total_in_words']); ?></div>
</div>
<?php } ?>

<div class="db-footer-box">
    <div class="db-boxed-row">
        <div class="db-boxed-cell" style="flex:1.35 1 0;">
            <?php db_tpl_render_payment_and_notes($tpl, false); ?>
        </div>
        <div class="db-boxed-cell db-inv-text-center" style="flex:0.65 1 0;display:flex;flex-direction:column;justify-content:flex-end;">
            <div style="margin-top:38px;font-size:11px;font-weight:700;"><?= e(_l('authorized_signature_text')); ?><br /><span class="db-inv-muted"><?= e($c['name']); ?></span></div>
        </div>
    </div>
</div>
