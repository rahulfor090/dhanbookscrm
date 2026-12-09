<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('db_pdf_items_rows_html')) {
    function db_pdf_items_rows_html($tpl, $rowBgOdd = '#ffffff', $rowBgEven = '#ffffff', $borderCss = 'border-bottom:1px solid #e2e8f0;', $cellPad = '6px', $fontSize = 9)
    {
        if (empty($tpl['items'])) {
            return '<tr><td colspan="6" align="center" style="color:#64748b;padding:12px;">' . e(_l('no_items_found', 'No items')) . '</td></tr>';
        }

        $html = '';
        foreach ($tpl['items'] as $idx => $item) {
            $bg   = ($idx % 2 === 1) ? $rowBgEven : $rowBgOdd;
            $desc = '<strong>' . e($item['description']) . '</strong>';
            if ($item['long_description'] !== '') {
                $desc .= '<br /><span style="color:#475569;font-size:' . max(7, $fontSize - 1) . 'px;">' . nl2br(e(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $item['long_description'])))) . '</span>';
            }

            $html .= '<tr style="background-color:' . $bg . ';">';
            $html .= '<td width="7%" align="center" style="' . $borderCss . 'padding:' . $cellPad . ';">' . (int) $item['index'] . '</td>';
            $html .= '<td width="41%" align="left" style="' . $borderCss . 'padding:' . $cellPad . ';">' . $desc . '</td>';
            $html .= '<td width="12%" align="right" style="' . $borderCss . 'padding:' . $cellPad . ';">' . e($item['qty_display']) . '</td>';
            $html .= '<td width="14%" align="right" style="' . $borderCss . 'padding:' . $cellPad . ';">' . e($item['rate_formatted']) . '</td>';
            $html .= '<td width="12%" align="right" style="' . $borderCss . 'padding:' . $cellPad . ';">' . e($item['tax_display']) . '</td>';
            $html .= '<td width="14%" align="right" style="' . $borderCss . 'padding:' . $cellPad . ';"><b>' . e($item['amount_formatted']) . '</b></td>';
            $html .= '</tr>';
        }

        return $html;
    }
}

if (!function_exists('db_pdf_summary_rows_html')) {
    function db_pdf_summary_rows_html($tpl, $leftWidth = '65%', $rightWidth = '35%', $highlightBg = '#e5e7eb')
    {
        $t    = $tpl['totals'];
        $html = '<tr><td align="right" width="' . $leftWidth . '"><strong>' . _l('invoice_subtotal') . '</strong></td><td align="right" width="' . $rightWidth . '">' . e($t['subtotal_formatted']) . '</td></tr>';

        if ($t['has_discount']) {
            $lbl = _l('invoice_discount');
            if ($t['discount_is_percent']) {
                $lbl .= ' (' . app_format_number($t['discount_percent'], true) . '%)';
            }
            $html .= '<tr><td align="right" width="' . $leftWidth . '"><strong>' . $lbl . '</strong></td><td align="right" width="' . $rightWidth . '">' . e($t['discount_formatted']) . '</td></tr>';
        }

        foreach ($tpl['taxes'] as $tax) {
            $html .= '<tr><td align="right" width="' . $leftWidth . '"><strong>' . e($tax['taxname']) . ' (' . e(app_format_number($tax['taxrate'])) . '%)</strong></td><td align="right" width="' . $rightWidth . '">' . e($tax['total_tax_formatted']) . '</td></tr>';
        }

        if ($t['has_adjustment']) {
            $html .= '<tr><td align="right" width="' . $leftWidth . '"><strong>' . _l('invoice_adjustment') . '</strong></td><td align="right" width="' . $rightWidth . '">' . e($t['adjustment_formatted']) . '</td></tr>';
        }

        $html .= '<tr style="background-color:' . $highlightBg . ';"><td align="right" width="' . $leftWidth . '"><strong>' . _l('invoice_total') . '</strong></td><td align="right" width="' . $rightWidth . '"><strong>' . e($t['total_formatted']) . '</strong></td></tr>';

        if ($t['show_total_paid']) {
            $html .= '<tr><td align="right" width="' . $leftWidth . '"><strong>' . _l('invoice_total_paid') . '</strong></td><td align="right" width="' . $rightWidth . '">' . e($t['total_paid_formatted']) . '</td></tr>';
        }

        if ($t['show_credits_applied']) {
            $html .= '<tr><td align="right" width="' . $leftWidth . '"><strong>' . _l('applied_credits') . '</strong></td><td align="right" width="' . $rightWidth . '">' . e($t['credits_applied_formatted']) . '</td></tr>';
        }

        if ($t['show_amount_due']) {
            $html .= '<tr style="background-color:' . $highlightBg . ';"><td align="right" width="' . $leftWidth . '"><strong>' . _l('invoice_amount_due') . '</strong></td><td align="right" width="' . $rightWidth . '"><strong>' . e($t['amount_due_formatted']) . '</strong></td></tr>';
        }

        return $html;
    }
}

if (!function_exists('db_pdf_notes_and_payment_html')) {
    function db_pdf_notes_and_payment_html($tpl, $pdf, $compact = false)
    {
        $html = '';

        $visibleModes = [];
        foreach (($tpl['offline_modes'] ?? []) as $mode) {
            if (!empty($mode['show_on_pdf'])) {
                $visibleModes[] = $mode;
            }
        }
        if (!empty($visibleModes)) {
            $html .= '<div style="margin-bottom:6px;"><b>' . e(rtrim(_l('invoice_html_offline_payment'), ': ')) . ':</b><br />';
            foreach ($visibleModes as $mode) {
                $html .= '<b>' . e($mode['name']) . '</b><br />';
                if (!empty($mode['description'])) {
                    $html .= $pdf->fix_editor_html($mode['description']) . '<br />';
                }
            }
            $html .= '</div>';
        }

        if (!empty($tpl['payments']) && !$compact && !empty($tpl['show_tx_pdf'])) {
            $html .= '<div style="margin-bottom:6px;"><b>' . e(rtrim(_l('invoice_received_payments'), ': ')) . ':</b><br />';
            foreach ($tpl['payments'] as $p) {
                $pName = $p['name'] . (!empty($p['paymentmethod']) ? ' - ' . $p['paymentmethod'] : '');
                $html .= '#' . e($p['paymentid']) . ' | ' . e($pName) . ' | ' . e(_d($p['date'])) . ' | <b>' . e(app_format_money($p['amount'], $tpl['currency_name'])) . '</b><br />';
            }
            $html .= '</div>';
        }

        if (!empty($tpl['clientnote'])) {
            $html .= '<div style="margin-bottom:6px;"><b>' . e(rtrim(_l('invoice_note'), ': ')) . ':</b><br />' . $pdf->fix_editor_html($tpl['clientnote']) . '</div>';
        }

        if (!empty($tpl['terms'])) {
            $html .= '<div><b>' . e(rtrim(_l('terms_and_conditions'), ': ')) . ':</b><br />' . $pdf->fix_editor_html($tpl['terms']) . '</div>';
        }

        return $html;
    }
}
