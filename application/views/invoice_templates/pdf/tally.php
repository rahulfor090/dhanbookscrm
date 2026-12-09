<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_pdf.php';

$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];

$caption = '<table width="100%" cellpadding="2" cellspacing="0" border="0" style="font-size:9.5px;"><tr>'
    . '<td align="left"><b>' . e(_l('invoice_pdf_heading')) . '</b></td>'
    . '<td align="right">' . ($tpl['show_status_pdf'] ? '<span style="color:rgb(' . $tpl['status_color_rgb'] . ');font-weight:bold;">' . e($tpl['status_label']) . '</span>' : '') . '</td>'
    . '</tr></table>';
$pdf->writeHTML($caption, true, false, false, false, '');

$metaGrid = '<table width="100%" cellpadding="5" cellspacing="0" border="1" style="border-color:#1e293b;font-size:9px;">'
    . '<tr>'
    . '<td width="55%" rowspan="2" valign="top">'
    . ($c['logo_html'] !== '' ? $c['logo_html'] . '<br />' : '')
    . '<b style="font-size:13px;color:#0f172a;">' . e($c['name']) . '</b><br />' . $c['details_html']
    . '</td>'
    . '<td width="22.5%"><b>' . e(_l('invoice')) . ' No.</b><br />' . e($tpl['invoice_number']) . '</td>'
    . '<td width="22.5%"><b>' . e(_l('invoice_data_date')) . '</b><br />' . e($d['date']) . '</td>'
    . '</tr><tr>'
    . '<td><b>' . e(_l('invoice_data_duedate')) . '</b><br />' . e($d['duedate'] !== '' ? $d['duedate'] : '—') . '</td>'
    . '<td><b>' . e(_l('invoice_add_edit_currency')) . '</b><br />' . e($tpl['currency_name'] ?: '—') . '</td>'
    . '</tr>'
    . '<tr>'
    . '<td valign="top"><b>' . e(_l('invoice_bill_to')) . '</b><br />' . $tpl['customer']['billing_html'] . '</td>'
    . '<td colspan="2" valign="top">'
    . ($tpl['customer']['shipping_html'] !== '' ? '<b>' . e(_l('ship_to')) . '</b><br />' . $tpl['customer']['shipping_html'] : '<b>' . e(_l('sale_agent_string')) . ':</b> ' . e($d['sale_agent'] ?: '—') . '<br /><b>' . e(_l('project')) . ':</b> ' . e($d['project_name'] ?: '—'))
    . '</td>'
    . '</tr></table>';
$pdf->writeHTML($metaGrid, true, false, false, false, '');

$itemsHtml = '<table width="100%" cellpadding="5" cellspacing="0" border="1" style="border-color:#1e293b;font-size:9px;">'
    . '<thead><tr style="background-color:#f3f4f6;font-weight:bold;color:#111827;">'
    . '<th width="7%" align="center">S.No.</th>'
    . '<th width="41%" align="left">' . e(_l('invoice_table_item_heading')) . '</th>'
    . '<th width="12%" align="right">' . e($tpl['qty_heading']) . '</th>'
    . '<th width="14%" align="right">' . e(_l('invoice_table_rate_heading')) . '</th>'
    . '<th width="12%" align="right">' . e(_l('invoice_table_tax_heading')) . '</th>'
    . '<th width="14%" align="right">' . e(_l('invoice_table_amount_heading')) . '</th>'
    . '</tr></thead><tbody>'
    . db_pdf_items_rows_html($tpl, '#ffffff', '#ffffff', 'border-bottom:1px solid #cbd5e1;', '5px', 9)
    . db_pdf_summary_rows_html($tpl, '86%', '14%', '#f3f4f6')
    . '</tbody></table>';
$pdf->writeHTML($itemsHtml, true, false, false, false, '');

if (!empty($t['total_in_words'])) {
    $wordsHtml = '<table width="100%" cellpadding="5" cellspacing="0" border="1" style="border-color:#1e293b;font-size:9px;"><tr><td><b>' . e(_l('num_word')) . ':</b> ' . e($t['total_in_words']) . '</td></tr></table>';
    $pdf->writeHTML($wordsHtml, true, false, false, false, '');
}

$footerBox = '<table width="100%" cellpadding="6" cellspacing="0" border="1" style="border-color:#1e293b;font-size:8.5px;"><tr>'
    . '<td width="65%" valign="top">' . db_pdf_notes_and_payment_html($tpl, $pdf, false) . '</td>'
    . '<td width="35%" valign="bottom" align="right"><b>for ' . e($c['name']) . '</b><br /><br /><br /><b>' . e(_l('authorized_signature_text')) . '</b></td>'
    . '</tr></table>';
$pdf->writeHTML($footerBox, true, false, false, false, '');
