<?php
defined('BASEPATH') or exit('No direct script access allowed');

get_instance()->load->helper('dhanbooks_pricing');

$pkg_obj     = isset($package) && is_object($package) ? $package : null;
$ui          = dhanbooks_extract_package_ui_meta($pkg_obj, $currency ?? null);
$themes      = dhanbooks_pricing_themes();
$catalog     = dhanbooks_pricing_comparison_catalog();
$raw_ui      = ($pkg_obj && isset($pkg_obj->metadata->pricing_ui))
    ? (json_decode(json_encode($pkg_obj->metadata->pricing_ui), true) ?: [])
    : [];

$show_on_website_val = isset($raw_ui['show_on_website']) ? (string)$raw_ui['show_on_website'] : '1';
$is_popular_val      = isset($raw_ui['is_popular']) ? (string)$raw_ui['is_popular'] : ((isset($pkg_obj->is_default) && $pkg_obj->is_default == '1') ? '1' : '0');
$highlights_text     = isset($raw_ui['card_highlights']) ? (string)$raw_ui['card_highlights'] : implode("\n", $ui['card_highlights']);

$presets = [
    'silver' => [
        'tagline'                => 'Shops & professionals',
        'theme'                  => 'amber',
        'is_popular'             => '0',
        'badge_text'             => '',
        'sort_order'             => '1',
        'currency_symbol'        => '₹',
        'price_prefix'           => '',
        'monthly_price'          => '699',
        'monthly_original_price' => '',
        'annual_original_price'  => '8388',
        'annual_price'           => '6710.4',
        'annual_offer_badge'     => 'Launch Offer • 20% Off (3 Days)',
        'renewal_note'           => 'Standard annual price on renewal',
        'cta_label'              => 'Sign up for free',
        'cta_style'              => 'outline',
        'comparison'             => [],
    ],
    'gold' => [
        'tagline'                => 'Growing traders & SMEs',
        'theme'                  => 'indigo',
        'is_popular'             => '1',
        'badge_text'             => 'Most Popular',
        'sort_order'             => '2',
        'currency_symbol'        => '₹',
        'price_prefix'           => '',
        'monthly_price'          => '1699',
        'monthly_original_price' => '',
        'annual_original_price'  => '20388',
        'annual_price'           => '16310.4',
        'annual_offer_badge'     => 'Launch Offer • 20% Off (3 Days)',
        'renewal_note'           => 'Standard annual price on renewal',
        'cta_label'              => 'Sign up for free',
        'cta_style'              => 'outline',
        'comparison'             => [],
    ],
    'platinum' => [
        'tagline'                => 'MSMEs & startups',
        'theme'                  => 'emerald',
        'is_popular'             => '0',
        'badge_text'             => '',
        'sort_order'             => '3',
        'currency_symbol'        => '₹',
        'price_prefix'           => 'Starts at',
        'monthly_price'          => '2699',
        'monthly_original_price' => '',
        'annual_original_price'  => '32388',
        'annual_price'           => '25910.4',
        'annual_offer_badge'     => 'Launch Offer • 20% Off (3 Days)',
        'renewal_note'           => 'Standard annual price on renewal',
        'cta_label'              => 'Talk to Sales',
        'cta_style'              => 'solid',
        'comparison'             => [],
    ],
];
foreach ($catalog as $cat) {
    foreach ($cat['features'] as $feat) {
        foreach (['silver', 'gold', 'platinum'] as $tier_key) {
            $presets[$tier_key]['comparison'][$feat['key']] = $feat['defaults'][$tier_key] ?? '';
        }
    }
}
?>

