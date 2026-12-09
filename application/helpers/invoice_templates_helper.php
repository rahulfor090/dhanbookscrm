<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Default invoice template slug used for legacy invoices or fallback.
 */
function get_default_invoice_template()
{
    return 'simple';
}

/**
 * Registry of all 8 supported invoice templates with local SVG thumbnail assets.
 *
 * @return array<string, array<string, mixed>>
 */
function get_invoice_templates()
{
    $baseThumb = base_url('assets/images/invoice-templates');

    return [
        'stylish' => [
            'id'            => 'stylish',
            'name'          => 'Stylish',
            'paper_size'    => 'A4',
            'orientation'   => 'P',
            'paper_label'   => 'A4 Portrait',
            'thumbnail'     => 'assets/images/invoice-templates/stylish.svg',
            'thumbnail_url' => $baseThumb . '/stylish.svg',
            'accent'        => '#D31B1B',
            'description'   => 'Bold red accent band, modern layout & clear tax summary',
        ],
        'tally' => [
            'id'            => 'tally',
            'name'          => 'Tally',
            'paper_size'    => 'A4',
            'orientation'   => 'P',
            'paper_label'   => 'A4 Portrait',
            'thumbnail'     => 'assets/images/invoice-templates/tally.svg',
            'thumbnail_url' => $baseThumb . '/tally.svg',
            'accent'        => '#1E293B',
            'description'   => 'Classic Tally-style boxed grid with structured GST columns',
        ],
        'gst' => [
            'id'            => 'gst',
            'name'          => 'GST',
            'paper_size'    => 'A4',
            'orientation'   => 'P',
            'paper_label'   => 'A4 Portrait',
            'thumbnail'     => 'assets/images/invoice-templates/gst.svg',
            'thumbnail_url' => $baseThumb . '/gst.svg',
            'accent'        => '#C46308',
            'description'   => 'Warm amber GST tax invoice with full tax summary table',
        ],
        'billbook' => [
            'id'            => 'billbook',
            'name'          => 'Billbook',
            'paper_size'    => 'A4',
            'orientation'   => 'P',
            'paper_label'   => 'A4 Portrait',
            'thumbnail'     => 'assets/images/invoice-templates/billbook.svg',
            'thumbnail_url' => $baseThumb . '/billbook.svg',
            'accent'        => '#B45309',
            'description'   => 'Traditional Billbook format with warm peach highlight totals',
        ],
        'gst-a5' => [
            'id'            => 'gst-a5',
            'name'          => 'GST A5',
            'paper_size'    => 'A5',
            'orientation'   => 'L',
            'paper_label'   => 'A5 Landscape',
            'thumbnail'     => 'assets/images/invoice-templates/gst-a5.svg',
            'thumbnail_url' => $baseThumb . '/gst-a5.svg',
            'accent'        => '#C46308',
            'description'   => 'Compact A5 landscape GST tax invoice for fast printing',
        ],
        'billbook-a5' => [
            'id'            => 'billbook-a5',
            'name'          => 'Billbook A5',
            'paper_size'    => 'A5',
            'orientation'   => 'L',
            'paper_label'   => 'A5 Landscape',
            'thumbnail'     => 'assets/images/invoice-templates/billbook-a5.svg',
            'thumbnail_url' => $baseThumb . '/billbook-a5.svg',
            'accent'        => '#B45309',
            'description'   => 'Compact A5 landscape Billbook invoice with crisp summary',
        ],
        'modern' => [
            'id'            => 'modern',
            'name'          => 'Modern',
            'paper_size'    => 'A4',
            'orientation'   => 'P',
            'paper_label'   => 'A4 Portrait',
            'thumbnail'     => 'assets/images/invoice-templates/modern.svg',
            'thumbnail_url' => $baseThumb . '/modern.svg',
            'accent'        => '#0B3558',
            'description'   => 'Minimalist clean layout with pill badges & soft neutral bars',
        ],
        'simple' => [
            'id'            => 'simple',
            'name'          => 'Simple',
            'paper_size'    => 'A4',
            'orientation'   => 'P',
            'paper_label'   => 'A4 Portrait',
            'thumbnail'     => 'assets/images/invoice-templates/simple.svg',
            'thumbnail_url' => $baseThumb . '/simple.svg',
            'accent'        => '#334155',
            'description'   => 'Clean standard invoice layout with straightforward readability',
        ],
    ];
}

/**
 * Validate whether a template slug is one of the 8 supported templates.
 */
function is_valid_invoice_template($slug)
{
    if (!is_string($slug) || $slug === '') {
        return false;
    }

    $templates = get_invoice_templates();

    return isset($templates[strtolower(trim($slug))]);
}

