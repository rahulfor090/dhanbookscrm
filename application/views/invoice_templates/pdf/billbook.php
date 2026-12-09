<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_pdf.php';

$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];

$caption = '<table width="100%" cellpadding="2" cellspacing="0" border="0" style="font-size:9.5px;"><tr>'
    . '<td align="left"><b>' . e(_l('invoice')) . ' / BILL OF SUPPLY</b></td>'
    . '<td align="right">' . ($tpl['show_status_pdf'] ? '<span style="color:rgb(' . $tpl['status_color_rgb'] . ');font-weight:bold;">' . e($tpl['status_label']) . '</span>' : '') . '</td>'
    . '</tr></table>';
$pdf->writeHTML($caption, true, false, false, false, '');

$topBox = '<table width="100%" cellpadding="6" cellspacing="0" border="1" style="border-color:#111827;font-size:9px;">'
    . '<tr><td colspan="2" align="center">'
    . '<table width="100%" cellpadding="2" cellspacing="0" border="0"><tr>'
    . '<td width="25%" align="left" valign="middle">' . $c['logo_html'] . '</td>'
    . '<td width="75%" align="center" valign="middle"><b style="font-size:15px;color:#0f172a;">' . e($c['name']) . '</b><br />' . $c['details_html'] . '</td>'
    . '</tr></table></td></tr>'
    . '<tr>'
    . '<td width="52%" valign="top"><b>' . e(_l('invoice_bill_to')) . '</b><br />' . $tpl['customer']['billing_html']
    . ($tpl['customer']['shipping_html'] !== '' ? '<br /><b>' . e(_l('ship_to')) . '</b><br />' . $tpl['customer']['shipping_html'] : '')
    . '</td>'
    . '<td width="48%" valign="top">'
    . '<table width="100%" cellpadding="3" cellspacing="0" border="0" style="font-size:9px;">'
    . '<tr><td><b>' . e(_l('invoice')) . ' No.</b><br />' . e($tpl['invoice_number']) . '</td>'
    . '<td><b>' . e(_l('invoice_data_date')) . '</b><br />' . e($d['date']) . '</td>'
    . '<td><b>' . e(_l('invoice_data_duedate')) . '</b><br />' . e($d['duedate'] ?: '—') . '</td></tr>'
    . '</table>'
    . ($d['sale_agent'] !== '' ? '<br /><b>' . e(_l('sale_agent_string')) . ':</b> ' . e($d['sale_agent']) : '')
    . ($d['project_name'] !== '' ? '<br /><b>' . e(_l('project')) . ':</b> ' . e($d['project_name']) : '')
    . '</td></tr></table>';
$pdf->writeHTML($topBox, true, false, false, false, '');

$itemsHtml = '<table width="100%" cellpadding="5" cellspacing="0" border="1" style="border-color:#111827;font-size:9px;">'
    . '<thead><tr style="background-color:#FDEBD0;font-weight:bold;color:#1f2937;">'
    . '<th width="7%" align="center">S.No.</th>'
    . '<th width="41%" align="left">ITEMS</th>'
    . '<th width="12%" align="right">QUANTITY</th>'
    . '<th width="14%" align="right">RATE/ITEM</th>'
    . '<th width="12%" align="right">TAX</th>'
    . '<th width="14%" align="right">AMOUNT</th>'
    . '</tr></thead><tbody>'
    . db_pdf_items_rows_html($tpl, '#ffffff', '#ffffff', 'border-bottom:1px solid #cbd5e1;', '5px', 9)
    . db_pdf_summary_rows_html($tpl, '86%', '14%', '#FDEBD0')
    . '</tbody></table>';
$pdf->writeHTML($itemsHtml, true, false, false, false, '');

if (!empty($t['total_in_words'])) {
    $pdf->Ln(2);
    $pdf->writeHTML('<table width="100%" cellpadding="5" cellspacing="0" border="1" style="border-color:#111827;font-size:9px;"><tr><td><b>Amount Chargeable (in words):</b> ' . e($t['total_in_words']) . '</td></tr></table>', true, false, false, false, '');
}

$pdf->Ln(2);
$footerTbl = '<table width="100%" cellpadding="6" cellspacing="0" border="1" style="border-color:#111827;font-size:8.5px;"><tr>'
    . '<td width="68%" valign="top">' . db_pdf_notes_and_payment_html($tpl, $pdf, false) . '</td>'
    . '<td width="32%" valign="bottom" align="center"><br /><br /><br /><b>' . e(_l('authorized_signature_text')) . '</b><br />' . e($c['name']) . '</td>'
    . '</tr></table>';
$pdf->writeHTML($footerTbl, true, false, false, false, '');