<div class="col-md-12">
    <div class="panel_s">
        <div class="panel-body">
            <div class="tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-3 tw-mb-4">
                <div>
                    <h4 class="tw-mt-0 tw-mb-1 tw-font-semibold">
                        <i class="fa fa-tags tw-mr-1 text-primary"></i>
                        Website Pricing Card &amp; Comparison Settings
                    </h4>
                    <p class="text-muted tw-mb-0" style="font-size: 13px;">
                        Controls how this package renders on the public <code>/pricing</code> page (Monthly/Yearly toggle, launch offer strikethrough price, badges, CTA, and comparison table).
                    </p>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Quick Tier Presets">
                    <button type="button" class="btn btn-default db-apply-preset" data-tier="silver">Silver Preset</button>
                    <button type="button" class="btn btn-default db-apply-preset" data-tier="gold">Gold Preset</button>
                    <button type="button" class="btn btn-default db-apply-preset" data-tier="platinum">Platinum Preset</button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="pricing_ui_show_on_website">Show on Public Pricing Page</label>
                        <select name="metadata[pricing_ui][show_on_website]" id="pricing_ui_show_on_website" class="form-control">
                            <option value="1" <?= $show_on_website_val === '1' ? 'selected' : ''; ?>>Yes - Display on /pricing</option>
                            <option value="0" <?= $show_on_website_val === '0' ? 'selected' : ''; ?>>No - Hide from /pricing</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="pricing_ui_tagline">Best For / Tagline</label>
                        <input type="text" class="form-control" id="pricing_ui_tagline"
                            name="metadata[pricing_ui][tagline]"
                            value="<?= e($raw_ui['tagline'] ?? $ui['tagline']); ?>"
                            placeholder="e.g. Growing traders & SMEs">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="pricing_ui_theme">Card Theme / Crown Color</label>
                        <select name="metadata[pricing_ui][theme]" id="pricing_ui_theme" class="form-control">
                            <?php foreach ($themes as $tkey => $theme) : ?>
                            <option value="<?= e($tkey); ?>" <?= $ui['theme'] === $tkey ? 'selected' : ''; ?>>
                                <?= e($theme['label']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="pricing_ui_sort_order">Card Sort Order</label>
                        <input type="number" class="form-control" id="pricing_ui_sort_order"
                            name="metadata[pricing_ui][sort_order]"
                            value="<?= e($raw_ui['sort_order'] ?? $ui['sort_order']); ?>"
                            min="0" step="1">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_is_popular">Highlight Card</label>
                        <select name="metadata[pricing_ui][is_popular]" id="pricing_ui_is_popular" class="form-control">
                            <option value="0" <?= $is_popular_val === '0' ? 'selected' : ''; ?>>Standard Card</option>
                            <option value="1" <?= $is_popular_val === '1' ? 'selected' : ''; ?>>Featured / Most Popular</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_badge_text">Highlight Badge Text</label>
                        <input type="text" class="form-control" id="pricing_ui_badge_text"
                            name="metadata[pricing_ui][badge_text]"
                            value="<?= e($raw_ui['badge_text'] ?? $ui['badge_text']); ?>"
                            placeholder="Most Popular">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_currency_symbol">Display Currency</label>
                        <input type="text" class="form-control" id="pricing_ui_currency_symbol"
                            name="metadata[pricing_ui][currency_symbol]"
                            value="<?= e($raw_ui['currency_symbol'] ?? ''); ?>"
                            placeholder="e.g. ₹ (blank = default)">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_price_prefix">Price Prefix</label>
                        <input type="text" class="form-control" id="pricing_ui_price_prefix"
                            name="metadata[pricing_ui][price_prefix]"
                            value="<?= e($raw_ui['price_prefix'] ?? ''); ?>"
                            placeholder="e.g. Starts at">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_cta_label">CTA Button Label</label>
                        <input type="text" class="form-control" id="pricing_ui_cta_label"
                            name="metadata[pricing_ui][cta_label]"
                            value="<?= e($raw_ui['cta_label'] ?? $ui['cta_label']); ?>"
                            placeholder="Sign up for free">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_cta_style">CTA Button Style</label>
                        <select name="metadata[pricing_ui][cta_style]" id="pricing_ui_cta_style" class="form-control">
                            <option value="outline" <?= $ui['cta_style'] === 'outline' ? 'selected' : ''; ?>>Outline Pill</option>
                            <option value="solid" <?= $ui['cta_style'] === 'solid' ? 'selected' : ''; ?>>Solid Filled Pill</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_monthly_price">Monthly Price</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="pricing_ui_monthly_price"
                            name="metadata[pricing_ui][monthly_price]"
                            value="<?= e($raw_ui['monthly_price'] ?? ''); ?>"
                            placeholder="<?= e((string)($pkg_obj->price ?? '699')); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_monthly_original_price">Monthly MRP (Strike)</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="pricing_ui_monthly_original_price"
                            name="metadata[pricing_ui][monthly_original_price]"
                            value="<?= e($raw_ui['monthly_original_price'] ?? ''); ?>"
                            placeholder="Optional">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_annual_original_price">Annual Standard Price</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="pricing_ui_annual_original_price"
                            name="metadata[pricing_ui][annual_original_price]"
                            value="<?= e($raw_ui['annual_original_price'] ?? ''); ?>"
                            placeholder="e.g. 8388">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_annual_price">Annual Offer Price</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="pricing_ui_annual_price"
                            name="metadata[pricing_ui][annual_price]"
                            value="<?= e($raw_ui['annual_price'] ?? ''); ?>"
                            placeholder="e.g. 6710.4">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_annual_offer_badge">Annual Offer Badge</label>
                        <input type="text" class="form-control" id="pricing_ui_annual_offer_badge"
                            name="metadata[pricing_ui][annual_offer_badge]"
                            value="<?= e($raw_ui['annual_offer_badge'] ?? ''); ?>"
                            placeholder="Launch Offer • 20% Off">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="pricing_ui_cta_url">Custom CTA URL</label>
                        <input type="text" class="form-control" id="pricing_ui_cta_url"
                            name="metadata[pricing_ui][cta_url]"
                            value="<?= e($raw_ui['cta_url'] ?? ''); ?>"
                            placeholder="Blank = auto signup">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="pricing_ui_renewal_note">Renewal Note</label>
                        <input type="text" class="form-control" id="pricing_ui_renewal_note"
                            name="metadata[pricing_ui][renewal_note]"
                            value="<?= e($raw_ui['renewal_note'] ?? $ui['renewal_note']); ?>"
                            placeholder="Standard annual price on renewal">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="pricing_ui_card_highlights">Card Quick Highlights (Optional, 1 line per bullet)</label>
                        <textarea rows="2" class="form-control" id="pricing_ui_card_highlights"
                            name="metadata[pricing_ui][card_highlights]"
                            placeholder="Leave blank to auto-display key comparison specs & modules"><?= e($highlights_text); ?></textarea>
                    </div>
                </div>
            </div>

            <hr class="tw-my-4" />

            <div>
                <?php
                    $total_catalog_features = 0;
                    foreach ($catalog as $cat_item) {
                        $total_catalog_features += count($cat_item['features'] ?? []);
                    }
                ?>
                <a href="javascript:;" id="db-comparison-matrix-toggle" class="text-primary tw-font-semibold">
                    <i class="fa fa-table tw-mr-1"></i>
                    Configure Feature Comparison Matrix Rows (<?= (int)$total_catalog_features; ?> features across <?= count($catalog); ?> categories)
                    <i class="fa fa-chevron-down tw-ml-1"></i>
                </a>
                <div id="db-comparison-matrix-wrap" class="hidden tw-mt-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed">
                            <thead>
                                <tr class="bg-light">
                                    <th style="width:45%;">Feature</th>
                                    <th style="width:55%;">Plan Value (Included / Not included / Add-on / Basic / Count)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($catalog as $cat) : ?>
                                <tr style="background:#F1F5F9;">
                                    <td colspan="2"><strong><?= e($cat['title']); ?></strong></td>
                                </tr>
                                <?php foreach ($cat['features'] as $feat) :
                                    $fk = $feat['key'];
                                    $dl_id = 'db_dl_' . $fk;
                                    $fval = $ui['comparison'][$fk] ?? '';
                                ?>
                                <tr>
                                    <td style="vertical-align:middle;"><?= e($feat['label']); ?></td>
                                    <td>
                                        <input type="text"
                                            class="form-control input-sm db-comparison-input"
                                            data-feature-key="<?= e($fk); ?>"
                                            list="<?= e($dl_id); ?>"
                                            name="metadata[pricing_ui][comparison][<?= e($fk); ?>]"
                                            value="<?= e($fval); ?>"
                                            placeholder="Included / Not included / Add-on">
                                        <datalist id="<?= e($dl_id); ?>">
                                            <?php foreach ($feat['suggestions'] as $opt) : ?>
                                            <option value="<?= e($opt); ?>">
                                            <?php endforeach; ?>
                                        </datalist>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var presets = <?= json_encode($presets); ?>;
    var toggle = document.getElementById('db-comparison-matrix-toggle');
    var wrap = document.getElementById('db-comparison-matrix-wrap');
    if (toggle && wrap) {
        toggle.addEventListener('click', function() {
            wrap.classList.toggle('hidden');
        });
    }

    document.querySelectorAll('.db-apply-preset').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var tier = btn.getAttribute('data-tier');
            var data = presets[tier];
            if (!data) return;

            Object.keys(data).forEach(function(key) {
                if (key === 'comparison') return;
                var el = document.getElementById('pricing_ui_' + key);
                if (el) el.value = data[key];
            });

            if (data.comparison) {
                Object.keys(data.comparison).forEach(function(fk) {
                    var input = document.querySelector('.db-comparison-input[data-feature-key="' + fk + '"]');
                    if (input) input.value = data.comparison[fk];
                });
            }

            if (wrap && wrap.classList.contains('hidden')) {
                wrap.classList.remove('hidden');
            }
        });
    });
});
</script>