/**
 * Resolve any candidate template slug to a valid template key (falling back to default).
 */
function resolve_invoice_template($slug = null)
{
    if (is_object($slug)) {
        $slug = $slug->invoice_template ?? null;
    }

    $normalized = is_string($slug) ? strtolower(trim($slug)) : '';
    $templates  = get_invoice_templates();

    if ($normalized !== '' && isset($templates[$normalized])) {
        return $normalized;
    }

    return get_default_invoice_template();
}

/**
 * Get template metadata array for a slug or invoice object.
 */
function get_invoice_template_meta($slug = null)
{
    $key       = resolve_invoice_template($slug);
    $templates = get_invoice_templates();

    return $templates[$key];
}

/**
 * Ensure `invoice_template` column exists on `invoices` table (multi-tenant safe).
 */
function ensure_invoice_template_column()
{
    static $checked = [];

    $CI    = &get_instance();
    $table = db_prefix() . 'invoices';
    $dbKey = ($CI->db->database ?? 'default') . ':' . $table;

    if (isset($checked[$dbKey])) {
        return $checked[$dbKey];
    }

    if (!$CI->db->field_exists('invoice_template', $table)) {
        $CI->db->query(
            'ALTER TABLE `' . $table . '` ADD COLUMN `invoice_template` VARCHAR(50) NULL DEFAULT \'simple\''
        );
    }

    $checked[$dbKey] = true;

    return true;
}

/**
 * Resolve company logo HTML cleanly for either HTML views or TCPDF PDF output.
 */
function get_invoice_template_logo_html($for = 'html', $maxWidth = 140)
{
    if ($for === 'pdf') {
        $logo = pdf_logo_url();
        if ($maxWidth !== 140 && $logo !== '') {
            $logo = preg_replace('/width="[^"]*"/i', 'width="' . (int) $maxWidth . 'px"', $logo, 1);
        }

        return $logo;
    }

    $company_logo = get_option('company_logo_dark');
    if ($company_logo == '') {
        $company_logo = get_option('company_logo');
    }
    $company_name = get_option('invoice_company_name') ?: get_option('companyname');

    if ($company_logo != '' && file_exists(FCPATH . 'uploads/company/' . $company_logo)) {
        return '<img src="' . e(base_url('uploads/company/' . $company_logo)) . '" alt="' . e($company_name) . '" style="max-width:' . (int) $maxWidth . 'px; max-height:64px; width:auto; height:auto; object-fit:contain;" />';
    }

    if (function_exists('dhanbooks_is_public_saas_site') && dhanbooks_is_public_saas_site() && function_exists('dhanbooks_logo_url')) {
        return '<img src="' . e(dhanbooks_logo_url()) . '" alt="DhanBooks" style="max-width:' . (int) $maxWidth . 'px; max-height:60px; width:auto; height:auto; object-fit:contain;" />';
    }

    if ($company_name != '') {
        return '<span class="db-inv-logo-text">' . e($company_name) . '</span>';
    }

    return '';
}

/**
 * Build a non-persisted invoice object from live create/edit invoice form POST data.
 * Reuses existing Perfex tax & discount rules without modifying or inserting into DB.
 *
 * @param array $post
 * @return object
 */
