<?php

defined('BASEPATH') or exit('No direct script access allowed');

$resolvedTemplate = resolve_invoice_template($invoice_template ?? ($invoice->invoice_template ?? null));
if (!isset($tpl)) {
    $tpl = prepare_invoice_template_data($invoice, [
        'for'           => 'pdf',
        'payment_modes' => $payment_modes ?? [],
        'template'      => $resolvedTemplate,
    ]);
}

$templatePdfFile = APPPATH . 'views/invoice_templates/pdf/' . $resolvedTemplate . '.php';
if (!file_exists($templatePdfFile)) {
    $templatePdfFile = APPPATH . 'views/invoice_templates/pdf/simple.php';
}

include $templatePdfFile;
