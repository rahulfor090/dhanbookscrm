<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Invoice extends ClientsController
{
    public function index($id = '', $hash = '')
    {
        check_invoice_restrictions($id, $hash);
        $invoice = $this->invoices_model->get($id);

        $this->load->model('dhanbooks_payment_model');
        $isSubscriptionInvoice = $this->dhanbooks_payment_model->is_subscription_invoice($invoice);
        if ($isSubscriptionInvoice) {
            $this->dhanbooks_payment_model->sync_subscription_invoice_payment_modes((int) $invoice->id);
            $invoice = $this->invoices_model->get($id);
        }

        $invoice = hooks()->apply_filters('before_client_view_invoice', $invoice);

        if (!is_client_logged_in()) {
            load_client_language($invoice->clientid);
        }

        // Handle Invoice PDF generator
        if ($this->input->post('invoicepdf')) {
            try {
                $pdf = invoice_pdf($invoice);
            } catch (Exception $e) {
                echo $e->getMessage();
                die;
            }

            $invoice_number = format_invoice_number($invoice->id);
            $companyname    = get_option('invoice_company_name');
            if ($companyname != '') {
                $invoice_number .= '-' . mb_strtoupper(slug_it($companyname), 'UTF-8');
            }
            $pdf->Output(mb_strtoupper(slug_it($invoice_number), 'UTF-8') . '.pdf', 'D');
            die();
        }

        // Handle $_POST payment
        if ($this->input->post('make_payment')) {
            if ((int) $invoice->status === (int) Invoices_model::STATUS_PAID || (int) $invoice->status === (int) Invoices_model::STATUS_CANCELLED) {
                set_alert('info', 'This invoice cannot accept payments in its current status.');
                redirect(site_url('invoice/' . $id . '/' . $hash));
            }
            $this->load->model('payments_model');
            $selectedMode = (string) $this->input->post('paymentmode');
            if (!$selectedMode) {
                set_alert('warning', _l('invoice_html_payment_modes_not_selected'));
                redirect(site_url('invoice/' . $id . '/' . $hash));
            } elseif (!is_numeric($selectedMode) && $isSubscriptionInvoice && !$this->dhanbooks_payment_model->is_gateway_configured($selectedMode)) {
                set_alert('warning', 'The selected online payment gateway is not configured or active.');
                redirect(site_url('invoice/' . $id . '/' . $hash));
            } elseif ((!$this->input->post('amount') || $this->input->post('amount') == 0) && get_option('allow_payment_amount_to_be_modified') == 1) {
                set_alert('warning', _l('invoice_html_amount_blank'));
                redirect(site_url('invoice/' . $id . '/' . $hash));
            }
            $this->payments_model->process_payment($this->input->post(), $id);
        }

        if ($this->input->post('paymentpdf')) {
            $payment = $this->payments_model->get($this->input->post('paymentpdf'));
            // Confirm that the payment is related to the invoice.
            if ($payment->invoiceid == $id) {
                $payment->invoice_data = $this->invoices_model->get($payment->invoiceid);
                $paymentpdf            = payment_pdf($payment);
                $paymentpdf->Output(mb_strtoupper(slug_it(_l('payment') . '-' . $payment->paymentid), 'UTF-8') . '.pdf', 'D');
                die;
            }
        }

        $this->app_scripts->theme('sticky-js', 'assets/plugins/sticky/sticky.js');
        $this->load->library('app_number_to_word', [
            'clientid' => $invoice->clientid,
        ], 'numberword');
        $this->load->model('payment_modes_model');
        $this->load->model('payments_model');
        $data['payments']      = $this->payments_model->get_invoice_payments($id);
        $paymentModes          = $this->payment_modes_model->get();
        if ($isSubscriptionInvoice) {
            $paymentModes = array_values(array_filter($paymentModes, function ($mode) {
                if (is_numeric($mode['id'])) {
                    return true;
                }
                return $this->dhanbooks_payment_model->is_gateway_configured($mode['id']);
            }));
        }
        $data['payment_modes']           = $paymentModes;
        $data['is_subscription_invoice'] = $isSubscriptionInvoice;
        $data['subscription_summary']    = null;
        if ($isSubscriptionInvoice) {
            $subPkg   = $this->dhanbooks_payment_model->resolve_invoice_package($invoice);
            $subOrder = $this->dhanbooks_payment_model->get_subscription_order_by_invoice((int) $invoice->id);
            $latestTx = $this->dhanbooks_payment_model->get_latest_transaction_for_invoice((int) $invoice->id);
            $data['subscription_summary'] = (object) [
                'invoice_number'      => format_invoice_number($invoice->id),
                'package_name'        => $subPkg ? $subPkg->name : '',
                'package_slug'        => $subPkg ? ($subPkg->slug ?? '') : '',
                'amount_payable'      => (float) ($invoice->total_left_to_pay ?? $invoice->total),
                'total_amount'        => (float) $invoice->total,
                'currency_name'       => $invoice->currency_name ?? 'INR',
                'payment_status'      => $this->dhanbooks_payment_model->resolve_invoice_payment_status($invoice),
                'order'               => $subOrder,
                'latest_tx'           => $latestTx,
                'configured_gateways' => $this->dhanbooks_payment_model->get_configured_online_gateways($invoice->currency_name ?? null),
            ];
        }
        $data['title']         = format_invoice_number($invoice->id);
        $this->disableNavigation();
        $this->disableSubMenu();
        $data['hash']      = $hash;
        $data['invoice']   = hooks()->apply_filters('invoice_html_pdf_data', $invoice);
        $data['bodyclass'] = 'viewinvoice';
        $this->data($data);
        $this->view('invoicehtml');
        add_views_tracking('invoice', $id);
        hooks()->do_action('invoice_html_viewed', $id);
        no_index_customers_area();
        $this->layout();
    }
}