function build_live_invoice_preview_object(array $post)
{
    $CI = &get_instance();
    $CI->load->model('clients_model');
    $CI->load->model('currencies_model');
    $CI->load->model('invoices_model');
    $CI->load->model('payment_modes_model');

    $invoiceId = !empty($post['invoice_id']) ? (int) $post['invoice_id'] : (!empty($post['merge_current_invoice']) ? (int) $post['merge_current_invoice'] : 0);
    $existing  = $invoiceId > 0 ? $CI->invoices_model->get($invoiceId) : null;

    $invoice                    = new stdClass();
    $invoice->id                = $invoiceId;
    $invoice->is_live_preview   = true;
    $invoice->invoice_template  = resolve_invoice_template($post['invoice_template'] ?? ($existing->invoice_template ?? null));
    $invoice->clientid          = !empty($post['clientid']) ? (int) $post['clientid'] : ($existing ? (int) $existing->clientid : 0);
    $invoice->project_id        = !empty($post['project_id']) ? (int) $post['project_id'] : ($existing ? (int) $existing->project_id : 0);
    $invoice->sale_agent        = isset($post['sale_agent']) && $post['sale_agent'] !== '' ? (int) $post['sale_agent'] : ($existing ? (int) $existing->sale_agent : 0);
    $invoice->status            = $existing ? (int) $existing->status : Invoices_model::STATUS_UNPAID;
    $invoice->prefix            = $existing ? $existing->prefix : get_option('invoice_prefix');
    $invoice->number_format     = $existing ? (int) $existing->number_format : (int) get_option('invoice_number_format');
    $invoice->hash              = $existing ? $existing->hash : '';

    $rawNumber = isset($post['number']) ? trim((string) $post['number']) : '';
    if (strtoupper($rawNumber) === 'DRAFT') {
        $invoice->status = Invoices_model::STATUS_DRAFT;
        $invoice->number = Invoices_model::STATUS_DRAFT_NUMBER;
    } elseif ($rawNumber !== '') {
        $invoice->number = ltrim($rawNumber, '0') !== '' ? ltrim($rawNumber, '0') : '0';
    } elseif ($existing) {
        $invoice->number = $existing->number;
    } else {
        $invoice->number = get_option('next_invoice_number');
    }

    $invoice->date    = !empty($post['date']) ? to_sql_date($post['date']) : ($existing ? $existing->date : date('Y-m-d'));
    $invoice->duedate = !empty($post['duedate']) ? to_sql_date($post['duedate']) : ($existing ? $existing->duedate : '');

    // Currency resolution (currency select is often disabled in UI, so fallback to client/base currency)
    $currencyId = !empty($post['currency']) ? (int) $post['currency'] : ($existing ? (int) $existing->currency : 0);
    if ($currencyId === 0 && $invoice->clientid > 0) {
        $currencyId = (int) $CI->clients_model->get_customer_default_currency($invoice->clientid);
    }
    $currencyObj = $currencyId > 0 ? $CI->currencies_model->get($currencyId) : $CI->currencies_model->get_base_currency();
    if (!$currencyObj) {
        $currencyObj = $CI->currencies_model->get_base_currency();
    }
    $invoice->currency      = $currencyObj ? (int) $currencyObj->id : 0;
    $invoice->currency_name = $currencyObj ? $currencyObj->name : '';
    $invoice->symbol        = $currencyObj ? $currencyObj->symbol : '';

    // Customer & billing/shipping info
    $client = $invoice->clientid > 0 ? $CI->clients_model->get($invoice->clientid) : null;
    if (!$client) {
        $client               = new stdClass();
        $client->company      = $existing->deleted_customer_name ?? 'Customer';
        $client->phonenumber  = '';
        $client->vat          = '';
    }
    $invoice->client = $client;

    $invoice->billing_street  = isset($post['billing_street']) ? nl2br(trim((string) $post['billing_street'])) : ($existing->billing_street ?? ($client->billing_street ?? ''));
    $invoice->billing_city    = $post['billing_city'] ?? ($existing->billing_city ?? ($client->billing_city ?? ''));
    $invoice->billing_state   = $post['billing_state'] ?? ($existing->billing_state ?? ($client->billing_state ?? ''));
    $invoice->billing_zip     = $post['billing_zip'] ?? ($existing->billing_zip ?? ($client->billing_zip ?? ''));
    $invoice->billing_country = $post['billing_country'] ?? ($existing->billing_country ?? ($client->billing_country ?? ''));

    $invoice->include_shipping         = isset($post['include_shipping']) ? 1 : ($existing && !isset($post['clientid']) ? (int) $existing->include_shipping : 0);
    $invoice->show_shipping_on_invoice = isset($post['show_shipping_on_invoice']) ? 1 : ($invoice->include_shipping ? 1 : 0);
    $invoice->shipping_street          = isset($post['shipping_street']) ? nl2br(trim((string) $post['shipping_street'])) : ($existing->shipping_street ?? ($client->shipping_street ?? ''));
    $invoice->shipping_city            = $post['shipping_city'] ?? ($existing->shipping_city ?? ($client->shipping_city ?? ''));
    $invoice->shipping_state           = $post['shipping_state'] ?? ($existing->shipping_state ?? ($client->shipping_state ?? ''));
    $invoice->shipping_zip             = $post['shipping_zip'] ?? ($existing->shipping_zip ?? ($client->shipping_zip ?? ''));
    $invoice->shipping_country         = $post['shipping_country'] ?? ($existing->shipping_country ?? ($client->shipping_country ?? ''));

    $invoice->show_quantity_as = isset($post['show_quantity_as']) ? (int) $post['show_quantity_as'] : ($existing ? (int) $existing->show_quantity_as : 1);
    $invoice->discount_type    = $post['discount_type'] ?? ($existing->discount_type ?? '');
    $invoice->discount_percent = isset($post['discount_percent']) ? (float) $post['discount_percent'] : ($existing ? (float) $existing->discount_percent : 0.0);
    $invoice->discount_total   = isset($post['discount_total']) ? (float) $post['discount_total'] : ($existing ? (float) $existing->discount_total : 0.0);
    $invoice->adjustment       = isset($post['adjustment']) && $post['adjustment'] !== '' ? (float) $post['adjustment'] : ($existing ? (float) $existing->adjustment : 0.0);
    $invoice->clientnote       = $post['clientnote'] ?? ($existing->clientnote ?? '');
    $invoice->terms            = $post['terms'] ?? ($existing->terms ?? '');

    if (isset($post['allowed_payment_modes']) && is_array($post['allowed_payment_modes'])) {
        $invoice->allowed_payment_modes = serialize($post['allowed_payment_modes']);
    } elseif ($existing) {
        $invoice->allowed_payment_modes = $existing->allowed_payment_modes;
    } else {
        $invoice->allowed_payment_modes = serialize([]);
    }

    // Collect items from `items` and `newitems`
    $rawItems = [];
    if (!empty($post['items']) && is_array($post['items'])) {
        foreach ($post['items'] as $item) {
            $rawItems[] = $item;
        }
    }
    if (!empty($post['newitems']) && is_array($post['newitems'])) {
        foreach ($post['newitems'] as $item) {
            $rawItems[] = $item;
        }
    }

    $items          = [];
    $taxesMap       = [];
    $subtotal       = 0.0;

    foreach ($rawItems as $row) {
        $desc     = trim((string) ($row['description'] ?? ''));
        $longDesc = trim((string) ($row['long_description'] ?? ''));
        $qty      = isset($row['qty']) && is_numeric($row['qty']) ? (float) $row['qty'] : 1.0;
        $rate     = isset($row['rate']) && is_numeric($row['rate']) ? (float) $row['rate'] : 0.0;
        $unit     = trim((string) ($row['unit'] ?? ''));

        if ($desc === '' && $longDesc === '' && $rate == 0.0) {
            continue;
        }

        $lineAmount = round($qty * $rate, get_decimal_places());
        $subtotal  += $lineAmount;

        $itemTaxes = [];
        $taxNames  = $row['taxname'] ?? [];
        if (is_string($taxNames) && $taxNames !== '') {
            $taxNames = [$taxNames];
        }

        if (is_array($taxNames)) {
            foreach ($taxNames as $taxStr) {
                $taxStr = trim((string) $taxStr);
                if ($taxStr === '') {
                    continue;
                }
                $parts   = explode('|', $taxStr);
                $tName   = $parts[0] ?? 'Tax';
                $tRate   = isset($parts[1]) ? (float) $parts[1] : 0.0;
                $taxAmt  = ($lineAmount / 100) * $tRate;

                $itemTaxes[] = [
                    'taxname' => $taxStr,
                    'taxrate' => $tRate,
                    'name'    => $tName,
                    'amount'  => $taxAmt,
                ];

                if ($tRate != 0.0) {
                    if (!isset($taxesMap[$taxStr])) {
                        $taxesMap[$taxStr] = [
                            'tax_name'  => $taxStr,
                            'taxname'   => $tName,
                            'taxrate'   => $tRate,
                            'total_tax' => 0.0,
                        ];
                    }
                    $taxesMap[$taxStr]['total_tax'] += $taxAmt;
                }
            }
        }

        $items[] = [
            'id'               => (int) ($row['itemid'] ?? 0),
            'description'      => $desc,
            'long_description' => $longDesc,
            'qty'              => $qty,
            'unit'             => $unit,
            'rate'             => $rate,
            'amount'           => $lineAmount,
            'taxes'            => $itemTaxes,
            'custom_fields'    => $row['custom_fields'] ?? [],
        ];
    }

    // Apply before_tax discount reduction on taxes (mirrors App_items_table_template::taxes())
    $totalTax = 0.0;
    foreach ($taxesMap as $k => $taxEntry) {
        $tTotal = $taxEntry['total_tax'];
        if ($invoice->discount_type === 'before_tax') {
            if ($invoice->discount_percent != 0) {
                $tTotal = $tTotal - (($tTotal * $invoice->discount_percent) / 100);
            } elseif ($invoice->discount_total != 0 && $subtotal > 0) {
                $pct    = ($invoice->discount_total / $subtotal) * 100;
                $tTotal = $tTotal - (($tTotal * $pct) / 100);
            }
        }
        $taxesMap[$k]['total_tax'] = $tTotal;
        $totalTax += $tTotal;
    }

    $taxesList = array_values($taxesMap);
    usort($taxesList, function ($a, $b) {
        return $a['taxrate'] <=> $b['taxrate'];
    });

    // Recompute discount_total and total cleanly to match Perfex JS calculate_total()
    $discountCalculated = 0.0;
    if ($invoice->discount_type === 'before_tax') {
        if ($invoice->discount_percent > 0) {
            $discountCalculated = ($subtotal * $invoice->discount_percent) / 100;
        } elseif ($invoice->discount_total > 0) {
            $discountCalculated = $invoice->discount_total;
        }
    } elseif ($invoice->discount_type === 'after_tax') {
        $beforeDisc = $subtotal + $totalTax;
        if ($invoice->discount_percent > 0) {
            $discountCalculated = ($beforeDisc * $invoice->discount_percent) / 100;
        } elseif ($invoice->discount_total > 0) {
            $discountCalculated = $invoice->discount_total;
        }
    }

    if ($invoice->discount_total > 0 && $invoice->discount_percent == 0 && $invoice->discount_type !== '') {
        $discountCalculated = $invoice->discount_total;
    }

    $invoice->subtotal       = round($subtotal, get_decimal_places());
    $invoice->discount_total = round($discountCalculated, get_decimal_places());
    $invoice->total_tax      = round($totalTax, get_decimal_places());
    $invoice->total          = round($subtotal + $totalTax - $invoice->discount_total + $invoice->adjustment, get_decimal_places());

    $invoice->items       = $items;
    $invoice->live_taxes  = $taxesList;
    $invoice->payments    = $existing ? $existing->payments : [];
    $invoice->attachments = $existing ? $existing->attachments : [];

    if ($existing) {
        $paidTotal = 0.0;
        foreach ($invoice->payments as $p) {
            $paidTotal += (float) $p['amount'];
        }
        $creditsApplied             = (float) total_credits_applied_to_invoice($existing->id);
        $invoice->total_left_to_pay = max(0, $invoice->total - $paidTotal - $creditsApplied);
    } else {
        $invoice->total_left_to_pay = $invoice->total;
    }

    return $invoice;
}

