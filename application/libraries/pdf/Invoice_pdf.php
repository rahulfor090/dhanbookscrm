<?php

defined('BASEPATH') or exit('No direct script access allowed');

include_once(__DIR__ . '/App_pdf.php');

class Invoice_pdf extends App_pdf
{
    protected $invoice;

    private $invoice_number;

    protected $invoice_template = 'simple';

    protected $template_meta = [];

    public function __construct($invoice, $tag = '')
    {
        $this->load_language($invoice->clientid);
        $invoice                = hooks()->apply_filters('invoice_html_pdf_data', $invoice);
        $GLOBALS['invoice_pdf'] = $invoice;

        $this->invoice          = $invoice;
        $this->invoice_template = resolve_invoice_template($invoice->invoice_template ?? null);
        $this->template_meta    = get_invoice_template_meta($this->invoice_template);

        parent::__construct();

        if (!class_exists('Invoices_model', false)) {
            $this->ci->load->model('invoices_model');
        }

        if (($this->template_meta['paper_size'] ?? 'A4') === 'A5') {
            $this->SetMargins(9, 9, 9);
            $this->SetAutoPageBreak(true, 10);
            $this->SetXY(9, 9);
            $this->footerY = -9;
        } elseif ($this->invoice_template !== 'simple') {
            $this->SetMargins(12, 12, 12);
            $this->SetAutoPageBreak(true, 15);
            $this->SetXY(12, 12);
        }

        $this->tag            = $tag;
        $this->invoice_number = format_invoice_number($this->invoice);

        $this->SetTitle($this->invoice_number);
    }

    public function get_format_array()
    {
        if (($this->template_meta['paper_size'] ?? 'A4') === 'A5') {
            return [
                'orientation' => 'L',
                'format'      => 'A5',
            ];
        }

        return parent::get_format_array();
    }

    public function prepare()
    {
        $this->with_number_to_word($this->invoice->clientid);

        $payment_modes = $this->get_payment_modes();
        $tpl_data      = prepare_invoice_template_data($this->invoice, [
            'for'           => 'pdf',
            'payment_modes' => $payment_modes,
            'template'      => $this->invoice_template,
        ]);

        $this->set_view_vars([
            'status'           => $this->invoice->status,
            'invoice_number'   => $this->invoice_number,
            'payment_modes'    => $payment_modes,
            'invoice'          => $this->invoice,
            'invoice_template' => $this->invoice_template,
            'template_meta'    => $this->template_meta,
            'tpl'              => $tpl_data,
        ]);

        return $this->build();
    }

    protected function type()
    {
        return 'invoice';
    }

    protected function file_path()
    {
        $customPath = APPPATH . 'views/themes/' . active_clients_theme() . '/views/my_invoicepdf.php';
        $actualPath = APPPATH . 'views/themes/' . active_clients_theme() . '/views/invoicepdf.php';

        if (file_exists($customPath)) {
            $actualPath = $customPath;
        }

        return $actualPath;
    }

    private function get_payment_modes()
    {
        $this->ci->load->model('payment_modes_model');
        $payment_modes = $this->ci->payment_modes_model->get();

        // In case user want to include {invoice_number} or {client_id} in PDF offline mode description
        foreach ($payment_modes as $key => $mode) {
            if (isset($mode['description'])) {
                $payment_modes[$key]['description'] = str_replace('{invoice_number}', $this->invoice_number, $mode['description']);
                $payment_modes[$key]['description'] = str_replace('{client_id}', (string) $this->invoice->clientid, $payment_modes[$key]['description']);
            }
        }

        return $payment_modes;
    }
}
