<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_pdf.php';

$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];

$dimensions        = $pdf->getPageDimensions();
$info_right_column = '';
$info_left_column  = '';

$info_right_column .= '<span style="font-weight:bold;font-size:27px;">' . _l('invoice_pdf_heading') . '</span><br />';
$info_right_column .= '<b style="color:#4e4e4e;"># ' . e($tpl['invoice_number']) . '</b>';

if ($tpl['show_status_pdf']) {
    $info_right_column .= '<br /><span style="color:rgb(' . $tpl['status_color_rgb'] . ');text-transform:uppercase;">' . e($tpl['status_label']) . '</span>';
}

if (!empty($tpl['pay_online_url'])) {
    $info_right_column .= ' - <a style="color:#84c529;text-decoration:none;text-transform:uppercase;" href="' . e($tpl['pay_online_url']) . '">' . _l('view_invoice_pdf_link_pay') . '</a>';
}

$info_left_column .= $c['logo_html'];
pdf_multi_row($info_left_column, $info_right_column, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);
$pdf->ln(10);

$organization_info = '<div style="color:#424242;">' . $c['formatted_html'] . '</div>';

$invoice_info  = '<b>' . _l('invoice_bill_to') . ':</b>';
$invoice_info .= '<div style="color:#424242;">' . $tpl['customer']['billing_html'] . '</div>';

if ($tpl['customer']['shipping_html'] !== '') {
    $invoice_info .= '<br /><b>' . _l('ship_to') . ':</b>';
    $invoice_info .= '<div style="color:#424242;">' . $tpl['customer']['shipping_html'] . '</div>';
}

$invoice_info .= '<br />' . _l('invoice_data_date') . ' ' . e($d['date']) . '<br />';
if ($d['duedate'] !== '') {
    $invoice_info .= _l('invoice_data_duedate') . ' ' . e($d['duedate']) . '<br />';
}
if ($d['sale_agent'] !== '') {
    $invoice_info .= _l('sale_agent_string') . ': ' . e($d['sale_agent']) . '<br />';
}
if ($d['project_name'] !== '') {
    $invoice_info .= _l('project') . ': ' . e($d['project_name']) . '<br />';
}
foreach ($d['custom_fields'] as $cf) {
    $invoice_info .= e($cf['name']) . ': ' . $cf['value'] . '<br />';
}

$left_info  = $swap == '1' ? $invoice_info : $organization_info;
$right_info = $swap == '1' ? $organization_info : $invoice_info;

pdf_multi_row($left_info, $right_info, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);
$pdf->Ln(hooks()->apply_filters('pdf_info_and_table_separator', 6));

if (empty($invoice->is_live_preview) && !empty($invoice->id)) {
    $items   = get_items_table_data($invoice, 'invoice', 'pdf');
    $tblhtml = $items->table();
} else {
    $tblhtml = '<table width="100%" bgcolor="#fff" cellspacing="0" cellpadding="8" style="font-size:' . ($font_size + 2) . 'px;">'
        . '<thead><tr height="30" bgcolor="' . e(get_option('pdf_table_heading_color')) . '" style="color:' . e(get_option('pdf_table_heading_text_color')) . ';font-weight:bold;">'
        . '<th width="7%" align="center">#</th>'
        . '<th width="41%" align="left">' . e(_l('invoice_table_item_heading')) . '</th>'
        . '<th width="12%" align="right">' . e($tpl['qty_heading']) . '</th>'
        . '<th width="14%" align="right">' . e(_l('invoice_table_rate_heading')) . '</th>'
        . '<th width="12%" align="right">' . e(_l('invoice_table_tax_heading')) . '</th>'
        . '<th width="14%" align="right">' . e(_l('invoice_table_amount_heading')) . '</th>'
        . '</tr></thead><tbody>'
        . db_pdf_items_rows_html($tpl, '#ffffff', '#ffffff', 'border-bottom:1px solid #f0f0f0;', '6px', $font_size)
        . '</tbody></table>';
}

$pdf->writeHTML($tblhtml, true, false, false, false, '');
$pdf->Ln(8);

$tbltotal = '<table cellpadding="6" style="font-size:' . ($font_size + 4) . 'px">'
    . db_pdf_summary_rows_html($tpl, '85%', '15%', '#e5e7eb')
    . '</table>';
$pdf->writeHTML($tbltotal, true, false, false, false, '');

if ($t['show_words']) {
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->writeHTMLCell('', '', '', '', _l('num_word') . ': ' . $t['total_in_words'], 0, 1, false, true, 'C', true);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(4);
}

if (!empty($tpl['payments']) && $tpl['show_tx_pdf']) {
    $pdf->Ln(4);
    $border = 'border-bottom-color:#000000;border-bottom-width:1px;border-bottom-style:solid;';
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('invoice_received_payments') . ':', 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(4);
    $tblhtml = '<table width="100%" bgcolor="#fff" cellspacing="0" cellpadding="5" border="0">
        <tr height="20" style="color:#000;border:1px solid #000;">
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_number_heading') . '</th>
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_mode_heading') . '</th>
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_date_heading') . '</th>
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_amount_heading') . '</th>
    </tr><tbody>';
    foreach ($tpl['payments'] as $payment) {
        $payment_name = $payment['name'] . (!empty($payment['paymentmethod']) ? ' - ' . $payment['paymentmethod'] : '');
        $tblhtml .= '<tr><td>' . e($payment['paymentid']) . '</td><td>' . e($payment_name) . '</td><td>' . e(_d($payment['date'])) . '</td><td>' . e(app_format_money($payment['amount'], $tpl['currency_name'])) . '</td></tr>';
    }
    $tblhtml .= '</tbody></table>';
    $pdf->writeHTML($tblhtml, true, false, false, false, '');
}

if (!empty($tpl['offline_modes'])) {
    $hasShowPdf = false;
    foreach ($tpl['offline_modes'] as $mode) {
        if (!empty($mode['show_on_pdf'])) {
            $hasShowPdf = true;
            break;
        }
    }
    if ($hasShowPdf) {
        $pdf->Ln(4);
        $pdf->SetFont($font_name, 'B', $font_size);
        $pdf->Cell(0, 0, _l('invoice_html_offline_payment') . ':', 0, 1, 'L', 0, '', 0);
        $pdf->SetFont($font_name, '', $font_size);
        foreach ($tpl['offline_modes'] as $mode) {
            if (!empty($mode['show_on_pdf'])) {
                $pdf->Ln(1);
                $pdf->Cell(0, 0, $mode['name'], 0, 1, 'L', 0, '', 0);
                $pdf->Ln(2);
                $pdf->writeHTMLCell('', '', '', '', $mode['description'], 0, 1, false, true, 'L', true);
            }
        }
    }
}

if (!empty($tpl['clientnote'])) {
    $pdf->Ln(4);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('invoice_note'), 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', $pdf->fix_editor_html($tpl['clientnote']), 0, 1, false, true, 'L', true);
}

if (!empty($tpl['terms'])) {
    $pdf->Ln(4);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('terms_and_conditions') . ':', 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', $pdf->fix_editor_html($tpl['terms']), 0, 1, false, true, 'L', true);
}
