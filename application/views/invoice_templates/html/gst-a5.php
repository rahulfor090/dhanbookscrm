<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_blocks.php';
$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];
?>
<div class="db-boxed-caption" style="font-size:10px;margin-bottom:3px;">
    <span><?= e(_l('invoice_pdf_heading')); ?> (A5)</span>
    <span class="db-inv-status-badge status-<?= (int) $tpl['status']; ?>"><?= e($tpl['status_label']); ?></span>
</div>

<div class="db-boxed-frame">
    <div class="db-boxed-row">
        <div class="db-boxed-cell db-boxed-header-left" style="padding:6px 8px;">
            <?php if ($c['logo_html'] !== '') { ?>
                <div style="flex-shrink:0;"><?= $c['logo_html']; ?></div>
            <?php } ?>
            <div>
                <div class="db-gst-company" style="font-size:14.5px;"><?= e($c['name']); ?></div>
                <div style="font-size:10px;margin-top:1px;"><?= $c['details_html']; ?></div>
            </div>
        </div>
        <div class="db-boxed-cell db-boxed-header-right">
            <div class="db-boxed-meta-grid">
                <div class="db-boxed-meta-item" style="padding:4px 6px;">
                    <div class="db-boxed-meta-label"><?= e(_l('invoice')); ?> No.</div>
                    <div class="db-boxed-meta-val"><?= e($tpl['invoice_number']); ?></div>
                </div>
                <div class="db-boxed-meta-item" style="padding:4px 6px;">
                    <div class="db-boxed-meta-label"><?= e(_l('invoice_data_date')); ?></div>
                    <div class="db-boxed-meta-val"><?= e($d['date']); ?></div>
                </div>
                <div class="db-boxed-meta-item" style="padding:4px 6px;">
                    <div class="db-boxed-meta-label"><?= e(_l('invoice_data_duedate')); ?></div>
                    <div class="db-boxed-meta-val"><?= e($d['duedate'] !== '' ? $d['duedate'] : '—'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="db-boxed-row">
        <div class="db-boxed-cell" style="padding:5px 8px;">
            <strong style="font-size:10px;text-transform:uppercase;"><?= e(_l('invoice_bill_to')); ?>:</strong>
            <div style="font-size:10.5px;"><?= $tpl['customer']['billing_html']; ?></div>
        </div>
        <div class="db-boxed-cell" style="padding:5px 8px;">
            <strong style="font-size:10px;text-transform:uppercase;"><?= e(_l('ship_to')); ?>:</strong>
            <div style="font-size:10.5px;"><?= $tpl['customer']['shipping_html'] !== '' ? $tpl['customer']['shipping_html'] : $tpl['customer']['billing_html']; ?></div>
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
                <td colspan="4" class="db-inv-text-right"><?= e(_l('invoice_discount')); ?></td>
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
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4"><strong>TOTAL AMOUNT</strong></td>
                <td class="db-inv-text-right"><strong><?= e($t['total_formatted']); ?></strong></td>
            </tr>
            <?php if ($t['show_total_paid']) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4"><strong>RECEIVED AMOUNT</strong></td>
                <td class="db-inv-text-right"><strong><?= e($t['total_paid_formatted']); ?></strong></td>
            </tr>
            <?php } ?>
            <tr class="db-balance-highlight">
                <td></td>
                <td colspan="4"><?= $t['show_amount_due'] ? 'BALANCE TOTAL' : 'GRAND TOTAL'; ?></td>
                <td class="db-inv-text-right"><?= e($t['show_amount_due'] ? $t['amount_due_formatted'] : $t['total_formatted']); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="db-boxed-row">
        <div class="db-boxed-cell" style="flex:1.4 1 0;padding:6px 8px;">
            <?php db_tpl_render_payment_and_notes($tpl, true); ?>
        </div>
        <div class="db-boxed-cell db-inv-text-center" style="flex:0.6 1 0;padding:6px 8px;display:flex;flex-direction:column;justify-content:flex-end;">
            <div style="margin-top:22px;font-size:10px;font-weight:700;"><?= e(_l('authorized_signature_text')); ?><br /><span class="db-inv-muted"><?= e($c['name']); ?></span></div>
        </div>
    </div>
</div>
