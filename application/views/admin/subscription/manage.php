<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$currentPkg = $ctx['package'] ?? null;
$limits     = $ctx['limits'] ?? [];
$metrics    = [
    ['key' => 'business_users',   'label' => 'Business Users',   'icon' => 'fa-solid fa-users',              'limit' => $limits['business_users'] ?? -1,   'used' => $usage['business_users'] ?? 0],
    ['key' => 'accountants',      'label' => 'Accountant Login', 'icon' => 'fa-solid fa-calculator',         'limit' => $limits['accountants'] ?? -1,      'used' => $usage['accountants'] ?? 0],
    ['key' => 'company_profiles', 'label' => 'Company Profiles', 'icon' => 'fa-solid fa-building',           'limit' => $limits['company_profiles'] ?? -1, 'used' => $usage['company_profiles'] ?? 0],
    ['key' => 'annual_invoices',  'label' => 'Annual Invoices',  'icon' => 'fa-solid fa-file-invoice',       'limit' => $limits['annual_invoices'] ?? -1,  'used' => $usage['annual_invoices'] ?? 0],
    ['key' => 'warehouses',       'label' => 'Warehouses',       'icon' => 'fa-solid fa-warehouse',          'limit' => $limits['warehouses'] ?? -1,       'used' => $usage['warehouses'] ?? 0],
];
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-flex tw-flex-wrap tw-justify-between tw-items-center tw-gap-3 tw-mb-4">
                    <div>
                        <h4 class="tw-my-0 tw-font-bold tw-text-lg text-primary">
                            <i class="fa-solid fa-crown tw-mr-1 text-warning"></i>
                            Subscription &amp; Package Usage
                        </h4>
                        <p class="text-muted tw-mb-0" style="font-size:13px;">
                            Active Package:
                            <strong><?= $currentPkg ? e($currentPkg->name) : ($ctx['is_super_admin'] ? 'Super Admin (Unrestricted Platform)' : 'Not Assigned'); ?></strong>
                            <?php if (!empty($ctx['enforced'])) { ?>
                                &bull; Support: <strong><?= e($limits['support_tier'] ?? 'Email'); ?></strong>
                            <?php } ?>
                        </p>
                    </div>
                    <?php if ($can_manage_plans) { ?>
                    <div class="tw-flex tw-gap-2">
                        <a href="<?= admin_url('saas/packages'); ?>" class="btn btn-default btn-sm">
                            <i class="fa-solid fa-sliders"></i> Configure Package Limits
                        </a>
                    </div>
                    <?php } ?>
                </div>

                <?php if ($can_manage_plans) {
                    $curTab = $active_tab ?? 'overview';
                ?>
                <ul class="nav nav-tabs tw-mb-4" role="tablist">
                    <li role="presentation" class="<?= $curTab === 'overview' ? 'active' : ''; ?>">
                        <a href="<?= admin_url('subscription'); ?>">
                            <i class="fa-solid fa-layer-group tw-mr-1"></i> Plans &amp; Usage
                        </a>
                    </li>
                    <li role="presentation" class="<?= $curTab === 'payments' ? 'active' : ''; ?>">
                        <a href="<?= admin_url('subscription?tab=payments'); ?>">
                            <i class="fa-solid fa-receipt tw-mr-1"></i> Subscription Payments
                        </a>
                    </li>
                    <li role="presentation" class="<?= $curTab === 'gateways' ? 'active' : ''; ?>">
                        <a href="<?= admin_url('subscription?tab=gateways'); ?>">
                            <i class="fa-solid fa-credit-card tw-mr-1"></i> Payment Gateways
                        </a>
                    </li>
                </ul>
                <?php } ?>

                <?php if (($active_tab ?? 'overview') === 'payments' && $can_manage_plans) {
                    $statuses = ['', 'Unpaid', 'Pending', 'Paid', 'Failed', 'Cancelled', 'Refunded'];
                    $badgeMap = [
                        'Unpaid'    => 'label-warning',
                        'Pending'   => 'label-info',
                        'Paid'      => 'label-success',
                        'Failed'    => 'label-danger',
                        'Cancelled' => 'label-default',
                        'Refunded'  => 'label-warning',
                    ];
                ?>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tw-flex tw-flex-wrap tw-justify-between tw-items-center tw-gap-2 tw-mb-4">
                            <div>
                                <h4 class="tw-mt-0 tw-mb-1 tw-font-semibold">Subscription Invoices &amp; Payment Audit</h4>
                                <p class="text-muted tw-mb-0" style="font-size:13px;">Monitor online &amp; offline subscription payments, verify pending gateway orders, or process supported refunds.</p>
                            </div>
                            <div class="tw-flex tw-flex-wrap tw-gap-1">
                                <?php foreach ($statuses as $st) {
                                    $isSel = ($status_filter ?? '') === $st;
                                    $url = $st === '' ? admin_url('subscription?tab=payments') : admin_url('subscription?tab=payments&status=' . urlencode($st));
                                ?>
                                <a href="<?= $url; ?>" class="btn btn-xs <?= $isSel ? 'btn-primary' : 'btn-default'; ?>">
                                    <?= $st === '' ? 'All' : e($st); ?>
                                </a>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Customer</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Payment Method</th>
                                        <th>Transaction / Order ID</th>
                                        <th>Payment Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($subscription_payments)) { ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No subscription invoices found for the selected filter.</td>
                                    </tr>
                                    <?php } else {
                                        foreach ($subscription_payments as $sp) {
                                            $effStatus = $sp->effective_status ?? 'Unpaid';
                                            $bClass = $badgeMap[$effStatus] ?? 'label-default';
                                            $txOrderId = $sp->order_id ?: '';
                                            $txRef = $sp->gateway_transaction_id ?: ($sp->record_transactionid ?: $txOrderId);
                                            $gwCode = $sp->gateway ?: ($sp->record_paymentmode ?: '');
                                            $payMethod = $sp->payment_method_type ?: ($sp->record_paymentmethod ?: ($gwCode ? strtoupper($gwCode) : '—'));
                                            $payDate = $sp->verified_at ?: ($sp->record_date ?: $sp->invoice_date);
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="<?= site_url('invoice/' . (int) $sp->invoice_id . '/' . $sp->invoice_hash); ?>" target="_blank" class="tw-font-semibold">
                                                <?= e(format_invoice_number($sp->invoice_id)); ?>
                                            </a>
                                        </td>
                                        <td><?= e($sp->client_name ?: ('Client #' . (int) $sp->clientid)); ?></td>
                                        <td><?= e($sp->package_name ?: 'Subscription'); ?></td>
                                        <td class="tw-font-semibold"><?= e(app_format_money($sp->total, $sp->currency_name ?: 'INR')); ?></td>
                                        <td>
                                            <span class="label <?= e($bClass); ?>"><?= e($effStatus); ?></span>
                                            <?php if (!empty($sp->failure_reason) && in_array($effStatus, ['Failed', 'Cancelled'], true)) { ?>
                                            <div class="text-danger" style="font-size:11px; max-width:200px;"><?= e($sp->failure_reason); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td><?= e($payMethod); ?></td>
                                        <td>
                                            <?php if ($txRef) { ?>
                                            <code style="font-size:11px;"><?= e($txRef); ?></code>
                                            <?php } else { ?>
                                            <span class="text-muted">—</span>
                                            <?php } ?>
                                        </td>
                                        <td><?= $payDate ? e(_dt($payDate)) : '—'; ?></td>
                                        <td>
                                            <div class="tw-flex tw-flex-wrap tw-gap-1">
                                                <a href="<?= site_url('invoice/' . (int) $sp->invoice_id . '/' . $sp->invoice_hash); ?>" target="_blank" class="btn btn-default btn-xs" title="View Invoice">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <?php if ($effStatus === 'Pending' && $gwCode === 'cashfree' && $txOrderId !== '') { ?>
                                                <?= form_open(admin_url('subscription/verify_payment'), ['style' => 'display:inline-block;']); ?>
                                                    <input type="hidden" name="invoice_id" value="<?= (int) $sp->invoice_id; ?>">
                                                    <input type="hidden" name="gateway" value="cashfree">
                                                    <input type="hidden" name="gateway_order_id" value="<?= e($txOrderId); ?>">
                                                    <button type="submit" class="btn btn-info btn-xs">Verify</button>
                                                <?= form_close(); ?>
                                                <?php } ?>
                                                <?php if ($effStatus === 'Paid' && $gwCode === 'cashfree' && $txOrderId !== '' && is_admin()) { ?>
                                                <?= form_open(admin_url('subscription/refund_payment'), ['style' => 'display:inline-block;', 'onsubmit' => "return confirm('Initiate refund for this Cashfree payment?');"]); ?>
                                                    <input type="hidden" name="invoice_id" value="<?= (int) $sp->invoice_id; ?>">
                                                    <input type="hidden" name="gateway" value="cashfree">
                                                    <input type="hidden" name="gateway_order_id" value="<?= e($txOrderId); ?>">
                                                    <input type="hidden" name="amount" value="<?= e((string) $sp->total); ?>">
                                                    <input type="hidden" name="refund_note" value="Admin initiated refund from Subscription Payments">
                                                    <button type="submit" class="btn btn-warning btn-xs">Refund</button>
                                                <?= form_close(); ?>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php } elseif (($active_tab ?? 'overview') === 'gateways' && $can_manage_plans && is_admin()) { ?>
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="tw-mt-0 tw-mb-1 tw-font-semibold">Payment Gateway Configuration</h4>
                        <p class="text-muted tw-mb-4" style="font-size:13px;">
                            Enable and configure supported online gateways. Only active gateways with valid credentials are offered on subscription invoices. Secret credentials are encrypted and never echoed back to the browser.
                        </p>
                        <div class="row">
                            <?php foreach ($payment_gateways as $gw) { ?>
                            <div class="col-md-6 tw-mb-4">
                                <div style="border:1px solid <?= $gw['is_configured'] ? '#86EFAC' : '#E2E8F0'; ?>; border-radius:10px; padding:18px; background:#fff;">
                                    <?= form_open(admin_url('subscription/save_gateway')); ?>
                                        <input type="hidden" name="gateway_id" value="<?= e($gw['id']); ?>">
                                        <div class="tw-flex tw-justify-between tw-items-center tw-mb-3">
                                            <div>
                                                <h4 class="tw-my-0 tw-font-bold"><?= e($gw['name']); ?></h4>
                                                <?php if (!empty($gw['methods'])) { ?>
                                                <div class="tw-mt-1 tw-flex tw-flex-wrap tw-gap-1">
                                                    <?php foreach ($gw['methods'] as $ml) { ?>
                                                    <span class="label label-default"><?= e($ml); ?></span>
                                                    <?php } ?>
                                                </div>
                                                <?php } ?>
                                            </div>
                                            <div class="text-right">
                                                <?php if ($gw['is_configured']) { ?>
                                                <span class="label label-success">Ready</span>
                                                <?php } elseif ($gw['active']) { ?>
                                                <span class="label label-warning">Needs Credentials</span>
                                                <?php } else { ?>
                                                <span class="label label-default">Disabled</span>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <div class="checkbox checkbox-primary tw-mb-3">
                                            <input type="checkbox" name="active" value="1" id="gw_active_<?= e($gw['id']); ?>" <?= $gw['active'] ? 'checked' : ''; ?>>
                                            <label for="gw_active_<?= e($gw['id']); ?>">Enable <?= e($gw['name']); ?> for invoices &amp; subscriptions</label>
                                        </div>

                                        <?php foreach ($gw['fields'] as $fld) {
                                            $fname = $fld['name'];
                                            $inputId = 'gw_' . $gw['id'] . '_' . $fname;
                                        ?>
                                        <div class="form-group">
                                            <label for="<?= e($inputId); ?>">
                                                <?= e($fld['label']); ?>
                                                <?php if ($fld['encrypted'] && $fld['is_configured']) { ?>
                                                <span class="text-success tw-text-xs">(Configured)</span>
                                                <?php } ?>
                                            </label>
                                            <?php if ($fld['type'] === 'yes_no') { ?>
                                            <select name="settings[<?= e($fname); ?>]" id="<?= e($inputId); ?>" class="form-control">
                                                <option value="1" <?= ((string)$fld['value'] === '1') ? 'selected' : ''; ?>>Yes</option>
                                                <option value="0" <?= ((string)$fld['value'] !== '1') ? 'selected' : ''; ?>>No</option>
                                            </select>
                                            <?php } else { ?>
                                            <input
                                                type="<?= $fld['encrypted'] ? 'password' : 'text'; ?>"
                                                name="settings[<?= e($fname); ?>]"
                                                id="<?= e($inputId); ?>"
                                                class="form-control"
                                                autocomplete="new-password"
                                                value="<?= $fld['encrypted'] ? '' : e((string)$fld['value']); ?>"
                                                placeholder="<?= $fld['encrypted'] && $fld['is_configured'] ? 'Already configured — leave blank to keep existing' : ('Enter ' . e($fld['label'])); ?>"
                                            >
                                            <?php } ?>
                                        </div>
                                        <?php } ?>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa-solid fa-floppy-disk tw-mr-1"></i> Save <?= e($gw['name']); ?> Settings
                                        </button>
                                    <?= form_close(); ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } else { ?>

                <!-- Live Package Usage Bars -->
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="tw-mt-0 tw-mb-3 tw-font-semibold">Current Package Usage</h4>
                        <div class="row">
                            <?php foreach ($metrics as $m) {
                                $lim = (int) $m['limit'];
                                $used = (int) $m['used'];
                                $isUnlim = $lim === -1;
                                $pct = $isUnlim ? 0 : ($lim > 0 ? min(100, round(($used / $lim) * 100)) : 100);
                                $barClass = $pct >= 90 ? 'progress-bar-danger' : ($pct >= 70 ? 'progress-bar-warning' : 'progress-bar-success');
                            ?>
                            <div class="col-md-4 col-sm-6 tw-mb-4">
                                <div style="border:1px solid #E2E8F0; border-radius:10px; padding:14px; background:#FAFBFD;">
                                    <div class="tw-flex tw-justify-between tw-items-center tw-mb-2">
                                        <span class="tw-font-semibold"><i class="<?= e($m['icon']); ?> tw-mr-1 text-primary"></i> <?= e($m['label']); ?></span>
                                        <span class="badge"><?= number_format($used); ?> / <?= $isUnlim ? 'Unlimited' : number_format($lim); ?></span>
                                    </div>
                                    <div class="progress progress-bar-mini tw-mb-1" style="height:8px;">
                                        <div class="progress-bar <?= $barClass; ?>" style="width:<?= $isUnlim ? 15 : $pct; ?>%;"></div>
                                    </div>
                                    <small class="text-muted">
                                        <?= $isUnlim ? 'Unlimited under current plan' : (max(0, $lim - $used) . ' remaining'); ?>
                                    </small>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Subscription Cards (Silver, Gold, Platinum) -->
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tw-flex tw-flex-wrap tw-justify-between tw-items-center tw-mb-4">
                            <div>
                                <h4 class="tw-mt-0 tw-mb-1 tw-font-semibold">Available Subscription Packages</h4>
                                <p class="text-muted tw-mb-0" style="font-size:13px;">All prices and limits are loaded live from the package catalog.</p>
                            </div>
                        </div>

                        <div class="row">
                            <?php foreach ($packages as $pkg) {
                                $ui        = $pkg->ui;
                                $plimits   = $pkg->limits;
                                $isCurrent = $currentPkg && (int) $currentPkg->id === (int) $pkg->id;
                                $isPopular = !empty($ui['is_popular']);
                                $accent    = $ui['theme_data']['color'] ?? '#4F46E5';
                            ?>
                            <div class="col-md-4 tw-mb-4">
                                <div style="border:<?= $isPopular ? '2px solid ' . e($accent) : '1px solid #E2E8F0'; ?>; border-radius:14px; padding:22px; height:100%; background:#fff; position:relative; box-shadow:0 4px 16px rgba(15,23,42,0.05);">
                                    <?php if ($isPopular && !empty($ui['badge_text'])) { ?>
                                    <span style="position:absolute; top:-11px; right:18px; background:<?= e($accent); ?>; color:#fff; padding:3px 12px; border-radius:999px; font-size:11px; font-weight:700;">
                                        <?= e($ui['badge_text']); ?>
                                    </span>
                                    <?php } ?>

                                    <h3 style="margin-top:0; color:<?= e($accent); ?>; font-weight:800;"><?= e($pkg->name); ?></h3>
                                    <p class="text-muted" style="font-size:13px; min-height:20px;"><?= e($ui['tagline'] ?? ''); ?></p>

                                    <div style="margin:14px 0 18px;">
                                        <span style="font-size:26px; font-weight:800; color:#0F172A;">
                                            <?= e(dhanbooks_format_pricing_amount($ui['annual_monthly_equiv'] > 0 ? $ui['annual_monthly_equiv'] : $ui['monthly_price'], $ui['currency_symbol'])); ?>
                                        </span>
                                        <span class="text-muted">/month</span>
                                        <?php if ($ui['annual_price'] > 0) { ?>
                                        <div class="text-muted" style="font-size:12px;">
                                            Pay <?= e(dhanbooks_format_pricing_amount($ui['annual_price'], $ui['currency_symbol'])); ?>/year. Billed annually
                                        </div>
                                        <?php } ?>
                                    </div>

                                    <ul style="list-style:none; padding:0; margin:0 0 18px; font-size:13px; line-height:1.9;">
                                        <li><i class="fa-solid fa-circle-check text-success"></i> Business Users: <strong><?= $plimits['business_users'] === -1 ? 'Unlimited' : (int) $plimits['business_users']; ?></strong></li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> Accountant Login: <strong><?= !empty($plimits['accountant_included']) ? 'Included' : 'Not Included'; ?></strong></li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> Company Profiles: <strong><?= $plimits['company_profiles'] === -1 ? 'Unlimited' : (int) $plimits['company_profiles']; ?></strong></li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> Annual Invoices: <strong><?= $plimits['annual_invoices'] === -1 ? 'Unlimited' : number_format((int) $plimits['annual_invoices']); ?></strong></li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> Warehouses: <strong><?= $plimits['warehouse_mode'] === 'single' ? 'Single Warehouse' : ($plimits['warehouse_mode'] === 'none' ? 'Not Included' : 'Multiple Warehouses'); ?></strong></li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> Support: <strong><?= e($plimits['support_tier']); ?></strong></li>
                                    </ul>

                                    <?php if ($isCurrent) { ?>
                                        <button type="button" class="btn btn-success btn-block" disabled>
                                            <i class="fa-solid fa-check"></i> Current Active Plan
                                        </button>
                                    <?php } else { ?>
                                        <?= form_open(admin_url('subscription/change_plan')); ?>
                                            <input type="hidden" name="package_id" value="<?= (int) $pkg->id; ?>">
                                            <input type="hidden" name="billing_cycle" value="yearly">
                                            <button type="submit" class="btn <?= $isPopular ? 'btn-primary' : 'btn-default'; ?> btn-block">
                                                <?= ($currentPkg && (float) $pkg->price > (float) $currentPkg->price) ? 'Upgrade to ' . e($pkg->name) : 'Switch to ' . e($pkg->name); ?>
                                            </button>
                                        <?= form_close(); ?>
                                    <?php } ?>

                                    <?php if ($can_manage_plans) { ?>
                                    <div class="text-center tw-mt-2">
                                        <a href="<?= admin_url('saas/packages/edit/' . (int) $pkg->id); ?>" class="text-muted" style="font-size:12px;">
                                            <i class="fa-regular fa-pen-to-square"></i> Edit Limits in Package Settings
                                        </a>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
