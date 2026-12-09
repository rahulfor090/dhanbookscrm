<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('db_tpl_render_items_rows')) {
    function db_tpl_render_items_rows($tpl, $colspan = 6)
    {
        if (empty($tpl['items'])) {
            echo '<tr><td colspan="' . (int) $colspan . '" class="db-inv-empty-row">' . e(_l('no_items_found', 'No items added yet')) . '</td></tr>';
            return;
        }
        foreach ($tpl['items'] as $item) {
            echo '<tr>';
            echo '<td class="db-inv-text-center">' . (int) $item['index'] . '</td>';
            echo '<td>';
            if ($item['description'] !== '') {
                echo '<strong>' . e($item['description']) . '</strong>';
            }
            if ($item['long_description'] !== '') {
                echo '<div class="db-inv-item-desc">' . process_text_content_for_display($item['long_description']) . '</div>';
            }
            echo '</td>';
            echo '<td class="db-inv-text-right">' . e($item['qty_display']) . '</td>';
            echo '<td class="db-inv-text-right">' . e($item['rate_formatted']) . '</td>';
            echo '<td class="db-inv-text-right">' . e($item['tax_display']) . '</td>';
            echo '<td class="db-inv-text-right"><strong>' . e($item['amount_formatted']) . '</strong></td>';
            echo '</tr>';
        }
    }
}

if (!function_exists('db_tpl_render_summary_rows')) {
    function db_tpl_render_summary_rows($tpl, $grandRowClass = 'is-grand')
    {
        $t = $tpl['totals'];
        ?>
        <tr>
            <td class="db-inv-muted"><?= _l('invoice_subtotal'); ?></td>
            <td class="db-inv-text-right"><?= e($t['subtotal_formatted']); ?></td>
        </tr>
        <?php if ($t['has_discount']) { ?>
        <tr>
            <td class="db-inv-muted">
                <?= _l('invoice_discount'); ?>
                <?php if ($t['discount_is_percent']) { ?>
                    (<?= e(app_format_number($t['discount_percent'], true)); ?>%)
                <?php } ?>
            </td>
            <td class="db-inv-text-right"><?= e($t['discount_formatted']); ?></td>
        </tr>
        <?php } ?>
        <?php foreach ($tpl['taxes'] as $tax) { ?>
        <tr>
            <td class="db-inv-muted"><?= e($tax['taxname']); ?> (<?= e(app_format_number($tax['taxrate'])); ?>%)</td>
            <td class="db-inv-text-right"><?= e($tax['total_tax_formatted']); ?></td>
        </tr>
        <?php } ?>
        <?php if ($t['has_adjustment']) { ?>
        <tr>
            <td class="db-inv-muted"><?= _l('invoice_adjustment'); ?></td>
            <td class="db-inv-text-right"><?= e($t['adjustment_formatted']); ?></td>
        </tr>
        <?php } ?>
        <tr class="<?= e($grandRowClass); ?>">
            <td><?= _l('invoice_total'); ?></td>
            <td class="db-inv-text-right"><?= e($t['total_formatted']); ?></td>
        </tr>
        <?php if ($t['show_total_paid']) { ?>
        <tr>
            <td class="db-inv-muted"><?= _l('invoice_total_paid'); ?></td>
            <td class="db-inv-text-right"><?= e($t['total_paid_formatted']); ?></td>
        </tr>
        <?php } ?>
        <?php if ($t['show_credits_applied']) { ?>
        <tr>
            <td class="db-inv-muted"><?= _l('applied_credits'); ?></td>
            <td class="db-inv-text-right"><?= e($t['credits_applied_formatted']); ?></td>
        </tr>
        <?php } ?>
        <?php if ($t['show_amount_due']) { ?>
        <tr>
            <td><strong><?= _l('invoice_amount_due'); ?></strong></td>
            <td class="db-inv-text-right"><strong><?= e($t['amount_due_formatted']); ?></strong></td>
        </tr>
        <?php } ?>
        <?php
    }
}

if (!function_exists('db_tpl_render_payment_and_notes')) {
    function db_tpl_render_payment_and_notes($tpl, $compact = false)
    {
        if (!empty($tpl['offline_modes'])) {
            echo '<div class="db-tpl-block" style="margin-bottom:' . ($compact ? '5px' : '10px') . ';">';
            echo '<div style="font-weight:700;text-transform:uppercase;font-size:' . ($compact ? '10px' : '11px') . ';margin-bottom:3px;">' . e(_l('invoice_html_offline_payment')) . '</div>';
            foreach ($tpl['offline_modes'] as $mode) {
                echo '<div style="margin-bottom:4px;"><strong>' . e($mode['name']) . '</strong>';
                if (!empty($mode['description'])) {
                    echo '<div class="db-inv-muted" style="font-size:' . ($compact ? '10px' : '11px') . ';">' . process_text_content_for_display($mode['description']) . '</div>';
                }
                echo '</div>';
            }
            echo '</div>';
        }

        if (!empty($tpl['payments']) && !$compact) {
            echo '<div class="db-tpl-block" style="margin-bottom:10px;">';
            echo '<div style="font-weight:700;text-transform:uppercase;font-size:11px;margin-bottom:4px;">' . e(_l('invoice_received_payments')) . '</div>';
            foreach ($tpl['payments'] as $p) {
                $pName = $p['name'] . (!empty($p['paymentmethod']) ? ' - ' . $p['paymentmethod'] : '');
                echo '<div style="font-size:11px;display:flex;justify-content:space-between;gap:8px;border-bottom:1px dashed #e2e8f0;padding:2px 0;">';
                echo '<span>#' . e($p['paymentid']) . ' (' . e($pName) . ' · ' . e(_d($p['date'])) . ')</span>';
                echo '<strong>' . e(app_format_money($p['amount'], $tpl['currency_name'])) . '</strong>';
                echo '</div>';
            }
            echo '</div>';
        }

        if (!empty($tpl['clientnote'])) {
            echo '<div style="margin-bottom:' . ($compact ? '5px' : '10px') . ';">';
            echo '<div style="font-weight:700;text-transform:uppercase;font-size:' . ($compact ? '10px' : '11px') . ';margin-bottom:2px;">' . e(_l('invoice_note')) . '</div>';
            echo '<div class="db-inv-muted" style="font-size:' . ($compact ? '10px' : '11.5px') . ';">' . process_text_content_for_display($tpl['clientnote']) . '</div>';
            echo '</div>';
        }

        if (!empty($tpl['terms'])) {
            echo '<div>';
            echo '<div style="font-weight:700;text-transform:uppercase;font-size:' . ($compact ? '10px' : '11px') . ';margin-bottom:2px;">' . e(_l('terms_and_conditions')) . '</div>';
            echo '<div class="db-inv-muted" style="font-size:' . ($compact ? '10px' : '11.5px') . ';">' . process_text_content_for_display($tpl['terms']) . '</div>';
            echo '</div>';
        }
    }
}