/**
 * Check whether a payment mode ID is allowed for an invoice object (saved or unsaved).
 */
function _tpl_is_payment_mode_allowed($modeId, $invoice)
{
    if (!empty($invoice->id) && empty($invoice->is_live_preview)) {
        return is_payment_mode_allowed_for_invoice($modeId, $invoice->id);
    }

    $allowed = !empty($invoice->allowed_payment_modes) ? @unserialize($invoice->allowed_payment_modes) : [];
    if (!is_array($allowed)) {
        return false;
    }

    return in_array((string) $modeId, array_map('strval', $allowed), true);
}

/**
 * Prepare a single normalized data structure for all 8 HTML & PDF invoice templates.
 *
 * @param object $invoice
 * @param array  $options  ['for' => 'html'|'pdf', 'admin_preview' => bool, 'is_client_portal' => bool, 'payment_modes' => array, 'template' => string]
 * @return array
 */
function prepare_invoice_template_data($invoice, array $options = [])
{
    $CI = &get_instance();
    if (!class_exists('Invoices_model', false)) {
        $CI->load->model('invoices_model');
    }
    if (!class_exists('payment_modes_model', false)) {
        $CI->load->model('payment_modes_model');
    }

    $for            = $options['for'] ?? 'html';
    $adminPreview   = $options['admin_preview'] ?? ($for === 'html');
    $clientPortal   = !empty($options['is_client_portal']);
    $templateSlug   = resolve_invoice_template($options['template'] ?? ($invoice->invoice_template ?? null));
    $templateMeta   = get_invoice_template_meta($templateSlug);
    $invoiceNumber  = format_invoice_number($invoice);
    $currencyName   = $invoice->currency_name ?? '';
    $isLivePreview  = !empty($invoice->is_live_preview);

    // Load items + taxes through Perfex's App_items_table for saved invoices, or live array for unsaved previews
    $normalizedItems = [];
    $taxesSummary    = [];

    if ($isLivePreview) {
        $i = 1;
        foreach (($invoice->items ?? []) as $item) {
            $qty        = (float) ($item['qty'] ?? 1);
            $rate       = (float) ($item['rate'] ?? 0);
            $lineAmount = $qty * $rate;
            $qtyDisplay = (string) floatval($qty) . (!empty($item['unit']) ? ' ' . $item['unit'] : '');

            $taxLabels = [];
            $itemTaxTotal = 0.0;
            foreach (($item['taxes'] ?? []) as $t) {
                $tName  = $t['name'] ?? explode('|', $t['taxname'])[0];
                $tRate  = (float) ($t['taxrate'] ?? 0);
                $tAmt   = (float) ($t['amount'] ?? (($lineAmount / 100) * $tRate));
                $itemTaxTotal += $tAmt;
                $taxLabels[]   = $tName . ' ' . app_format_number($tRate) . '%';
            }

            $normalizedItems[] = [
                'index'            => $i++,
                'description'      => $item['description'] ?? '',
                'long_description' => $item['long_description'] ?? '',
                'qty'              => $qty,
                'unit'             => $item['unit'] ?? '',
                'qty_display'      => $qtyDisplay,
                'rate'             => $rate,
                'rate_formatted'   => app_format_money($rate, $currencyName),
                'tax_display'      => !empty($taxLabels) ? implode(', ', $taxLabels) : '0%',
                'tax_amount'       => $itemTaxTotal,
                'tax_formatted'    => app_format_money($itemTaxTotal, $currencyName),
                'amount'           => $lineAmount,
                'amount_formatted' => app_format_money($lineAmount, $currencyName),
                'custom_fields'    => [],
            ];
        }

        foreach (($invoice->live_taxes ?? []) as $tax) {
            $taxesSummary[] = [
                'taxname'             => $tax['taxname'],
                'taxrate'             => $tax['taxrate'],
                'total_tax'           => $tax['total_tax'],
                'total_tax_formatted' => app_format_money($tax['total_tax'], $currencyName),
            ];
        }
    } else {
        $itemsTable    = get_items_table_data($invoice, 'invoice', $for === 'pdf' ? 'pdf' : 'html', $adminPreview);
        $customFields  = get_items_custom_fields_for_table_html($invoice->id, 'invoice');
        $rawItems      = $invoice->items ?? [];

        $i = 1;
        foreach ($rawItems as $item) {
            $itemTaxes  = get_invoice_item_taxes($item['id']);
            $qty        = (float) ($item['qty'] ?? 1);
            $rate       = (float) ($item['rate'] ?? 0);
            $lineAmount = $qty * $rate;
            $qtyDisplay = (string) floatval($qty) . (!empty($item['unit']) ? ' ' . $item['unit'] : '');

            $taxLabels    = [];
            $itemTaxTotal = 0.0;
            foreach ($itemTaxes as $t) {
                $parts         = explode('|', $t['taxname']);
                $tName         = $parts[0] ?? 'Tax';
                $tRate         = (float) ($parts[1] ?? $t['taxrate'] ?? 0);
                $itemTaxTotal += ($lineAmount / 100) * $tRate;
                $taxLabels[]   = $tName . ' ' . app_format_number($tRate) . '%';
            }

            $cfValues = [];
            foreach ($customFields as $cf) {
                $cfValues[] = [
                    'name'  => $cf['name'],
                    'value' => get_custom_field_value($item['id'], $cf['id'], 'items'),
                ];
            }

            $normalizedItems[] = [
                'index'            => $i++,
                'description'      => $item['description'] ?? '',
                'long_description' => $item['long_description'] ?? '',
                'qty'              => $qty,
                'unit'             => $item['unit'] ?? '',
                'qty_display'      => $qtyDisplay,
                'rate'             => $rate,
                'rate_formatted'   => app_format_money($rate, $currencyName),
                'tax_display'      => !empty($taxLabels) ? implode(', ', $taxLabels) : '0%',
                'tax_amount'       => $itemTaxTotal,
                'tax_formatted'    => app_format_money($itemTaxTotal, $currencyName),
                'amount'           => $lineAmount,
                'amount_formatted' => app_format_money($lineAmount, $currencyName),
                'custom_fields'    => $cfValues,
            ];
        }

        foreach ($itemsTable->taxes() as $tax) {
            $taxesSummary[] = [
                'taxname'             => $tax['taxname'],
                'taxrate'             => $tax['taxrate'],
                'total_tax'           => $tax['total_tax'],
                'total_tax_formatted' => app_format_money($tax['total_tax'], $currencyName),
            ];
        }
    }

    // Quantity heading
    $qtyHeading = _l('invoice_table_quantity_heading');
    if (isset($invoice->show_quantity_as) && (int) $invoice->show_quantity_as === 2) {
        $qtyHeading = _l('invoice_table_hours_heading');
    } elseif (isset($invoice->show_quantity_as) && (int) $invoice->show_quantity_as === 3) {
        $qtyHeading = _l('invoice_table_quantity_heading') . '/' . _l('invoice_table_hours_heading');
    }

    // Total paid & credits
    $totalPaid = 0.0;
    if (!empty($invoice->id) && empty($invoice->is_live_preview)) {
        $totalPaid = (float) sum_from_table(db_prefix() . 'invoicepaymentrecords', [
            'field' => 'amount',
            'where' => ['invoiceid' => $invoice->id],
        ]);
    } elseif (!empty($invoice->payments)) {
        foreach ($invoice->payments as $p) {
            $totalPaid += (float) $p['amount'];
        }
    }

    $creditsApplied = (!empty($invoice->id)) ? (float) total_credits_applied_to_invoice($invoice->id) : 0.0;

    // Number to words
    $totalInWords = '';
    if (!empty($invoice->clientid) || isset($CI->numberword)) {
        $CI->load->library('app_number_to_word', ['clientid' => $invoice->clientid ?? 0], 'numberword');
        if (isset($CI->numberword)) {
            $totalInWords = $CI->numberword->convert($invoice->total ?? 0, $currencyName);
        }
    }

    // Payment modes (offline info)
    $allPaymentModes = $options['payment_modes'] ?? $CI->payment_modes_model->get();
    $offlineModes    = [];
    foreach ($allPaymentModes as $mode) {
        if (is_numeric($mode['id']) && _tpl_is_payment_mode_allowed($mode['id'], $invoice)) {
            $desc = $mode['description'] ?? '';
            $desc = str_replace('{invoice_number}', $invoiceNumber, $desc);
            $desc = str_replace('{client_id}', (string) ($invoice->clientid ?? ''), $desc);
            $offlineModes[] = [
                'id'          => $mode['id'],
                'name'        => $mode['name'],
                'description' => $desc,
                'show_on_pdf' => $mode['show_on_pdf'] ?? 1,
            ];
        }
    }

    // Custom fields on invoice
    $invoiceCustomFields = [];
    if (!empty($invoice->id) && empty($invoice->is_live_preview)) {
        $whereCF = ['show_on_pdf' => 1];
        if ($clientPortal) {
            $whereCF['show_on_client_portal'] = 1;
        }
        foreach (get_custom_fields('invoice', $whereCF) as $field) {
            $val = get_custom_field_value($invoice->id, $field['id'], 'invoice');
            if ($val !== '') {
                $invoiceCustomFields[] = ['name' => $field['name'], 'value' => $val];
            }
        }
    }

    // Company structured fields
    $companyName = get_option('invoice_company_name');
    if ($companyName === '' || $companyName === null) {
        $companyName = get_option('companyname');
    }

    $companyFormatted = format_organization_info();
    if ($for === 'pdf') {
        $companyFormatted = hooks()->apply_filters('invoicepdf_organization_info', $companyFormatted, $invoice);
    }
    $companyDetailsOnly = preg_replace('/^<b[^>]*class="company-name-formatted"[^>]*>.*?<\/b>\s*(<br\s*\/?>\s*)?/is', '', $companyFormatted);
    $companyDetailsOnly = trim((string) $companyDetailsOnly);

    $billingHtml  = format_customer_info($invoice, 'invoice', 'billing', ($for === 'html' && !$clientPortal && !empty($invoice->clientid)));
    $shippingHtml = (!empty($invoice->include_shipping) && !empty($invoice->show_shipping_on_invoice))
        ? format_customer_info($invoice, 'invoice', 'shipping')
        : '';

    $hasDiscount = is_sale_discount_applied($invoice)
        || ((float) ($invoice->discount_total ?? 0) > 0);

    $discountIsPercent = is_sale_discount($invoice, 'percent');

    $showOnlinePayLink = ($invoice->status != Invoices_model::STATUS_PAID
        && $invoice->status != Invoices_model::STATUS_CANCELLED
        && get_option('show_pay_link_to_invoice_pdf') == 1
        && !empty($invoice->id)
        && !empty($invoice->hash)
        && found_invoice_mode($allPaymentModes, $invoice->id, false));

    return [
        'for'               => $for,
        'template'          => $templateSlug,
        'meta'              => $templateMeta,
        'invoice'           => $invoice,
        'invoice_number'    => $invoiceNumber,
        'status'            => (int) ($invoice->status ?? Invoices_model::STATUS_UNPAID),
        'status_label'      => format_invoice_status($invoice->status ?? Invoices_model::STATUS_UNPAID, '', false),
        'status_html'       => format_invoice_status($invoice->status ?? Invoices_model::STATUS_UNPAID, '', true),
        'status_color_rgb'  => invoice_status_color_pdf($invoice->status ?? Invoices_model::STATUS_UNPAID),
        'is_draft'          => ((int) ($invoice->status ?? 0) === Invoices_model::STATUS_DRAFT),
        'currency_name'     => $currencyName,
        'company'           => [
            'name'           => $companyName,
            'address'        => get_option('invoice_company_address'),
            'city'           => get_option('invoice_company_city'),
            'state'          => get_option('company_state'),
            'postal_code'    => get_option('invoice_company_postal_code'),
            'country_code'   => get_option('invoice_company_country_code'),
            'phone'          => get_option('invoice_company_phonenumber'),
            'vat'            => get_option('company_vat'),
            'formatted_html' => $companyFormatted,
            'details_html'   => $companyDetailsOnly,
            'logo_html'      => get_invoice_template_logo_html($for, $templateMeta['paper_size'] === 'A5' ? 105 : 135),
        ],
        'customer'          => [
            'company'       => $invoice->client->company ?? '',
            'phone'         => $invoice->client->phonenumber ?? '',
            'vat'           => $invoice->client->vat ?? '',
            'billing_state' => $invoice->billing_state ?? '',
            'billing_html'  => $billingHtml,
            'shipping_html' => $shippingHtml,
        ],
        'dates'             => [
            'date'          => !empty($invoice->date) ? _d($invoice->date) : _d(date('Y-m-d')),
            'duedate'       => !empty($invoice->duedate) ? _d($invoice->duedate) : '',
            'sale_agent'    => (!empty($invoice->sale_agent) && get_option('show_sale_agent_on_invoices') == 1) ? get_staff_full_name($invoice->sale_agent) : '',
            'project_name'  => (!empty($invoice->project_id) && get_option('show_project_on_invoice') == 1) ? get_project_name_by_id($invoice->project_id) : '',
            'custom_fields' => $invoiceCustomFields,
        ],
        'items'             => $normalizedItems,
        'qty_heading'       => $qtyHeading,
        'show_tax_per_item' => get_option('show_tax_per_item') == 1,
        'taxes'             => $taxesSummary,
        'totals'            => [
            'subtotal'                  => (float) ($invoice->subtotal ?? 0),
            'subtotal_formatted'        => app_format_money($invoice->subtotal ?? 0, $currencyName),
            'has_discount'              => $hasDiscount,
            'discount_is_percent'       => $discountIsPercent,
            'discount_percent'          => (float) ($invoice->discount_percent ?? 0),
            'discount_total'            => (float) ($invoice->discount_total ?? 0),
            'discount_formatted'        => '-' . app_format_money($invoice->discount_total ?? 0, $currencyName),
            'has_adjustment'            => ((float) ($invoice->adjustment ?? 0) != 0),
            'adjustment'                => (float) ($invoice->adjustment ?? 0),
            'adjustment_formatted'      => app_format_money($invoice->adjustment ?? 0, $currencyName),
            'total'                     => (float) ($invoice->total ?? 0),
            'total_formatted'           => app_format_money($invoice->total ?? 0, $currencyName),
            'show_total_paid'           => (!empty($invoice->payments) && count($invoice->payments) > 0 && get_option('show_total_paid_on_invoice') == 1),
            'total_paid'                => $totalPaid,
            'total_paid_formatted'      => '-' . app_format_money($totalPaid, $currencyName),
            'show_credits_applied'      => (get_option('show_credits_applied_on_invoice') == 1 && $creditsApplied > 0),
            'credits_applied'           => $creditsApplied,
            'credits_applied_formatted' => '-' . app_format_money($creditsApplied, $currencyName),
            'show_amount_due'           => (get_option('show_amount_due_on_invoice') == 1 && ($invoice->status ?? 0) != Invoices_model::STATUS_CANCELLED),
            'amount_due'                => (float) ($invoice->total_left_to_pay ?? $invoice->total ?? 0),
            'amount_due_formatted'      => app_format_money($invoice->total_left_to_pay ?? $invoice->total ?? 0, $currencyName),
            'total_in_words'            => $totalInWords,
            'show_words'                => (get_option('total_to_words_enabled') == 1 && $totalInWords !== ''),
        ],
        'payments'          => $invoice->payments ?? [],
        'offline_modes'     => $offlineModes,
        'clientnote'        => $invoice->clientnote ?? '',
        'terms'             => $invoice->terms ?? '',
        'pay_online_url'    => $showOnlinePayLink ? site_url('invoice/' . $invoice->id . '/' . $invoice->hash) : '',
        'show_status_pdf'   => get_option('show_status_on_pdf_ei') == 1,
        'show_tx_pdf'       => get_option('show_transactions_on_invoice_pdf') == 1,
    ];
}

/**
 * Render an HTML invoice template string for preview modal, admin view, or print.
 *
 * @param object $invoice
 * @param array  $options
 * @return string
 */
function render_invoice_template_html($invoice, array $options = [])
{
    $CI   = &get_instance();
    $data = prepare_invoice_template_data($invoice, array_merge(['for' => 'html'], $options));

    return $CI->load->view('invoice_templates/html_render', ['tpl' => $data], true);
}
