<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="mtop15 preview-top-wrapper">
    <div class="row">
        <div class="col-md-3">
            <div class="mbot30">
                <div class="invoice-html-logo">
                    <?= get_dark_company_logo(); ?>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="top" data-sticky data-sticky-class="preview-sticky-header">
        <div class="container preview-sticky-container">
            <div class="sm:tw-flex tw-justify-between -tw-mx-4">
                <div class="sm:tw-self-end">
                    <h3 class="bold tw-my-0 invoice-html-number">
                        <span class="sticky-visible hide tw-mb-2">
                            <?= e(format_invoice_number($invoice->id)); ?>
                        </span>
                    </h3>
                    <span class="invoice-html-status">
                        <?= format_invoice_status($invoice->status, '', true); ?>
                    </span>
                </div>
                <div class="tw-flex tw-items-end tw-space-x-2 tw-mt-3 sm:tw-mt-0">
                    <?php if (is_client_logged_in() && has_contact_permission('invoices')) { ?>
                    <a href="<?= site_url('clients/invoices/'); ?>"
                        class="btn btn-default action-button go-to-portal">
                        <?= _l('client_go_to_dashboard'); ?>
                    </a>
                    <?php } ?>
                    <?= form_open($this->uri->uri_string()); ?>
                    <button type="submit" name="invoicepdf" value="invoicepdf" class="btn btn-default action-button">
                        <i class='fa-regular fa-file-pdf'></i>
                        <?= _l('clients_invoice_html_btn_download'); ?>
                    </button>
                    <?= form_close(); ?>

                    <a href="#" class="btn btn-success action-button invoice-html-pay-now-top hide sticky-hidden
                  <?php if (($invoice->status != Invoices_model::STATUS_PAID && $invoice->status != Invoices_model::STATUS_CANCELLED
                     && $invoice->total > 0) && found_invoice_mode($payment_modes, $invoice->id, false)) {
                      echo ' pay-now-top';
                  } ?>">
                        <?= _l('invoice_html_online_payment_button_text'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<div class="panel_s tw-mt-6">
    <div class="panel-body">
        <?php if (!empty($is_subscription_invoice) && !empty($subscription_summary)) {
            $subStatus = $subscription_summary->payment_status ?? 'Unpaid';
            $statusBadgeMap = [
                'Unpaid'    => 'label-warning',
                'Pending'   => 'label-info',
                'Paid'      => 'label-success',
                'Failed'    => 'label-danger',
                'Cancelled' => 'label-default',
                'Refunded'  => 'label-warning',
            ];
            $subBadgeClass = $statusBadgeMap[$subStatus] ?? 'label-default';
            $hasOnlineGateways = found_invoice_mode($payment_modes, $invoice->id, false);
            $canPayOnline = (
                (int)$invoice->status !== (int)Invoices_model::STATUS_PAID
                && (int)$invoice->status !== (int)Invoices_model::STATUS_CANCELLED
                && (float)$invoice->total > 0
                && $hasOnlineGateways
            );
            $payBtnLabel = in_array($subStatus, ['Failed', 'Cancelled'], true) ? 'Retry Payment' : 'Pay Now';
        ?>
        <div class="col-md-10 col-md-offset-1 tw-mb-6">
            <div class="tw-border tw-border-neutral-200 tw-rounded-xl tw-bg-neutral-50 tw-p-5">
                <div class="row tw-items-center">
                    <div class="col-xs-12 col-md-8">
                        <div class="tw-flex tw-flex-wrap tw-items-center tw-gap-2 tw-mb-2">
                            <span class="tw-text-xs tw-uppercase tw-tracking-wider tw-font-semibold tw-text-neutral-500">
                                Subscription Billing
                            </span>
                            <span class="label <?= e($subBadgeClass); ?> subscription-payment-status-badge">
                                <?= e($subStatus); ?>
                            </span>
                        </div>
                        <div class="row tw-mt-3">
                            <div class="col-xs-6 col-sm-3 tw-mb-2">
                                <div class="tw-text-xs tw-text-neutral-500">Invoice Number</div>
                                <div class="tw-font-semibold tw-text-neutral-900">
                                    <?= e($subscription_summary->invoice_number); ?>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-3 tw-mb-2">
                                <div class="tw-text-xs tw-text-neutral-500">Subscription Plan</div>
                                <div class="tw-font-semibold tw-text-neutral-900">
                                    <?= e($subscription_summary->package_name ?: 'Subscription Plan'); ?>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-3 tw-mb-2">
                                <div class="tw-text-xs tw-text-neutral-500">
                                    <?= $subStatus === 'Paid' ? 'Amount Paid' : 'Amount Payable'; ?>
                                </div>
                                <div class="tw-font-bold tw-text-neutral-900 tw-text-base">
                                    <?= e(app_format_money($subStatus === 'Paid' ? $subscription_summary->total_amount : $subscription_summary->amount_payable, $subscription_summary->currency_name)); ?>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-3 tw-mb-2">
                                <div class="tw-text-xs tw-text-neutral-500">Payment Status</div>
                                <div class="tw-font-semibold tw-text-neutral-900">
                                    <?= e($subStatus); ?>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($subscription_summary->configured_gateways)) { ?>
                        <div class="tw-mt-2 tw-flex tw-flex-wrap tw-items-center tw-gap-1.5">
                            <span class="tw-text-xs tw-text-neutral-600 tw-mr-1">Available Payment Methods:</span>
                            <?php foreach ($subscription_summary->configured_gateways as $cg) {
                                foreach ($cg['methods'] as $methodLabel) { ?>
                            <span class="tw-inline-block tw-text-xs tw-font-medium tw-bg-white tw-border tw-border-neutral-200 tw-text-neutral-700 tw-rounded tw-px-2 tw-py-0.5">
                                <?= e($methodLabel); ?>
                            </span>
                            <?php }
                            } ?>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="col-xs-12 col-md-4 tw-text-left md:tw-text-right tw-mt-4 md:tw-mt-0">
                        <?php if ($canPayOnline) { ?>
                        <button type="button" id="subscription_pay_now_btn"
                            class="btn btn-success btn-lg tw-w-full md:tw-w-auto tw-font-semibold">
                            <i class="fa fa-lock tw-mr-1"></i> <?= e($payBtnLabel); ?>
                        </button>
                        <?php } ?>
                        <?php if ($subStatus === 'Pending' && !empty($subscription_summary->latest_tx) && ($subscription_summary->latest_tx->gateway ?? '') === 'cashfree') { ?>
                        <div class="tw-mt-2">
                            <a href="<?= site_url('gateways/cashfree/status/' . (int)$invoice->id . '/' . urlencode($hash)); ?>"
                                class="btn btn-info btn-sm tw-w-full md:tw-w-auto">
                                <i class="fa fa-refresh tw-mr-1"></i> Check Payment Status
                            </a>
                        </div>
                        <?php } ?>
                    </div>
                </div>

                <?php if ($subStatus === 'Pending') { ?>
                <div class="alert alert-info tw-mt-3 tw-mb-0">
                    Your online payment is currently <strong>Pending</strong> verification. Once confirmed by the payment gateway, your subscription will activate automatically. Click <strong>Check Payment Status</strong> to refresh now.
                </div>
                <?php } elseif ($subStatus === 'Failed' || $subStatus === 'Cancelled') { ?>
                <div class="alert alert-danger tw-mt-3 tw-mb-0">
                    <?= $subStatus === 'Cancelled' ? 'Your previous payment attempt was cancelled.' : 'Your previous payment attempt failed.'; ?>
                    <?php if (!empty($subscription_summary->latest_tx->failure_reason)) { ?>
                    <span class="tw-block tw-text-xs tw-mt-1">Reason: <?= e($subscription_summary->latest_tx->failure_reason); ?></span>
                    <?php } ?>
                </div>
                <?php } elseif ($subStatus === 'Paid') { ?>
                <div class="alert alert-success tw-mt-3 tw-mb-0">
                    Payment verified! Your <strong><?= e($subscription_summary->package_name ?: 'subscription'); ?></strong> plan is active.
                    <?php if (!empty($subscription_summary->latest_tx->gateway_transaction_id)) { ?>
                    <span class="tw-block tw-text-xs tw-mt-1">Transaction ID: <?= e($subscription_summary->latest_tx->gateway_transaction_id); ?></span>
                    <?php } ?>
                </div>
                <?php } elseif ($subStatus === 'Refunded') { ?>
                <div class="alert alert-warning tw-mt-3 tw-mb-0">
                    This payment has been <strong>Refunded</strong>.
                    <?php if (!empty($subscription_summary->latest_tx->gateway_transaction_id)) { ?>
                    <span class="tw-block tw-text-xs tw-mt-1">Transaction ID: <?= e($subscription_summary->latest_tx->gateway_transaction_id); ?></span>
                    <?php } ?>
                    <?php if (!empty($subscription_summary->latest_tx->refund_id)) { ?>
                    <span class="tw-block tw-text-xs">Refund ID: <?= e($subscription_summary->latest_tx->refund_id); ?></span>
                    <?php } ?>
                </div>
                <?php } elseif (!$hasOnlineGateways && (int)$invoice->status !== (int)Invoices_model::STATUS_PAID && (float)$invoice->total > 0) { ?>
                <div class="alert alert-warning tw-mt-3 tw-mb-0">
                    No active online payment gateway is currently configured. Please use an available offline method or contact the administrator to enable online payments.
                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>
        <?php if (is_invoice_overdue($invoice)) { ?>
        <div class="col-md-10 col-md-offset-1 tw-mb-5">
            <div class="alert alert-danger text-center">
                <p class="tw-font-medium">
                    <?= e(_l('overdue_by_days', get_total_days_overdue($invoice->duedate))); ?>
                </p>
            </div>
        </div>
        <?php } ?>
        <div class="col-md-10 col-md-offset-1">
            <div class="row mtop20">
                <div class="col-md-12">
                    <?= render_invoice_template_html($invoice, [
                        'is_client_portal' => true,
                        'admin_preview'    => false,
                        'payment_modes'    => $payment_modes ?? [],
                    ]); ?>
                </div>
                <?php if (count($invoice->attachments) > 0 && $invoice->visible_attachments_to_customer_found == true) { ?>
                <div class="clearfix"></div>
                <div class="invoice-html-files">
                    <div class="col-md-12">
                        <hr />
                        <p><b><?= _l('invoice_files'); ?></b>
                        </p>
                    </div>
                    <?php foreach ($invoice->attachments as $attachment) {
                        // Do not show hidden attachments to customer
                        if ($attachment['visible_to_customer'] == 0) {
                            continue;
                        }
                        $attachment_url = site_url('download/file/sales_attachment/' . $attachment['attachment_key']);
                        if (! empty($attachment['external'])) {
                            $attachment_url = $attachment['external_link'];
                        } ?>
                    <div class="col-md-12 mbot10">
                        <div class="pull-left">
                            <i
                                class="<?= get_mime_class($attachment['filetype']); ?>"></i>
                        </div>
                        <a
                            href="<?= e($attachment_url); ?>"><?= e($attachment['file_name']); ?></a>
                    </div>
                    <?php
                    } ?>
                </div>
                <?php } ?>
                <div class="col-md-12">
                    <hr />
                </div>
                <div class="col-md-12 invoice-html-payments">
                    <p>
                        <b><?= _l('invoice_received_payments'); ?></b>
                    </p>
                    <?php
               $total_payments = count($invoice->payments);

if ($total_payments > 0) { ?>
                    <table class="table table-hover invoice-payments-table tw-mt-2.5">
                        <thead>
                            <tr>
                                <th><?= _l('invoice_payments_table_number_heading'); ?>
                                </th>
                                <th><?= _l('invoice_payments_table_mode_heading'); ?>
                                </th>
                                <th><?= _l('invoice_payments_table_date_heading'); ?>
                                </th>
                                <th><?= _l('invoice_payments_table_amount_heading'); ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoice->payments as $payment) { ?>
                            <tr>
                                <td>
                                    <span
                                        class="pull-left"><?= e($payment['paymentid']); ?></span>
                                    <?= form_open($this->uri->uri_string()); ?>
                                    <button type="submit"
                                        value="<?= e($payment['paymentid']); ?>"
                                        class="btn btn-icon btn-default pull-right" name="paymentpdf"><i
                                            class="fa-regular fa-file-pdf"></i></button>
                                    <?= form_close(); ?>
                                </td>
                                <td><?= e($payment['name']); ?>
                                    <?php if (! empty($payment['paymentmethod'])) {
                                        echo ' - ' . $payment['paymentmethod'];
                                    } ?>
                                </td>
                                <td><?= e(_d($payment['date'])); ?>
                                </td>
                                <td><?= e(app_format_money($payment['amount'], $invoice->currency_name)); ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <hr />
                    <?php } else { ?>
                    <h5 class="tw-font-medium tw-mt-0 tw-text-neutral-500">
                        <?= _l('invoice_no_payments_found'); ?>
                    </h5>
                    <div class="clearfix"></div>
                    <hr />
                    <?php } ?>
                </div>
                <?php
            // No payments for paid and cancelled
            if (($invoice->status != Invoices_model::STATUS_PAID
                                    && $invoice->status != Invoices_model::STATUS_CANCELLED
                                    && $invoice->total > 0)) { ?>
                <div class="col-md-12">
                    <div class="row">
                        <?php
                                          $found_online_mode = false;
                if (found_invoice_mode($payment_modes, $invoice->id, false)) {
                    $found_online_mode = true; ?>
                        <div class="col-md-6 text-left">
                            <p class="tw-mb-2.5 tw-font-medium">
                                <?= _l('invoice_html_online_payment'); ?>
                            </p>
                            <?= form_open($this->uri->uri_string(), ['id' => 'online_payment_form', 'novalidate' => true]); ?>
                        <?php
                        $configuredGatewayMethods = [];
                        if (!empty($subscription_summary->configured_gateways)) {
                            foreach ($subscription_summary->configured_gateways as $cg) {
                                $configuredGatewayMethods[$cg['id']] = $cg['methods'] ?? [];
                            }
                        }
                        foreach ($payment_modes as $mode) {
                                if (! is_numeric($mode['id']) && ! empty($mode['id'])) {
                                    if (! is_payment_mode_allowed_for_invoice($mode['id'], $invoice->id)) {
                                        continue;
                                    }
                                    $gwMethods = $configuredGatewayMethods[$mode['id']] ?? []; ?>
                            <div class="radio radio-success online-payment-radio">
                                <input type="radio"
                                    value="<?= e($mode['id']); ?>"
                                    id="pm_<?= e($mode['id']); ?>"
                                    name="paymentmode">
                                <label
                                    for="pm_<?= e($mode['id']); ?>"><?= e($mode['name']); ?></label>
                                <?php if (!empty($gwMethods)) { ?>
                                <div class="tw-text-xs tw-text-neutral-500 tw-ml-1 tw-mt-0.5">
                                    Supports: <?= e(implode(', ', $gwMethods)); ?>
                                </div>
                                <?php } ?>
                            </div>
                            <?php if (! empty($mode['description'])) { ?>
                            <div class="mbot15">
                                <?= process_text_content_for_display($mode['description']); ?>
                            </div>
                            <?php }
                            }
                            } ?>
                            <div class="form-group mtop25">
                                <?php if (get_option('allow_payment_amount_to_be_modified') == 1) { ?>
                                <label for="amount"
                                    class="control-label"><?= _l('invoice_html_amount'); ?></label>
                                <div class="input-group">
                                    <input type="number" required
                                        max="<?= e($invoice->total_left_to_pay); ?>"
                                        data-total="<?= e($invoice->total_left_to_pay); ?>"
                                        name="amount" class="form-control"
                                        value="<?= e($invoice->total_left_to_pay); ?>">
                                    <span class="input-group-addon">
                                        <?= e($invoice->symbol); ?>
                                    </span>
                                </div>
                                <?php } else {
                                    echo '<h4 class="bold mbot25">' . e(_l('invoice_html_total_pay', app_format_money($invoice->total_left_to_pay, $invoice->currency_name))) . '</h4>';
                                } ?>
                            </div>
                            <div id="pay_button">
                                <input id="pay_now" type="submit" name="make_payment" class="btn btn-success"
                                    value="<?= _l('invoice_html_online_payment_button_text'); ?>">
                            </div>
                            <input type="hidden" name="hash"
                                value="<?= e($hash); ?>">
                            <?= form_close(); ?>
                        </div>
                        <?php
                } ?>
                        <?php if (found_invoice_mode($payment_modes, $invoice->id)) { ?>
                        <div class="invoice-html-offline-payments <?php if ($found_online_mode == true) {
                            echo 'col-md-6 text-right';
                        } else {
                            echo 'col-md-12';
                        } ?>">
                            <p class="tw-mb-2.5 tw-font-medium">
                                <?= _l('invoice_html_offline_payment'); ?>
                            </p>
                            <?php foreach ($payment_modes as $mode) {
                                if (is_numeric($mode['id'])) {
                                    if (! is_payment_mode_allowed_for_invoice($mode['id'], $invoice->id)) {
                                        continue;
                                    } ?>
                            <p class="bold">
                                <?= e($mode['name']); ?>
                            </p>
                            <?php if (! empty($mode['description'])) { ?>
                            <div class="mbot15">
                                <?= process_text_content_for_display($mode['description']); ?>
                            </div>
                            <?php }
                            }
                            } ?>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<script>
    $(function() {
        new Sticky('[data-sticky]');
        var $payNowTop = $('.pay-now-top');
        if ($payNowTop.length && !$('#pay_now').isInViewport()) {
            $payNowTop.removeClass('hide');
            $('.pay-now-top').on('click', function(e) {
                e.preventDefault();
                $('html,body').animate({
                        scrollTop: $("#online_payment_form").offset().top
                    },
                    'slow');
            });
        }

        $('#online_payment_form').appFormValidator();

        var online_payments = $('.online-payment-radio');
        if (online_payments.length >= 1 && !online_payments.find('input:checked').length) {
            online_payments.first().find('input').prop('checked', true);
        }

        $('#subscription_pay_now_btn').on('click', function() {
            var $form = $('#online_payment_form');
            if (!$form.length) {
                return;
            }
            if (!online_payments.find('input:checked').length && online_payments.length >= 1) {
                online_payments.first().find('input').prop('checked', true);
            }
            if (online_payments.length === 1 || online_payments.find('input:checked').length) {
                $('<input>').attr({type: 'hidden', name: 'make_payment', value: '1'}).appendTo($form);
                $form.trigger('submit');
            } else {
                $('html, body').animate({ scrollTop: $form.offset().top - 40 }, 'slow');
            }
        });
    });
</script>