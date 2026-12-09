<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_pdf.php';

$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];

// Header: Logo Left | Red Brand & Address Right
$leftHeader  = $c['logo_html'];
$rightHeader = '<span style="font-size:10px;font-weight:bold;color:#334155;text-transform:uppercase;">' . e(_l('invoice_pdf_heading')) . '</span>';
if ($tpl['show_status_pdf']) {
    $rightHeader .= ' &nbsp;<span style="font-size:9px;font-weight:bold;color:rgb(' . $tpl['status_color_rgb'] . ');text-transform:uppercase;">[' . e($tpl['status_label']) . ']</span>';
}
$rightHeader .= '<br /><span style="font-size:20px;font-weight:bold;color:#D31B1B;">' . e($c['name']) . '</span>'
    . ($c['details_html'] !== '' ? '<br /><span style="font-size:9px;color:#334155;">' . $c['details_html'] . '</span>' : '');

$headerTable = '<table width="100%" cellpadding="2" cellspacing="0" border="0"><tr>'
    . '<td width="35%" valign="top" align="left">' . $leftHeader . '</td>'
    . '<td width="65%" valign="top" align="right">' . $rightHeader . '</td>'
    . '</tr></table>';
$pdf->writeHTML($headerTable, true, false, false, false, '');

// Red Rule + Gray Meta Bar
$metaHtml = '<table width="100%" cellpadding="7" cellspacing="0" border="0">'
    . '<tr style="background-color:#E5E7EB;font-size:10px;color:#111827;">'
    . '<td width="34%" align="left" style="border-top:3px solid #D31B1B;"><b>' . e(_l('invoice')) . ' #:</b> ' . e($tpl['invoice_number']) . '</td>'
    . '<td width="33%" align="center" style="border-top:3px solid #D31B1B;"><b>' . e(_l('invoice_data_date')) . '</b> ' . e($d['date']) . '</td>'
    . '<td width="33%" align="right" style="border-top:3px solid #D31B1B;">' . ($d['duedate'] !== '' ? '<b>' . e(_l('invoice_data_duedate')) . '</b> ' . e($d['duedate']) : '') . '</td>'
    . '</tr></table>';
$pdf->writeHTML($metaHtml, true, false, false, false, '');
$pdf->Ln(3);

// 3-Column Bill To / Ship To / Details
$extraDetails = '';
if ($d['sale_agent'] !== '') {
    $extraDetails .= '<b>' . e(_l('sale_agent_string')) . ':</b> ' . e($d['sale_agent']) . '<br />';
}
if ($d['project_name'] !== '') {
    $extraDetails .= '<b>' . e(_l('project')) . ':</b> ' . e($d['project_name']) . '<br />';
}
foreach ($d['custom_fields'] as $cf) {
    $extraDetails .= '<b>' . e($cf['name']) . ':</b> ' . $cf['value'] . '<br />';
}

$addrHtml = '<table width="100%" cellpadding="4" cellspacing="0" border="0" style="font-size:9.5px;color:#334155;"><tr>'
    . '<td width="36%" valign="top"><b style="color:#111827;text-transform:uppercase;">' . e(_l('invoice_bill_to')) . '</b><br />' . $tpl['customer']['billing_html'] . '</td>'
    . '<td width="34%" valign="top">' . ($tpl['customer']['shipping_html'] !== '' ? '<b style="color:#111827;text-transform:uppercase;">' . e(_l('ship_to')) . '</b><br />' . $tpl['customer']['shipping_html'] : '') . '</td>'
    . '<td width="30%" valign="top">' . $extraDetails . '</td>'
    . '</tr></table>';
$pdf->writeHTML($addrHtml, true, false, false, false, '');
$pdf->Ln(3);

// Items Table with Red Top & Bottom Rules
$itemsHtml = '<table width="100%" cellpadding="6" cellspacing="0" border="0" style="font-size:9.5px;">'
    . '<thead>'
    . '<tr style="font-weight:bold;color:#111827;">'
    . '<th width="7%" align="center" style="border-top:2.5px solid #D31B1B;border-bottom:1px solid #cbd5e1;">#</th>'
    . '<th width="41%" align="left" style="border-top:2.5px solid #D31B1B;border-bottom:1px solid #cbd5e1;">' . e(_l('invoice_table_item_heading')) . '</th>'
    . '<th width="12%" align="right" style="border-top:2.5px solid #D31B1B;border-bottom:1px solid #cbd5e1;">' . e($tpl['qty_heading']) . '</th>'
    . '<th width="14%" align="right" style="border-top:2.5px solid #D31B1B;border-bottom:1px solid #cbd5e1;">' . e(_l('invoice_table_rate_heading')) . '</th>'
    . '<th width="12%" align="right" style="border-top:2.5px solid #D31B1B;border-bottom:1px solid #cbd5e1;">' . e(_l('invoice_table_tax_heading')) . '</th>'
    . '<th width="14%" align="right" style="border-top:2.5px solid #D31B1B;border-bottom:1px solid #cbd5e1;">' . e(_l('invoice_table_amount_heading')) . '</th>'
    . '</tr></thead><tbody>'
    . db_pdf_items_rows_html($tpl, '#ffffff', '#ffffff', 'border-bottom:1px solid #e5e7eb;', '6px', 9)
    . '</tbody><tfoot>'
    . '<tr style="background-color:#f1f5f9;font-weight:bold;">'
    . '<td colspan="5" align="right" style="border-bottom:2.5px solid #D31B1B;">' . e(_l('invoice_subtotal')) . '</td>'
    . '<td align="right" style="border-bottom:2.5px solid #D31B1B;">' . e($t['subtotal_formatted']) . '</td>'
    . '</tr>'
    . '</tfoot></table>';
$pdf->writeHTML($itemsHtml, true, false, false, false, '');
$pdf->Ln(4);

// Footer Split: Left (Notes/Terms/Payments) | Right (Summary & Words)
$leftFooter  = db_pdf_notes_and_payment_html($tpl, $pdf, false);
$rightFooter = '<table width="100%" cellpadding="4" cellspacing="0" border="0" style="font-size:9.5px;">'
    . db_pdf_summary_rows_html($tpl, '58%', '42%', '#f1f5f9')
    . '</table>';

if (!empty($t['total_in_words'])) {
    $rightFooter .= '<br /><div style="text-align:right;font-size:9px;color:#334155;"><b>' . e(_l('num_word')) . ':</b> ' . e($t['total_in_words']) . '</div>';
}

$footerTable = '<table width="100%" cellpadding="4" cellspacing="0" border="0"><tr>'
    . '<td width="54%" valign="top" style="font-size:9px;">' . $leftFooter . '</td>'
    . '<td width="46%" valign="top">' . $rightFooter . '</td>'
    . '</tr></table>';
$pdf->writeHTML($footerTable, true, false, false, false, '');
