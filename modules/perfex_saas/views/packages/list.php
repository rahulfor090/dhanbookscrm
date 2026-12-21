<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();
$packages = isset($packages) ? $packages : $CI->perfex_saas_model->packages();
$invoice_package_id = $invoice->{perfex_saas_column('packageid')} ?? '';

if (is_client_logged_in()) {
    // Filter by assigned customers
    $packages = $CI->perfex_saas_model->packages_filter_by_assigned_client($packages, get_client_user_id(), $invoice_package_id);
}

$currency = get_base_currency();
$is_client = is_client_logged_in();
$showing_subscribed_card = isset($list_active_only) && $list_active_only;
$single_pricing_mode = perfex_saas_is_single_package_mode();
$modules = $CI->perfex_saas_model->modules();
$CI->load->helper('dhanbooks_pricing');

// Prevent user from trial when have a cancelled subscription
$_can_trial = $is_client ? perfex_saas_client_can_trial_package(get_client_user_id()) : true;

$active_billing_cycle = $is_client
    ? dhanbooks_get_invoice_billing_cycle($invoice ?? null, get_client_user_id())
    : 'monthly';

$enable_grouping = $showing_subscribed_card || $single_pricing_mode ? false : get_option('perfex_saas_enable_package_grouping') != '0';

// Group and sort the data by interval alias
$grouped_packages = $enable_grouping ? perfex_saas_group_pricing_by_interval_alias($packages) : ['0' => $packages];

$package_groups = array_keys($grouped_packages);

$filter_groups = array_values(array_filter($package_groups, function ($group) {
    return !str_starts_with($group, 'private_');
}));

$total_groups = count($filter_groups);

if ($enable_grouping && $total_groups < 2)
    $enable_grouping = false;

$enable_cycle_toggle = false;
$max_cycle_discount_pct = 0;
if (!$enable_grouping && !$showing_subscribed_card && !$single_pricing_mode && $is_client && !empty($packages)) {
    foreach ($packages as $_pkg) {
        if ($_pkg->is_private && (empty($invoice_package_id) || $invoice_package_id != $_pkg->id)) {
            continue;
        }
        if (!empty($_pkg->metadata->is_liftetime_deal)) {
            continue;
        }
        $_yearly = dhanbooks_get_package_cycle_pricing($_pkg, 'yearly', $currency);
        $_monthly = dhanbooks_get_package_cycle_pricing($_pkg, 'monthly', $currency);
        if ((float) $_yearly['price'] > 0 && abs((float) $_yearly['price'] - (float) $_monthly['price']) > 0.01) {
            $enable_cycle_toggle = true;
            if ((int) ($_yearly['discount_pct'] ?? 0) > $max_cycle_discount_pct) {
                $max_cycle_discount_pct = (int) $_yearly['discount_pct'];
            }
        }
    }
}

$requested_cycle_param = strtolower(trim((string) $CI->input->get('cycle', true)));
$selected_billing_cycle = in_array($requested_cycle_param, ['monthly', 'yearly'], true)
    ? $requested_cycle_param
    : ($active_billing_cycle === 'yearly' ? 'yearly' : 'monthly');

// Ensure unique instalce of this component
$filter_wrapper_class = 'list_' . rand(10000, 999999);
?>

