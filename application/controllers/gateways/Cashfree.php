<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property-read Cashfree_gateway $cashfree_gateway
 */
class Cashfree extends App_Controller
{
    /**
     * Render Cashfree Drop-in Checkout v3 using the session created by Cashfree_gateway::process_payment().
     *
     * @return void
     */
    public function checkout()
    {
        $checkout = $this->session->userdata('cashfree_checkout');
        if (empty($checkout['payment_session_id']) || empty($checkout['invoice_id']) || empty($checkout['invoice_hash'])) {
            set_alert('warning', _l('invoice_payment_record_failed'));
            redirect(site_url());
        }

        $invoiceUrl = site_url('invoice/' . (int)$checkout['invoice_id'] . '/' . $checkout['invoice_hash']);
        $mode       = !empty($checkout['sandbox']) ? 'sandbox' : 'production';

        echo payment_gateway_head(_l('payment_for_invoice') . ' ' . e($checkout['invoice_number']));
        ?>
        <div class="container">
            <div class="col-md-6 col-md-offset-3 mtop40">
                <div class="panel_s">
                    <div class="panel-body text-center">
                        <div class="mbot20">
                            <?= payment_gateway_logo(); ?>
                        </div>
                        <h4 class="bold mbot10"><?= e(_l('payment_for_invoice') . ' ' . $checkout['invoice_number']); ?></h4>
                        <p class="text-muted mbot20">
                            Amount: <strong><?= e($checkout['currency'] . ' ' . number_format((float)$checkout['amount'], 2)); ?></strong>
                        </p>
                        <button type="button" id="cashfree-pay-btn" class="btn btn-primary btn-lg">
                            Proceed to Cashfree Checkout
                        </button>
                        <div class="mtop15">
                            <a href="<?= e($invoiceUrl); ?>" class="text-muted">Cancel &amp; Return to Invoice</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?= payment_gateway_scripts(); ?>
        <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
        <script>
            (function () {
                var cashfree = Cashfree({ mode: "<?= $mode; ?>" });
                var targetMode = (window.self !== window.top) ? "_top" : "_self";
                var triggerCheckout = function () {
                    cashfree.checkout({
                        paymentSessionId: <?= json_encode($checkout['payment_session_id']); ?>,
                        redirectTarget: targetMode
                    });
                };
                document.getElementById('cashfree-pay-btn').addEventListener('click', triggerCheckout);
                triggerCheckout();
            })();
        </script>
        <?php
        echo payment_gateway_footer();
    }

    /**
     * Re-verify a pending Cashfree transaction on customer request.
     *
     * @param int    $invoice_id
     * @param string $invoice_hash
     * @return void
     */
    public function status($invoice_id, $invoice_hash)
    {
        check_invoice_restrictions($invoice_id, $invoice_hash);
        $this->load->model('dhanbooks_payment_model');
        $tx = $this->dhanbooks_payment_model->get_latest_transaction_for_invoice((int)$invoice_id);
        if ($tx && !empty($tx->order_id)) {
            $result = $this->cashfree_gateway->verifyAndRecordOrderPayment((string)$tx->order_id, (int)$invoice_id, $tx->attempt_reference ?: null);
            set_alert($result['ok'] ? 'success' : ($result['status'] === 'pending' ? 'info' : 'warning'), $result['message']);
        } else {
            set_alert('info', 'No pending online payment attempt found for this invoice.');
        }
        redirect(site_url('invoice/' . (int)$invoice_id . '/' . $invoice_hash));
    }

    /**
     * Handle Cashfree return_url redirect and verify payment server-to-server.
     *
     * @param int         $invoice_id
     * @param string      $invoice_hash
     * @param string|null $attemptReference
     * @return void
     */
    public function callback($invoice_id, $invoice_hash, $attemptReference = null)
    {
        check_invoice_restrictions($invoice_id, $invoice_hash);
        $this->load->model('invoices_model');
        $invoice = $this->invoices_model->get($invoice_id);
        load_client_language($invoice->clientid);

        $sessionData = $this->session->userdata('cashfree_checkout');
        $orderId     = trim((string)($this->input->get('order_id') ?: ($sessionData['order_id'] ?? '')));
        $this->session->unset_userdata('cashfree_checkout');

        if ($orderId === '') {
            set_alert('warning', 'Cashfree order reference was not provided.');
            redirect(site_url('invoice/' . $invoice_id . '/' . $invoice_hash));
        }

        $result = $this->cashfree_gateway->verifyAndRecordOrderPayment($orderId, (int)$invoice_id, $attemptReference);
        set_alert($result['ok'] ? 'success' : ($result['status'] === 'pending' ? 'info' : 'warning'), $result['message']);

        redirect(site_url('invoice/' . $invoice_id . '/' . $invoice_hash));
    }

    /**
     * Handle asynchronous Cashfree PG webhooks (notify_url).
     *
     * @param int|null    $invoice_id
     * @param string|null $invoice_hash
     * @param string|null $attemptReference
     * @return void
     */
    public function webhook($invoice_id = null, $invoice_hash = null, $attemptReference = null)
    {
        $rawBody   = (string)file_get_contents('php://input');
        $timestamp = trim((string)($this->input->get_request_header('x-webhook-timestamp', true) ?? ''));
        $signature = trim((string)($this->input->get_request_header('x-webhook-signature', true) ?? ''));

        if ($rawBody === '') {
            show_error('Empty webhook payload', 400);
        }

        if (!$this->cashfree_gateway->verifyWebhookSignature($rawBody, $timestamp, $signature)) {
            show_error('Invalid Cashfree webhook signature', 401);
        }

        $payload  = json_decode($rawBody, true);
        $orderId  = trim((string)($payload['data']['order']['order_id'] ?? ''));
        $tags     = $payload['data']['order']['order_tags'] ?? [];

        if (!$invoice_id && !empty($tags['invoice_id'])) {
            $invoice_id       = (int)$tags['invoice_id'];
            $attemptReference = $tags['attempt_reference'] ?? null;
        }

        if ($orderId !== '' && (int)$invoice_id > 0) {
            $this->cashfree_gateway->verifyAndRecordOrderPayment($orderId, (int)$invoice_id, $attemptReference);
        }

        header('Content-Type: application/json');
        echo json_encode(['status' => 'ok']);
    }
}
