<?php
defined('BASEPATH') or exit('No direct script access allowed');

$packages = $pricing['packages'] ?? [];
$grouped  = $pricing['grouped'] ?? [];
$groups   = array_keys($grouped);
$show_filter = count($groups) > 1;
?>

<?php if (empty($packages)) { ?>
<div class="db-card" style="text-align:center; max-width:680px; margin:0 auto; padding:42px 28px;">
    <div class="db-icon-box" style="margin:0 auto 16px; background:#FEF3C7; color:#B45309;">
        <i class="fa-solid fa-layer-group"></i>
    </div>
    <h3 style="margin-bottom:8px;">Packages Sync Automatically from Perfex SaaS</h3>
    <p style="margin-bottom:20px;">
        No public packages are currently enabled in the CRM database. Once an administrator creates and enables a package under <strong>SaaS Management &rarr; Packages</strong>, it will appear here automatically.
    </p>
    <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
        <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-primary">Register Free Account</a>
        <?php if (is_staff_logged_in()) { ?>
        <a href="<?= admin_url('perfex_saas/packages/create'); ?>" class="db-btn db-btn-gold">Create Package in Admin</a>
        <?php } ?>
    </div>
</div>
<?php } else { ?>

<?php if ($show_filter) { ?>
<div style="text-align:center;">
    <div class="db-pricing-filter" role="tablist" aria-label="Billing Cycle">
        <button type="button" class="db-filter-btn is-active" data-pricing-filter="all">All Plans</button>
        <?php foreach ($groups as $g) { ?>
        <button type="button" class="db-filter-btn" data-pricing-filter="<?= e($g); ?>"><?= e($g); ?></button>
        <?php } ?>
    </div>
</div>
<?php } ?>

<div class="db-grid-3">
    <?php foreach ($packages as $pkg) {
        $is_featured = (int)($pkg->is_default ?? 0) === 1;
        $features    = array_merge($pkg->display_limits ?? [], $pkg->display_modules ?? []);
    ?>
    <div class="db-pricing-card <?= $is_featured ? 'is-featured' : ''; ?>" data-pricing-group="<?= e($pkg->display_group_alias); ?>">
        <?php if ($is_featured) { ?>
        <span class="db-popular-badge"><i class="fa-solid fa-star"></i> Recommended</span>
        <?php } ?>

        <div>
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
                <h3 style="margin:0; font-size:1.3rem; font-weight:800; color:#0B3558;"><?= e($pkg->name); ?></h3>
                <?php if ((int)($pkg->trial_period ?? 0) > 0) { ?>
                <span class="db-pill db-pill-green"><?= (int)$pkg->trial_period; ?>-Day Trial</span>
                <?php } ?>
            </div>

            <div class="db-price-row">
                <span class="db-price-amount"><?= e($pkg->display_price); ?></span>
                <span class="db-price-interval">/ <?= e(strtolower($pkg->display_interval_label)); ?></span>
            </div>

            <?php if (!empty($pkg->description)) { ?>
            <div style="font-size:0.92rem; color:#64748B; margin-bottom:14px;">
                <?= @html_purify($pkg->description); ?>
            </div>
            <?php } ?>

            <?php if (!empty($features)) { ?>
            <ul class="db-feature-list">
                <?php foreach ($features as $feat) { ?>
                <li>
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= e($feat); ?></span>
                </li>
                <?php } ?>
            </ul>
            <?php } ?>
        </div>

        <a href="<?= e($pkg->register_url); ?>" class="db-btn <?= $is_featured ? 'db-btn-gold' : 'db-btn-primary'; ?>" style="width:100%;">
            Get Started <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
    <?php } ?>
</div>
<?php } ?>
