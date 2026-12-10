<?php
defined('BASEPATH') or exit('No direct script access allowed');

get_instance()->load->helper('dhanbooks_pricing');

$packages           = $pricing['packages'] ?? [];
$comparison_catalog = $pricing['comparison_catalog'] ?? dhanbooks_pricing_comparison_catalog();
$max_discount_pct   = (int)($pricing['max_discount_pct'] ?? 20);
$show_comparison    = isset($show_comparison) ? (bool)$show_comparison : true;
$show_header        = isset($show_header) ? (bool)$show_header : true;
$grid_cols_class    = count($packages) === 2 ? 'is-cols-2' : (count($packages) >= 4 ? 'is-cols-4' : 'is-cols-3');
?>

<?php if (empty($packages)) { ?>
<div class="db-card" style="text-align:center; max-width:680px; margin:0 auto; padding:42px 28px;">
    <div class="db-icon-box" style="margin:0 auto 16px; background:#FEF3C7; color:#B45309;">
        <i class="fa-solid fa-layer-group"></i>
    </div>
    <h3 style="margin-bottom:8px;">Packages Sync Automatically from Perfex SaaS</h3>
    <p style="margin-bottom:20px;">
        No public packages are currently marked visible on the website. Enable or create packages under <strong>SaaS Management &rarr; Packages</strong> to display them here automatically.
    </p>
    <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
        <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-primary">Register Free Account</a>
        <?php if (is_staff_logged_in()) { ?>
        <a href="<?= admin_url('saas/packages'); ?>" class="db-btn db-btn-gold">Manage Packages in Admin</a>
        <?php } ?>
    </div>
</div>
<?php } else { ?>

<div class="db-mbb-pricing-wrap" data-billing-mode="yearly">
    <?php if ($show_header) { ?>
    <div class="db-mbb-header">
        <p class="db-mbb-eyebrow">All plans with</p>
        <h2 class="db-mbb-title">14-day free trial &amp; 7 days money back guarantee</h2>
        <p class="db-mbb-subtitle">Accounting &bull; Billing &bull; Inventory &bull; ERP &bull; CRM &bull; AI Financial Intelligence</p>
    </div>
    <?php } ?>

    <!-- Monthly / Yearly Switch (myBillBook style) -->
    <div class="db-mbb-toggle-area">
        <div class="db-mbb-toggle" role="tablist" aria-label="Billing Interval">
            <button type="button" class="db-mbb-toggle-btn" data-billing-toggle="monthly" role="tab" aria-selected="false">
                Monthly
            </button>
            <button type="button" class="db-mbb-toggle-btn is-active" data-billing-toggle="yearly" role="tab" aria-selected="true">
                <span class="db-mbb-save-pill">upto <?= $max_discount_pct; ?>% off</span>
                Yearly
            </button>
        </div>
    </div>

    <!-- Pricing Tier Cards -->
    <div class="db-mbb-grid <?= $grid_cols_class; ?>">
        <?php foreach ($packages as $pkg) {
            $ui          = $pkg->ui;
            $theme       = $ui['theme_data'];
            $is_popular  = !empty($ui['is_popular']);
            $has_annual_offer = !empty($ui['annual_original_formatted']);
            $has_monthly_orig = !empty($ui['monthly_original_formatted']);
            $btn_class   = $ui['cta_style'] === 'solid' ? 'is-solid' : 'is-outline';
        ?>
        <div class="db-mbb-card <?= $is_popular ? 'is-popular' : ''; ?>" style="--plan-accent: <?= e($theme['color']); ?>; --plan-tint: <?= e($theme['bg']); ?>;">
            <?php if ($is_popular && $ui['badge_text'] !== '') { ?>
            <span class="db-mbb-popular-badge"><?= e($ui['badge_text']); ?></span>
            <?php } ?>

            <div class="db-mbb-card-top">
                <div class="db-mbb-crown" aria-hidden="true">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <h3 class="db-mbb-plan-name"><?= e($pkg->name); ?></h3>
                <?php if ($ui['tagline'] !== '') { ?>
                <p class="db-mbb-tagline"><?= e($ui['tagline']); ?></p>
                <?php } elseif (!empty($pkg->description)) { ?>
                <div class="db-mbb-tagline"><?= strip_tags($pkg->description); ?></div>
                <?php } ?>

                <!-- Yearly Price Block -->
                <div class="db-mbb-price-block" data-price-view="yearly">
                    <div class="db-mbb-price-main">
                        <?php if ($ui['price_prefix'] !== '') { ?>
                        <span class="db-mbb-price-prefix"><?= e($ui['price_prefix']); ?></span>
                        <?php } ?>
                        <?php if ($ui['annual_price'] > 0 && $has_annual_offer) { ?>
                        <del class="db-mbb-strike"><?= e($ui['monthly_formatted']); ?></del>
                        <strong class="db-mbb-amount"><?= e($ui['annual_monthly_equiv_formatted']); ?></strong>
                        <span class="db-mbb-period">/month</span>
                        <?php } elseif ($ui['annual_price'] > 0) { ?>
                        <strong class="db-mbb-amount"><?= e($ui['annual_monthly_equiv_formatted']); ?></strong>
                        <span class="db-mbb-period">/month</span>
                        <?php } else { ?>
                        <strong class="db-mbb-amount"><?= e($pkg->display_price); ?></strong>
                        <span class="db-mbb-period">/ <?= e(strtolower($pkg->display_interval_label)); ?></span>
                        <?php } ?>
                    </div>
                    <p class="db-mbb-price-sub">
                        <?php if ($ui['annual_price'] > 0) { ?>
                        Pay
                        <?php if ($has_annual_offer) { ?>
                        <del><?= e($ui['annual_original_formatted']); ?></del>
                        <?php } ?>
                        <strong><?= e($ui['annual_formatted']); ?>/year.</strong> Billed annually
                        <?php } else { ?>
                        14-day free trial access
                        <?php } ?>
                    </p>
                    <?php if ($ui['annual_offer_badge'] !== '' || !empty($ui['annual_savings_formatted'])) { ?>
                    <div class="db-mbb-offer-chip">
                        <i class="fa-solid fa-bolt"></i>
                        <span><?= e($ui['annual_offer_badge'] !== '' ? $ui['annual_offer_badge'] : ('Save ' . $ui['annual_savings_formatted'] . ' in Year 1')); ?></span>
                    </div>
                    <?php } ?>
                </div>

                <!-- Monthly Price Block -->
                <div class="db-mbb-price-block is-hidden" data-price-view="monthly">
                    <div class="db-mbb-price-main">
                        <?php if ($ui['price_prefix'] !== '') { ?>
                        <span class="db-mbb-price-prefix"><?= e($ui['price_prefix']); ?></span>
                        <?php } ?>
                        <?php if ($has_monthly_orig) { ?>
                        <del class="db-mbb-strike"><?= e($ui['monthly_original_formatted']); ?></del>
                        <?php } ?>
                        <strong class="db-mbb-amount"><?= e($ui['monthly_price'] > 0 ? $ui['monthly_formatted'] : $pkg->display_price); ?></strong>
                        <span class="db-mbb-period">/month</span>
                    </div>
                    <p class="db-mbb-price-sub">
                        Billed monthly &bull; <?= e($ui['renewal_note'] ?: 'Switch to Yearly to save 20%'); ?>
                    </p>
                    <?php if (!empty($ui['annual_savings_formatted'])) { ?>
                    <div class="db-mbb-offer-chip is-muted">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Save <?= e($ui['annual_savings_formatted']); ?>/yr with annual launch plan</span>
                    </div>
                    <?php } ?>
                </div>

                <a href="<?= e($ui['cta_href']); ?>" class="db-mbb-cta <?= $btn_class; ?>">
                    <?= e($ui['cta_label']); ?>
                </a>
            </div>

            <?php if (!empty($ui['card_highlights'])) { ?>
            <div class="db-mbb-card-bottom">
                <p class="db-mbb-highlights-label">Plan includes:</p>
                <ul class="db-mbb-highlights">
                    <?php foreach ($ui['card_highlights'] as $item) { ?>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?= e($item); ?></span>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <?php } ?>
        </div>
        <?php } ?>
    </div>

    <?php if (!$show_comparison) {
        $total_comp_features = 0;
        foreach ($comparison_catalog as $cat_item) {
            $total_comp_features += count($cat_item['features'] ?? []);
        }
    ?>
    <div style="text-align:center; margin-top:34px;">
        <a href="<?= site_url('pricing#feature-comparison'); ?>" class="db-btn db-btn-outline">
            Compare All <?= (int)$total_comp_features; ?> Plan Features <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
    <?php } else { ?>

    <!-- Detailed Feature Comparison Matrix (Matches DhanBooks Subscription Workbook) -->
    <div class="db-mbb-compare-section" id="feature-comparison">
        <div class="db-mbb-compare-head">
            <div>
                <span class="db-section-tag">Side-by-Side Comparison</span>
                <h3>Detailed Plan &amp; Feature Comparison</h3>
                <p>Included = included in plan &bull; Add-on = separately priced module &bull; Live synced from CRM packages</p>
            </div>
            <div class="db-mbb-compare-controls">
                <label class="db-mbb-diff-toggle">
                    <input type="checkbox" id="db-compare-diff-only">
                    <span>Show differences only</span>
                </label>
                <button type="button" class="db-btn db-btn-outline db-btn-sm" id="db-compare-expand-all" data-state="expanded">
                    Collapse All
                </button>
            </div>
        </div>

        <div class="db-mbb-table-scroll">
            <table class="db-mbb-compare-table">
                <thead>
                    <tr>
                        <th class="col-feature">
                            <span>Choose your plan</span>
                            <small>All prices exclude applicable GST</small>
                        </th>
                        <?php foreach ($packages as $pkg) {
                            $ui = $pkg->ui;
                            $theme = $ui['theme_data'];
                        ?>
                        <th class="col-plan <?= $ui['is_popular'] ? 'is-popular' : ''; ?>" style="--plan-accent: <?= e($theme['color']); ?>;">
                            <div class="th-plan-inner">
                                <?php if ($ui['is_popular'] && $ui['badge_text'] !== '') { ?>
                                <span class="th-badge"><?= e($ui['badge_text']); ?></span>
                                <?php } ?>
                                <strong class="th-plan-title"><?= e($pkg->name); ?></strong>
                                <?php if ($ui['tagline'] !== '') { ?>
                                <span class="th-plan-tag"><?= e($ui['tagline']); ?></span>
                                <?php } ?>
                                <div class="th-plan-price" data-price-view="yearly">
                                    <?= e($ui['annual_price'] > 0 ? $ui['annual_formatted'] . '/yr' : $pkg->display_price); ?>
                                </div>
                                <div class="th-plan-price is-hidden" data-price-view="monthly">
                                    <?= e($ui['monthly_price'] > 0 ? $ui['monthly_formatted'] . '/mo' : $pkg->display_price); ?>
                                </div>
                                <a href="<?= e($ui['cta_href']); ?>" class="th-plan-btn <?= $ui['cta_style'] === 'solid' ? 'is-solid' : ''; ?>">
                                    <?= e($ui['cta_label']); ?>
                                </a>
                            </div>
                        </th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comparison_catalog as $cat_idx => $cat) {
                        $cat_key = $cat['key'];
                    ?>
                    <tr class="db-cat-row" data-cat-toggle="<?= e($cat_key); ?>">
                        <td colspan="<?= count($packages) + 1; ?>">
                            <button type="button" class="db-cat-btn" aria-expanded="true" data-cat-target="<?= e($cat_key); ?>">
                                <span><i class="<?= e($cat['icon']); ?>"></i> <?= e($cat['title']); ?></span>
                                <i class="fa-solid fa-chevron-up db-cat-chevron"></i>
                            </button>
                        </td>
                    </tr>
                    <?php foreach ($cat['features'] as $feat) {
                        $fk = $feat['key'];
                        $row_vals = [];
                        foreach ($packages as $pkg) {
                            $raw = $pkg->ui['comparison'][$fk] ?? '';
                            $row_vals[] = strtolower(trim((string)$raw));
                        }
                        $is_same = count(array_unique($row_vals)) <= 1;
                    ?>
                    <tr class="db-feat-row" data-cat-group="<?= e($cat_key); ?>" data-row-same="<?= $is_same ? '1' : '0'; ?>">
                        <td class="col-feature-label"><?= e($feat['label']); ?></td>
                        <?php foreach ($packages as $pkg) {
                            $raw_val = $pkg->ui['comparison'][$fk] ?? '';
                            $badge = dhanbooks_render_comparison_badge($raw_val);
                        ?>
                        <td class="col-plan-cell <?= $pkg->ui['is_popular'] ? 'is-popular' : ''; ?>">
                            <?php if ($badge['type'] === 'included') { ?>
                            <span class="db-comp-pill is-included"><i class="fa-solid fa-check"></i> Included</span>
                            <?php } elseif ($badge['type'] === 'excluded') { ?>
                            <span class="db-comp-pill is-excluded" title="<?= e($badge['text']); ?>"><i class="fa-solid fa-minus"></i> <?= e($badge['text']); ?></span>
                            <?php } elseif ($badge['type'] === 'addon') { ?>
                            <span class="db-comp-pill is-addon"><?= e($badge['text']); ?></span>
                            <?php } elseif ($badge['type'] === 'partial') { ?>
                            <span class="db-comp-pill is-partial"><?= e($badge['text']); ?></span>
                            <?php } elseif ($badge['type'] === 'highlight') { ?>
                            <span class="db-comp-pill is-highlight"><?= e($badge['text']); ?></span>
                            <?php } else { ?>
                            <strong class="db-comp-value"><?= e($badge['text']); ?></strong>
                            <?php } ?>
                        </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="db-mbb-terms">
            <h4>Terms &amp; Notes</h4>
            <ul>
                <li>All prices exclude applicable GST. Launch price applies to the first year only, subject to offer approval; renewals apply at standard annual pricing.</li>
                <li><sup>1</sup> Subject to eligibility, integration availability and statutory portal requirements.</li>
                <li><sup>2</sup> AI usage limits to be confirmed before purchase; software insights assist accounting teams and are not human CA/CFO advisory services.</li>
                <li><sup>3</sup> Third-party messaging or integration charges may apply. Optional add-on modules such as POS or onboarding/migration are quoted separately unless marked Included.</li>
            </ul>
        </div>
    </div>
    <?php } ?>
</div>
<?php } ?>
