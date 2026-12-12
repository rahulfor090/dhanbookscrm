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

        $confirmedOrderId = $response['body']['order_id'] ?? $orderId;
        $this->ci->load->model('dhanbooks_payment_model');
        $invPkg = $this->ci->dhanbooks_payment_model->resolve_invoice_package($invoice);
        $this->ci->dhanbooks_payment_model->create_payment_transaction([
            'invoice_id'        => (int)$invoice->id,
            'client_id'         => (int)$invoice->clientid,
            'package_id'        => $invPkg ? (int)$invPkg->id : null,
            'gateway'           => $this->getId(),
            'order_id'          => $confirmedOrderId,
            'attempt_reference' => (string)$attemptRef,
            'amount'            => $amount,
            'currency'          => $currency,
        ]);

        $this->ci->session->set_userdata('cashfree_checkout', [
            'order_id'           => $confirmedOrderId,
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
        $this->ci->load->model('invoices_model');
        $this->ci->load->model('dhanbooks_payment_model');
        $this->ci->load->model('dhanbooks_security_model');

        $lockName = 'db_cf_verify_' . md5($orderId . '_' . $invoiceId);
        $this->ci->db->query('SELECT GET_LOCK(?, 5)', [$lockName]);

        try {
            $invoice = $this->ci->invoices_model->get($invoiceId);
            if (!$invoice) {
                return ['ok' => false, 'status' => 'error', 'message' => 'Invoice not found.'];
            }

            $orderRes = $this->fetch_order($orderId);
            if (!$orderRes['ok'] || empty($orderRes['body'])) {
                return [
                    'ok'      => false,
                    'status'  => 'error',
                    'message' => $orderRes['body']['message'] ?? $orderRes['error'] ?? 'Unable to verify Cashfree order.',
                ];
            }

            $order         = $orderRes['body'];
            $orderStatus   = strtoupper((string)($order['order_status'] ?? ''));
            $orderCurrency = strtoupper(trim((string)($order['order_currency'] ?? '')));
            $orderAmount   = (float)($order['order_amount'] ?? 0);

            // Inspect individual payment attempts on this Cashfree order
            $paymentsRes   = $this->fetch_order_payments($orderId);
            $paymentRows   = is_array($paymentsRes['body'] ?? null) ? $paymentsRes['body'] : [];
            $txId          = $orderId;
            $paymentMethod = 'Cashfree';
            $methodLabel   = 'Online';
            $paidAmount    = $orderAmount;
            $lastPayStatus = '';
            $failureReason = '';

            foreach ($paymentRows as $pRow) {
                $pStatus = strtoupper((string)($pRow['payment_status'] ?? ''));
                if ($pStatus === 'SUCCESS') {
                    $txId       = (string)($pRow['cf_payment_id'] ?? $txId);
                    $paidAmount = isset($pRow['payment_amount']) ? (float)$pRow['payment_amount'] : $paidAmount;
                    if (!empty($pRow['payment_group'])) {
                        $methodLabel   = strtoupper(str_replace('_', ' ', (string)$pRow['payment_group']));
                        $paymentMethod = 'Cashfree (' . $methodLabel . ')';
                    }
                    break;
                } elseif ($pStatus !== '') {
                    $lastPayStatus = $pStatus;
                    $failureReason = (string)($pRow['payment_message'] ?? $pRow['error_details']['error_description'] ?? '');
                }
            }

            if ($orderStatus !== 'PAID') {
                $mappedStatus = 'Pending';
                if (in_array($orderStatus, ['EXPIRED', 'TERMINATED', 'CANCELLED'], true) || in_array($lastPayStatus, ['USER_DROPPED', 'CANCELLED'], true)) {
                    $mappedStatus = 'Cancelled';
                } elseif ($orderStatus === 'FAILED' || $lastPayStatus === 'FAILED') {
                    $mappedStatus = 'Failed';
                } elseif ($orderStatus === 'ACTIVE' && $lastPayStatus === 'PENDING') {
                    $mappedStatus = 'Pending';
                }

                $this->ci->dhanbooks_payment_model->update_transaction_by_order_id($orderId, [
                    'status'             => $mappedStatus,
                    'raw_gateway_status' => $orderStatus . ($lastPayStatus ? '/' . $lastPayStatus : ''),
                    'failure_reason'     => $failureReason !== '' ? $failureReason : null,
                    'raw_response'       => json_encode($order),
                ]);

                $msg = $mappedStatus === 'Pending'
                    ? _l('payment_received_awaiting_confirmation')
                    : ($mappedStatus === 'Cancelled'
                        ? 'Payment was cancelled. You can retry payment anytime.'
                        : ('Payment failed' . ($failureReason ? ': ' . $failureReason : '. Please retry.')));

                return [
                    'ok'      => false,
                    'status'  => strtolower($mappedStatus),
                    'message' => $msg,
                ];
            }

            // Validate currency and amount against the invoice before marking Paid
            $invCurrency = !empty($invoice->currency_name) ? strtoupper(trim($invoice->currency_name)) : 'INR';
            if ($orderCurrency !== '' && $orderCurrency !== $invCurrency) {
                $this->ci->dhanbooks_payment_model->update_transaction_by_order_id($orderId, [
                    'status'             => 'Failed',
                    'raw_gateway_status' => 'CURRENCY_MISMATCH',
                    'failure_reason'     => "Expected {$invCurrency}, got {$orderCurrency}",
                ]);
                return ['ok' => false, 'status' => 'failed', 'message' => 'Payment currency mismatch detected.'];
            }

            $expectedBase = (float) get_invoice_total_left_to_pay($invoiceId, $invoice->total);
            if ($expectedBase > 0 && ($paidAmount + 0.01) < $expectedBase) {
                $this->ci->dhanbooks_payment_model->update_transaction_by_order_id($orderId, [
                    'status'             => 'Failed',
                    'raw_gateway_status' => 'AMOUNT_MISMATCH',
                    'failure_reason'     => "Paid {$paidAmount} < Invoice Due {$expectedBase}",
                ]);
                return ['ok' => false, 'status' => 'failed', 'message' => 'Verified payment amount is less than the invoice due amount.'];
            }

            // Idempotency guard: prevent duplicate payment processing
            if (total_rows(db_prefix() . 'invoicepaymentrecords', ['transactionid' => $txId, 'invoiceid' => $invoiceId]) > 0) {
                $this->ci->dhanbooks_payment_model->update_transaction_by_order_id($orderId, [
                    'gateway_transaction_id' => $txId,
                    'payment_method_type'    => $methodLabel,
                    'status'                 => 'Paid',
                    'raw_gateway_status'     => 'PAID',
                    'verified_at'            => gmdate('Y-m-d H:i:s'),
                ]);
                $this->ci->dhanbooks_payment_model->activate_subscription_for_paid_invoice($invoiceId, [
                    'transaction_id' => $txId,
                    'payment_method' => $paymentMethod,
                ]);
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

            if ($added) {
                $this->ci->dhanbooks_payment_model->update_transaction_by_order_id($orderId, [
                    'gateway_transaction_id' => $txId,
                    'payment_method_type'    => $methodLabel,
                    'status'                 => 'Paid',
                    'raw_gateway_status'     => 'PAID',
                    'raw_response'           => json_encode($order),
                    'verified_at'            => gmdate('Y-m-d H:i:s'),
                ]);
                $this->ci->dhanbooks_payment_model->activate_subscription_for_paid_invoice($invoiceId, [
                    'transaction_id' => $txId,
                    'payment_method' => $paymentMethod,
                ]);
                $this->ci->dhanbooks_security_model->log_audit(
                    'gateway',
                    (int)$invoice->clientid,
                    'payment_verified_cashfree',
                    'invoice',
                    (string)$invoiceId,
                    ['order_id' => $orderId, 'transaction_id' => $txId, 'amount' => $paidAmount, 'method' => $paymentMethod]
                );
            }

            return [
                'ok'      => (bool)$added,
                'status'  => $added ? 'paid' : 'error',
                'message' => _l($added ? 'online_payment_recorded_success' : 'online_payment_recorded_success_fail_database'),
            ];
        } finally {
            $this->ci->db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
        }
    }

    /**
     * Initiate a Cashfree PG refund for a paid order.
     *
     * @param string $orderId
     * @param float  $refundAmount
     * @param string $refundNote
     * @return array{ok:bool, refund_id?:string, message:string}
     */
    public function refundOrder(string $orderId, float $refundAmount, string $refundNote = 'Admin initiated refund'): array
    {
        $refundId = 'REF_' . substr(md5($orderId . '_' . time()), 0, 12);
        $res      = $this->apiRequest('POST', '/orders/' . rawurlencode($orderId) . '/refunds', [
            'refund_amount' => round($refundAmount, 2),
            'refund_id'     => $refundId,
            'refund_note'   => substr($refundNote, 0, 200),
        ]);

        if (!$res['ok']) {
            return [
                'ok'      => false,
                'message' => $res['body']['message'] ?? $res['error'] ?? 'Cashfree refund request failed.',
            ];
        }

        $this->ci->load->model('dhanbooks_payment_model');
        $this->ci->dhanbooks_payment_model->update_transaction_by_order_id($orderId, [
            'status'        => 'Refunded',
            'refund_id'     => $res['body']['cf_refund_id'] ?? $refundId,
            'refund_amount' => $refundAmount,
            'refunded_at'   => gmdate('Y-m-d H:i:s'),
            'raw_response'  => json_encode($res['body']),
        ]);

        return [
            'ok'        => true,
            'refund_id' => (string)($res['body']['cf_refund_id'] ?? $refundId),
            'message'   => 'Refund processed successfully via Cashfree.',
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
    protected function apiRequest(string $method, string $path, ?array $payload = null): array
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
