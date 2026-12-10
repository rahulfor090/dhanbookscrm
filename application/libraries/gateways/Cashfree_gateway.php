<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cashfree_gateway extends App_gateway
{
    public bool $processingFees = true;

    private string $sandboxEndpoint = 'https://sandbox.cashfree.com/pg';

    private string $productionEndpoint = 'https://api.cashfree.com/pg';

    private string $apiVersion = '2023-08-01';

    public function __construct()
    {
        parent::__construct();

        $this->setId('cashfree');
        $this->setName('Cashfree');

        $this->setSettings([
            [
                'name'      => 'app_id',
                'encrypted' => true,
                'label'     => 'Cashfree App ID (Client ID)',
            ],
            [
                'name'      => 'secret_key',
                'encrypted' => true,
                'label'     => 'Cashfree Secret Key (Client Secret)',
            ],
            [
                'name'      => 'webhook_secret',
                'encrypted' => true,
                'label'     => 'Cashfree Webhook Secret (Optional)',
            ],
            [
                'name'          => 'description_dashboard',
                'label'         => 'settings_paymentmethod_description',
                'type'          => 'textarea',
                'default_value' => 'Payment for Invoice {invoice_number}',
            ],
            [
                'name'          => 'currencies',
                'label'         => 'settings_paymentmethod_currencies',
                'default_value' => 'INR',
            ],
            [
                'name'          => 'test_mode_enabled',
                'type'          => 'yes_no',
                'default_value' => 1,
                'label'         => 'settings_paymentmethod_testing_mode',
            ],
        ]);

        hooks()->add_action('before_render_payment_gateway_settings', [$this, 'renderWebhookHint']);
    }

    /**
     * Render helpful Cashfree Webhook & API version hint on Settings -> Payment Gateways -> Cashfree tab.
     *
     * @param array $gateway
     * @return void
     */
    public function renderWebhookHint($gateway): void
    {
        if (($gateway['id'] ?? '') !== $this->getId()) {
            return;
        }
        $webhookUrl = site_url('gateways/cashfree/webhook');
        echo '<div class="alert alert-info mtop15">';
        echo '<strong>Cashfree PG API v' . e($this->apiVersion) . ':</strong> ';
        echo 'Enter your Cashfree App ID &amp; Secret Key from <em>Payment Gateway &rarr; Developers &rarr; API Keys</em>. ';
        echo 'Optional Webhook URL: <code>' . e($webhookUrl) . '</code>';
        echo '</div>';
    }

    /**
     * Create Cashfree order and redirect customer to Cashfree Hosted/Drop-in Checkout.
     *
     * @param array $data
     * @return void
     */
    public function process_payment($data)
    {
        $invoice     = $data['invoice'];
        $invoiceUrl  = site_url('invoice/' . $invoice->id . '/' . $invoice->hash);
        $attemptRef  = $data['payment_attempt']->reference ?? '';
        $invoiceNum  = format_invoice_number($invoice->id);
        $description = str_replace('{invoice_number}', $invoiceNum, $this->getSetting('description_dashboard'));
        $currency    = !empty($invoice->currency_name) ? strtoupper(trim($invoice->currency_name)) : 'INR';
        $amount      = round((float)$data['amount'], 2);

        if ($this->getAppId() === '' || $this->getSecretKey() === '') {
            set_alert('warning', 'Cashfree App ID and Secret Key are not configured.');
            redirect($invoiceUrl);
        }

        $customerDetails = $this->resolveCustomerDetails($invoice);
        $orderId         = 'INV_' . (int)$invoice->id . '_' . time() . '_' . substr(md5(uniqid('', true)), 0, 5);
        $returnUrl       = site_url('gateways/cashfree/callback/' . $invoice->id . '/' . $invoice->hash . '/' . $attemptRef) . '?order_id={order_id}';
        $notifyUrl       = site_url('gateways/cashfree/webhook/' . $invoice->id . '/' . $invoice->hash . '/' . $attemptRef);

        $payload = [
            'order_id'         => $orderId,
            'order_amount'     => $amount,
            'order_currency'   => $currency,
            'order_note'       => $description !== '' ? $description : ('Payment for Invoice ' . $invoiceNum),
            'customer_details' => $customerDetails,
            'order_meta'       => [
                'return_url' => $returnUrl,
                'notify_url' => $notifyUrl,
            ],
            'order_tags'       => [
                'invoice_id'        => (string)$invoice->id,
                'invoice_hash'      => (string)$invoice->hash,
                'attempt_reference' => (string)$attemptRef,
            ],
        ];

        $response = $this->apiRequest('POST', '/orders', $payload);

        if (!$response['ok'] || empty($response['body']['payment_session_id'])) {
            $errMsg = $response['body']['message'] ?? $response['error'] ?? 'Unable to initiate Cashfree checkout.';
            set_alert('danger', 'Cashfree Error: ' . $errMsg);
            redirect($invoiceUrl);
        }

        $this->ci->session->set_userdata('cashfree_checkout', [
            'order_id'           => $response['body']['order_id'] ?? $orderId,
            'payment_session_id' => $response['body']['payment_session_id'],
            'invoice_id'         => (int)$invoice->id,
            'invoice_hash'       => (string)$invoice->hash,
            'invoice_number'     => $invoiceNum,
            'amount'             => $amount,
            'currency'           => $currency,
            'sandbox'            => $this->isSandbox(),
        ]);

        redirect(site_url('gateways/cashfree/checkout'));
    }

    /**
     * Fetch order details directly from Cashfree PG API.
     *
     * @param string $orderId
     * @return array
     */
    public function fetch_order(string $orderId): array
    {
        return $this->apiRequest('GET', '/orders/' . rawurlencode($orderId));
    }

    /**
     * Fetch payments list for a Cashfree order.
     *
     * @param string $orderId
     * @return array
     */
    public function fetch_order_payments(string $orderId): array
    {
        return $this->apiRequest('GET', '/orders/' . rawurlencode($orderId) . '/payments');
    }

    /**
     * Verify a Cashfree order server-to-server and record the invoice payment once.
     *
     * @param string      $orderId
     * @param int         $invoiceId
     * @param string|null $attemptReference
     * @return array{ok:bool, status:string, message:string, duplicate?:bool}
     */
    public function verifyAndRecordOrderPayment(string $orderId, int $invoiceId, ?string $attemptReference = null): array
    {
        $orderRes = $this->fetch_order($orderId);
        if (!$orderRes['ok'] || empty($orderRes['body'])) {
            return [
                'ok'      => false,
                'status'  => 'error',
                'message' => $orderRes['body']['message'] ?? $orderRes['error'] ?? 'Unable to verify Cashfree order.',
            ];
        }

        $order       = $orderRes['body'];
        $orderStatus = strtoupper((string)($order['order_status'] ?? ''));

        if ($orderStatus !== 'PAID') {
            return [
                'ok'      => false,
                'status'  => strtolower($orderStatus),
                'message' => $orderStatus === 'ACTIVE'
                    ? _l('payment_received_awaiting_confirmation')
                    : _l('invoice_payment_record_failed'),
            ];
        }

        $paymentsRes   = $this->fetch_order_payments($orderId);
        $paymentRows   = is_array($paymentsRes['body'] ?? null) ? $paymentsRes['body'] : [];
        $txId          = $orderId;
        $paymentMethod = 'Cashfree';
        $paidAmount    = (float)($order['order_amount'] ?? 0);

        foreach ($paymentRows as $pRow) {
            if (strtoupper((string)($pRow['payment_status'] ?? '')) === 'SUCCESS') {
                $txId       = (string)($pRow['cf_payment_id'] ?? $txId);
                $paidAmount = isset($pRow['payment_amount']) ? (float)$pRow['payment_amount'] : $paidAmount;
                if (!empty($pRow['payment_group'])) {
                    $paymentMethod = 'Cashfree (' . strtoupper(str_replace('_', ' ', (string)$pRow['payment_group'])) . ')';
                }
                break;
            }
        }

        if (total_rows(db_prefix() . 'invoicepaymentrecords', ['transactionid' => $txId, 'invoiceid' => $invoiceId]) > 0) {
            return [
                'ok'        => true,
                'status'    => 'paid',
                'duplicate' => true,
                'message'   => _l('online_payment_recorded_success'),
            ];
        }

        $added = $this->addPayment([
            'amount'                    => $paidAmount,
            'invoiceid'                 => $invoiceId,
            'paymentmethod'             => $paymentMethod,
            'transactionid'             => $txId,
            'payment_attempt_reference' => $attemptReference,
        ]);

        return [
            'ok'      => (bool)$added,
            'status'  => $added ? 'paid' : 'error',
            'message' => _l($added ? 'online_payment_recorded_success' : 'online_payment_recorded_success_fail_database'),
        ];
    }

    /**
     * Validate Cashfree webhook HMAC-SHA256 signature.
     *
     * @param string $rawBody
     * @param string $timestamp
     * @param string $signature
     * @return bool
     */
    public function verifyWebhookSignature(string $rawBody, string $timestamp, string $signature): bool
    {
        $secret = $this->getWebhookSecret();
        if ($secret === '') {
            $secret = $this->getSecretKey();
        }
        if ($secret === '' || $timestamp === '' || $signature === '') {
            return false;
        }
        $computed = base64_encode(hash_hmac('sha256', $timestamp . $rawBody, $secret, true));
        return hash_equals($computed, $signature);
    }

    public function isSandbox(): bool
    {
        return $this->getSetting('test_mode_enabled') == '1';
    }

    private function getAppId(): string
    {
        return $this->decryptSetting('app_id');
    }

    private function getSecretKey(): string
    {
        return $this->decryptSetting('secret_key');
    }

    private function getWebhookSecret(): string
    {
        return $this->decryptSetting('webhook_secret');
    }

    private function getEndpoint(): string
    {
        return $this->isSandbox() ? $this->sandboxEndpoint : $this->productionEndpoint;
    }

    /**
     * Extract valid customer contact details required by Cashfree Orders API.
     *
     * @param object $invoice
     * @return array
     */
    private function resolveCustomerDetails($invoice): array
    {
        $name  = 'Customer';
        $email = '';
        $phone = '';

        $contact = null;
        if (is_client_logged_in()) {
            $contact = $this->ci->clients_model->get_contact(get_contact_user_id());
        } else {
            $primaryId = function_exists('get_primary_contact_user_id') ? get_primary_contact_user_id($invoice->clientid) : 0;
            if ($primaryId) {
                $contact = $this->ci->clients_model->get_contact($primaryId);
            }
        }

        if ($contact) {
            $fullName = trim(($contact->firstname ?? '') . ' ' . ($contact->lastname ?? ''));
            if ($fullName !== '') {
                $name = $fullName;
            }
            $email = trim((string)($contact->email ?? ''));
            $phone = preg_replace('/[^0-9]/', '', (string)($contact->phonenumber ?? ''));
        }

        if (strlen($phone) < 10) {
            $companyPhone = preg_replace('/[^0-9]/', '', (string)get_option('invoice_company_phonenumber'));
            $phone        = strlen($companyPhone) >= 10 ? substr($companyPhone, -10) : '9999999999';
        } elseif (strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }

        $details = [
            'customer_id'    => 'cust_' . (int)$invoice->clientid,
            'customer_name'  => substr($name, 0, 100),
            'customer_phone' => $phone,
        ];
        if ($email !== '') {
            $details['customer_email'] = $email;
        }

        return $details;
    }

    /**
     * Shared cURL transport for Cashfree PG REST API v2023-08-01.
     *
     * @param string     $method
     * @param string     $path
     * @param array|null $payload
     * @return array{ok:bool, code:int, body:array, error:string}
     */
    private function apiRequest(string $method, string $path, ?array $payload = null): array
    {
        $url = rtrim($this->getEndpoint(), '/') . $path;
        $ch  = curl_init($url);

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'x-api-version: ' . $this->apiVersion,
            'x-client-id: ' . $this->getAppId(),
            'x-client-secret: ' . $this->getSecretKey(),
        ];

        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
        ];

        if ($payload !== null) {
            $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
        }

        curl_setopt_array($ch, $opts);
        $raw      = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($raw === false || $curlErr !== '') {
            return ['ok' => false, 'code' => 0, 'body' => [], 'error' => $curlErr ?: 'Cashfree API connection error'];
        }

        $decoded = json_decode($raw, true);
        return [
            'ok'    => $httpCode >= 200 && $httpCode < 300,
            'code'  => $httpCode,
            'body'  => is_array($decoded) ? $decoded : [],
            'error' => ($httpCode >= 200 && $httpCode < 300) ? '' : ($decoded['message'] ?? ('HTTP ' . $httpCode)),
        ];
    }
}
