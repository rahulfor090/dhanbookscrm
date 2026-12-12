<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Website_content_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensure_tables();
    }

    /**
     * Create Blog and FAQ tables if they do not exist, and seed initial content once.
     */
    public function ensure_tables()
    {
        $blogs_table = db_prefix() . 'dhanbooks_blogs';
        $faqs_table  = db_prefix() . 'dhanbooks_faqs';
        $charset     = $this->db->char_set ?: 'utf8mb4';

        if (!$this->db->table_exists($blogs_table)) {
            $this->db->query("CREATE TABLE `{$blogs_table}` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `title` varchar(255) NOT NULL,
                `slug` varchar(255) NOT NULL,
                `category` varchar(100) NOT NULL DEFAULT 'Accounting',
                `excerpt` text NULL,
                `content` longtext NOT NULL,
                `image` varchar(500) NULL,
                `author_name` varchar(150) NOT NULL DEFAULT 'Dhan Books Editorial',
                `read_time` varchar(50) NOT NULL DEFAULT '5 min read',
                `status` tinyint(1) NOT NULL DEFAULT 1,
                `published_at` datetime NOT NULL,
                `created_at` datetime NOT NULL,
                `updated_at` datetime NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `slug` (`slug`)
            ) ENGINE=InnoDB DEFAULT CHARSET={$charset};");
        }

        if (!$this->db->table_exists($faqs_table)) {
            $this->db->query("CREATE TABLE `{$faqs_table}` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `category` varchar(100) NOT NULL DEFAULT 'General',
                `question` varchar(500) NOT NULL,
                `answer` text NOT NULL,
                `sort_order` int(11) NOT NULL DEFAULT 0,
                `status` tinyint(1) NOT NULL DEFAULT 1,
                `created_at` datetime NOT NULL,
                `updated_at` datetime NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET={$charset};");
        }

        $nl_table = db_prefix() . 'dhanbooks_newsletter_subscribers';
        if (!$this->db->table_exists($nl_table)) {
            $this->db->query("CREATE TABLE `{$nl_table}` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `email` varchar(180) NOT NULL,
                `status` varchar(32) NOT NULL DEFAULT 'subscribed',
                `ip_address` varchar(45) NULL,
                `created_at` datetime NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET={$charset};");
        }

        if (get_option('dhanbooks_website_content_seeded') != '1') {
            $this->seed_initial_content();
            if (get_option('dhanbooks_website_content_seeded') === '') {
                add_option('dhanbooks_website_content_seeded', '1');
            } else {
                update_option('dhanbooks_website_content_seeded', '1');
            }
        }
    }

    private function seed_initial_content()
    {
        $blogs_table = db_prefix() . 'dhanbooks_blogs';
        $faqs_table  = db_prefix() . 'dhanbooks_faqs';
        $now         = date('Y-m-d H:i:s');

        if ($this->db->count_all($blogs_table) == 0) {
            $posts = [
                [
                    'title'        => 'How Cloud Invoicing & Automated Reminders Speed Up Business Cash Flow',
                    'slug'         => 'cloud-invoicing-automated-reminders-cash-flow',
                    'category'     => 'Invoicing & Billing',
                    'excerpt'      => 'Discover how structured recurring invoices, scheduled email reminders, and instant online payment links reduce overdue receivables.',
                    'content'      => '<p>Managing receivables manually across spreadsheets slows down cash flow and introduces billing errors. With <strong>Dhan Books</strong>, finance and sales teams generate tax-ready invoices in seconds, attach itemized line items, and trigger automated email schedules before and after due dates.</p><h3>Key Ways Automation Improves Collections</h3><ul><li><strong>Recurring Billing:</strong> Automatically create and dispatch monthly or annual invoices without manual re-entry.</li><li><strong>Instant Payment Visibility:</strong> Track paid, partially paid, and overdue invoices in real time from one central ledger.</li><li><strong>Credit Notes & Adjustments:</strong> Issue clean credit notes and apply credits directly against open customer balances.</li></ul><p>By connecting your customer directory directly to invoicing and payments, every stakeholder stays aligned on account status.</p>',
                    'image'        => 'assets/images/blog-invoicing.svg',
                    'author_name'  => 'Dhan Books Finance Team',
                    'read_time'    => '4 min read',
                    'status'       => 1,
                    'published_at' => date('Y-m-d H:i:s', strtotime('-14 days')),
                    'created_at'   => $now,
                ],
                [
                    'title'        => 'Connecting Leads, Proposals, and Invoices in One Unified Workspace',
                    'slug'         => 'connecting-leads-proposals-invoices-unified-workspace',
                    'category'     => 'CRM & Sales',
                    'excerpt'      => 'Eliminate data silos between sales prospecting and billing by converting leads, estimates, and accepted proposals straight into invoices.',
                    'content'      => '<p>When your CRM and billing tools live in separate systems, teams waste hours re-keying customer addresses, pricing tables, and tax rates. Dhan Books brings Lead Management, Proposals, Estimates, Contracts, and Invoicing together on a single platform.</p><h3>A Seamless Quote-to-Cash Pipeline</h3><ol><li>Capture inbound prospects via Web-to-Lead forms or email integration.</li><li>Send branded proposals and estimates with built-in client comments and digital acceptance.</li><li>Convert approved estimates into final invoices with one click while keeping complete audit logs.</li></ol><p>This unified workflow reduces quote turnaround time and ensures zero revenue leakage between deal close and invoicing.</p>',
                    'image'        => 'assets/images/blog-crm.svg',
                    'author_name'  => 'Dhan Books Product Team',
                    'read_time'    => '5 min read',
                    'status'       => 1,
                    'published_at' => date('Y-m-d H:i:s', strtotime('-9 days')),
                    'created_at'   => $now,
                ],
                [
                    'title'        => 'Preparing for Digital Tax & e-Invoice Compliance Without Complexity',
                    'slug'         => 'digital-tax-einvoice-compliance-without-complexity',
                    'category'     => 'Compliance & Tax',
                    'excerpt'      => 'Learn how structured tax rules, multi-currency accounting, and e-Invoice export capabilities keep your books audit-ready.',
                    'content'      => '<p>Modern businesses must maintain accurate tax records across invoices, credit notes, and expenses. Dhan Books includes configurable multi-tax definitions, VAT/GST identification fields on customer profiles, and structured e-Invoice support.</p><h3>Staying Audit-Ready Year-Round</h3><p>Every invoice, expense receipt, and payment record is stored with timestamps and staff attribution. With built-in financial reports and CSV export tools, preparing monthly filings or sharing records with your Chartered Accountant takes minutes instead of days.</p>',
                    'image'        => 'assets/images/blog-compliance.svg',
                    'author_name'  => 'Dhan Books Advisory',
                    'read_time'    => '4 min read',
                    'status'       => 1,
                    'published_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
                    'created_at'   => $now,
                ],
                [
                    'title'        => 'Tracking Project Profitability, Expenses, and Team Timesheets in Real Time',
                    'slug'         => 'tracking-project-profitability-expenses-timesheets',
                    'category'     => 'Operations & Reports',
                    'excerpt'      => 'Combine task timers, billable project expenses, and executive analytics to protect margins across every client engagement.',
                    'content'      => '<p>Service businesses and growing enterprises need clear visibility into how staff hours and project expenses affect net profitability. Dhan Books combines project milestones, task timers, expense categorization, and income-vs-expense reports in one place.</p><h3>From Timesheets to Accurate Billing</h3><p>Log billable hours directly on tasks, attach vendor expense receipts, and convert unbilled project activity straight onto client invoices. Management dashboards highlight revenue vs. cost trends across periods so you can make confident decisions.</p>',
                    'image'        => 'assets/images/blog-analytics.svg',
                    'author_name'  => 'Dhan Books Operations',
                    'read_time'    => '6 min read',
                    'status'       => 1,
                    'published_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                    'created_at'   => $now,
                ],
            ];
            $this->db->insert_batch($blogs_table, $posts);
        }

        if ($this->db->count_all($faqs_table) == 0) {
            $faqs = [
                [
                    'category'   => 'Getting Started',
                    'question'   => 'What is Dhan Books and who is it built for?',
                    'answer'     => 'Dhan Books is a modern cloud accounting, invoicing, and business management platform powered by Perfex CRM and SaaS multi-tenancy. It is built for small businesses, growing enterprises, agencies, and finance teams that want CRM, invoicing, payments, projects, and reporting in one unified workspace.',
                    'sort_order' => 1,
                    'status'     => 1,
                    'created_at' => $now,
                ],
                [
                    'category'   => 'Getting Started',
                    'question'   => 'How quickly can I launch my business workspace on Dhan Books?',
                    'answer'     => 'You can register an account in under two minutes from our Registration page. Once registered, you can select a package and launch your dedicated business workspace directly from your client portal.',
                    'sort_order' => 2,
                    'status'     => 1,
                    'created_at' => $now,
                ],
                [
                    'category'   => 'Accounting & Features',
                    'question'   => 'Which accounting and business modules are included?',
                    'answer'     => 'Depending on your selected package, Dhan Books includes Invoicing, Recurring Subscriptions, Expenses, Credit Notes, Estimates, Proposals, Contracts, Lead & Customer Management, Projects & Tasks, Payments, e-Invoice support, Reports & CSV Exports, Support Tickets, and Knowledge Base.',
                    'sort_order' => 3,
                    'status'     => 1,
                    'created_at' => $now,
                ],
                [
                    'category'   => 'Accounting & Features',
                    'question'   => 'Can my clients view invoices, estimates, and pay online?',
                    'answer'     => 'Yes. Dhan Books provides a dedicated customer portal where your clients can review invoices, download PDFs, accept proposals and estimates, sign contracts, open support tickets, and settle payments online.',
                    'sort_order' => 4,
                    'status'     => 1,
                    'created_at' => $now,
                ],
                [
                    'category'   => 'Pricing & Subscriptions',
                    'question'   => 'How does Dhan Books pricing work?',
                    'answer'     => 'All plans shown on our Pricing page are dynamically synced from our live SaaS package catalog. Each plan clearly lists its price, billing cycle, included modules, usage limits, and any available free trial period.',
                    'sort_order' => 5,
                    'status'     => 1,
                    'created_at' => $now,
                ],
                [
                    'category'   => 'Pricing & Subscriptions',
                    'question'   => 'Can I upgrade or customize my package later as my business grows?',
                    'answer'     => 'Yes. From your Client Portal (My Account), you can switch plans, adjust resource limits, or add optional modules whenever your team or transaction volume expands.',
                    'sort_order' => 6,
                    'status'     => 1,
                    'created_at' => $now,
                ],
                [
                    'category'   => 'Security & Support',
                    'question'   => 'Is my business and financial data isolated and secure?',
                    'answer'     => 'Yes. Each company workspace runs with strict tenant isolation, role-based staff permissions, CSRF protection, encrypted database credentials, and support for automated database backups.',
                    'sort_order' => 7,
                    'status'     => 1,
                    'created_at' => $now,
                ],
                [
                    'category'   => 'Security & Support',
                    'question'   => 'Where can I find product guides or get help?',
                    'answer'     => 'You can browse our Help Center for step-by-step documentation synced from our Knowledge Base, explore our Blog for workflow best practices, or log in to open a support ticket with our team.',
                    'sort_order' => 8,
                    'status'     => 1,
                    'created_at' => $now,
                ],
            ];
            $this->db->insert_batch($faqs_table, $faqs);
        }
    }

    // ==================== BLOG METHODS ====================

    public function get_blogs($filters = [], $only_published = true)
    {
        $table = db_prefix() . 'dhanbooks_blogs';
        $this->db->from($table);
        if ($only_published) {
            $this->db->where('status', 1);
        }
        if (!empty($filters['category'])) {
            $this->db->where('category', $filters['category']);
        }
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $this->db->group_start();
            $this->db->like('title', $q);
            $this->db->or_like('excerpt', $q);
            $this->db->or_like('content', $q);
            $this->db->or_like('category', $q);
            $this->db->group_end();
        }
        $this->db->order_by('published_at', 'DESC');
        $this->db->order_by('id', 'DESC');
        if (!empty($filters['limit'])) {
            $this->db->limit((int)$filters['limit']);
        }
        return $this->db->get()->result_array();
    }

    public function get_blog_by_slug($slug, $only_published = true)
    {
        $table = db_prefix() . 'dhanbooks_blogs';
        $this->db->where('slug', $slug);
        if ($only_published) {
            $this->db->where('status', 1);
        }
        return $this->db->get($table)->row_array();
    }

    public function get_blog_by_id($id)
    {
        return $this->db->where('id', (int)$id)->get(db_prefix() . 'dhanbooks_blogs')->row_array();
    }

    public function get_blog_categories($only_published = true)
    {
        $table = db_prefix() . 'dhanbooks_blogs';
        $this->db->select('category, COUNT(*) as total');
        $this->db->from($table);
        if ($only_published) {
            $this->db->where('status', 1);
        }
        $this->db->group_by('category');
        $this->db->order_by('category', 'ASC');
        return $this->db->get()->result_array();
    }

    public function save_blog($data, $id = '')
    {
        $table = db_prefix() . 'dhanbooks_blogs';
        $now   = date('Y-m-d H:i:s');

        $slug_base = !empty($data['slug']) ? slug_it($data['slug']) : slug_it($data['title']);
        if (empty($slug_base)) {
            $slug_base = 'post-' . time();
        }
        $slug = $slug_base;
        $i    = 1;
        while (true) {
            $this->db->where('slug', $slug);
            if (!empty($id)) {
                $this->db->where('id !=', (int)$id);
            }
            if ($this->db->count_all_results($table) == 0) {
                break;
            }
            $slug = $slug_base . '-' . (++$i);
        }

        $record = [
            'title'        => trim($data['title']),
            'slug'         => $slug,
            'category'     => !empty($data['category']) ? trim($data['category']) : 'General',
            'excerpt'      => trim($data['excerpt'] ?? ''),
            'content'      => $data['content'] ?? '',
            'author_name'  => !empty($data['author_name']) ? trim($data['author_name']) : 'Dhan Books Editorial',
            'read_time'    => !empty($data['read_time']) ? trim($data['read_time']) : '4 min read',
            'status'       => isset($data['status']) && $data['status'] == '1' ? 1 : 0,
            'published_at' => !empty($data['published_at']) ? date('Y-m-d H:i:s', strtotime($data['published_at'])) : $now,
            'updated_at'   => $now,
        ];

        if (isset($data['image']) && $data['image'] !== '') {
            $img = str_replace('\\', '/', trim((string) $data['image']));
            if (!preg_match('#^(https?:)?//#i', $img)) {
                $img = ltrim($img, '/');
            }
            $record['image'] = $img;
        }

        if (!empty($id)) {
            $this->db->where('id', (int)$id);
            $this->db->update($table, $record);
            return (int)$id;
        }

        $record['created_at'] = $now;
        if (empty($record['image'])) {
            $record['image'] = 'assets/images/blog-invoicing.svg';
        }
        $this->db->insert($table, $record);
        return $this->db->insert_id();
    }

    public function delete_blog($id)
    {
        $this->db->where('id', (int)$id);
        return $this->db->delete(db_prefix() . 'dhanbooks_blogs');
    }

    // ==================== FAQ METHODS ====================

    public function get_faqs($filters = [], $only_published = true)
    {
        $table = db_prefix() . 'dhanbooks_faqs';
        $this->db->from($table);
        if ($only_published) {
            $this->db->where('status', 1);
        }
        if (!empty($filters['category'])) {
            $this->db->where('category', $filters['category']);
        }
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $this->db->group_start();
            $this->db->like('question', $q);
            $this->db->or_like('answer', $q);
            $this->db->or_like('category', $q);
            $this->db->group_end();
        }
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_faq_by_id($id)
    {
        return $this->db->where('id', (int)$id)->get(db_prefix() . 'dhanbooks_faqs')->row_array();
    }

    public function get_faq_categories($only_published = true)
    {
        $table = db_prefix() . 'dhanbooks_faqs';
        $this->db->select('category, COUNT(*) as total');
        $this->db->from($table);
        if ($only_published) {
            $this->db->where('status', 1);
        }
        $this->db->group_by('category');
        $this->db->order_by('category', 'ASC');
        return $this->db->get()->result_array();
    }

    public function save_faq($data, $id = '')
    {
        $table = db_prefix() . 'dhanbooks_faqs';
        $now   = date('Y-m-d H:i:s');

        $record = [
            'category'   => !empty($data['category']) ? trim($data['category']) : 'General',
            'question'   => trim($data['question']),
            'answer'     => trim($data['answer']),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'status'     => isset($data['status']) && $data['status'] == '1' ? 1 : 0,
            'updated_at' => $now,
        ];

        if (!empty($id)) {
            $this->db->where('id', (int)$id);
            $this->db->update($table, $record);
            return (int)$id;
        }

        $record['created_at'] = $now;
        $this->db->insert($table, $record);
        return $this->db->insert_id();
    }

    public function delete_faq($id)
    {
        $this->db->where('id', (int)$id);
        return $this->db->delete(db_prefix() . 'dhanbooks_faqs');
    }

    // ==================== PERFEX CRM REAL SOLUTIONS CATALOG ====================

    /**
     * Returns verified features & modules that genuinely exist in this Perfex CRM installation.
     */
    public function get_solutions_catalog()
    {
        $installed_modules = [];
        if (isset($this->app_modules)) {
            foreach ($this->app_modules->get() as $mod) {
                $installed_modules[$mod['system_name']] = $mod;
            }
        }

        $candidates = [
            [
                'slug'        => 'invoicing-billing',
                'category'    => 'Accounting & Billing',
                'title'       => 'Invoicing & Billing',
                'short_desc'  => 'Create tax-compliant invoices, recurring bills, and itemized product catalogs with scheduled reminders.',
                'description' => 'Streamline your accounts receivable with Perfex CRM’s built-in invoicing engine. Create professional PDF and online invoices with customizable numbering, multiple tax rates, discounts, itemized products, recurring billing cycles, and automated overdue reminders.',
                'icon'        => 'fa-solid fa-file-invoice-dollar',
                'accent'      => '#0B3558',
                'check_file'  => APPPATH . 'controllers/admin/Invoices.php',
                'highlights'  => [
                    'One-click invoice generation with PDF & online client portal view',
                    'Recurring invoices with automated email scheduling',
                    'Multi-tax and multi-currency billing support',
                    'Itemized product & service catalog (Invoice Items)',
                    'Partial payment tracking and overdue status alerts',
                ],
                'related_controllers' => ['Invoices', 'Invoice items', 'Taxes', 'Email schedule invoice'],
            ],
            [
                'slug'        => 'expenses-credit-notes',
                'category'    => 'Accounting & Billing',
                'title'       => 'Expenses & Credit Notes',
                'short_desc'  => 'Record categorized expenses, attach receipts, bill clients for project costs, and issue credit notes.',
                'description' => 'Keep full control of business spending and adjustments. Log vendor expenses by category, upload digital receipt attachments, mark expenses as billable to convert straight into customer invoices, and issue formal credit notes with refund tracking.',
                'icon'        => 'fa-solid fa-receipt',
                'accent'      => '#0D9488',
                'check_file'  => APPPATH . 'controllers/admin/Expenses.php',
                'highlights'  => [
                    'Expense categorization with tax & payment mode tracking',
                    'Recurring expenses and digital receipt file attachments',
                    'Billable project/client expenses convertible to invoices',
                    'Credit Notes creation, invoice credit allocation, and refunds',
                ],
                'related_controllers' => ['Expenses', 'Credit notes'],
            ],
            [
                'slug'        => 'einvoice-compliance',
                'category'    => 'Accounting & Billing',
                'title'       => 'e-Invoice & Tax Compliance',
                'short_desc'  => 'Built-in e-Invoice module for structured electronic invoicing alongside multi-tax and VAT support.',
                'description' => 'Generate standardized electronic invoices directly from your Perfex CRM billing records using the bundled e-Invoice module, paired with customer VAT/GST fields, tax tables, and multi-currency conversion.',
                'icon'        => 'fa-solid fa-shield-halved',
                'accent'      => '#D97706',
                'check_module'=> 'einvoice',
                'highlights'  => [
                    'Native e-Invoice module bundled in the platform',
                    'Standardized electronic invoice output generation',
                    'Configurable tax rates & compound tax support',
                    'Customer VAT/Tax ID capture on registration and profiles',
                ],
                'related_controllers' => ['e-Invoice Module', 'Taxes', 'Currencies'],
            ],
            [
                'slug'        => 'subscriptions-recurring',
                'category'    => 'Accounting & Billing',
                'title'       => 'Subscriptions & Recurring Billing',
                'short_desc'  => 'Automate recurring subscription plans, customer billing portals, and SaaS package invoicing.',
                'description' => 'Manage ongoing retainers and recurring SaaS or service subscriptions directly inside Perfex CRM. Customers can review active subscriptions in their portal while your finance team tracks recurring revenue automatically.',
                'icon'        => 'fa-solid fa-arrows-rotate',
                'accent'      => '#2563EB',
                'check_file'  => APPPATH . 'controllers/admin/Subscriptions.php',
                'highlights'  => [
                    'Automated recurring subscription billing & invoice linkage',
                    'Client portal subscription status & payment management',
                    'Integrated SaaS multi-tenant package & trial management',
                ],
                'related_controllers' => ['Subscriptions', 'Perfex SaaS Module'],
            ],
            [
                'slug'        => 'payments-collections',
                'category'    => 'Payments & Collections',
                'title'       => 'Payments & Online Gateways',
                'short_desc'  => 'Record offline & online payments, configure payment modes, and accept Stripe iDEAL V2 and gateway payments.',
                'description' => 'Give customers frictionless ways to pay invoices online while maintaining an accurate payment ledger. Configure bank transfer and online payment modes, generate payment receipts automatically, and leverage the bundled Stripe iDEAL V2 payment module.',
                'icon'        => 'fa-solid fa-credit-card',
                'accent'      => '#0284C7',
                'check_file'  => APPPATH . 'controllers/admin/Payments.php',
                'highlights'  => [
                    'Complete payment ledger with PDF payment receipts',
                    'Custom payment modes & online payment gateway architecture',
                    'Bundled Stripe iDEAL V2 payment gateway module',
                    'Full and partial invoice settlement support',
                ],
                'related_controllers' => ['Payments', 'Paymentmodes', 'Stripe iDEAL V2'],
            ],
            [
                'slug'        => 'estimates-proposals',
                'category'    => 'Sales & Quoting',
                'title'       => 'Estimates & Proposals',
                'short_desc'  => 'Send interactive proposals with digital acceptance, manage estimates, and capture quote requests.',
                'description' => 'Win deals faster with rich proposals and structured estimates. Embed pricing tables, accept client comments and e-signatures online, run public Estimate Request forms, and convert accepted quotes into invoices in one click.',
                'icon'        => 'fa-solid fa-file-signature',
                'accent'      => '#7C3AED',
                'check_file'  => APPPATH . 'controllers/admin/Estimates.php',
                'highlights'  => [
                    'Interactive online Proposals with client comments & acceptance',
                    'Estimates with expiry tracking and scheduled email reminders',
                    'Customizable Estimate Request intake forms',
                    'One-click conversion from Estimate/Proposal to Invoice',
                ],
                'related_controllers' => ['Estimates', 'Proposals', 'Estimate request'],
            ],
            [
                'slug'        => 'lead-management',
                'category'    => 'Sales & Quoting',
                'title'       => 'Lead Management',
                'short_desc'  => 'Capture leads via web forms and email, manage pipeline statuses, and convert prospects to clients.',
                'description' => 'Never miss an inbound inquiry. Capture prospects from Web-to-Lead forms or email integration, organize them by source and pipeline status, log follow-up notes and reminders, and convert qualified leads into full customer records.',
                'icon'        => 'fa-solid fa-bullseye',
                'accent'      => '#E11D48',
                'check_file'  => APPPATH . 'controllers/admin/Leads.php',
                'highlights'  => [
                    'Embeddable Web-to-Lead capture forms',
                    'Automated email-to-lead integration & spam filtering',
                    'Kanban & list views with custom lead statuses & sources',
                    'Activity log, reminders, and one-click client conversion',
                ],
                'related_controllers' => ['Leads'],
            ],
            [
                'slug'        => 'contracts-management',
                'category'    => 'Sales & Quoting',
                'title'       => 'Contracts & Renewals',
                'short_desc'  => 'Author client contracts, enable online digital signing, track contract types, and manage renewals.',
                'description' => 'Centralize client agreements alongside billing and projects. Draft contracts using templates, let customers review and digitally sign from the portal, discuss clauses via comments, and track renewal dates automatically.',
                'icon'        => 'fa-solid fa-handshake',
                'accent'      => '#0F766E',
                'check_file'  => APPPATH . 'controllers/admin/Contracts.php',
                'highlights'  => [
                    'Online contract portal with client e-signature support',
                    'Contract types, start/end dates, and value tracking',
                    'Contract renewal history and expiration notifications',
                    'PDF export and attachment management',
                ],
                'related_controllers' => ['Contracts'],
            ],
            [
                'slug'        => 'customer-management',
                'category'    => 'CRM & Operations',
                'title'       => 'Customer Relationship Management',
                'short_desc'  => 'Maintain 360-degree customer profiles, multiple contacts, permissions, vaults, and a self-service portal.',
                'description' => 'Give every client a unified account hub. Store billing and shipping addresses, manage multiple contacts with granular portal permissions, organize customer groups, share files, and provide a self-service Customer Portal.',
                'icon'        => 'fa-solid fa-users',
                'accent'      => '#0B3558',
                'check_file'  => APPPATH . 'controllers/admin/Clients.php',
                'highlights'  => [
                    '360-degree client view: invoices, estimates, projects, tickets, notes',
                    'Multiple contacts per company with granular permissions',
                    'Customer groups, shared files, and encrypted credential Vault',
                    'Account statement generation and GDPR compliance tools',
                ],
                'related_controllers' => ['Clients', 'Gdpr'],
            ],
            [
                'slug'        => 'projects-tasks',
                'category'    => 'CRM & Operations',
                'title'       => 'Projects, Tasks & Timesheets',
                'short_desc'  => 'Plan milestones and Gantt charts, assign tasks with checklists, and log billable time.',
                'description' => 'Deliver client projects on time and on budget. Break engagements into milestones, collaborate in project discussions, track task checklists and followers, record staff time with built-in timers, and bill logged hours directly.',
                'icon'        => 'fa-solid fa-diagram-project',
                'accent'      => '#0369A1',
                'check_file'  => APPPATH . 'controllers/admin/Projects.php',
                'highlights'  => [
                    'Project milestones, Gantt timelines, and client visibility controls',
                    'Task checklists, templates, priorities, and staff followers',
                    'Built-in task timers & billable timesheet invoicing',
                    'Project files, notes, discussions, and personal To-Do lists',
                ],
                'related_controllers' => ['Projects', 'Tasks', 'Todo'],
            ],
            [
                'slug'        => 'staff-roles',
                'category'    => 'CRM & Operations',
                'title'       => 'Staff, Roles & Departments',
                'short_desc'  => 'Configure granular role permissions, staff departments, and secure team access controls.',
                'description' => 'Scale your team safely with fine-grained access control. Create custom roles with view, create, edit, and delete permissions per module, assign staff to departments, and maintain visibility across team operations.',
                'icon'        => 'fa-solid fa-user-shield',
                'accent'      => '#4F46E5',
                'check_file'  => APPPATH . 'controllers/admin/Staff.php',
                'highlights'  => [
                    'Role-based access control (RBAC) across every CRM module',
                    'Department structure for support & team organization',
                    'Two-factor authentication support for staff security',
                    'Staff activity logs and profile management',
                ],
                'related_controllers' => ['Staff', 'Roles', 'Departments'],
            ],
            [
                'slug'        => 'reports-analytics',
                'category'    => 'Reports, AI & Automation',
                'title'       => 'Reports, Analytics & CSV Exports',
                'short_desc'  => 'Analyze sales, expenses, income vs. expenses, timesheets, and export structured CSV datasets.',
                'description' => 'Turn operational activity into actionable financial insights. Review built-in Sales, Expenses, Expenses vs. Income, Leads, Timesheets, and Knowledge Base reports, and use the CSV Export Manager module for custom spreadsheet analysis.',
                'icon'        => 'fa-solid fa-chart-line',
                'accent'      => '#059669',
                'check_file'  => APPPATH . 'controllers/admin/Reports.php',
                'highlights'  => [
                    'Sales, Invoices, Items, and Payments analytical reports',
                    'Expenses vs. Income comparison charts by period & currency',
                    'Leads conversion and Staff timesheet performance reports',
                    'Bundled CSV Export Manager module for bulk data exports',
                ],
                'related_controllers' => ['Reports', 'CSV Export Manager'],
            ],
            [
                'slug'        => 'goals-automation',
                'category'    => 'Reports, AI & Automation',
                'title'       => 'Goals, Backups & Automation',
                'short_desc'  => 'Set revenue and conversion Goals, automate cron reminders, and schedule database backups.',
                'description' => 'Keep business targets and operational hygiene on autopilot. Define measurable revenue, invoice, and lead Goals using the Goals module, run scheduled invoice/estimate emails, and protect records with the Database Backup module.',
                'icon'        => 'fa-solid fa-gears',
                'accent'      => '#EA580C',
                'check_module'=> 'goals',
                'highlights'  => [
                    'Target & achievement tracking via the Goals module',
                    'Automated cron reminders & scheduled invoice/estimate emails',
                    'Automated Database Backup module with retention rules',
                    'Custom Fields & Saved Filters across modules',
                ],
                'related_controllers' => ['Goals Module', 'Backup Module', 'Custom fields', 'Filters'],
            ],
            [
                'slug'        => 'ai-communication',
                'category'    => 'Reports, AI & Automation',
                'title'       => 'AI Assistance & Email Communication',
                'short_desc'  => 'Leverage OpenAI integration, AI ticket assistance, customizable email templates, and team announcements.',
                'description' => 'Accelerate communication with Perfex CRM’s AI controllers and OpenAI module alongside full SMTP/OAuth email management, reusable templates, internal newsfeeds, and customer announcements.',
                'icon'        => 'fa-solid fa-wand-magic-sparkles',
                'accent'      => '#6D28D9',
                'check_file'  => APPPATH . 'controllers/admin/Emails.php',
                'highlights'  => [
                    'OpenAI module & AI-assisted ticket reply workflows',
                    'Customizable email templates with SMTP, Google & Microsoft OAuth',
                    'Company announcements for staff & customer portals',
                    'Internal team Newsfeed and notification center',
                ],
                'related_controllers' => ['OpenAI Module', 'Ai', 'Ai tickets', 'Emails', 'Announcements'],
            ],
            [
                'slug'        => 'customer-support',
                'category'    => 'Customer Support',
                'title'       => 'Customer Support & Ticketing',
                'short_desc'  => 'Resolve client requests via multi-department tickets, email piping, predefined replies, and spam filters.',
                'description' => 'Deliver responsive customer service without leaving your accounting and CRM hub. Route client tickets across departments, pipe incoming support emails automatically, apply spam filters, and respond fast with predefined replies.',
                'icon'        => 'fa-solid fa-headset',
                'accent'      => '#0284C7',
                'check_file'  => APPPATH . 'controllers/admin/Tickets.php',
                'highlights'  => [
                    'Customer portal & public ticket submission forms',
                    'Multi-department routing, priorities, and ticket statuses',
                    'Email piping (`pipe.php`), spam filters, and predefined replies',
                    'File attachments and private staff notes on tickets',
                ],
                'related_controllers' => ['Tickets', 'Spam filters', 'Departments'],
            ],
            [
                'slug'        => 'knowledge-surveys',
                'category'    => 'Customer Support',
                'title'       => 'Knowledge Base & Customer Surveys',
                'short_desc'  => 'Publish self-service Help Center documentation with helpfulness voting and gather client feedback via Surveys.',
                'description' => 'Empower customers to find answers 24/7 with an organized Knowledge Base connected directly to your public Help Center, and run structured customer feedback campaigns using the built-in Surveys module.',
                'icon'        => 'fa-solid fa-book-open-reader',
                'accent'      => '#0D9488',
                'check_file'  => APPPATH . 'controllers/admin/Knowledge_base.php',
                'highlights'  => [
                    'Grouped Knowledge Base articles synced to the public Help Center',
                    'Article helpfulness voting ("Did you find this helpful?")',
                    'Bundled Surveys module for customer satisfaction campaigns',
                ],
                'related_controllers' => ['Knowledge base', 'Surveys Module'],
            ],
        ];

        $verified = [];
        foreach ($candidates as $item) {
            $exists = false;
            if (!empty($item['check_file']) && file_exists($item['check_file'])) {
                $exists = true;
            } elseif (!empty($item['check_module']) && (isset($installed_modules[$item['check_module']]) || is_dir(APP_MODULES_PATH . $item['check_module']))) {
                $exists = true;
            }
            if ($exists) {
                unset($item['check_file'], $item['check_module']);
                $verified[] = $item;
            }
        }

        return $verified;
    }

    public function get_solutions_by_category()
    {
        $grouped = [];
        foreach ($this->get_solutions_catalog() as $solution) {
            $cat = $solution['category'];
            if (!isset($grouped[$cat])) {
                $grouped[$cat] = [];
            }
            $grouped[$cat][] = $solution;
        }
        return $grouped;
    }

    public function get_solution_by_slug($slug)
    {
        foreach ($this->get_solutions_catalog() as $solution) {
            if ($solution['slug'] === $slug) {
                return $solution;
            }
        }
        return null;
    }

    // ==================== DYNAMIC PERFEX SAAS PACKAGES ====================

    /**
     * Fetch active, public SaaS packages directly from Perfex SaaS database.
     */
    public function get_public_packages()
    {
        $this->load->helper('dhanbooks_pricing');

        if (!isset($this->perfex_saas_model)) {
            if (file_exists(APP_MODULES_PATH . 'perfex_saas/models/Perfex_saas_model.php')) {
                $this->load->model('perfex_saas/perfex_saas_model');
            } else {
                return [
                    'packages'           => [],
                    'grouped'            => [],
                    'currency'           => get_base_currency(),
                    'modules'            => [],
                    'single_mode'        => false,
                    'comparison_catalog' => dhanbooks_pricing_comparison_catalog(),
                    'max_discount_pct'   => 20,
                ];
            }
        }

        $all_packages = $this->perfex_saas_model->packages();
        $modules      = $this->perfex_saas_model->modules();
        $currency     = get_base_currency();

        // Filter only enabled (status == 1) and public (is_private != 1) packages
        $public_packages = array_values(array_filter($all_packages, function ($pkg) {
            return (int)($pkg->status ?? 0) === 1 && (int)($pkg->is_private ?? 0) !== 1;
        }));

        $visible_packages = [];
        $max_discount_pct = 0;

        // Enrich each package with cleanly parsed display properties and myBillBook UI metadata
        foreach ($public_packages as $pkg) {
            $ui = dhanbooks_extract_package_ui_meta($pkg, $currency);
            if (!$ui['show_on_website']) {
                continue;
            }

            $custom_repeat = ($pkg->metadata->invoice->recurring ?? '') === 'custom';
            $interval      = $custom_repeat
                ? (int)($pkg->metadata->invoice->repeat_every_custom ?? 1)
                : (int)($pkg->metadata->invoice->recurring ?? 1);
            if ($interval < 1) {
                $interval = 1;
            }
            $repeat_type_raw = $custom_repeat
                ? ($pkg->metadata->invoice->repeat_type_custom ?? 'month')
                : 'month';
            $interval_types_map = [
                'day'   => 'days',
                'week'  => 'weeks',
                'month' => 'months',
                'year'  => 'years',
            ];
            $interval_type = $interval_types_map[$repeat_type_raw] ?? 'months';

            if (!empty($pkg->metadata->is_liftetime_deal)) {
                $interval_label = function_exists('_l') ? _l('perfex_saas_interval_lifetime') : 'Lifetime';
                $group_alias    = $interval_label;
            } else {
                $interval_title = $interval > 1 ? $interval . ' ' : '';
                $lang_key       = $interval > 1 ? 'perfex_saas_' . $interval_type : 'perfex_saas_' . $interval_type . '_singular';
                $unit_text      = _l($lang_key, '', false);
                if (empty($unit_text) || $unit_text === $lang_key) {
                    $unit_text = $interval > 1 ? ucfirst($interval_type) : ucfirst(rtrim($interval_type, 's'));
                }
                $interval_label = trim($interval_title . $unit_text);
                $group_alias    = function_exists('perfex_saas_get_pricing_interval_alias')
                    ? perfex_saas_get_pricing_interval_alias($repeat_type_raw, $interval)
                    : $interval_label;
            }

            $pkg->display_interval_label = $interval_label;
            $pkg->display_group_alias    = $group_alias ?: 'Monthly';
            $pkg->display_price          = app_format_money($pkg->price, $currency);

            // Resolve disabled default modules & limitations
            $disabled_default = function_exists('perfex_saas_alias_disabled_default_modules')
                ? perfex_saas_alias_disabled_default_modules((array)($pkg->metadata->disabled_default_modules ?? []))
                : (array)($pkg->metadata->disabled_default_modules ?? []);

            $storage_size = (int)($pkg->metadata->storage_limit->size ?? 0);
            $storage_unit = $pkg->metadata->storage_limit->unit ?? 'B';
            $raw_limits   = (array)($pkg->metadata->limitations ?? []);
            if ($storage_size !== 0) {
                $raw_limits['storage'] = $storage_size === -1
                    ? (_l('perfex_saas_unlimited', '', false) ?: 'Unlimited')
                    : $storage_size . ' ' . $storage_unit;
            }

            $display_limits = [];
            $limit_option   = $pkg->metadata->show_limits_on_package ?? 'yes_3';
            if ($limit_option !== 'no') {
                foreach ($raw_limits as $feature => $limit) {
                    if (in_array($feature, $disabled_default)) {
                        continue;
                    }
                    $label = _l($feature, '', false);
                    if (empty($label) || $label === $feature) {
                        $label = ucfirst(str_replace('_', ' ', $feature));
                    }
                    $val_str = ((int)$limit === -1) ? (_l('perfex_saas_unlimited', '', false) ?: 'Unlimited') : $limit;
                    if ($limit_option === 'yes_2' || $limit_option === 'yes_3') {
                        $display_limits[] = trim($val_str . ' ' . $label);
                    } else {
                        $display_limits[] = $label;
                    }
                }
            }
            $pkg->display_limits = $display_limits;

            $display_modules    = [];
            $module_list_option = $pkg->metadata->show_modules_list ?? 'yes';
            if ($module_list_option !== 'no' && !empty($pkg->modules)) {
                foreach ($pkg->modules as $mod_key) {
                    $display_modules[] = $modules[$mod_key]['custom_name'] ?? ucfirst(str_replace('_', ' ', $mod_key));
                }
            }
            $pkg->display_modules = $display_modules;

            $plan_param        = function_exists('perfex_saas_route_id_prefix') ? perfex_saas_route_id_prefix('plan') : 'plan';
            $pkg->register_url = site_url('authentication/register') . '?' . urlencode($plan_param) . '=' . urlencode($pkg->slug);

            // Pre-format UI price figures
            $sym = $ui['currency_symbol'];
            $ui['monthly_formatted']              = dhanbooks_format_pricing_amount($ui['monthly_price'], $sym);
            $ui['monthly_original_formatted']     = $ui['monthly_original_price'] > $ui['monthly_price']
                ? dhanbooks_format_pricing_amount($ui['monthly_original_price'], $sym)
                : '';
            $ui['annual_formatted']               = dhanbooks_format_pricing_amount($ui['annual_price'], $sym);
            $ui['annual_original_formatted']      = $ui['annual_original_price'] > $ui['annual_price']
                ? dhanbooks_format_pricing_amount($ui['annual_original_price'], $sym)
                : '';
            $ui['annual_monthly_equiv_formatted'] = dhanbooks_format_pricing_amount($ui['annual_monthly_equiv'], $sym);
            $ui['annual_savings_formatted']       = $ui['annual_savings'] > 0
                ? dhanbooks_format_pricing_amount($ui['annual_savings'], $sym)
                : '';

            $ui['cta_href'] = $ui['cta_url'] !== ''
                ? (preg_match('/^(https?:\/\/|#|\/)/i', $ui['cta_url']) ? $ui['cta_url'] : site_url($ui['cta_url']))
                : $pkg->register_url;

            if ($ui['discount_pct'] > $max_discount_pct) {
                $max_discount_pct = $ui['discount_pct'];
            }

            if (empty($ui['card_highlights'])) {
                $auto_highlights = [];
                $comp            = $ui['comparison'];
                if (!empty($comp['business_users'])) {
                    $auto_highlights[] = $comp['business_users'] . ' Business ' . ($comp['business_users'] == '1' ? 'user' : 'users') . ' + Accountant login';
                }
                if (!empty($comp['company_profiles'])) {
                    $auto_highlights[] = $comp['company_profiles'] . ' Company ' . ($comp['company_profiles'] == '1' ? 'profile' : 'profiles');
                }
                if (!empty($comp['annual_invoices'])) {
                    $auto_highlights[] = $comp['annual_invoices'] . ' annual invoices allowance';
                }
                if (!empty($comp['warehouse_management']) && strtolower($comp['warehouse_management']) !== 'not included') {
                    $auto_highlights[] = $comp['warehouse_management'] . ' warehouse management';
                }
                if (!empty($comp['customer_support'])) {
                    $auto_highlights[] = $comp['customer_support'] . ' support';
                }
                if (empty($auto_highlights)) {
                    $auto_highlights = array_slice(array_merge($display_limits, $display_modules), 0, 5);
                }
                $ui['card_highlights'] = $auto_highlights;
            }

            $pkg->ui            = $ui;
            $visible_packages[] = $pkg;
        }

        usort($visible_packages, function ($a, $b) {
            $cmp = ($a->ui['sort_order'] <=> $b->ui['sort_order']);
            if ($cmp !== 0) {
                return $cmp;
            }
            $prioA = (int)($a->metadata->priority ?? 0);
            $prioB = (int)($b->metadata->priority ?? 0);
            if ($prioA !== $prioB) {
                return $prioB <=> $prioA;
            }
            return ((int)$a->id) <=> ((int)$b->id);
        });

        $grouped = [];
        foreach ($visible_packages as $pkg) {
            $alias = $pkg->display_group_alias;
            if (!isset($grouped[$alias])) {
                $grouped[$alias] = [];
            }
            $grouped[$alias][] = $pkg;
        }

        return [
            'packages'           => $visible_packages,
            'grouped'            => $grouped,
            'currency'           => $currency,
            'modules'            => $modules,
            'single_mode'        => function_exists('perfex_saas_is_single_package_mode') ? perfex_saas_is_single_package_mode() : false,
            'comparison_catalog' => dhanbooks_pricing_comparison_catalog(),
            'max_discount_pct'   => $max_discount_pct > 0 ? $max_discount_pct : 20,
        ];
    }

    // ==================== HELP CENTER (PERFEX KNOWLEDGE BASE) ====================

    public function get_help_center_groups($search = '', $category_slug = '')
    {
        $where = [];
        if ($category_slug !== '') {
            $where = 'articlegroup IN (SELECT groupid FROM ' . db_prefix() . 'knowledge_base_groups WHERE group_slug=' . $this->db->escape($category_slug) . ')';
        }
        return get_all_knowledge_base_articles_grouped(true, $where, $search);
    }

    public function get_help_article($slug)
    {
        $this->load->model('knowledge_base_model');
        $article = $this->knowledge_base_model->get(false, $slug);
        if (!$article || (int)($article->active_article ?? 0) !== 1 || (int)($article->staff_article ?? 0) === 1) {
            return null;
        }
        return $article;
    }

    // ==================== NEWSLETTER SUBSCRIPTIONS ====================

    public function subscribe_newsletter($email, $ipAddress = '')
    {
        $this->ensure_tables();
        $email = strtolower(trim((string) $email));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'already' => false, 'message' => 'Please enter a valid email address.'];
        }

        $table = db_prefix() . 'dhanbooks_newsletter_subscribers';
        $exists = $this->db->where('email', $email)->get($table)->row();
        if ($exists) {
            return ['success' => true, 'already' => true, 'message' => 'You are already subscribed to DhanBooks updates!'];
        }

        $this->db->insert($table, [
            'email'      => $email,
            'status'     => 'subscribed',
            'ip_address' => substr(trim((string) $ipAddress), 0, 45),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return ['success' => true, 'already' => false, 'message' => 'Thank you for subscribing! You will receive DhanBooks product updates in your inbox.'];
    }
}