<div class="<?= $filter_wrapper_class; ?>" data-active-cycle="<?= e($selected_billing_cycle); ?>" style="<?= $enable_grouping ? 'display:none;' : ''; ?>">

    <?php if ($enable_grouping) require(__DIR__ . '/pricing-filter.php'); ?>

    <?php if ($enable_cycle_toggle) : ?>
    <div class="db-client-cycle-bar">
        <div class="db-client-cycle-switch" role="tablist" aria-label="Billing Cycle">
            <button type="button"
                class="db-client-cycle-btn <?= $selected_billing_cycle === 'monthly' ? 'is-active' : ''; ?>"
                data-db-cycle-btn="monthly"
                role="tab"
                aria-selected="<?= $selected_billing_cycle === 'monthly' ? 'true' : 'false'; ?>">
                Monthly Plan
            </button>
            <button type="button"
                class="db-client-cycle-btn <?= $selected_billing_cycle === 'yearly' ? 'is-active' : ''; ?>"
                data-db-cycle-btn="yearly"
                role="tab"
                aria-selected="<?= $selected_billing_cycle === 'yearly' ? 'true' : 'false'; ?>">
                Yearly Plan
                <?php if ($max_cycle_discount_pct > 0) : ?>
                <span class="db-client-save-badge">Save up to <?= (int) $max_cycle_discount_pct; ?>%</span>
                <?php else : ?>
                <span class="db-client-save-badge">Annual</span>
                <?php endif; ?>
            </button>
        </div>
    </div>
    <style>
    .db-client-cycle-bar {
        display: flex;
        justify-content: center;
        margin: 0 0 22px;
    }
    .db-client-cycle-switch {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #F1F5F9;
        border: 1px solid #CBD5E1;
        border-radius: 999px;
        padding: 5px;
    }
    .db-client-cycle-btn {
        border: 0;
        background: transparent;
        color: #475569;
        font-weight: 600;
        font-size: 13.5px;
        padding: 8px 18px;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.16s ease;
    }
    .db-client-cycle-btn.is-active {
        background: #0B3558;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(11, 53, 88, 0.2);
    }
    .db-client-save-badge {
        background: #10B981;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        line-height: 1.3;
    }
    .db-client-cycle-btn:not(.is-active) .db-client-save-badge {
        background: #DCFCE7;
        color: #166534;
    }
    .db-client-cycle-hint {
        margin-top: 6px;
        font-size: 12px;
        color: #475569;
    }
    .db-client-cycle-hint a {
        color: #2563EB;
        font-weight: 600;
        text-decoration: underline;
    }
    .db-client-yearly-meta {
        margin-top: 6px;
        font-size: 12px;
        color: #475569;
    }
    .db-client-yearly-save {
        display: inline-block;
        margin-top: 5px;
        background: #DCFCE7;
        color: #166534;
        font-size: 11.5px;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 999px;
    }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var wrap = document.querySelector('.<?= $filter_wrapper_class; ?>');
        if (!wrap) return;
        function applyClientCycle(cycle) {
            cycle = cycle === 'yearly' ? 'yearly' : 'monthly';
            wrap.setAttribute('data-active-cycle', cycle);
            wrap.querySelectorAll('[data-db-cycle-btn]').forEach(function (btn) {
                var active = btn.getAttribute('data-db-cycle-btn') === cycle;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            wrap.querySelectorAll('[data-cycle-panel]').forEach(function (el) {
                el.style.display = el.getAttribute('data-cycle-panel') === cycle ? '' : 'none';
            });
        }
        wrap.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-db-cycle-btn]');
            if (btn) {
                e.preventDefault();
                applyClientCycle(btn.getAttribute('data-db-cycle-btn'));
                return;
            }
            var jump = e.target.closest('[data-db-switch-cycle]');
            if (jump) {
                e.preventDefault();
                applyClientCycle(jump.getAttribute('data-db-switch-cycle'));
            }
        });
        applyClientCycle('<?= e($selected_billing_cycle); ?>');
    });
    </script>
    <?php endif; ?>

    <div
        class="<?= $showing_subscribed_card || $single_pricing_mode ? '' : 'tw-grid tw-gap-3 tw-grid-cols-1 sm:tw-grid-cols-2 md:tw-grid-cols-3'; ?>">
        <?php foreach ($grouped_packages as $package_group => $_packages) : ?>

        <?php
            foreach ($_packages as $package) :

                $subscribed = !empty($invoice_package_id) && $invoice_package_id == $package->id;
                if ($subscribed)
                    echo "<template data-package-default-group='$package_group'></template>";

                if ($showing_subscribed_card && !$subscribed) continue;
                if ($is_client && $package->is_private && !$subscribed) continue;

                if ($is_client && $single_pricing_mode) {
                    if ($package->is_default != '1') continue;
                    else $package->name = '';
                }

                require(__DIR__ . '/pricing-card-item.php');

            endforeach;
            ?>
        <?php endforeach ?>
    </div>

</div>