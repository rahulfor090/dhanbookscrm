<?php
defined('BASEPATH') or exit('No direct script access allowed');
include_once __DIR__ . '/_shared_pdf.php';

$c = $tpl['company'];
$d = $tpl['dates'];
$t = $tpl['totals'];

$leftHeader = ($c['logo_html'] !== '' ? $c['logo_html'] . '<br />' : '')
    . '<b style="font-size:15px;color:#0f172a;">' . e($c['name']) . '</b><br />'
    . '<span style="font-size:9px;color:#64748b;">' . $c['details_html'] . '</span>';

$rightHeader = '<span style="font-size:18px;font-weight:bold;color:#0f172a;">' . e(_l('invoice_pdf_heading')) . '</span><br />'
    . '<span style="font-size:9.5px;color:#334155;">'
    . '<b>' . e(_l('invoice')) . ' #:</b> ' . e($tpl['invoice_number']) . '<br />'
    . '<b>' . e(_l('invoice_data_date')) . '</b> ' . e($d['date']) . '<br />'
    . ($d['duedate'] !== '' ? '<b>' . e(_l('invoice_data_duedate')) . '</b> ' . e($d['duedate']) . '<br />' : '')
    . ($d['sale_agent'] !== '' ? '<b>' . e(_l('sale_agent_string')) . ':</b> ' . e($d['sale_agent']) . '<br />' : '')
    . ($d['project_name'] !== '' ? '<b>' . e(_l('project')) . ':</b> ' . e($d['project_name']) . '<br />' : '')
    . ($tpl['show_status_pdf'] ? '<span style="color:rgb(' . $tpl['status_color_rgb'] . ');font-weight:bold;text-transform:uppercase;">' . e($tpl['status_label']) . '</span>' : '')
    . '</span>';

$headerTable = '<table width="100%" cellpadding="3" cellspacing="0" border="0"><tr>'
    . '<td width="55%" valign="top" align="left">' . $leftHeader . '</td>'
    . '<td width="45%" valign="top" align="right">' . $rightHeader . '</td>'
    . '</tr></table>';
$pdf->writeHTML($headerTable, true, false, false, false, '');
$pdf->Ln(4);

$addrTable = '<table width="100%" cellpadding="4" cellspacing="0" border="0" style="font-size:9.5px;color:#334155;"><tr>'
    . '<td width="50%" valign="top"><span style="background-color:#EAECEE;color:#334155;font-weight:bold;font-size:8.5px;">&nbsp;&nbsp;' . e(strtoupper(_l('invoice_bill_to'))) . '&nbsp;&nbsp;</span><br /><br />' . $tpl['customer']['billing_html'] . '</td>'
    . '<td width="50%" valign="top">' . ($tpl['customer']['shipping_html'] !== '' ? '<span style="background-color:#EAECEE;color:#334155;font-weight:bold;font-size:8.5px;">&nbsp;&nbsp;' . e(strtoupper(_l('ship_to'))) . '&nbsp;&nbsp;</span><br /><br />' . $tpl['customer']['shipping_html'] : '') . '</td>'
    . '</tr></table>';
$pdf->writeHTML($addrTable, true, false, false, false, '');
$pdf->Ln(4);

$itemsHtml = '<table width="100%" cellpadding="6" cellspacing="0" border="0" style="font-size:9.5px;">'
    . '<thead><tr style="background-color:#EAECEE;font-weight:bold;color:#334155;">'
    . '<th width="7%" align="center">#</th>'
    . '<th width="41%" align="left">ITEM</th>'
    . '<th width="12%" align="right">' . e($tpl['qty_heading']) . '</th>'
    . '<th width="14%" align="right">RATE/ITEM</th>'
    . '<th width="12%" align="right">TAX</th>'
    . '<th width="14%" align="right">AMOUNT</th>'
    . '</tr></thead><tbody>'
    . db_pdf_items_rows_html($tpl, '#ffffff', '#ffffff', 'border-bottom:1px solid #f1f5f9;', '6px', 9)
    . '</tbody><tfoot>'
    . '<tr style="background-color:#EAECEE;font-weight:bold;">'
    . '<td colspan="5" align="right">' . e(_l('invoice_subtotal')) . '</td>'
    . '<td align="right">' . e($t['subtotal_formatted']) . '</td>'
    . '</tr></tfoot></table>';
$pdf->writeHTML($itemsHtml, true, false, false, false, '');
$pdf->Ln(5);

$leftFooter  = db_pdf_notes_and_payment_html($tpl, $pdf, false);
if (!empty($t['total_in_words'])) {
    $leftFooter .= '<br /><div style="font-size:9px;"><b>' . e(_l('num_word')) . ':</b> ' . e($t['total_in_words']) . '</div>';
}
$rightFooter = '<table width="100%" cellpadding="4" cellspacing="0" border="0" style="font-size:9.5px;">'
    . db_pdf_summary_rows_html($tpl, '58%', '42%', '#EAECEE')
    . '</table>';

$footerTable = '<table width="100%" cellpadding="4" cellspacing="0" border="0"><tr>'
    . '<td width="54%" valign="top" style="font-size:9px;">' . $leftFooter . '</td>'
    . '<td width="46%" valign="top">' . $rightFooter . '</td>'
    . '</tr></table>';
$pdf->writeHTML($footerTable, true, false, false, false, '');
