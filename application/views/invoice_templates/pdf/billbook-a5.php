<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_pdf.php';

$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];

$caption = '<table width="100%" cellpadding="1" cellspacing="0" border="0" style="font-size:8px;"><tr>'
    . '<td align="left"><b>BILL OF SUPPLY / ' . e(_l('invoice')) . ' (A5)</b></td>'
    . '<td align="right">' . ($tpl['show_status_pdf'] ? '<span style="color:rgb(' . $tpl['status_color_rgb'] . ');font-weight:bold;">' . e($tpl['status_label']) . '</span>' : '') . '</td>'
    . '</tr></table>';
$pdf->writeHTML($caption, true, false, false, false, '');

$topBox = '<table width="100%" cellpadding="4" cellspacing="0" border="1" style="border-color:#111827;font-size:7.8px;">'
    . '<tr><td colspan="2">'
    . '<table width="100%" cellpadding="1" cellspacing="0" border="0"><tr>'
    . '<td width="22%" align="left" valign="middle">' . $c['logo_html'] . '</td>'
    . '<td width="78%" align="center" valign="middle"><b style="font-size:12px;color:#B45309;">' . e($c['name']) . '</b><br />' . $c['details_html'] . '</td>'
    . '</tr></table></td></tr>'
    . '<tr>'
    . '<td width="52%" valign="top"><b>' . e(_l('invoice_bill_to')) . ':</b> ' . $tpl['customer']['billing_html'] . '</td>'
    . '<td width="48%" valign="top">'
    . '<table width="100%" cellpadding="2" cellspacing="0" border="0" style="font-size:7.8px;">'
    . '<tr><td><b>' . e(_l('invoice')) . ' No.</b><br />' . e($tpl['invoice_number']) . '</td>'
    . '<td><b>' . e(_l('invoice_data_date')) . '</b><br />' . e($d['date']) . '</td>'
    . '<td><b>' . e(_l('invoice_data_duedate')) . '</b><br />' . e($d['duedate'] ?: '—') . '</td></tr>'
    . '</table></td></tr></table>';
$pdf->writeHTML($topBox, true, false, false, false, '');

$itemsHtml = '<table width="100%" cellpadding="3.5" cellspacing="0" border="1" style="border-color:#111827;font-size:7.8px;">'
    . '<thead><tr style="background-color:#FDEBD0;font-weight:bold;color:#1f2937;">'
    . '<th width="7%" align="center">S.No.</th>'
    . '<th width="41%" align="left">ITEMS</th>'
    . '<th width="12%" align="right">QTY.</th>'
    . '<th width="14%" align="right">RATE/ITEM</th>'
    . '<th width="12%" align="right">TAX</th>'
    . '<th width="14%" align="right">AMOUNT</th>'
    . '</tr></thead><tbody>'
    . db_pdf_items_rows_html($tpl, '#ffffff', '#ffffff', 'border-bottom:1px solid #cbd5e1;', '3.5px', 7.5)
    . db_pdf_summary_rows_html($tpl, '86%', '14%', '#FDEBD0')
    . '</tbody></table>';
$pdf->writeHTML($itemsHtml, true, false, false, false, '');

$footerTbl = '<table width="100%" cellpadding="4" cellspacing="0" border="1" style="border-color:#111827;font-size:7.5px;"><tr>'
    . '<td width="70%" valign="top">' . db_pdf_notes_and_payment_html($tpl, $pdf, true) . '</td>'
    . '<td width="30%" valign="bottom" align="center"><br /><br /><b>' . e(_l('authorized_signature_text')) . '</b><br />' . e($c['name']) . '</td>'
    . '</tr></table>';
$pdf->writeHTML($footerTbl, true, false, false, false, '');
