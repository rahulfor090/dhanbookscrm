<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('dhanbooks_pricing_comparison_catalog')) {
    /**
     * Canonical category & feature schema shared by Admin Package Form and Public Pricing Comparison Matrix.
     * Matches DhanBooks Silver / Gold / Platinum Subscription specifications.
     *
     * @return array
     */
    function dhanbooks_pricing_comparison_catalog()
    {
        return [
            [
                'key'      => 'account_access',
                'title'    => 'ACCOUNT & ACCESS',
                'icon'     => 'fa-solid fa-users-gear',
                'features' => [
                    ['key' => 'business_users', 'label' => 'Business users', 'defaults' => ['silver' => '1', 'gold' => '3', 'platinum' => '5'], 'suggestions' => ['1', '3', '5', '10', 'Unlimited']],
                    ['key' => 'company_profiles', 'label' => 'Company profiles', 'defaults' => ['silver' => '1', 'gold' => '1', 'platinum' => '2'], 'suggestions' => ['1', '2', '5', 'Unlimited']],
                    ['key' => 'accountant_access', 'label' => 'Accountant access (separate login)', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included', 'Add-on']],
                    ['key' => 'annual_invoices', 'label' => 'Annual invoice allowance', 'defaults' => ['silver' => '3,000', 'gold' => '10,000', 'platinum' => '25,000'], 'suggestions' => ['3,000', '10,000', '25,000', 'Unlimited']],
                    ['key' => 'device_access', 'label' => 'Web / supported device access', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                ],
            ],
            [
                'key'      => 'billing_sales',
                'title'    => 'BILLING & SALES',
                'icon'     => 'fa-solid fa-file-invoice-dollar',
                'features' => [
                    ['key' => 'gst_invoices', 'label' => 'GST / non-GST invoices', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'quotations_proforma', 'label' => 'Quotation & proforma invoices', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'purchase_sales_orders', 'label' => 'Purchase & sales orders', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'debit_credit_notes', 'label' => 'Debit / credit notes', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'payment_receipts', 'label' => 'Payment receipts & outstanding dues', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'pdf_sharing', 'label' => 'PDF invoices & sharing', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'pos_billing', 'label' => 'POS billing', 'defaults' => ['silver' => 'Not included', 'gold' => 'Add-on', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Add-on', 'Not included']],
                ],
            ],
            [
                'key'      => 'accounting_finance',
                'title'    => 'ACCOUNTING & FINANCE',
                'icon'     => 'fa-solid fa-book',
                'features' => [
                    ['key' => 'double_entry', 'label' => 'Double-entry bookkeeping', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'ledgers_vouchers', 'label' => 'Ledgers, vouchers & journals', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'cash_bank_book', 'label' => 'Cash book & bank book', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'financial_statements', 'label' => 'Trial balance, P&L, balance sheet', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'cash_flow_reports', 'label' => 'Cash flow reports', 'defaults' => ['silver' => 'Not included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included', 'Basic']],
                    ['key' => 'bank_reconciliation', 'label' => 'Bank reconciliation', 'defaults' => ['silver' => 'Manual / basic', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Manual / basic', 'Not included']],
                    ['key' => 'ageing_reports', 'label' => 'Receivables & payables ageing', 'defaults' => ['silver' => 'Basic', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Basic', 'Not included']],
                    ['key' => 'fixed_assets', 'label' => 'Fixed assets & depreciation', 'defaults' => ['silver' => 'Not included', 'gold' => 'Not included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included', 'Add-on']],
                    ['key' => 'budget_cost', 'label' => 'Budget & cost tracking', 'defaults' => ['silver' => 'Not included', 'gold' => 'Basic', 'platinum' => 'Advanced'], 'suggestions' => ['Advanced', 'Included', 'Basic', 'Not included']],
                ],
            ],
            [
                'key'      => 'gst_statutory',
                'title'    => 'GST & STATUTORY TOOLS',
                'icon'     => 'fa-solid fa-landmark',
                'features' => [
                    ['key' => 'gst_sales_purchase', 'label' => 'GST sales / purchase reports', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'gst_return_prep', 'label' => 'GST return preparation reports', 'defaults' => ['silver' => 'Basic', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Basic', 'Not included']],
                ],
            ],
            [
                'key'      => 'inventory_erp',
                'title'    => 'INVENTORY & ERP',
                'icon'     => 'fa-solid fa-boxes-stacked',
                'features' => [
                    ['key' => 'stock_management', 'label' => 'Stock & item management', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'stock_alerts', 'label' => 'Stock alerts & reorder levels', 'defaults' => ['silver' => 'Basic', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Basic', 'Not included']],
                    ['key' => 'barcode_management', 'label' => 'Barcode management', 'defaults' => ['silver' => 'Not included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'warehouse_management', 'label' => 'Warehouse management', 'defaults' => ['silver' => 'Single', 'gold' => 'Multiple', 'platinum' => 'Multiple'], 'suggestions' => ['Single', 'Multiple', 'Unlimited', 'Not included']],
                    ['key' => 'stock_transfer', 'label' => 'Stock transfer & adjustments', 'defaults' => ['silver' => 'Basic', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Basic', 'Not included']],
                    ['key' => 'purchase_supplier', 'label' => 'Purchase & supplier management', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'project_task', 'label' => 'Project & task management', 'defaults' => ['silver' => 'Not included', 'gold' => 'Basic', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Basic', 'Not included']],
                ],
            ],
            [
                'key'      => 'crm_customer',
                'title'    => 'CRM & CUSTOMER MANAGEMENT',
                'icon'     => 'fa-solid fa-handshake',
                'features' => [
                    ['key' => 'customer_contact', 'label' => 'Customer & contact management', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'lead_management', 'label' => 'Lead management', 'defaults' => ['silver' => 'Basic', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Basic', 'Not included']],
                    ['key' => 'sales_pipeline', 'label' => 'Sales pipeline & follow-ups', 'defaults' => ['silver' => 'Not included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'crm_automation', 'label' => 'CRM workflow automation', 'defaults' => ['silver' => 'Not included', 'gold' => 'Not included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                ],
            ],
            [
                'key'      => 'security_support',
                'title'    => 'SECURITY & SUPPORT',
                'icon'     => 'fa-solid fa-shield-halved',
                'features' => [
                    ['key' => 'rbac', 'label' => 'Role-based access', 'defaults' => ['silver' => 'Basic', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Basic', 'Not included']],
                    ['key' => 'audit_export', 'label' => 'Audit trail & data export', 'defaults' => ['silver' => 'Included', 'gold' => 'Included', 'platinum' => 'Included'], 'suggestions' => ['Included', 'Not included']],
                    ['key' => 'customer_support', 'label' => 'Customer support', 'defaults' => ['silver' => 'Email', 'gold' => 'Email / phone', 'platinum' => 'Priority support'], 'suggestions' => ['Email', 'Email / phone', 'Priority support']],
                    ['key' => 'onboarding_migration', 'label' => 'Onboarding & migration', 'defaults' => ['silver' => 'Add-on', 'gold' => 'Add-on', 'platinum' => 'Add-on'], 'suggestions' => ['Included', 'Add-on', 'Not included']],
                ],
            ],
        ];
    }
}

if (!function_exists('dhanbooks_pricing_themes')) {
    /**
     * Theme presets matching myBillBook visual card accents & Silver/Gold/Platinum branding.
     *
     * @return array
     */
    function dhanbooks_pricing_themes()
    {
        return [
            'amber' => [
                'key'   => 'amber',
                'label' => 'Silver / Warm Amber (Plus style)',
                'color' => '#E07A2E',
                'bg'    => '#FFF7ED',
                'ring'  => 'rgba(224, 122, 46, 0.25)',
            ],
            'indigo' => [
                'key'   => 'indigo',
                'label' => 'Gold / Royal Indigo (Pro / Most Popular style)',
                'color' => '#4F46E5',
                'bg'    => '#EEF2FF',
                'ring'  => 'rgba(79, 70, 229, 0.25)',
            ],
            'emerald' => [
                'key'   => 'emerald',
                'label' => 'Platinum / Emerald Teal (Pro Max style)',
                'color' => '#059669',
                'bg'    => '#ECFDF5',
                'ring'  => 'rgba(5, 150, 105, 0.25)',
            ],
            'gold' => [
                'key'   => 'gold',
                'label' => 'Imperial Gold',
                'color' => '#D97706',
                'bg'    => '#FEF3C7',
                'ring'  => 'rgba(217, 119, 6, 0.25)',
            ],
            'navy' => [
                'key'   => 'navy',
                'label' => 'DhanBooks Navy',
                'color' => '#0B3558',
                'bg'    => '#EFF6FF',
                'ring'  => 'rgba(11, 53, 88, 0.22)',
            ],
        ];
    }
}

if (!function_exists('dhanbooks_format_pricing_amount')) {
    /**
     * Formats numeric price cleanly (no unnecessary .00 for whole numbers, keeps meaningful decimals like .4).
     * Uses Indian grouping when symbol is ₹.
     *
     * @param float|int|string $amount
     * @param string           $symbol
     * @return string
     */
    function dhanbooks_format_pricing_amount($amount, $symbol = '₹')
    {
        $num = (float)$amount;
        $is_whole = abs($num - round($num)) < 0.005;
        $rounded  = $is_whole ? (int)round($num) : round($num, 1);

        $str = (string)$rounded;
        $parts = explode('.', $str);
        $int_part = $parts[0];
        $dec_part = isset($parts[1]) && (int)$parts[1] > 0 ? '.' . rtrim($parts[1], '0') : '';

        // Format integer part with Indian comma grouping for INR, standard commas otherwise
        if ($symbol === '₹' && strlen($int_part) > 3) {
            $last3 = substr($int_part, -3);
            $rest  = substr($int_part, 0, -3);
            $rest  = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $formatted_int = $rest . ',' . $last3;
        } else {
            $formatted_int = number_format((int)$int_part);
        }

        return $symbol . $formatted_int . $dec_part;
    }
}

if (!function_exists('dhanbooks_infer_comparison_tier')) {
    /**
     * Infer default comparison preset column from package name/slug when explicit values aren't set yet.
     *
     * @param object|null $package
     * @return string|null
     */
    function dhanbooks_infer_comparison_tier($package)
    {
        if (!$package) {
            return null;
        }
        $haystack = strtolower(($package->name ?? '') . ' ' . ($package->slug ?? ''));
        if (strpos($haystack, 'platinum') !== false || strpos($haystack, 'pro max') !== false) {
            return 'platinum';
        }
        if (strpos($haystack, 'gold') !== false || strpos($haystack, 'pro') !== false) {
            return 'gold';
        }
        if (strpos($haystack, 'silver') !== false || strpos($haystack, 'plus') !== false) {
            return 'silver';
        }
        return null;
    }
}

if (!function_exists('dhanbooks_extract_package_ui_meta')) {
    /**
     * Normalizes pricing_ui metadata from stdClass/array safely with sensible fallbacks.
     *
     * @param object|null $package
     * @param object|null $base_currency
     * @return array
     */
    function dhanbooks_extract_package_ui_meta($package, $base_currency = null)
    {
        $raw_meta = [];
        if ($package && isset($package->metadata->pricing_ui)) {
            $raw_meta = json_decode(json_encode($package->metadata->pricing_ui), true) ?: [];
        }

        $themes        = dhanbooks_pricing_themes();
        $tier          = dhanbooks_infer_comparison_tier($package);
        $default_theme = $tier === 'gold' ? 'indigo' : ($tier === 'platinum' ? 'emerald' : 'amber');
        $theme_key     = $raw_meta['theme'] ?? $default_theme;
        if (!isset($themes[$theme_key])) {
            $theme_key = $default_theme;
        }

        $currency_symbol = trim((string)($raw_meta['currency_symbol'] ?? ''));
        if ($currency_symbol === '') {
            $currency_symbol = $base_currency->symbol ?? '₹';
        }

        $base_price            = (float)($package->price ?? 0);
        $monthly_price         = isset($raw_meta['monthly_price']) && $raw_meta['monthly_price'] !== '' ? (float)$raw_meta['monthly_price'] : $base_price;
        $monthly_orig_price    = isset($raw_meta['monthly_original_price']) && $raw_meta['monthly_original_price'] !== '' ? (float)$raw_meta['monthly_original_price'] : 0;
        $annual_orig_price     = isset($raw_meta['annual_original_price']) && $raw_meta['annual_original_price'] !== '' ? (float)$raw_meta['annual_original_price'] : ($monthly_price > 0 ? round($monthly_price * 12, 2) : 0);
        $annual_price          = isset($raw_meta['annual_price']) && $raw_meta['annual_price'] !== '' ? (float)$raw_meta['annual_price'] : $annual_orig_price;

        $annual_monthly_equiv  = $annual_price > 0 ? round($annual_price / 12) : 0;
        $annual_savings        = ($annual_orig_price > $annual_price && $annual_price > 0) ? round($annual_orig_price - $annual_price, 1) : 0;
        $discount_pct          = ($annual_orig_price > 0 && $annual_savings > 0) ? (int)round(($annual_savings / $annual_orig_price) * 100) : 0;

        $is_popular            = isset($raw_meta['is_popular'])
            ? ((string)$raw_meta['is_popular'] === '1')
            : ((int)($package->is_default ?? 0) === 1);

        $show_on_website       = isset($raw_meta['show_on_website'])
            ? ((string)$raw_meta['show_on_website'] === '1')
            : true;

        $comparison            = isset($raw_meta['comparison']) && is_array($raw_meta['comparison']) ? $raw_meta['comparison'] : [];
        if ($tier !== null) {
            foreach (dhanbooks_pricing_comparison_catalog() as $cat) {
                foreach ($cat['features'] as $feat) {
                    $fk = $feat['key'];
                    if (!isset($comparison[$fk]) || trim((string)$comparison[$fk]) === '') {
                        $comparison[$fk] = $feat['defaults'][$tier] ?? '';
                    }
                }
            }
        }

        $highlights_raw = trim((string)($raw_meta['card_highlights'] ?? ''));
        $highlights     = [];
        if ($highlights_raw !== '') {
            foreach (preg_split('/\r\n|\r|\n/', $highlights_raw) as $line) {
                $line = trim($line);
                if ($line !== '') {
                    $highlights[] = $line;
                }
            }
        }

        return [
            'show_on_website'        => $show_on_website,
            'sort_order'             => isset($raw_meta['sort_order']) && $raw_meta['sort_order'] !== '' ? (int)$raw_meta['sort_order'] : (int)($package->metadata->priority ?? 10),
            'tagline'                => trim((string)($raw_meta['tagline'] ?? '')),
            'theme'                  => $theme_key,
            'theme_data'             => $themes[$theme_key],
            'is_popular'             => $is_popular,
            'badge_text'             => trim((string)($raw_meta['badge_text'] ?? ($is_popular ? 'Most Popular' : ''))),
            'currency_symbol'        => $currency_symbol,
            'price_prefix'           => trim((string)($raw_meta['price_prefix'] ?? '')),
            'monthly_price'          => $monthly_price,
            'monthly_original_price' => $monthly_orig_price,
            'annual_price'           => $annual_price,
            'annual_original_price'  => $annual_orig_price,
            'annual_monthly_equiv'   => $annual_monthly_equiv,
            'annual_savings'         => $annual_savings,
            'discount_pct'           => $discount_pct,
            'annual_offer_badge'     => trim((string)($raw_meta['annual_offer_badge'] ?? '')),
            'renewal_note'           => trim((string)($raw_meta['renewal_note'] ?? 'Standard annual renewal')),
            'cta_label'              => trim((string)($raw_meta['cta_label'] ?? 'Sign up for free')),
            'cta_style'              => ($raw_meta['cta_style'] ?? ($tier === 'platinum' ? 'solid' : 'outline')) === 'solid' ? 'solid' : 'outline',
            'cta_url'                => trim((string)($raw_meta['cta_url'] ?? '')),
            'card_highlights'        => $highlights,
            'comparison'             => $comparison,
        ];
    }
}

if (!function_exists('dhanbooks_render_comparison_badge')) {
    /**
     * Converts raw comparison value into structured badge type for uniform rendering.
     *
     * @param string $value
     * @return array{type:string, text:string}
     */
    function dhanbooks_render_comparison_badge($value)
    {
        $val   = trim((string)$value);
        $lower = strtolower($val);

        if ($val === '' || $lower === 'not included' || $lower === 'no' || $lower === '-') {
            return ['type' => 'excluded', 'text' => $val !== '' ? $val : 'Not included'];
        }
        if ($lower === 'included' || $lower === 'yes') {
            return ['type' => 'included', 'text' => 'Included'];
        }
        if (strpos($lower, 'add-on') !== false || strpos($lower, 'addon') !== false) {
            return ['type' => 'addon', 'text' => $val];
        }
        if (strpos($lower, 'basic') !== false || strpos($lower, 'manual') !== false || $lower === 'single') {
            return ['type' => 'partial', 'text' => $val];
        }
        if (strpos($lower, 'advanced') !== false || strpos($lower, 'priority') !== false || $lower === 'multiple' || strpos($lower, 'unlimited') !== false) {
            return ['type' => 'highlight', 'text' => $val];
        }

        return ['type' => 'text', 'text' => $val];
    }
}

if (!function_exists('dhanbooks_get_package_cycle_pricing')) {
    /**
     * Resolve effective price and Perfex invoice recurring metadata for a package & billing cycle ('monthly'|'yearly').
     * Preserves packages that are natively configured as yearly or lifetime in Perfex SaaS.
     *
     * @param object|null $package
     * @param string      $billing_cycle
     * @param object|null $base_currency
     * @return array
     */
    function dhanbooks_get_package_cycle_pricing($package, $billing_cycle = 'monthly', $base_currency = null)
    {
        $requested = strtolower(trim((string) $billing_cycle)) === 'yearly' ? 'yearly' : 'monthly';
        $ui        = dhanbooks_extract_package_ui_meta($package, $base_currency);

        $invMeta       = $package->metadata->invoice ?? new stdClass();
        $rawRecurring  = $invMeta->recurring ?? '1';
        $customRepeat  = ($rawRecurring === 'custom');
        $repeatEvery   = $customRepeat ? (int) ($invMeta->repeat_every_custom ?? 1) : (int) $rawRecurring;
        $repeatType    = $customRepeat ? (string) ($invMeta->repeat_type_custom ?? 'month') : 'month';
        if ($repeatEvery < 1) {
            $repeatEvery = 1;
        }

        $isLifetime      = !empty($package->metadata->is_liftetime_deal);
        $isNativeYearly  = ($repeatType === 'year' || ($repeatType === 'month' && $repeatEvery >= 12));
        $nativePrice     = (float) ($package->price ?? 0);

        if ($isLifetime) {
            return [
                'cycle'               => 'lifetime',
                'price'               => $nativePrice,
                'original_price'      => 0,
                'monthly_equiv'       => $nativePrice,
                'savings'             => 0,
                'discount_pct'        => 0,
                'recurring'           => $rawRecurring,
                'repeat_every_custom' => $invMeta->repeat_every_custom ?? '',
                'repeat_type_custom'  => $invMeta->repeat_type_custom ?? '',
                'interval_label'      => _l('perfex_saas_interval_lifetime'),
                'description_suffix'  => '',
                'ui'                  => $ui,
            ];
        }

        if ($requested === 'yearly') {
            $yearlyPrice = $isNativeYearly
                ? $nativePrice
                : ((float) $ui['annual_price'] > 0 ? (float) $ui['annual_price'] : ($nativePrice > 0 ? round($nativePrice * 12, 2) : 0));
            $origAnnual  = (float) ($ui['annual_original_price'] > 0 ? $ui['annual_original_price'] : ($nativePrice > 0 ? round($nativePrice * 12, 2) : 0));
            $savings     = ($origAnnual > $yearlyPrice && $yearlyPrice > 0) ? round($origAnnual - $yearlyPrice, 2) : 0;
            $discountPct = ($origAnnual > 0 && $savings > 0) ? (int) round(($savings / $origAnnual) * 100) : (int) ($ui['discount_pct'] ?? 0);
            $monthlyEquiv = $yearlyPrice > 0 ? round($yearlyPrice / 12, 2) : 0;

            return [
                'cycle'               => 'yearly',
                'price'               => $yearlyPrice,
                'original_price'      => $origAnnual,
                'monthly_equiv'       => $monthlyEquiv,
                'savings'             => $savings,
                'discount_pct'        => $discountPct,
                'recurring'           => 'custom',
                'repeat_every_custom' => '1',
                'repeat_type_custom'  => 'year',
                'interval_label'      => 'year',
                'description_suffix'  => ' (Yearly)',
                'ui'                  => $ui,
            ];
        }

        $monthlyPrice = (float) ($ui['monthly_price'] > 0 ? $ui['monthly_price'] : $nativePrice);
        if ($isNativeYearly && $monthlyPrice <= 0 && $nativePrice > 0) {
            $monthlyPrice = round($nativePrice / 12, 2);
        }
        $monthlyOrig  = (float) ($ui['monthly_original_price'] ?? 0);

        return [
            'cycle'               => 'monthly',
            'price'               => $monthlyPrice,
            'original_price'      => $monthlyOrig,
            'monthly_equiv'       => $monthlyPrice,
            'savings'             => (float) ($ui['annual_savings'] ?? 0),
            'discount_pct'        => (int) ($ui['discount_pct'] ?? 0),
            'recurring'           => $isNativeYearly ? '1' : $rawRecurring,
            'repeat_every_custom' => $isNativeYearly ? '' : ($invMeta->repeat_every_custom ?? ''),
            'repeat_type_custom'  => $isNativeYearly ? '' : ($invMeta->repeat_type_custom ?? ''),
            'interval_label'      => 'month',
            'description_suffix'  => '',
            'ui'                  => $ui,
        ];
    }
}

if (!function_exists('dhanbooks_get_invoice_billing_cycle')) {
    /**
     * Determine whether an invoice or active client trial is on 'monthly' or 'yearly' billing.
     *
     * @param object|null $invoice
     * @param int|null    $clientid
     * @return string 'monthly'|'yearly'
     */
    function dhanbooks_get_invoice_billing_cycle($invoice = null, $clientid = null)
    {
        if (!empty($invoice->on_trial)) {
            $cid = (int) ($clientid ?: ($invoice->clientid ?? ($invoice->tuserid ?? 0)));
            if ($cid > 0 && function_exists('perfex_saas_get_or_save_client_metadata')) {
                $meta = perfex_saas_get_or_save_client_metadata($cid);
                if (!empty($meta['trial_billing_cycle']) && strtolower((string) $meta['trial_billing_cycle']) === 'yearly') {
                    return 'yearly';
                }
            }
            $invMeta = $invoice->metadata->invoice ?? null;
            if ($invMeta) {
                $rt = $invMeta->recurring === 'custom' ? ($invMeta->repeat_type_custom ?? 'month') : 'month';
                $re = (int) ($invMeta->recurring === 'custom' ? ($invMeta->repeat_every_custom ?? 1) : $invMeta->recurring);
                if ($rt === 'year' || ($rt === 'month' && $re >= 12)) {
                    return 'yearly';
                }
            }
            return 'monthly';
        }

        if ($invoice && !empty($invoice->id) && (int) $invoice->id !== PHP_INT_MAX) {
            $rt = strtolower((string) ($invoice->recurring_type ?? ''));
            $rc = (int) ($invoice->recurring ?? 0);
            if ($rt === 'year' || ($rt === 'month' && $rc >= 12) || ($rt === '' && $rc >= 12)) {
                return 'yearly';
            }

            $CI = function_exists('get_instance') ? get_instance() : null;
            if ($CI && isset($CI->db)) {
                $ordersTbl = (function_exists('perfex_saas_master_db_prefix') ? perfex_saas_master_db_prefix() : db_prefix()) . 'dhanbooks_subscription_orders';
                if ($CI->db->table_exists($ordersTbl)) {
                    $row = $CI->db->select('billing_cycle')
                        ->where('invoice_id', (int) $invoice->id)
                        ->get($ordersTbl)
                        ->row();
                    if ($row && strtolower((string) $row->billing_cycle) === 'yearly') {
                        return 'yearly';
                    }
                }
            }
        }

        return 'monthly';
    }
}
