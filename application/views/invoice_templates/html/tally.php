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
                <div class="db-tally-company"><?= e($c['name']); ?></div>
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
                <div class="db-boxed-meta-item">
                    <div class="db-boxed-meta-label"><?= e(_l('sale_agent_string')); ?></div>
                    <div class="db-boxed-meta-val"><?= e($d['sale_agent'] !== '' ? $d['sale_agent'] : '—'); ?></div>
                </div>
                <div class="db-boxed-meta-item">
                    <div class="db-boxed-meta-label"><?= e(_l('project')); ?></div>
                    <div class="db-boxed-meta-val"><?= e($d['project_name'] !== '' ? $d['project_name'] : '—'); ?></div>
                </div>
                <div class="db-boxed-meta-item">
                    <div class="db-boxed-meta-label"><?= e(_l('invoice_add_edit_currency')); ?></div>
                    <div class="db-boxed-meta-val"><?= e($tpl['currency_name'] ?: '—'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="db-boxed-row">
        <div class="db-boxed-cell">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:4px;"><?= e(_l('invoice_bill_to')); ?></div>
            <div><?= $tpl['customer']['billing_html']; ?></div>
        </div>
        <div class="db-boxed-cell">
            <?php if ($tpl['customer']['shipping_html'] !== '') { ?>
                <div style="font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:4px;"><?= e(_l('ship_to')); ?></div>
                <div><?= $tpl['customer']['shipping_html']; ?></div>
            <?php } elseif (!empty($d['custom_fields'])) { ?>
                <div style="font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:4px;"><?= e(_l('custom_fields', 'Additional Details')); ?></div>
                <?php foreach ($d['custom_fields'] as $cf) { ?>
                    <div><strong><?= e($cf['name']); ?>:</strong> <?= $cf['value']; ?></div>
                <?php } ?>
            <?php } else { ?>
                <div style="font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:4px;"><?= e(_l('ship_to')); ?></div>
                <div class="db-inv-muted"><?= $tpl['customer']['billing_html']; ?></div>
            <?php } ?>
        </div>
    </div>

    <table class="db-inv-table db-boxed-table">
        <thead>
            <tr>
                <th width="7%" class="db-inv-text-center">S.No.</th>
                <th width="41%"><?= e(_l('invoice_table_item_heading')); ?></th>
                <th width="12%" class="db-inv-text-right"><?= e($tpl['qty_heading']); ?></th>
                <th width="14%" class="db-inv-text-right"><?= e(_l('invoice_table_rate_heading')); ?></th>
                <th width="12%" class="db-inv-text-right"><?= e(_l('invoice_table_tax_heading')); ?></th>
                <th width="14%" class="db-inv-text-right"><?= e(_l('invoice_table_amount_heading')); ?></th>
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
                <td colspan="4" class="db-inv-text-right"><?= e(_l('invoice_total')); ?></td>
                <td class="db-inv-text-right"><?= e($t['total_formatted']); ?></td>
            </tr>
            <?php if ($t['show_total_paid']) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4" class="db-inv-text-right"><?= e(_l('invoice_total_paid')); ?></td>
                <td class="db-inv-text-right"><?= e($t['total_paid_formatted']); ?></td>
            </tr>
            <?php } ?>
            <?php if ($t['show_amount_due']) { ?>
            <tr class="db-sub-row">
                <td></td>
                <td colspan="4" class="db-inv-text-right"><strong><?= e(_l('invoice_amount_due')); ?></strong></td>
                <td class="db-inv-text-right"><strong><?= e($t['amount_due_formatted']); ?></strong></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <?php if (!empty($t['total_in_words'])) { ?>
    <div class="db-boxed-row">
        <div class="db-boxed-cell">
            <span class="db-inv-muted" style="font-size:11px;"><?= e(_l('num_word')); ?>:</span>
            <strong><?= e($t['total_in_words']); ?></strong>
        </div>
    </div>
    <?php } ?>

    <div class="db-boxed-row">
        <div class="db-boxed-cell" style="flex:1.5 1 0;">
            <?php db_tpl_render_payment_and_notes($tpl, false); ?>
        </div>
        <div class="db-boxed-cell db-inv-text-right" style="flex:0.8 1 0;display:flex;flex-direction:column;justify-content:space-between;">
            <div style="font-size:11.5px;font-weight:700;">for <?= e($c['name']); ?></div>
            <div style="margin-top:36px;font-size:11px;font-weight:700;"><?= e(_l('authorized_signature_text')); ?></div>
        </div>
    </div>
</div>
