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
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
