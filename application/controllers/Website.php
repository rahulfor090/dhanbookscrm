<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Website extends App_Controller
{
    public function __construct()
    {
        parent::__construct();

        // If accessed inside a tenant instance, hand off to standard client portal
        if (function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant()) {
            redirect(site_url('clients'));
        }

        $this->load->model('website_content_model');
        $this->load->model('knowledge_base_model');
        $this->load->model('dhanbooks_demo_model');
    }

    private function render($view, $data = [])
    {
        $default_title = $data['title'] ?? 'Dhan Books — Cloud Accounting & Business Management';
        $default_image = $data['og_image'] ?? dhanbooks_logo_url();
        $og_image_meta = $data['og_image_meta'] ?? [];
        if (empty($og_image_meta) && empty($data['og_image'])) {
            $og_image_meta = dhanbooks_image_meta_info('assets/images/dhanbooks-logo.jpg');
        }

        $blockedDates = array_map(function ($b) {
            return $b->blocked_date;
        }, $this->dhanbooks_demo_model->get_blocked_dates(true));

        $shared = [
            'solutions_by_category'  => $this->website_content_model->get_solutions_by_category(),
            'solutions_catalog'      => $this->website_content_model->get_solutions_catalog(),
            'featured_solutions'     => $this->website_content_model->get_featured_solution_links(),
            'industries_by_category' => $this->website_content_model->get_industries_by_category(),
            'industries_catalog'     => $this->website_content_model->get_industries_catalog(),
            'partner_tracks'         => $this->website_content_model->get_partner_tracks(),
            'current_nav'            => $data['current_nav'] ?? 'home',
            'og_type'               => $data['og_type'] ?? 'website',
            'og_url'                => $data['og_url'] ?? current_url(),
            'og_image'              => $default_image,
            'og_image_alt'          => $data['og_image_alt'] ?? $default_title,
            'og_image_meta'         => $og_image_meta,
            'article_meta'          => $data['article_meta'] ?? [],
            'demo_timezones'        => $this->dhanbooks_demo_model->get_supported_timezones(),
            'demo_blocked_dates'    => $blockedDates,
            'demo_allowed_weekdays' => $this->dhanbooks_demo_model->get_allowed_weekdays(),
        ];
        $view_data = array_merge($shared, $data);

        $this->load->view('website/layout/header', $view_data);
        $this->load->view('website/' . $view, $view_data);
        $this->load->view('website/layout/footer', $view_data);
    }

    public function index()
    {
        $pricing = $this->website_content_model->get_public_packages();
        $data = [
            'title'         => 'Dhan Books — Modern Cloud Accounting & Business Management Software',
            'description'   => 'Simplify your business with Dhan Books. Complete cloud accounting, invoicing, payments, CRM, projects, e-invoicing, and real-time business analytics.',
            'current_nav'   => 'home',
            'pricing'       => $pricing,
            'blogs'         => $this->website_content_model->get_blogs(['limit' => 3], true),
            'faqs'          => array_slice($this->website_content_model->get_faqs([], true), 0, 5),
            'kb_groups'     => $this->website_content_model->get_help_center_groups(),
            'og_url'        => site_url(),
            'og_image'      => dhanbooks_logo_url(),
            'og_image_meta' => dhanbooks_image_meta_info('assets/images/dhanbooks-logo.jpg'),
        ];
        $this->render('home', $data);
    }

    public function solutions()
    {
        $data = [
            'title'       => 'Solutions & Industries — Dhan Books',
            'description' => 'Explore Dhan Books AI Accounting, GST Billing, Inventory, CRM, Payroll, MIS Reporting, Virtual CFO, and 35+ industry-specific accounting solutions.',
            'current_nav' => 'solutions',
            'focus_mode'  => 'solutions',
        ];
        $this->render('solutions', $data);
    }

    public function industries()
    {
        $data = [
            'title'       => 'Accounting Software by Industry — Dhan Books',
            'description' => 'How leading sectors across Professional Services, Trade & Commerce, and Enterprises utilize Dhan Books cloud accounting and GST billing.',
            'current_nav' => 'solutions',
            'focus_mode'  => 'industries',
        ];
        $this->render('solutions', $data);
    }

    public function industry($slug = '')
    {
        $industry = $this->website_content_model->get_industry_by_slug($slug);
        if (!$industry) {
            show_404();
        }
        $data = [
            'title'       => 'Accounting Software for ' . $industry['title'] . ' — Dhan Books',
            'description' => $industry['short_desc'],
            'current_nav' => 'solutions',
            'solution'    => $industry,
            'is_industry' => true,
        ];
        $this->render('solution_detail', $data);
    }

    public function solution($slug = '')
    {
        $solution = $this->website_content_model->get_solution_by_slug($slug);
        if (!$solution) {
            show_404();
        }
        $data = [
            'title'       => $solution['title'] . ' — Dhan Books Solutions',
            'description' => $solution['short_desc'],
            'current_nav' => 'solutions',
            'solution'    => $solution,
        ];
        $this->render('solution_detail', $data);
    }

    public function pricing()
    {
        $pricing = $this->website_content_model->get_public_packages();
        $data = [
            'title'       => 'Pricing & Plans — Dhan Books',
            'description' => 'Transparent SaaS pricing plans synced live with Dhan Books packages. Start with a free trial and scale as your business grows.',
            'current_nav' => 'pricing',
            'pricing'     => $pricing,
            'faqs'        => $this->website_content_model->get_faqs(['category' => 'Pricing & Subscriptions'], true),
        ];
        $this->render('pricing', $data);
    }

    public function blog()
    {
        $q              = trim((string)$this->input->get('q', true));
        $category       = trim((string)$this->input->get('category', true));
        $blogs          = $this->website_content_model->get_blogs(['q' => $q, 'category' => $category], true);
        $featured_image = dhanbooks_first_raster_blog_image($blogs);

        $data = [
            'title'           => 'Blog & Insights — Dhan Books',
            'description'     => 'Articles, guides, and insights on cloud accounting, invoicing automation, CRM workflows, and business growth.',
            'current_nav'     => 'resources',
            'blogs'           => $blogs,
            'categories'      => $this->website_content_model->get_blog_categories(true),
            'active_category' => $category,
            'search_query'    => $q,
            'og_url'          => site_url('resources/blog'),
            'og_image'        => dhanbooks_blog_image_url($featured_image, true),
            'og_image_meta'   => dhanbooks_image_meta_info($featured_image ?: 'assets/images/dhanbooks-logo.jpg'),
        ];
        $this->render('blog', $data);
    }

    public function blog_post($slug = '')
    {
        $post = $this->website_content_model->get_blog_by_slug($slug, true);
        if (!$post) {
            show_404();
        }
        $related = array_values(array_filter(
            $this->website_content_model->get_blogs(['category' => $post['category'], 'limit' => 4], true),
            function ($item) use ($post) {
                return (int)$item['id'] !== (int)$post['id'];
            }
        ));
        $post_image    = trim((string)($post['image'] ?? ''));
        $og_image      = dhanbooks_blog_image_url($post_image, true);
        $og_image_meta = dhanbooks_image_meta_info(
            dhanbooks_is_raster_image_path($post_image) ? $post_image : 'assets/images/dhanbooks-logo.jpg'
        );

        $data = [
            'title'         => $post['title'] . ' — Dhan Books Blog',
            'description'   => $post['excerpt'] ?: $post['title'],
            'current_nav'   => 'resources',
            'post'          => $post,
            'related_posts' => array_slice($related, 0, 3),
            'og_type'       => 'article',
            'og_url'        => site_url('resources/blog/' . $post['slug']),
            'og_image'      => $og_image,
            'og_image_alt'  => $post['title'],
            'og_image_meta' => $og_image_meta,
            'article_meta'  => [
                'published_time' => !empty($post['published_at']) ? date('c', strtotime($post['published_at'])) : '',
                'section'        => $post['category'] ?? '',
                'author'         => $post['author_name'] ?? '',
            ],
        ];
        $this->render('blog_detail', $data);
    }

    public function help_center()
    {
        $q = trim((string)$this->input->get('q', true));
        $data = [
            'title'        => 'Help Center & Documentation — Dhan Books',
            'description'  => 'Search Dhan Books documentation, user guides, and Knowledge Base articles organized by category.',
            'current_nav'  => 'resources',
            'groups'       => $this->website_content_model->get_help_center_groups($q),
            'search_query' => $q,
            'active_slug'  => '',
        ];
        $this->render('help_center', $data);
    }

    public function help_search()
    {
        $this->help_center();
    }

    public function help_category($slug = '')
    {
        if (!$slug) {
            redirect(site_url('resources/help-center'));
        }
        $groups = $this->website_content_model->get_help_center_groups('', $slug);
        $data = [
            'title'        => (!empty($groups[0]['name']) ? $groups[0]['name'] . ' — ' : '') . 'Help Center — Dhan Books',
            'description'  => 'Browse Help Center documentation articles by category.',
            'current_nav'  => 'resources',
            'groups'       => $groups,
            'search_query' => '',
            'active_slug'  => $slug,
        ];
        $this->render('help_center', $data);
    }

    public function help_article($slug = '')
    {
        if (!$slug) {
            redirect(site_url('resources/help-center'));
        }
        $article = $this->website_content_model->get_help_article($slug);
        if (!$article) {
            show_404();
        }
        add_views_tracking('kb_article', $article->articleid);
        $data = [
            'title'            => $article->subject . ' — Dhan Books Help Center',
            'description'      => mb_substr(strip_tags($article->description), 0, 155),
            'current_nav'      => 'resources',
            'article'          => $article,
            'related_articles' => $this->knowledge_base_model->get_related_articles($article->articleid, true),
        ];
        $this->render('help_article', $data);
    }

    public function faqs()
    {
        $q        = trim((string)$this->input->get('q', true));
        $category = trim((string)$this->input->get('category', true));
        $faqs     = $this->website_content_model->get_faqs(['q' => $q, 'category' => $category], true);

        $grouped = [];
        foreach ($faqs as $faq) {
            $grouped[$faq['category']][] = $faq;
        }

        $data = [
            'title'           => 'Frequently Asked Questions — Dhan Books',
            'description'     => 'Find answers to common questions about Dhan Books accounting, invoicing, pricing packages, and security.',
            'current_nav'     => 'resources',
            'grouped_faqs'    => $grouped,
            'categories'      => $this->website_content_model->get_faq_categories(true),
            'active_category' => $category,
            'search_query'    => $q,
        ];
        $this->render('faqs', $data);
    }

    public function knowledge_centre()
    {
        $q = trim((string) $this->input->get('q', true));
        $data = [
            'title'        => 'Knowledge Centre — Dhan Books',
            'description'  => 'Guides, accounting best practices, GST rules, and Dhan Books Knowledge Centre documentation.',
            'current_nav'  => 'resources',
            'groups'       => $this->website_content_model->get_help_center_groups($q),
            'search_query' => $q,
            'active_slug'  => '',
        ];
        $this->render('help_center', $data);
    }

    public function video_tutorials()
    {
        $data = [
            'title'       => 'Video Tutorials — Dhan Books',
            'description' => 'Step-by-step video walkthroughs for GST billing, BillBook item/party setup, inventory, and reports.',
            'current_nav' => 'resources',
            'section_key' => 'video_tutorials',
            'eyebrow'     => 'Video Learning Hub',
            'heading'     => 'DhanBooks Video Tutorials & Walkthroughs',
            'lead'        => 'Master GST invoicing, multi-warehouse inventory, CRM pipelines, and CA-ready reporting in minutes.',
            'cards'       => [
                ['badge' => '4:20 mins', 'icon' => 'fa-solid fa-file-invoice-dollar', 'accent' => '#0B3558', 'title' => 'Creating GST Invoices with HSN/SAC & Barcode Scan', 'desc' => 'Learn how to create a customer party popup, add items with HSN/SAC & GST slabs, apply discounts, and export Billbook/GST PDFs.', 'cta_label' => 'Watch Walkthrough (Book Live Demo)', 'cta_url' => site_url('book-free-demo')],
                ['badge' => '3:45 mins', 'icon' => 'fa-solid fa-boxes-stacked', 'accent' => '#0284C7', 'title' => 'Inventory, Opening Stock & Multi-Warehouse Control', 'desc' => 'Set minimum stock alerts, purchase prices, party-wise pricing tiers, and track stock across multiple warehouses.', 'cta_label' => 'Explore Inventory Solution', 'cta_url' => site_url('solutions/inventory-management')],
                ['badge' => '5:10 mins', 'icon' => 'fa-solid fa-shield-halved', 'accent' => '#0D9488', 'title' => 'Single-Session Security, RBAC & Accountant Login', 'desc' => 'Configure Business Owner, Business User, and Accountant roles with single-device login security and IP monitoring.', 'cta_label' => 'Explore Virtual Accountant', 'cta_url' => site_url('solutions/virtual-accountant')],
                ['badge' => '3:15 mins', 'icon' => 'fa-solid fa-credit-card', 'accent' => '#4F46E5', 'title' => 'Collecting Online Payments via UPI & Gateways', 'desc' => 'Accept instant UPI, debit/credit card, and netbanking payments directly from shared subscription and customer invoices.', 'cta_label' => 'Explore Bank Reconciliation', 'cta_url' => site_url('solutions/bank-reconciliation')],
            ],
        ];
        $this->render('resources_showcase', $data);
    }

    public function free_business_tools()
    {
        $this->load->helper('invoice_templates');
        $data = [
            'title'       => 'Free Business Tools — GST, Income Tax & Invoice Templates — Dhan Books',
            'description' => 'Use free online GST Calculator, Income Tax Calculator, and 8 interactive Invoice Design Templates from Dhan Books.',
            'current_nav' => 'resources',
            'section_key' => 'free_tools',
            'eyebrow'     => 'Free Business Tools',
            'heading'     => 'Free Online Calculators & Invoice Design Templates',
            'lead'        => 'Calculate GST and Income Tax instantly or preview 8 ready-to-print A4 and A5 GST invoice layouts.',
            'templates'   => get_invoice_templates(),
            'cards'       => [
                ['badge' => 'Interactive Tool', 'icon' => 'fa-solid fa-percent', 'accent' => '#059669', 'title' => 'GST Calculator', 'desc' => 'Compute GST-inclusive or exclusive totals with instant CGST + SGST / IGST breakdown across 0%, 5%, 12%, 18%, and 28% slabs.', 'cta_label' => 'Open GST Calculator', 'cta_url' => site_url('resources/tools/gst-calculator')],
                ['badge' => 'FY 2025-26 / 2026-27', 'icon' => 'fa-solid fa-calculator', 'accent' => '#4338CA', 'title' => 'Income Tax Calculator', 'desc' => 'Compare New Tax Regime vs. Old Tax Regime side-by-side with standard deduction, Section 87A rebate, 80C/80D, and surcharge.', 'cta_label' => 'Open Income Tax Calculator', 'cta_url' => site_url('resources/tools/income-tax-calculator')],
                ['badge' => '8 Live Layouts', 'icon' => 'fa-solid fa-palette', 'accent' => '#D97706', 'title' => 'Invoice Templates', 'desc' => 'Preview Stylish, Tally, GST, Billbook, Modern, Simple, GST A5, and Billbook A5 invoice design layouts live.', 'cta_label' => 'View Invoice Design Layouts', 'cta_url' => site_url('resources/tools/invoice-templates')],
            ],
        ];
        $this->render('resources_showcase', $data);
    }

    public function gst_calculator()
    {
        $data = [
            'title'       => 'Free Online GST Calculator (India) — Dhan Books',
            'description' => 'Calculate GST inclusive and exclusive amounts with CGST, SGST, and IGST breakdowns instantly.',
            'current_nav' => 'resources',
        ];
        $this->render('gst_calculator', $data);
    }

    public function income_tax_calculator()
    {
        $data = [
            'title'       => 'Free Income Tax Calculator (New vs Old Regime) — Dhan Books',
            'description' => 'Compare India Income Tax under New Tax Regime and Old Tax Regime with deductions and savings breakdown.',
            'current_nav' => 'resources',
        ];
        $this->render('income_tax_calculator', $data);
    }

    public function invoice_templates()
    {
        $this->load->helper('invoice_templates');
        $templates = get_invoice_templates();
        $active    = resolve_invoice_template($this->input->get('template', true));

        $rendered = [];
        foreach ($templates as $slug => $meta) {
            $tpl = $this->build_sample_invoice_tpl($slug, $meta);
            $rendered[$slug] = $this->load->view('invoice_templates/html_render', ['tpl' => $tpl], true);
        }

        $data = [
            'title'              => 'Free Invoice Design Templates (8 A4 & A5 Layouts) — Dhan Books',
            'description'        => 'Explore and preview all 8 professional GST & BillBook invoice design layouts in Dhan Books.',
            'current_nav'        => 'resources',
            'templates'          => $templates,
            'active_slug'        => $active,
            'rendered_templates' => $rendered,
        ];
        $this->render('invoice_templates', $data);
    }

    private function build_sample_invoice_tpl($slug, array $meta)
    {
        $logoUrl = function_exists('dhanbooks_logo_url') ? dhanbooks_logo_url() : base_url('assets/images/dhanbooks-logo.jpg');
        $logoHtml = '<img src="' . e($logoUrl) . '" alt="DhanBooks" style="max-width:' . ($meta['paper_size'] === 'A5' ? 105 : 135) . 'px; max-height:56px; width:auto; height:auto; object-fit:contain;" />';

        $items = [
            [
                'index'            => 1,
                'description'      => 'DhanBooks Gold Cloud Suite (Annual)',
                'long_description' => 'HSN/SAC: 998314 | Multi-warehouse & GST Billing',
                'qty'              => 1,
                'unit'             => 'PCS',
                'qty_display'      => '1 PCS',
                'rate'             => 16310.00,
                'rate_formatted'   => '₹16,310.00',
                'tax_display'      => 'GST 18%',
                'tax_amount'       => 2935.80,
                'tax_formatted'    => '₹2,935.80',
                'amount'           => 16310.00,
                'amount_formatted' => '₹16,310.00',
                'custom_fields'    => [],
            ],
            [
                'index'            => 2,
                'description'      => 'Thermal Barcode Printer Setup & Onboarding',
                'long_description' => 'HSN/SAC: 844332 | One-time hardware & onboarding',
                'qty'              => 2,
                'unit'             => 'NOS',
                'qty_display'      => '2 NOS',
                'rate'             => 1500.00,
                'rate_formatted'   => '₹1,500.00',
                'tax_display'      => 'GST 18%',
                'tax_formatted'    => '₹540.00',
                'tax_amount'       => 540.00,
                'amount'           => 3000.00,
                'amount_formatted' => '₹3,000.00',
                'custom_fields'    => [],
            ],
        ];

        $invoiceObj = (object) [
            'id'                        => 0,
            'is_live_preview'           => true,
            'invoice_template'          => $slug,
            'clientid'                  => 0,
            'status'                    => 1,
            'subtotal'                  => 19310.00,
            'discount_total'            => 0.00,
            'discount_percent'          => 0.00,
            'adjustment'                => 0.00,
            'total'                     => 22785.80,
            'total_left_to_pay'         => 22785.80,
            'show_quantity_as'          => 1,
            'date'                      => date('Y-m-d'),
            'duedate'                   => date('Y-m-d', strtotime('+15 days')),
            'clientnote'                => 'Thank you for choosing DhanBooks for your GST billing & accounting.',
            'terms'                     => '1. Payment due within 15 days. 2. Subject to Bengaluru jurisdiction.',
        ];

        return [
            'for'               => 'html',
            'template'          => $slug,
            'meta'              => $meta,
            'invoice'           => $invoiceObj,
            'invoice_number'    => 'INV-2026-0042',
            'status'            => 1,
            'status_label'      => 'UNPAID',
            'status_html'       => '<span class="label label-danger">UNPAID</span>',
            'status_color_rgb'  => [220, 38, 38],
            'is_draft'          => false,
            'currency_name'     => 'INR',
            'company'           => [
                'name'           => 'DhanBooks Technologies Pvt. Ltd.',
                'address'        => '42 Residency Road, Ashok Nagar',
                'city'           => 'Bengaluru',
                'state'          => 'Karnataka',
                'postal_code'    => '560025',
                'country_code'   => 'IN',
                'phone'          => '+91 90766 90716',
                'vat'            => '29AABCD1234E1Z5',
                'formatted_html' => '<b>DhanBooks Technologies Pvt. Ltd.</b><br>42 Residency Road, Bengaluru, Karnataka - 560025<br>GSTIN: 29AABCD1234E1Z5 | Ph: +91 90766 90716',
                'details_html'   => '42 Residency Road, Bengaluru, Karnataka - 560025<br>GSTIN: 29AABCD1234E1Z5 | Ph: +91 90766 90716',
                'logo_html'      => $logoHtml,
            ],
            'customer'          => [
                'company'       => 'Shree Ganesh Enterprises',
                'phone'         => '+91 98765 43210',
                'vat'           => '29XYZAB9876C1Z2',
                'billing_state' => 'Karnataka',
                'billing_html'  => '<b>Shree Ganesh Enterprises</b><br>18 MG Road, Indiranagar, Bengaluru, Karnataka - 560038<br>GSTIN: 29XYZAB9876C1Z2',
                'shipping_html' => 'Warehouse 2, Peenya Industrial Area, Bengaluru - 560058',
            ],
            'dates'             => [
                'date'          => date('d M Y'),
                'duedate'       => date('d M Y', strtotime('+15 days')),
                'sale_agent'    => '',
                'project_name'  => '',
                'custom_fields' => [],
            ],
            'items'             => $items,
            'qty_heading'       => 'Qty',
            'show_tax_per_item' => true,
            'taxes'             => [
                [
                    'taxname'             => 'CGST 9%',
                    'taxrate'             => 9.00,
                    'total_tax'           => 1737.90,
                    'total_tax_formatted' => '₹1,737.90',
                ],
                [
                    'taxname'             => 'SGST 9%',
                    'taxrate'             => 9.00,
                    'total_tax'           => 1737.90,
                    'total_tax_formatted' => '₹1,737.90',
                ],
            ],
            'totals'            => [
                'subtotal'                  => 19310.00,
                'subtotal_formatted'        => '₹19,310.00',
                'has_discount'              => false,
                'discount_is_percent'       => false,
                'discount_percent'          => 0,
                'discount_total'            => 0,
                'discount_formatted'        => '-₹0.00',
                'has_adjustment'            => false,
                'adjustment'                => 0,
                'adjustment_formatted'      => '₹0.00',
                'total'                     => 22785.80,
                'total_formatted'           => '₹22,785.80',
                'show_total_paid'           => false,
                'total_paid'                => 0,
                'total_paid_formatted'      => '-₹0.00',
                'show_credits_applied'      => false,
                'credits_applied'           => 0,
                'credits_applied_formatted' => '-₹0.00',
                'show_amount_due'           => true,
                'amount_due'                => 22785.80,
                'amount_due_formatted'      => '₹22,785.80',
                'total_in_words'            => 'Rupees Twenty-Two Thousand Seven Hundred Eighty-Five and Paise Eighty Only',
                'show_words'                => true,
            ],
            'payments'          => [],
            'offline_modes'     => [
                ['id' => 1, 'name' => 'Bank Transfer (HDFC Bank)', 'description' => 'A/C: 50200012345678 | IFSC: HDFC0001234 | UPI: dhanbooks@hdfcbank', 'show_on_pdf' => 1],
            ],
            'clientnote'        => 'Thank you for choosing DhanBooks for your GST billing & accounting.',
            'terms'             => '1. Payment due within 15 days. 2. Goods once sold will not be taken back without prior approval.',
            'pay_online_url'    => '',
            'show_status_pdf'   => true,
            'show_tx_pdf'       => false,
        ];
    }

    public function product_updates()
    {
        $data = [
            'title'       => 'Product Updates & Changelog — Dhan Books',
            'description' => 'Latest releases, BillBook invoicing upgrades, online payments, and AI accounting improvements.',
            'current_nav' => 'resources',
            'section_key' => 'product_updates',
            'eyebrow'     => 'Changelog & Releases',
            'heading'     => 'DhanBooks Product Updates',
            'lead'        => 'Continuous improvements shipped to make GST billing, vendor purchasing, security, and financial visibility faster.',
            'cards'       => [
                ['badge' => 'Dec 2026 Release', 'icon' => 'fa-solid fa-file-invoice', 'accent' => '#0B3558', 'title' => 'BillBook Invoice, Party & Item Popups + Purchase Invoice Redesign', 'desc' => 'Quick-create Parties and Items inside Invoices & Purchase Bills with HSN/SAC codes, barcode lookup, stacked line discounts & auto-totals.', 'cta_label' => 'Preview 8 Invoice Templates', 'cta_url' => site_url('resources/invoice-templates')],
                ['badge' => 'Dec 2026 Release', 'icon' => 'fa-solid fa-layer-group', 'accent' => '#4338CA', 'title' => '38+ Industry Playbooks & Solutions Showcase', 'desc' => 'Added tailored accounting workflows for Retail, Pharma, Manufacturing, IT Agencies, E-commerce, Virtual CFO & Payroll/HRMS.', 'cta_label' => 'Explore Industries', 'cta_url' => site_url('industries')],
                ['badge' => 'Dec 2026 Release', 'icon' => 'fa-solid fa-credit-card', 'accent' => '#059669', 'title' => 'Online Subscription Payments & Instant Plan Upgrades', 'desc' => 'Unpaid subscription invoices now feature verified Cashfree online payment checkout with instant Silver, Gold & Platinum upgrades.', 'cta_label' => 'Compare Plans', 'cta_url' => site_url('pricing')],
                ['badge' => 'Dec 2026 Release', 'icon' => 'fa-solid fa-shield-halved', 'accent' => '#D97706', 'title' => 'Single-Device Active Session Security & Free Demo Calendar', 'desc' => 'Enforces single active login per user with IP activity monitoring, plus real-time Asia/Kolkata slot booking for free live CRM demos.', 'cta_label' => 'Book Free Demo', 'cta_url' => site_url('book-free-demo')],
            ],
        ];
        $this->render('resources_showcase', $data);
    }

    public function webinars()
    {
        $data = [
            'title'       => 'Webinars & Live Sessions — Dhan Books',
            'description' => 'Join live expert webinars on GST compliance, AI bookkeeping, cash-flow forecasting, and Virtual CFO strategies.',
            'current_nav' => 'resources',
            'section_key' => 'webinars',
            'eyebrow'     => 'Live Events & Workshops',
            'heading'     => 'Upcoming & On-Demand Webinars',
            'lead'        => 'Interactive sessions led by Chartered Accountants and DhanBooks product specialists for MSMEs and finance teams.',
            'cards'       => [
                ['badge' => 'Live Every Thursday • 4:00 PM IST', 'icon' => 'fa-solid fa-video', 'accent' => '#4338CA', 'title' => 'Automating GST Billing, e-Invoicing & HSN Compliance in 15 Minutes', 'desc' => 'See how small businesses and traders cut billing time by 70% using DhanBooks Billbook templates, barcode scan & quick party setup.', 'cta_label' => 'Reserve Free Seat / Book Demo', 'cta_url' => site_url('book-free-demo')],
                ['badge' => 'On-Demand Session', 'icon' => 'fa-solid fa-chart-pie', 'accent' => '#059669', 'title' => 'Virtual CFO Playbook: Working Capital, Credit Limits & MIS Reports', 'desc' => 'Learn how founders monitor receivables, enforce party credit limits, and prepare monthly investor & CA MIS packs.', 'cta_label' => 'Explore Virtual CFO', 'cta_url' => site_url('solutions/virtual-cfo')],
                ['badge' => 'Live Q&A • Tuesdays 5:00 PM IST', 'icon' => 'fa-solid fa-warehouse', 'accent' => '#0284C7', 'title' => 'Multi-Warehouse Inventory & Vendor Purchase Reconciliation', 'desc' => 'Deep dive into purchase bills, opening stock, low-stock alerts, and batch reconciliation across godowns.', 'cta_label' => 'Book Live Walkthrough', 'cta_url' => site_url('book-free-demo')],
            ],
        ];
        $this->render('resources_showcase', $data);
    }

    public function refund_policy()
    {
        $data = [
            'title'       => 'Refund and Cancellation Policy — Dhan Books',
            'description' => 'Read the Dhan Books subscription cancellation, trial, and refund policy.',
            'current_nav' => 'home',
        ];
        $this->render('refund_policy', $data);
    }

    // ==================== BOOK FREE DEMO ====================

    public function book_demo()
    {
        $data = [
            'title'       => 'Book a Free Live CRM Demo — Dhan Books',
            'description' => 'Schedule a personalized 30-minute walkthrough of Dhan Books accounting, GST billing, inventory, and CRM.',
            'current_nav' => 'demo',
        ];
        $this->render('book_demo', $data);
    }

    public function demo_slots()
    {
        header('Content-Type: application/json; charset=utf-8');
        $date      = trim((string) $this->input->get('date', true));
        $timezone  = trim((string) $this->input->get('timezone', true));
        $excludeId = $this->input->get('exclude_id') ? (int) $this->input->get('exclude_id') : null;

        if ($date === '') {
            $date = (new DateTimeImmutable('today', new DateTimeZone(Dhanbooks_demo_model::DEFAULT_TIMEZONE)))->format('Y-m-d');
        }

        $res = $this->dhanbooks_demo_model->get_available_slots_for_date($date, $timezone, $excludeId);
        echo json_encode($res);
    }

    public function submit_demo()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (strtoupper($this->input->method()) !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|min_length[2]|max_length[150]');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required|trim|min_length[8]|max_length[20]');
        $this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('company_name', 'Company / Business Name', 'required|trim|min_length[2]|max_length[200]');
        $this->form_validation->set_rules('business_type', 'Business Type', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('demo_date', 'Demo Date', 'required|trim');
        $this->form_validation->set_rules('slot_id', 'Time Slot', 'required|integer|greater_than[0]');

        if ($this->form_validation->run() === false) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => trim(strip_tags(validation_errors(' ', ' '))),
            ]);
            return;
        }

        $payload = [
            'full_name'       => $this->input->post('full_name', true),
            'mobile_number'   => $this->input->post('mobile_number', true),
            'email'           => $this->input->post('email', true),
            'company_name'    => $this->input->post('company_name', true),
            'business_type'   => $this->input->post('business_type', true),
            'employees_count' => $this->input->post('employees_count', true),
            'requirements'    => $this->input->post('requirements', true),
            'demo_date'       => $this->input->post('demo_date', true),
            'slot_id'         => (int) $this->input->post('slot_id'),
            'timezone'        => $this->input->post('timezone', true),
        ];

        $res = $this->dhanbooks_demo_model->create_booking($payload);
        if (!$res['success']) {
            http_response_code(422);
            echo json_encode($res);
            return;
        }

        $b = $res['booking'];
        echo json_encode([
            'success' => true,
            'message' => $res['message'],
            'booking' => [
                'booking_code' => $b->booking_code,
                'full_name'    => $b->full_name,
                'email'        => $b->email,
                'company_name' => $b->company_name,
                'demo_date'    => $b->demo_date,
                'slot_label'   => $b->slot_label,
                'timezone'     => $b->timezone,
                'status'       => $b->status,
                'manage_url'   => site_url('book-free-demo/manage?code=' . urlencode($b->booking_code) . '&token=' . urlencode($b->manage_token)),
            ],
        ]);
    }

    public function manage_demo()
    {
        $code  = trim((string) $this->input->get_post('code', true));
        $token = trim((string) $this->input->get_post('token', true));
        $email = trim((string) $this->input->get_post('email', true));

        $booking = null;
        $error   = '';

        if ($code !== '') {
            if ($token !== '') {
                $booking = $this->dhanbooks_demo_model->get_booking_by_code($code, $token);
            } elseif ($email !== '') {
                $candidate = $this->dhanbooks_demo_model->get_booking_by_code($code);
                if ($candidate && strtolower($candidate->email) === strtolower($email)) {
                    $booking = $candidate;
                }
            }
            if (!$booking) {
                $error = 'Booking not found or verification details did not match.';
            }
        }

        $data = [
            'title'       => 'Manage Demo Booking — Dhan Books',
            'description' => 'Reschedule or cancel your scheduled Dhan Books live CRM demo.',
            'current_nav' => 'demo',
            'booking'     => $booking,
            'lookup_code' => $code,
            'lookup_email'=> $email,
            'error_msg'   => $error,
        ];
        $this->render('demo_manage', $data);
    }

    public function reschedule_demo()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (strtoupper($this->input->method()) !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            return;
        }

        $code    = trim((string) $this->input->post('booking_code', true));
        $token   = trim((string) $this->input->post('manage_token', true));
        $newDate = trim((string) $this->input->post('demo_date', true));
        $newSlot = (int) $this->input->post('slot_id');
        $tz      = trim((string) $this->input->post('timezone', true));

        $booking = $this->dhanbooks_demo_model->get_booking_by_code($code, $token);
        if (!$booking) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid booking reference or token.']);
            return;
        }

        $res = $this->dhanbooks_demo_model->reschedule_booking($booking->id, $newDate, $newSlot, $tz, 'customer');
        if (!$res['success']) {
            http_response_code(422);
        }
        echo json_encode($res);
    }

    public function cancel_demo()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (strtoupper($this->input->method()) !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            return;
        }

        $code   = trim((string) $this->input->post('booking_code', true));
        $token  = trim((string) $this->input->post('manage_token', true));
        $reason = trim((string) $this->input->post('reason', true));

        $booking = $this->dhanbooks_demo_model->get_booking_by_code($code, $token);
        if (!$booking) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid booking reference or token.']);
            return;
        }

        $res = $this->dhanbooks_demo_model->cancel_booking($booking->id, $reason);
        echo json_encode($res);
    }

    // ==================== NEWSLETTER ====================

    public function subscribe_newsletter()
    {
        $isAjax = $this->input->is_ajax_request() || stripos((string) $this->input->get_request_header('Accept'), 'application/json') !== false;
        if (strtoupper($this->input->method()) !== 'POST') {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
                return;
            }
            redirect(site_url('#newsletter'));
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|max_length[180]');

        if ($this->form_validation->run() === false) {
            $msg = trim(strip_tags(validation_errors(' ', ' '))) ?: 'Please enter a valid email address.';
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => $msg]);
                return;
            }
            $this->session->set_flashdata('newsletter_error', $msg);
            redirect(site_url('#newsletter'));
        }

        $email = trim((string) $this->input->post('email', true));
        $res   = $this->website_content_model->subscribe_newsletter($email, $this->input->ip_address());

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($res);
            return;
        }

        $this->session->set_flashdata(!empty($res['success']) ? 'newsletter_success' : 'newsletter_error', $res['message']);
        redirect(site_url('#newsletter'));
    }

    // ==================== CHANNEL PARTNER PROGRAM ====================

    public function channel_partner($track = '')
    {
        $tracks = $this->website_content_model->get_partner_tracks();
        $normalized = strtolower(trim((string) $track));
        $scrollToForm = false;

        if ($normalized === 'apply' || $normalized === 'become-a-partner') {
            $scrollToForm = true;
            $normalized = 'channel';
        } elseif (!isset($tracks[$normalized])) {
            $normalized = 'channel';
        }

        $activeTrack = $tracks[$normalized];
        $partnerFaqs = [
            [
                'q' => 'What is the DhanBooks Channel Partner Program?',
                'a' => 'It is a recurring-revenue partnership ecosystem for CAs, Tax Consultants, ERP Resellers, SME Advisors, and Technology Integrators to recommend DhanBooks and earn payouts on every paid subscription and annual renewal.',
            ],
            [
                'q' => 'Do partners need to handle demos, onboarding, or technical support?',
                'a' => 'No. Simply introduce your client or submit a lead from your partner workflow—DhanBooks product specialists conduct personalized live demos, setup, and ongoing support.',
            ],
            [
                'q' => 'Can I earn recurring commission every year when clients renew?',
                'a' => 'Yes. Partners earn on the first annual subscription and continue earning on every annual renewal as well as when a business upgrades from Silver to Gold or Platinum.',
            ],
            [
                'q' => 'How does the CA Partner track help Chartered Accountants?',
                'a' => 'Every DhanBooks subscription includes Accountant Login access so CA practices can inspect client books, GST/HSN summaries, and trial balances cleanly without sharing spreadsheets.',
            ],
            [
                'q' => 'Is there any joining fee to become a DhanBooks Partner?',
                'a' => 'Joining is completely free across Channel Partner, CA Partner, Referral Partner, and Technology Partner tracks with no mandatory sales quotas.',
            ],
            [
                'q' => 'How can existing partners sign in to their account?',
                'a' => 'Existing partners can sign in directly via Partner Login using their registered CRM email and secure single-session credentials.',
            ],
        ];

        $data = [
            'title'          => $activeTrack['title'] . ' Program — Partner With DhanBooks',
            'description'    => $activeTrack['description'],
            'current_nav'    => 'partner',
            'active_track'   => $normalized,
            'active_meta'    => $activeTrack,
            'partner_tracks' => $tracks,
            'partner_faqs'   => $partnerFaqs,
            'scroll_to_form' => $scrollToForm,
        ];
        $this->render('channel_partner', $data);
    }

    public function submit_partner_application()
    {
        $isAjax = $this->input->is_ajax_request() || stripos((string) $this->input->get_request_header('Accept'), 'application/json') !== false;
        if (strtoupper($this->input->method()) !== 'POST') {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
                return;
            }
            redirect(site_url('partner/become-a-partner#become-a-partner'));
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[180]');
        $this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|max_length[180]');
        $this->form_validation->set_rules('mobile', 'Mobile Number', 'required|trim|max_length[40]');
        $this->form_validation->set_rules('partner_type', 'Partner Category', 'required|trim|in_list[channel,ca,referral,technology]');

        if ($this->form_validation->run() === false) {
            $msg = trim(strip_tags(validation_errors(' ', ' '))) ?: 'Please complete all required fields.';
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => $msg]);
                return;
            }
            $this->session->set_flashdata('partner_error', $msg);
            redirect(site_url('partner/become-a-partner#become-a-partner'));
        }

        $payload = [
            'partner_type'     => $this->input->post('partner_type', true),
            'full_name'        => $this->input->post('full_name', true),
            'email'            => $this->input->post('email', true),
            'mobile'           => $this->input->post('mobile', true),
            'company_name'     => $this->input->post('company_name', true),
            'city'             => $this->input->post('city', true),
            'expected_clients' => $this->input->post('expected_clients', true),
            'notes'            => $this->input->post('notes', true),
        ];

        $res = $this->website_content_model->create_partner_application($payload, $this->input->ip_address());

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            if (empty($res['success'])) {
                http_response_code(422);
            }
            echo json_encode($res);
            return;
        }

        $this->session->set_flashdata(!empty($res['success']) ? 'partner_success' : 'partner_error', $res['message']);
        redirect(site_url('partner/become-a-partner#become-a-partner'));
    }

    // ==================== ABOUT COMPANY & MISSION ====================

    public function about($page = 'about-us')
    {
        $slug = strtolower(trim((string) $page));
        $pages = [
            'about-us' => [
                'title'       => 'About Us — DhanBooks Technologies Pvt. Ltd.',
                'eyebrow'     => 'About DhanBooks',
                'heading'     => 'Simplifying Accounting & Business Operations for Modern Enterprises',
                'subtitle'    => 'At DhanBooks Technologies Pvt Ltd, we combine digital bookkeeping, AI-assisted accounting, CRM, and Virtual CFO support so entrepreneurs operate with clarity and confidence.',
            ],
            'our-mission-and-vision' => [
                'title'       => 'Our Mission & Vision — DhanBooks Technologies Pvt. Ltd.',
                'eyebrow'     => 'Our Purpose, Mission & Vision',
                'heading'     => 'Our Mission & Vision',
                'subtitle'    => 'Empowering businesses with simpler accounting, smarter technology and financial clarity.',
            ],
            'leadership-team' => [
                'title'       => 'Leadership Team — DhanBooks',
                'eyebrow'     => 'Leadership Team',
                'heading'     => 'Built by Chartered Accountants, Financial Strategists & Engineers',
                'subtitle'    => 'Meet the leadership uniting deep Indian GST/compliance expertise with dependable cloud engineering.',
            ],
            'careers' => [
                'title'       => 'Careers — DhanBooks',
                'eyebrow'     => 'Careers at DhanBooks',
                'heading'     => 'Build the Financial Operating System for Growing Businesses',
                'subtitle'    => 'Join a collaborative team of engineers, Chartered Accountants, product designers, and customer champions shaping SME finance.',
            ],
            'contact-us' => [
                'title'       => 'Contact Us — DhanBooks',
                'eyebrow'     => 'Contact & Support Desk',
                'heading'     => 'Get in Touch with the DhanBooks Team',
                'subtitle'    => 'Questions about plans, Channel Partnerships, Virtual CFO support, or custom onboarding? Reach our specialists directly.',
            ],
            'news-and-media' => [
                'title'       => 'News & Media — DhanBooks',
                'eyebrow'     => 'News, Press & Announcements',
                'heading'     => 'Latest Announcements, Milestones & Media Highlights',
                'subtitle'    => 'Follow product releases, MSME ecosystem partnerships, and stories from DhanBooks Technologies Pvt. Ltd.',
            ],
        ];

        if (!isset($pages[$slug])) {
            $slug = 'about-us';
        }
        $meta = $pages[$slug];

        $data = [
            'title'        => $meta['title'],
            'description'  => $meta['subtitle'],
            'current_nav'  => 'about',
            'active_about' => $slug,
            'about_pages'  => $pages,
            'about_meta'   => $meta,
        ];
        $this->render('about', $data);
    }

    public function submit_contact_inquiry()
    {
        $isAjax = $this->input->is_ajax_request() || stripos((string) $this->input->get_request_header('Accept'), 'application/json') !== false;
        if (strtoupper($this->input->method()) !== 'POST') {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
                return;
            }
            redirect(site_url('about/contact-us'));
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|max_length[180]');
        $this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|max_length[180]');
        $this->form_validation->set_rules('message', 'Message', 'required|trim|max_length[4000]');

        if ($this->form_validation->run() === false) {
            $msg = trim(strip_tags(validation_errors(' ', ' '))) ?: 'Please complete all required fields.';
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => $msg]);
                return;
            }
            $this->session->set_flashdata('contact_error', $msg);
            redirect(site_url('about/contact-us'));
        }

        $payload = [
            'full_name'    => $this->input->post('full_name', true),
            'email'        => $this->input->post('email', true),
            'phone'        => $this->input->post('phone', true),
            'company_name' => $this->input->post('company_name', true),
            'subject'      => $this->input->post('subject', true),
            'message'      => $this->input->post('message', true),
        ];

        $res = $this->website_content_model->create_contact_inquiry($payload, $this->input->ip_address());

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            if (empty($res['success'])) {
                http_response_code(422);
            }
            echo json_encode($res);
            return;
        }

        $this->session->set_flashdata(!empty($res['success']) ? 'contact_success' : 'contact_error', $res['message']);
        redirect(site_url('about/contact-us'));
    }

    // ==================== XML SITEMAP ====================

    public function sitemap()
    {
        $entries = [];
        $today   = date('Y-m-d');

        $addUrl = function ($path, $priority = '0.7', $changefreq = 'weekly', $lastmod = '') use (&$entries, $today) {
            $loc = $path === '' ? site_url() : site_url(ltrim($path, '/'));
            if (isset($entries[$loc])) {
                return;
            }
            $entries[$loc] = [
                'loc'        => $loc,
                'lastmod'    => $lastmod !== '' ? $lastmod : $today,
                'changefreq' => $changefreq,
                'priority'   => $priority,
            ];
        };

        // Core public marketing pages
        $addUrl('', '1.0', 'daily');
        $addUrl('solutions', '0.9', 'weekly');
        $addUrl('industries', '0.9', 'weekly');
        $addUrl('pricing', '0.9', 'weekly');
        $addUrl('book-free-demo', '0.9', 'weekly');

        // Partner pages
        $addUrl('channel-partner', '0.8', 'weekly');
        $addUrl('partner/channel-partner', '0.7', 'monthly');
        $addUrl('partner/ca-partner', '0.7', 'monthly');
        $addUrl('partner/referral-partner', '0.7', 'monthly');
        $addUrl('partner/technology-partner', '0.7', 'monthly');
        $addUrl('partner/become-a-partner', '0.7', 'monthly');

        // About & Company pages
        $addUrl('about-us', '0.8', 'monthly');
        $addUrl('about/our-mission-and-vision', '0.8', 'monthly');
        $addUrl('about/leadership-team', '0.7', 'monthly');
        $addUrl('about/careers', '0.7', 'monthly');
        $addUrl('about/news-and-media', '0.7', 'weekly');
        $addUrl('about/contact-us', '0.7', 'monthly');

        // Resources & Free Tools
        $addUrl('resources/blog', '0.8', 'daily');
        $addUrl('resources/knowledge-centre', '0.8', 'weekly');
        $addUrl('resources/help-center', '0.8', 'weekly');
        $addUrl('resources/video-tutorials', '0.7', 'weekly');
        $addUrl('resources/free-business-tools', '0.8', 'weekly');
        $addUrl('resources/tools/gst-calculator', '0.8', 'monthly');
        $addUrl('resources/tools/income-tax-calculator', '0.8', 'monthly');
        $addUrl('resources/tools/invoice-templates', '0.8', 'monthly');
        $addUrl('resources/faqs', '0.7', 'weekly');
        $addUrl('resources/product-updates', '0.7', 'weekly');
        $addUrl('resources/webinars', '0.7', 'weekly');

        // Legal pages
        $addUrl('privacy-policy', '0.4', 'yearly');
        $addUrl('terms-and-conditions', '0.4', 'yearly');
        $addUrl('refund-and-cancellation-policy', '0.4', 'yearly');

        // All Solution detail pages
        foreach ($this->website_content_model->get_solutions_catalog() as $sol) {
            if (!empty($sol['slug'])) {
                $addUrl('solutions/' . $sol['slug'], '0.7', 'monthly');
            }
        }

        // All Industry detail pages
        foreach ($this->website_content_model->get_industries_catalog() as $ind) {
            if (!empty($ind['slug'])) {
                $addUrl('industries/' . $ind['slug'], '0.7', 'monthly');
            }
        }

        // All Published Blog posts (live from DB)
        foreach ($this->website_content_model->get_blogs([], true) as $post) {
            if (empty($post['slug'])) {
                continue;
            }
            $lm = !empty($post['updated_at'])
                ? date('Y-m-d', strtotime($post['updated_at']))
                : (!empty($post['published_at']) ? date('Y-m-d', strtotime($post['published_at'])) : $today);
            $addUrl('resources/blog/' . $post['slug'], '0.8', 'weekly', $lm);
        }

        // All Public Knowledge Base categories & articles
        foreach ($this->website_content_model->get_help_center_groups() as $group) {
            if (!empty($group['group_slug'])) {
                $addUrl('resources/help-center/category/' . $group['group_slug'], '0.6', 'weekly');
            }
            foreach (($group['articles'] ?? []) as $art) {
                if (!empty($art['slug'])) {
                    $addUrl('resources/help-center/article/' . $art['slug'], '0.6', 'monthly');
                }
            }
        }

        header('Content-Type: application/xml; charset=utf-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($entries as $item) {
            echo "  <url>\n";
            echo '    <loc>' . htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            echo '    <lastmod>' . htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
            echo '    <changefreq>' . htmlspecialchars($item['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</changefreq>\n";
            echo '    <priority>' . htmlspecialchars($item['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</priority>\n";
            echo "  </url>\n";
        }
        echo "</urlset>\n";
    }
}
