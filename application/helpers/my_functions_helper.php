<?php

defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('dhanbooks_logo_url')) {
    function dhanbooks_logo_url()
    {
        $v = @filemtime(FCPATH . 'assets/images/dhanbooks-logo.jpg') ?: '3';
        return base_url('assets/images/dhanbooks-logo.jpg') . '?v=' . $v;
    }
}

if (!function_exists('dhanbooks_favicon_url')) {
    function dhanbooks_favicon_url()
    {
        if (file_exists(FCPATH . 'assets/images/dhanbooks-favicon.png')) {
            $v = @filemtime(FCPATH . 'assets/images/dhanbooks-favicon.png') ?: '3';
            return base_url('assets/images/dhanbooks-favicon.png') . '?v=' . $v;
        }
        return dhanbooks_logo_url();
    }
}

if (!function_exists('dhanbooks_is_public_saas_site')) {
    function dhanbooks_is_public_saas_site()
    {
        return !function_exists('perfex_saas_is_tenant') || !perfex_saas_is_tenant();
    }
}

if (!function_exists('dhanbooks_is_blogger_only')) {
    /**
     * Returns true when the current (or given) non-admin staff member is assigned strictly to the Blogger role.
     *
     * @param int|null $staff_id
     * @return bool
     */
    function dhanbooks_is_blogger_only($staff_id = null)
    {
        $CI = function_exists('get_instance') ? @get_instance() : null;
        if (!$CI || !isset($CI->db)) {
            return false;
        }
        $sid = $staff_id !== null
            ? (int) $staff_id
            : (function_exists('get_staff_user_id') && function_exists('is_staff_logged_in') && is_staff_logged_in() ? (int) get_staff_user_id() : 0);
        if ($sid <= 0) {
            return false;
        }
        if ($staff_id === null && function_exists('is_admin') && is_admin()) {
            return false;
        }
        $staffTbl = db_prefix() . 'staff';
        $rolesTbl = db_prefix() . 'roles';
        $staff    = $CI->db->select('staffid, admin, role')->where('staffid', $sid)->get($staffTbl)->row();
        if (!$staff || (int) ($staff->admin ?? 0) === 1 || empty($staff->role)) {
            return false;
        }
        $hasSlug = $CI->db->field_exists('role_slug', $rolesTbl);
        $select  = $hasSlug ? 'roleid, name, role_slug' : 'roleid, name';
        $role    = $CI->db->select($select)->where('roleid', (int) $staff->role)->get($rolesTbl)->row();
        if (!$role) {
            return false;
        }
        if ($hasSlug && strtolower(trim((string) ($role->role_slug ?? ''))) === 'blogger') {
            return true;
        }
        return strtolower(trim((string) ($role->name ?? ''))) === 'blogger';
    }
}

if (!function_exists('dhanbooks_can_manage_blogs')) {
    /**
     * Allow blog management for administrators and dedicated Blogger-role accounts.
     *
     * @return bool
     */
    function dhanbooks_can_manage_blogs()
    {
        return (function_exists('is_admin') && is_admin()) || dhanbooks_is_blogger_only();
    }
}

if (!function_exists('dhanbooks_is_raster_image_path')) {
    /**
     * Determine whether an image path or URL points to a raster image format supported by social media crawlers.
     *
     * @param string $image
     * @return bool
     */
    function dhanbooks_is_raster_image_path($image = '')
    {
        $path = trim((string) parse_url((string) $image, PHP_URL_PATH));
        if ($path === '') {
            return false;
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }
}

if (!function_exists('dhanbooks_blog_image_url')) {
    /**
     * Resolve a blog featured image URL consistently for page display and social media Open Graph previews.
     *
     * @param string $image
     * @param bool   $for_social When true, avoids SVG images unsupported by social scrapers.
     * @return string
     */
    function dhanbooks_blog_image_url($image = '', $for_social = false)
    {
        $raw = str_replace('\\', '/', trim((string) $image));

        if ($raw === '') {
            return $for_social ? dhanbooks_logo_url() : base_url('assets/images/blog-invoicing.svg');
        }

        if ($for_social && !dhanbooks_is_raster_image_path($raw)) {
            return dhanbooks_logo_url();
        }

        if (preg_match('#^https?://#i', $raw)) {
            $url = $raw;
        } elseif (strpos($raw, '//') === 0) {
            $scheme = (function_exists('is_https') && is_https()) ? 'https:' : 'http:';
            $url    = $scheme . $raw;
        } else {
            $relative = ltrim($raw, '/');
            $url      = base_url($relative);
        }

        return str_replace(' ', '%20', $url);
    }
}

if (!function_exists('dhanbooks_first_raster_blog_image')) {
    /**
     * Return the first raster featured image path/URL from a list of blog posts, or empty string if none.
     *
     * @param array $blogs
     * @return string
     */
    function dhanbooks_first_raster_blog_image(array $blogs)
    {
        foreach ($blogs as $post) {
            $img = trim((string) ($post['image'] ?? ''));
            if ($img !== '' && dhanbooks_is_raster_image_path($img)) {
                return $img;
            }
        }
        return '';
    }
}

if (!function_exists('dhanbooks_image_meta_info')) {
    /**
     * Read local raster image dimensions and MIME type for Open Graph metadata when available on disk.
     *
     * @param string $image
     * @return array
     */
    function dhanbooks_image_meta_info($image = '')
    {
        $raw = str_replace('\\', '/', trim((string) $image));
        if ($raw === '' || preg_match('#^(https?:)?//#i', $raw)) {
            return [];
        }
        $relative  = ltrim((string) parse_url($raw, PHP_URL_PATH), '/');
        $localPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relative);
        if (!is_file($localPath) || !dhanbooks_is_raster_image_path($relative)) {
            return [];
        }
        $info = @getimagesize($localPath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return [];
        }
        return [
            'width'  => (int) $info[0],
            'height' => (int) $info[1],
            'type'   => $info['mime'] ?? '',
        ];
    }
}

hooks()->add_filter('admin_header_logo_url', function ($url) {
    if (dhanbooks_is_public_saas_site() && empty($url)) {
        return dhanbooks_logo_url();
    }
    return $url;
});

hooks()->add_filter('pdf_logo_url', function ($logoImage) {
    if (dhanbooks_is_public_saas_site() && empty($logoImage)) {
        $localPath = FCPATH . 'assets/images/dhanbooks-logo.jpg';
        if (file_exists($localPath)) {
            $width = get_option('pdf_logo_width');
            if ($width == '') {
                $width = 140;
            }
            return '<img width="' . e($width) . 'px" src="' . $localPath . '">';
        }
    }
    return $logoImage;
});

if (!function_exists('dhanbooks_use_modern_admin_ui')) {
    /**
     * Enable consistent DhanBooks myBillBook-aligned UI across all Admin & Staff logins
     * (including master CRM and tenant workspaces).
     *
     * @return bool
     */
    function dhanbooks_use_modern_admin_ui()
    {
        return true;
    }
}

hooks()->add_action('app_admin_head', function () {
    if (dhanbooks_use_modern_admin_ui()) {
        echo '<link rel="icon" type="image/png" href="' . e(dhanbooks_favicon_url()) . '">';
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
        echo '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">';
    }
});

hooks()->add_action('app_admin_assets_added', function () {
    $CI = &get_instance();
    if (dhanbooks_use_modern_admin_ui()) {
        $cssV = @filemtime(FCPATH . 'assets/css/dhanbooks-admin.css') ?: '3.0';
        $CI->app_css->add('dhanbooks-admin-css', base_url('assets/css/dhanbooks-admin.css') . '?v=' . $cssV, 'admin', ['app-css']);
    }
    $bbCssV = @filemtime(FCPATH . 'assets/css/dhanbooks-billbook.css') ?: '1.0';
    $jsV    = @filemtime(FCPATH . 'assets/js/dhanbooks-admin.js') ?: '3.1';
    $CI->app_css->add('dhanbooks-billbook-css', base_url('assets/css/dhanbooks-billbook.css') . '?v=' . $bbCssV, 'admin', ['app-css']);
    $CI->app_scripts->add('dhanbooks-admin-js', base_url('assets/js/dhanbooks-admin.js') . '?v=' . $jsV, 'admin', ['app-js']);
});

hooks()->add_action('before_start_render_dashboard_content', function () {
    if (!dhanbooks_use_modern_admin_ui() || dhanbooks_is_blogger_only()) {
        return;
    }
    $staff_id   = function_exists('get_staff_user_id') ? (int)get_staff_user_id() : 0;
    $staff_name = function_exists('get_staff_full_name') ? get_staff_full_name() : 'Team Member';
    $role_label = is_admin() ? 'Administrator' : 'Staff Workspace';

    // Quick role-scoped summary KPI cards (same dashboard UI for both Admin & Staff logins)
    $kpis = [];
    if (staff_can('view', 'invoices') || staff_can('view_own', 'invoices')) {
        $inv_where = 'status NOT IN (5,6)';
        if (staff_cant('view', 'invoices') && function_exists('get_invoices_where_sql_for_staff')) {
            $inv_where .= ' AND ' . get_invoices_where_sql_for_staff($staff_id);
        }
        $inv_total = (int)total_rows(db_prefix() . 'invoices', $inv_where);
        $inv_due   = (int)total_rows(db_prefix() . 'invoices', 'status NOT IN (2,5,6)' . (staff_cant('view', 'invoices') && function_exists('get_invoices_where_sql_for_staff') ? ' AND ' . get_invoices_where_sql_for_staff($staff_id) : ''));
        $kpis[] = ['label' => 'Total Sales Invoices', 'value' => $inv_total, 'sub' => $inv_due . ' awaiting payment', 'href' => admin_url('invoices'), 'icon' => 'fa-solid fa-file-invoice-dollar', 'accent' => '#4353B7'];
    }
    if (staff_can('view', 'customers')) {
        $cust_total = (int)total_rows(db_prefix() . 'clients', ['active' => 1]);
        $kpis[] = ['label' => 'Active Parties', 'value' => $cust_total, 'sub' => 'Customers & GSTIN accounts', 'href' => admin_url('clients'), 'icon' => 'fa-solid fa-user-group', 'accent' => '#0D9488'];
    } elseif (is_staff_member()) {
        $lead_where = 'junk=0' . (!is_admin() ? ' AND (addedfrom=' . $staff_id . ' OR assigned=' . $staff_id . ')' : '');
        $lead_total = (int)total_rows(db_prefix() . 'leads', $lead_where);
        $kpis[] = ['label' => 'Assigned Leads', 'value' => $lead_total, 'sub' => 'Active pipeline parties', 'href' => admin_url('leads'), 'icon' => 'fa-solid fa-user-group', 'accent' => '#0D9488'];
    }
    if (staff_can('view', 'items')) {
        $items_total = (int)total_rows(db_prefix() . 'items');
        $kpis[] = ['label' => 'Catalog Items', 'value' => $items_total, 'sub' => 'Products & services', 'href' => admin_url('invoice_items'), 'icon' => 'fa-solid fa-cube', 'accent' => '#6366F1'];
    }
    if (staff_can('view', 'expenses') || staff_can('view_own', 'expenses')) {
        $exp_where = staff_cant('view', 'expenses') ? 'addedfrom=' . $staff_id : '';
        $exp_total = (int)total_rows(db_prefix() . 'expenses', $exp_where);
        $kpis[] = ['label' => 'Recorded Expenses', 'value' => $exp_total, 'sub' => 'Purchase & operating bills', 'href' => admin_url('expenses'), 'icon' => 'fa-solid fa-wallet', 'accent' => '#E07A2E'];
    } elseif (is_staff_member()) {
        $proj_total = (int)total_rows(db_prefix() . 'projects');
        $kpis[] = ['label' => 'Projects', 'value' => $proj_total, 'sub' => 'Active team workspaces', 'href' => admin_url('projects'), 'icon' => 'fa-solid fa-diagram-project', 'accent' => '#E07A2E'];
    }

    echo '<div class="col-md-12"><div class="db-admin-banner">';
    echo '<div>';
    echo '<span class="db-admin-role-pill">' . e($role_label) . '</span>';
    echo '<h2>Welcome back, ' . e($staff_name) . '</h2>';
    echo '<p>DhanBooks Billing &amp; Accounting Workspace &mdash; Create invoices, track cash flow, manage parties &amp; items.</p>';
    echo '</div>';
    echo '<div class="db-admin-banner-actions">';
    if (staff_can('create', 'invoices')) {
        echo '<a href="' . admin_url('invoices/invoice') . '" class="db-admin-pill-btn db-admin-pill-primary"><i class="fa-solid fa-plus"></i> Create Sales Invoice</a>';
    }
    if (staff_can('create', 'customers')) {
        echo '<a href="' . admin_url('clients/client') . '" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-solid fa-user-plus"></i> New Party</a>';
    } elseif (staff_can('view', 'items')) {
        echo '<a href="' . admin_url('invoice_items') . '" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-solid fa-cube"></i> View Items</a>';
    }
    if (staff_can('create', 'expenses')) {
        echo '<a href="' . admin_url('expenses/expense') . '" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-solid fa-wallet"></i> Add Expense</a>';
    }
    if (dhanbooks_is_public_saas_site() && is_admin()) {
        echo '<a href="' . admin_url('website_content/blogs') . '" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-regular fa-newspaper"></i> Blog CMS</a>';
    }
    if (dhanbooks_is_public_saas_site()) {
        echo '<a href="' . site_url() . '" target="_blank" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-solid fa-globe"></i> View Website</a>';
    }
    echo '</div></div>';

    if (!empty($kpis)) {
        echo '<div class="db-dash-kpi-grid">';
        foreach ($kpis as $kpi) {
            echo '<a href="' . e($kpi['href']) . '" class="db-dash-kpi-card" style="--kpi-accent:' . e($kpi['accent']) . ';">';
            echo '<div class="db-dash-kpi-icon"><i class="' . e($kpi['icon']) . '"></i></div>';
            echo '<div class="db-dash-kpi-meta">';
            echo '<span class="db-dash-kpi-label">' . e($kpi['label']) . '</span>';
            echo '<strong class="db-dash-kpi-val">' . (int)$kpi['value'] . '</strong>';
            echo '<span class="db-dash-kpi-sub">' . e($kpi['sub']) . '</span>';
            echo '</div>';
            echo '</a>';
        }
        echo '</div>';
    }
    echo '</div>';
}, 5);

hooks()->add_action('app_admin_authentication_head', function () {
    if (dhanbooks_use_modern_admin_ui()) {
        echo '<link rel="icon" type="image/png" href="' . e(dhanbooks_favicon_url()) . '">';
        echo '<link rel="apple-touch-icon" href="' . e(dhanbooks_logo_url()) . '">';
    }
});

hooks()->add_action('app_customers_head', function () {
    if (dhanbooks_is_public_saas_site()) {
        echo '<link rel="icon" type="image/png" href="' . e(dhanbooks_favicon_url()) . '">';
        echo '<link rel="apple-touch-icon" href="' . e(dhanbooks_logo_url()) . '">';
    }
});

hooks()->add_action('admin_init', function () {
    if (!dhanbooks_is_public_saas_site()) {
        return;
    }
    $CI = &get_instance();

    // Enforce strict blog-only scope for Blogger accounts
    if (dhanbooks_is_blogger_only()) {
        $ctrl   = strtolower((string) $CI->router->fetch_class());
        $method = strtolower((string) $CI->router->fetch_method());
        $allowedBlogMethods = ['index', 'blogs', 'blog', 'delete_blog'];
        $allowedStaffMethods = ['edit_profile', 'change_language', 'notifications_check', 'profile'];
        $isAllowed = (
            ($ctrl === 'website_content' && in_array($method, $allowedBlogMethods, true))
            || ($ctrl === 'authentication' && in_array($method, ['logout', 'blog_login'], true))
            || ($ctrl === 'staff' && in_array($method, $allowedStaffMethods, true))
            || ($ctrl === 'misc' && in_array($method, ['tinymce_file_browser', 'get_relation_data'], true))
        );
        if (!$isAllowed) {
            redirect(admin_url('website_content/blogs'));
        }
    }

    if (!dhanbooks_can_manage_blogs()) {
        return;
    }
    $CI->app_menu->add_sidebar_menu_item('dhanbooks_website', [
        'name'     => dhanbooks_is_blogger_only() ? 'Blog CMS' : 'Website Content',
        'icon'     => dhanbooks_is_blogger_only() ? 'fa-regular fa-newspaper' : 'fa-solid fa-globe',
        'position' => 35,
    ]);
    $CI->app_menu->add_sidebar_children_item('dhanbooks_website', [
        'slug'     => 'dhanbooks_blogs',
        'name'     => 'Blog Posts',
        'icon'     => 'fa-regular fa-newspaper',
        'href'     => admin_url('website_content/blogs'),
        'position' => 1,
    ]);
    if (is_admin()) {
        $CI->app_menu->add_sidebar_children_item('dhanbooks_website', [
            'slug'     => 'dhanbooks_blogger_account',
            'name'     => 'Blogger Login Account',
            'icon'     => 'fa-solid fa-user-pen',
            'href'     => admin_url('website_content/blogger_account'),
            'position' => 2,
        ]);
        $CI->app_menu->add_sidebar_children_item('dhanbooks_website', [
            'slug'     => 'dhanbooks_faqs',
            'name'     => 'FAQs',
            'icon'     => 'fa-regular fa-circle-question',
            'href'     => admin_url('website_content/faqs'),
            'position' => 3,
        ]);
        $CI->app_menu->add_sidebar_children_item('dhanbooks_website', [
            'slug'     => 'dhanbooks_help_center',
            'name'     => 'Help Center (KB)',
            'icon'     => 'fa-solid fa-book-open',
            'href'     => admin_url('knowledge_base'),
            'position' => 4,
        ]);
    }
});

if (!function_exists('dhanbooks_sidebar_quick_create_items')) {
    /**
     * Build quick-create actions for the sidebar "+ Create Sales Invoice" split button,
     * filtered strictly by the current staff member's permissions.
     *
     * @return array
     */
    function dhanbooks_sidebar_quick_create_items()
    {
        if (dhanbooks_is_blogger_only()) {
            return [
                [
                    'perm'  => 'website_blogs',
                    'label' => 'Blog Post',
                    'href'  => admin_url('website_content/blog'),
                    'icon'  => 'fa-regular fa-newspaper',
                ],
            ];
        }

        $candidates = [
            ['perm' => 'invoices',      'label' => 'Sales Invoice',        'href' => admin_url('invoices/invoice'),           'icon' => 'fa-solid fa-file-invoice-dollar'],
            ['perm' => 'estimates',     'label' => 'Estimate / Quotation', 'href' => admin_url('estimates/estimate'),         'icon' => 'fa-regular fa-file-lines'],
            ['perm' => 'proposals',     'label' => 'Proposal',             'href' => admin_url('proposals/proposal'),         'icon' => 'fa-regular fa-handshake'],
            ['perm' => 'credit_notes',  'label' => 'Credit Note',          'href' => admin_url('credit_notes/credit_note'),   'icon' => 'fa-solid fa-file-circle-minus'],
            ['perm' => 'expenses',      'label' => 'Expense',              'href' => admin_url('expenses/expense'),           'icon' => 'fa-solid fa-wallet'],
            ['perm' => 'customers',     'label' => 'Customer / Party',     'href' => admin_url('clients/client'),             'icon' => 'fa-solid fa-user-plus'],
            ['perm' => 'subscriptions', 'label' => 'Subscription / Auto Bill', 'href' => admin_url('subscriptions/create'),   'icon' => 'fa-solid fa-repeat'],
        ];

        $allowed = [];
        foreach ($candidates as $item) {
            if (staff_can('create', $item['perm'])) {
                $allowed[] = $item;
            }
        }
        return $allowed;
    }
}

if (!function_exists('dhanbooks_make_sidebar_node')) {
    /**
     * Create a normalized Perfex sidebar menu array node.
     *
     * @param string $slug
     * @param string $name
     * @param string $icon
     * @param string $href
     * @param array  $children
     * @return array
     */
    function dhanbooks_make_sidebar_node($slug, $name, $icon, $href = '#', $children = [])
    {
        return [
            'slug'            => $slug,
            'name'            => $name,
            'icon'            => $icon,
            'href'            => count($children) > 0 ? '#' : $href,
            'children'        => $children,
            'li_attributes'   => [],
            'href_attributes' => [],
            'badge'           => [],
        ];
    }
}

if (!function_exists('dhanbooks_group_sidebar_menu')) {
    /**
     * Organize existing CRM sidebar menu items into myBillBook-aligned sections
     * (GENERAL, ACCOUNTING SOLUTIONS, BUSINESS TOOLS) without removing permissions or active modules.
     *
     * @param array $sidebar_menu
     * @return array
     */
    function dhanbooks_group_sidebar_menu($sidebar_menu)
    {
        if (dhanbooks_is_blogger_only()) {
            $blogItems = [
                dhanbooks_make_sidebar_node('dhanbooks_blogs', 'All Blog Posts', 'fa-regular fa-newspaper', admin_url('website_content/blogs')),
                dhanbooks_make_sidebar_node('dhanbooks_blog_new', 'New Blog Post', 'fa-solid fa-pen-to-square', admin_url('website_content/blog')),
                dhanbooks_make_sidebar_node('dhanbooks_public_blog', 'View Public Blog', 'fa-solid fa-globe', site_url('resources/blog')),
                dhanbooks_make_sidebar_node('dhanbooks_blog_profile', 'My Account / Password', 'fa-solid fa-user-gear', admin_url('staff/edit_profile')),
            ];
            $blogItems[2]['href_attributes'] = ['target' => '_blank', 'rel' => 'noopener'];
            return [
                [
                    'key'   => 'blogging',
                    'title' => 'BLOGGING WORKSPACE',
                    'items' => $blogItems,
                ],
            ];
        }

        $by_slug = [];
        foreach ((array)$sidebar_menu as $item) {
            if ((isset($item['collapse']) && $item['collapse']) && empty($item['children'])) {
                continue;
            }
            if (!empty($item['slug'])) {
                $by_slug[$item['slug']] = $item;
            }
        }

        $pull = function ($slug) use (&$by_slug) {
            if (!isset($by_slug[$slug])) {
                return null;
            }
            $found = $by_slug[$slug];
            unset($by_slug[$slug]);
            return $found;
        };

        $general    = [];
        $accounting = [];
        $tools      = [];

        // ---- SECTION 1: GENERAL ----
        if ($dash = $pull('dashboard')) {
            $dash['icon'] = 'fa-solid fa-table-columns';
            $general[] = $dash;
        }

        // Parties (Customers, Leads, Estimate Requests)
        $parties_children = [];
        if ($cust = $pull('customers')) {
            $parties_children[] = ['slug' => 'customers', 'name' => 'Customers / Parties', 'href' => $cust['href'], 'icon' => 'fa-regular fa-address-book'];
        }
        if ($leads = $pull('leads')) {
            $parties_children[] = ['slug' => 'leads', 'name' => _l('als_leads', '', false) ?: 'Leads', 'href' => $leads['href'], 'icon' => 'fa-solid fa-crosshairs'];
        }
        if ($er = $pull('estimate_request')) {
            $parties_children[] = ['slug' => 'estimate_request', 'name' => _l('estimate_request', '', false) ?: 'Estimate Requests', 'href' => $er['href'], 'icon' => 'fa-regular fa-file'];
        }
        if (!empty($parties_children)) {
            $general[] = dhanbooks_make_sidebar_node(
                'parties',
                'Parties',
                'fa-solid fa-user-group',
                count($parties_children) === 1 ? $parties_children[0]['href'] : '#',
                count($parties_children) > 1 ? $parties_children : []
            );
        }

        // Items (top-level access matching myBillBook)
        if (staff_can('view', 'items')) {
            $general[] = dhanbooks_make_sidebar_node('items_direct', 'Items', 'fa-solid fa-cube', admin_url('invoice_items'));
        }

        // Warehouses (Single / Multiple Warehouse Management)
        if (is_admin() || staff_can('view', 'warehouses')) {
            $general[] = dhanbooks_make_sidebar_node('warehouses', 'Warehouses', 'fa-solid fa-warehouse', admin_url('warehouses'));
        }

        // Sales (existing Invoices, Proposals, Estimates, Credit Notes, etc.)
        if ($sales = $pull('sales')) {
            $sales['icon'] = 'fa-solid fa-tag';
            $general[] = $sales;
        }

        // Purchases (native purchase module if active, otherwise Supplier Contracts & Purchase Expenses)
        if ($purchase = $pull('purchase')) {
            $purchase['name'] = 'Purchases';
            $purchase['icon'] = 'fa-solid fa-bag-shopping';
            $general[] = $purchase;
        } else {
            $purch_children = [];
            if ($contracts = $pull('contracts')) {
                $purch_children[] = ['slug' => 'contracts', 'name' => 'Vendor Contracts', 'href' => $contracts['href'], 'icon' => 'fa-regular fa-note-sticky'];
            }
            if (staff_can('view', 'expenses') || staff_can('view_own', 'expenses')) {
                $purch_children[] = ['slug' => 'purchase_expenses', 'name' => 'Purchase Bills & Expenses', 'href' => admin_url('expenses'), 'icon' => 'fa-regular fa-file-lines'];
            }
            if (!empty($purch_children)) {
                $general[] = dhanbooks_make_sidebar_node(
                    'purchases',
                    'Purchases',
                    'fa-solid fa-bag-shopping',
                    count($purch_children) === 1 ? $purch_children[0]['href'] : '#',
                    count($purch_children) > 1 ? $purch_children : []
                );
            }
        }

        // Reports
        if ($reports = $pull('reports')) {
            $reports['icon'] = 'fa-solid fa-chart-column';
            $general[] = $reports;
        }

        // ---- SECTION 2: ACCOUNTING SOLUTIONS ----
        $cash_children = [];
        if (staff_can('view', 'payments') || staff_can('view_own', 'invoices') || (get_option('allow_staff_view_invoices_assigned') == 1 && staff_has_assigned_invoices())) {
            $cash_children[] = ['slug' => 'cash_payments', 'name' => 'Payment Receipts', 'href' => admin_url('payments'), 'icon' => 'fa-solid fa-money-bill-transfer'];
        }
        if (staff_can('view', 'reports')) {
            $cash_children[] = ['slug' => 'cash_flow', 'name' => 'Income vs Expenses', 'href' => admin_url('reports/expenses_vs_income'), 'icon' => 'fa-solid fa-scale-balanced'];
        }
        if (is_admin()) {
            $cash_children[] = ['slug' => 'payment_modes', 'name' => 'Bank & Payment Modes', 'href' => admin_url('paymentmodes'), 'icon' => 'fa-solid fa-landmark'];
        }
        if (!empty($cash_children)) {
            $accounting[] = dhanbooks_make_sidebar_node(
                'cash_bank',
                'Cash & Bank',
                'fa-solid fa-building-columns',
                count($cash_children) === 1 ? $cash_children[0]['href'] : '#',
                count($cash_children) > 1 ? $cash_children : []
            );
        }

        // E-Invoicing
        $einv_children = [];
        if (staff_can('bulk_export', 'einvoice_module')) {
            $einv_children[] = ['slug' => 'einvoice_export', 'name' => 'E-Invoice Export', 'href' => admin_url('einvoice/export'), 'icon' => 'fa-solid fa-file-export'];
        }
        if (staff_can('view', 'invoices') || staff_can('view_own', 'invoices')) {
            $einv_children[] = ['slug' => 'gst_invoices_list', 'name' => 'GST & Tax Invoices', 'href' => admin_url('invoices'), 'icon' => 'fa-solid fa-file-invoice'];
        }
        if (is_admin()) {
            $einv_children[] = ['slug' => 'finance_settings', 'name' => 'Tax & Finance Settings', 'href' => admin_url('settings?group=finance'), 'icon' => 'fa-solid fa-percent'];
        }
        if (!empty($einv_children)) {
            $accounting[] = dhanbooks_make_sidebar_node(
                'e_invoicing',
                'E-Invoicing',
                'fa-solid fa-file-invoice',
                count($einv_children) === 1 ? $einv_children[0]['href'] : '#',
                count($einv_children) > 1 ? $einv_children : []
            );
        }

        // Automated Bills (Subscriptions + Recurring Invoices)
        $auto_children = [];
        if ($subs = $pull('subscriptions')) {
            $auto_children[] = ['slug' => 'subscriptions', 'name' => _l('subscriptions', '', false) ?: 'Subscriptions', 'href' => $subs['href'], 'icon' => 'fa-solid fa-repeat'];
        }
        if (staff_can('view', 'invoices') || staff_can('view_own', 'invoices')) {
            $auto_children[] = ['slug' => 'recurring_invoices', 'name' => 'Recurring Invoices', 'href' => admin_url('invoices/recurring'), 'icon' => 'fa-regular fa-clock'];
        }
        if (!empty($auto_children)) {
            $accounting[] = dhanbooks_make_sidebar_node(
                'automated_bills',
                'Automated Bills',
                'fa-regular fa-calendar-check',
                count($auto_children) === 1 ? $auto_children[0]['href'] : '#',
                count($auto_children) > 1 ? $auto_children : []
            );
        }

        // Expenses
        if ($expenses = $pull('expenses')) {
            $expenses['icon'] = 'fa-solid fa-wallet';
            $accounting[] = $expenses;
        }

        // POS Billing
        if (staff_can('create', 'invoices') || staff_can('view', 'invoices') || staff_can('view_own', 'invoices')) {
            $accounting[] = dhanbooks_make_sidebar_node('pos_billing', 'POS Billing', 'fa-solid fa-desktop', admin_url('invoices/invoice'));
        }

        // ---- SECTION 3: BUSINESS TOOLS ----
        // Staff Management
        $staff_children = [];
        if (staff_can('view', 'staff')) {
            $staff_children[] = ['slug' => 'staff_members', 'name' => 'Staff Members', 'href' => admin_url('staff'), 'icon' => 'fa-solid fa-users'];
        }
        if (staff_can('view', 'roles')) {
            $staff_children[] = ['slug' => 'staff_roles', 'name' => 'Roles & Permissions', 'href' => admin_url('roles'), 'icon' => 'fa-solid fa-user-shield'];
        }
        $staff_children[] = ['slug' => 'staff_timesheets', 'name' => _l('my_timesheets', '', false) ?: 'Timesheets', 'href' => admin_url('staff/timesheets'), 'icon' => 'fa-regular fa-clock'];
        if ($projects = $pull('projects')) {
            $staff_children[] = ['slug' => 'projects', 'name' => $projects['name'], 'href' => $projects['href'], 'icon' => $projects['icon']];
        }
        if ($tasks = $pull('tasks')) {
            $staff_children[] = ['slug' => 'tasks', 'name' => $tasks['name'], 'href' => $tasks['href'], 'icon' => $tasks['icon']];
        }
        if (!empty($staff_children)) {
            $tools[] = dhanbooks_make_sidebar_node('staff_management', 'Staff Management', 'fa-regular fa-calendar-check', '#', $staff_children);
        }

        // SaaS Management (Online Orders / Tenant Subscriptions)
        if ($saas = $pull('saas')) {
            $tools[] = $saas;
        } elseif ($saas_alt = $pull('perfex_saas')) {
            $tools[] = $saas_alt;
        }

        // Online Orders / Client Orders (Estimates, Proposals, Subscriptions, Requests)
        $order_children = [];
        if (staff_can('view', 'estimates') || staff_can('view_own', 'estimates')) {
            $order_children[] = ['slug' => 'online_estimates', 'name' => 'Estimates & Quotes', 'href' => admin_url('estimates'), 'icon' => 'fa-regular fa-file-lines'];
        }
        if (staff_can('view', 'proposals') || staff_can('view_own', 'proposals')) {
            $order_children[] = ['slug' => 'online_proposals', 'name' => 'Proposals & Deals', 'href' => admin_url('proposals'), 'icon' => 'fa-regular fa-handshake'];
        }
        if (staff_can('view', 'subscriptions') || staff_can('view_own', 'subscriptions')) {
            $order_children[] = ['slug' => 'online_subs', 'name' => 'Subscription Orders', 'href' => admin_url('subscriptions'), 'icon' => 'fa-solid fa-cart-shopping'];
        }
        if (!empty($order_children)) {
            $tools[] = dhanbooks_make_sidebar_node('online_orders', 'Online Orders', 'fa-solid fa-cart-shopping', '#', $order_children);
        }

        // SMS Marketing & Engagement (Announcements, Email Templates, Support, Utilities)
        $mkt_children = [];
        if (is_admin()) {
            $mkt_children[] = ['slug' => 'mkt_announcements', 'name' => 'Announcements', 'href' => admin_url('announcements'), 'icon' => 'fa-solid fa-bullhorn'];
            $mkt_children[] = ['slug' => 'mkt_emails', 'name' => 'SMS & Email Templates', 'href' => admin_url('emails'), 'icon' => 'fa-regular fa-envelope'];
        }
        if ($support = $pull('support')) {
            $mkt_children[] = ['slug' => 'mkt_support', 'name' => $support['name'], 'href' => $support['href'], 'icon' => $support['icon']];
        }
        if ($kb = $pull('knowledge-base')) {
            $mkt_children[] = ['slug' => 'mkt_kb', 'name' => $kb['name'], 'href' => $kb['href'], 'icon' => $kb['icon']];
        }
        if (!empty($mkt_children)) {
            $tools[] = dhanbooks_make_sidebar_node('sms_marketing', 'SMS Marketing', 'fa-regular fa-comment-dots', '#', $mkt_children);
        }

        // Website Content & Utilities + Subscription, Security & Demo Bookings + any additional installed Perfex modules
        if (is_admin() || staff_can('view', 'subscription_management')) {
            $tools[] = dhanbooks_make_sidebar_node('dhanbooks_subscription', 'Subscription & Limits', 'fa-solid fa-crown', admin_url('subscription'));
        }
        if (is_admin() || staff_can('view', 'session_security') || staff_can('manage', 'session_security')) {
            $tools[] = dhanbooks_make_sidebar_node('dhanbooks_security', 'Login & IP Security', 'fa-solid fa-shield-halved', admin_url('session_security'));
        }
        if (dhanbooks_is_public_saas_site() && (is_admin() || staff_can('view', 'demo_bookings'))) {
            $tools[] = dhanbooks_make_sidebar_node('dhanbooks_demo_bookings', 'Demo Bookings', 'fa-regular fa-calendar-check', admin_url('demo_bookings'));
        }
        foreach (['dhanbooks_website', 'utilities'] as $known_slug) {
            if ($item = $pull($known_slug)) {
                $tools[] = $item;
            }
        }
        foreach ($by_slug as $remaining) {
            $tools[] = $remaining;
        }

        // Setup drawer trigger (respects native $this->app->show_setup_menu() & RBAC)
        $CI_ref = function_exists('get_instance') ? @get_instance() : null;
        if ($CI_ref && isset($CI_ref->app) && $CI_ref->app->show_setup_menu() == true && (is_staff_member() || is_admin())) {
            $setupNode = dhanbooks_make_sidebar_node(
                'setup_drawer',
                _l('setting_bar_heading', '', false) ?: 'Setup',
                'fa fa-cog',
                '#'
            );
            $setupNode['href_attributes'] = ['class' => 'open-customizer'];
            $tools[] = $setupNode;
        }

        return [
            [
                'key'   => 'general',
                'title' => 'GENERAL',
                'items' => $general,
            ],
            [
                'key'   => 'accounting',
                'title' => 'ACCOUNTING SOLUTIONS',
                'items' => $accounting,
            ],
            [
                'key'   => 'business_tools',
                'title' => 'BUSINESS TOOLS',
                'items' => $tools,
            ],
        ];
    }
}

// ============================================================================
// DHANBOOKS SINGLE-SESSION SECURITY, RBAC & SUBSCRIPTION LIMIT ENFORCEMENT
// ============================================================================

if (!function_exists('dhanbooks_set_forced_logout_cookie')) {
    function dhanbooks_set_forced_logout_cookie($message)
    {
        $isSecure = (function_exists('is_https') && is_https())
            || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        $prefix = defined('APP_COOKIE_PREFIX') ? APP_COOKIE_PREFIX : '';
        if (PHP_VERSION_ID >= 70300) {
            @setcookie($prefix . 'db_forced_logout_msg', (string) $message, [
                'expires'  => time() + 120,
                'path'     => '/',
                'secure'   => $isSecure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            @setcookie($prefix . 'db_forced_logout_msg', (string) $message, time() + 120, '/', '', $isSecure, true);
        }
    }
}

if (!function_exists('dhanbooks_consume_forced_logout_message')) {
    function dhanbooks_consume_forced_logout_message()
    {
        $prefix     = defined('APP_COOKIE_PREFIX') ? APP_COOKIE_PREFIX : '';
        $cookieName = $prefix . 'db_forced_logout_msg';
        $msg        = '';

        if (!empty($_COOKIE[$cookieName])) {
            $msg = trim((string) $_COOKIE[$cookieName]);
            if (PHP_VERSION_ID >= 70300) {
                @setcookie($cookieName, '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
            } else {
                @setcookie($cookieName, '', time() - 3600, '/', '', false, true);
            }
            unset($_COOKIE[$cookieName]);
        } elseif (!empty($_GET['session_expired']) && $_GET['session_expired'] === 'another_device') {
            $msg = 'Your account has been logged in from another device or browser. You have been logged out for security reasons.';
        }

        return $msg;
    }
}

if (!function_exists('dhanbooks_enforce_single_session')) {
    function dhanbooks_enforce_single_session($area = 'admin')
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        $CI = &get_instance();
        $controller = strtolower((string) $CI->router->fetch_class());
        if (in_array($controller, ['authentication', 'session_security', 'website'], true)) {
            return;
        }

        if ($area === 'admin' && (!function_exists('is_staff_logged_in') || !is_staff_logged_in())) {
            return;
        }
        if ($area === 'client' && (!function_exists('is_client_logged_in') || !is_client_logged_in())) {
            return;
        }
        if ($area === 'client' && $CI->session->userdata('logged_in_as_client') && function_exists('is_staff_logged_in') && is_staff_logged_in()) {
            return;
        }

        $CI->load->model('dhanbooks_security_model');
        $res = $CI->dhanbooks_security_model->validate_current_session(true);
        if (!$res['valid']) {
            $loginUrl = ($area === 'admin')
                ? (dhanbooks_is_blogger_only() ? site_url('blog-login?session_expired=another_device') : admin_url('authentication?session_expired=another_device'))
                : site_url('authentication/login?session_expired=another_device');

            dhanbooks_set_forced_logout_cookie($res['message']);
            $CI->load->model('authentication_model');
            $CI->authentication_model->logout($area === 'admin', false);

            $accept = (string) ($CI->input->get_request_header('Accept') ?? '');
            if ($CI->input->is_ajax_request() || stripos($accept, 'application/json') !== false) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'logged_out' => true,
                    'reason'     => $res['reason'],
                    'message'    => $res['message'],
                    'redirect'   => $loginUrl,
                ]);
                exit;
            }

            redirect($loginUrl);
            exit;
        }
    }
}

hooks()->add_action('pre_admin_init', function () {
    dhanbooks_enforce_single_session('admin');
}, 1);

hooks()->add_action('clients_init', function () {
    dhanbooks_enforce_single_session('client');
}, 1);

hooks()->add_action('after_admin_login_form_start', function () {
    $msg = dhanbooks_consume_forced_logout_message();
    if ($msg !== '') {
        echo '<div class="alert alert-danger" role="alert"><i class="fa-solid fa-shield-halved"></i> ' . e($msg) . '</div>';
    }
});

hooks()->add_action('clients_login_form_start', function () {
    $msg = dhanbooks_consume_forced_logout_message();
    if ($msg !== '') {
        echo '<div class="alert alert-danger" role="alert"><i class="fa-solid fa-shield-halved"></i> ' . e($msg) . '</div>';
    }
});

// Register DhanBooks RBAC capabilities
hooks()->add_filter('staff_permissions', function ($corePermissions, $data) {
    $corePermissions['warehouses'] = [
        'name'         => 'Warehouses',
        'capabilities' => [
            'view'   => _l('permission_view'),
            'create' => _l('permission_create'),
            'edit'   => _l('permission_edit'),
            'delete' => _l('permission_delete'),
        ],
    ];
    $corePermissions['subscription_management'] = [
        'name'         => 'Subscription & Package Usage',
        'capabilities' => [
            'view' => _l('permission_view'),
            'edit' => 'Upgrade / Manage Subscription',
        ],
    ];
    $corePermissions['session_security'] = [
        'name'         => 'Login Sessions & IP Security',
        'capabilities' => [
            'view'   => _l('permission_view'),
            'manage' => 'Terminate Sessions',
        ],
    ];
    if (dhanbooks_is_public_saas_site()) {
        $corePermissions['demo_bookings'] = [
            'name'         => 'Demo Bookings Management',
            'capabilities' => [
                'view'   => _l('permission_view'),
                'edit'   => 'Approve / Reschedule / Assign',
                'delete' => 'Cancel / Delete',
            ],
        ];
    }
    return $corePermissions;
}, 10, 2);

// Ensure the 5 standard roles exist in the workspace
hooks()->add_action('admin_init', function () {
    static $rolesEnsured = false;
    if ($rolesEnsured) {
        return;
    }
    $rolesEnsured = true;
    if (get_option('dhanbooks_standard_roles_v1') !== '1') {
        $CI = &get_instance();
        $CI->load->model('dhanbooks_subscription_model');
        $CI->dhanbooks_subscription_model->ensure_standard_roles();
        if (get_option('dhanbooks_standard_roles_v1') === '') {
            add_option('dhanbooks_standard_roles_v1', '1');
        } else {
            update_option('dhanbooks_standard_roles_v1', '1');
        }
    }
}, 5);

if (!function_exists('dhanbooks_upgrade_packages_url')) {
    function dhanbooks_upgrade_packages_url()
    {
        if (function_exists('is_staff_logged_in') && is_staff_logged_in()) {
            return admin_url('subscription');
        }
        if (function_exists('is_client_logged_in') && is_client_logged_in()) {
            return site_url('clients/?subscription');
        }
        return site_url('pricing');
    }
}

if (!function_exists('dhanbooks_upgrade_action_url')) {
    function dhanbooks_upgrade_action_url()
    {
        if (function_exists('is_staff_logged_in') && is_staff_logged_in()) {
            if (function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant() && function_exists('perfex_saas_tenant_is_enabled') && perfex_saas_tenant_is_enabled('client_bridge')) {
                return admin_url('billing/my_account?redirect=clients/?subscription');
            }
            return admin_url('subscription');
        }
        if (function_exists('is_client_logged_in') && is_client_logged_in()) {
            return site_url('clients/?subscription');
        }
        return site_url('pricing');
    }
}

if (!function_exists('dhanbooks_format_limit_popup_payload')) {
    function dhanbooks_format_limit_popup_payload(array $limitCheck)
    {
        $CI = &get_instance();
        $CI->load->helper('dhanbooks_pricing');

        $pkg        = $limitCheck['package'] ?? null;
        $rawOptions = $limitCheck['upgrade_options'] ?? [];
        $formatted  = [];

        foreach ($rawOptions as $opt) {
            $ui     = $opt->ui ?? (function_exists('dhanbooks_extract_package_ui_meta') ? dhanbooks_extract_package_ui_meta($opt) : []);
            $limits = $opt->limits ?? [];
            $sym    = $ui['currency_symbol'] ?? '₹';
            $mEq    = !empty($ui['annual_monthly_equiv']) ? $ui['annual_monthly_equiv'] : ($ui['monthly_price'] ?? ($opt->price ?? 0));
            $priceLabel = function_exists('dhanbooks_format_pricing_amount')
                ? dhanbooks_format_pricing_amount($mEq, $sym) . '/mo'
                : ($sym . $mEq . '/mo');

            $highlights = [];
            if (isset($limits['business_users'])) {
                $highlights[] = ($limits['business_users'] === -1 ? 'Unlimited' : $limits['business_users']) . ' Business Users' . (!empty($limits['accountant_included']) ? ' + Accountant Login' : '');
            }
            if (isset($limits['company_profiles'])) {
                $highlights[] = ($limits['company_profiles'] === -1 ? 'Unlimited' : $limits['company_profiles']) . ' Company Profile' . ($limits['company_profiles'] == 1 ? '' : 's');
            }
            if (isset($limits['annual_invoices'])) {
                $highlights[] = ($limits['annual_invoices'] === -1 ? 'Unlimited' : number_format((int) $limits['annual_invoices'])) . ' Annual Invoices';
            }
            if (isset($limits['warehouse_mode'])) {
                $highlights[] = $limits['warehouse_mode'] === 'single' ? 'Single Warehouse' : ($limits['warehouse_mode'] === 'multiple' ? 'Multiple Warehouses' : 'No Warehouse');
            }

            $upgradeUrl = dhanbooks_upgrade_action_url();
            if (function_exists('is_client_logged_in') && is_client_logged_in() && !empty($opt->slug)) {
                $upgradeUrl = site_url('clients/packages/' . $opt->slug . '/select');
            }

            $formatted[] = [
                'id'          => (int) $opt->id,
                'name'        => (string) $opt->name,
                'slug'        => (string) ($opt->slug ?? ''),
                'tagline'     => (string) ($ui['tagline'] ?? ''),
                'accent'      => (string) ($ui['theme_data']['color'] ?? '#4F46E5'),
                'price_label' => $priceLabel,
                'highlights'  => $highlights,
                'upgrade_url' => $upgradeUrl,
            ];
        }

        $isAllowed = !empty($limitCheck['allowed']);

        return [
            'success'              => $isAllowed,
            'limit_exceeded'       => !$isAllowed,
            'resource'             => (string) ($limitCheck['resource'] ?? ''),
            'title'                => (string) ($limitCheck['title'] ?? 'Plan Limit Reached!'),
            'message'              => (string) ($limitCheck['message'] ?? ''),
            'upgrade_message'      => (string) ($limitCheck['upgrade_message'] ?? ''),
            'current_package_name' => $pkg ? (string) $pkg->name : 'Current',
            'allowed_limit'        => (int) ($limitCheck['limit'] ?? 0),
            'current_usage'        => (int) ($limitCheck['usage'] ?? 0),
            'remaining'            => (int) ($limitCheck['remaining'] ?? 0),
            'upgrade_options'      => $formatted,
            'upgrade_url'          => dhanbooks_upgrade_action_url(),
            'packages_url'         => dhanbooks_upgrade_packages_url(),
        ];
    }
}

if (!function_exists('dhanbooks_trigger_limit_exceeded_response')) {
    function dhanbooks_trigger_limit_exceeded_response(array $limitCheck, $redirectUrl = '')
    {
        $CI      = &get_instance();
        $payload = dhanbooks_format_limit_popup_payload($limitCheck);

        // Audit limit hit
        $CI->load->model('dhanbooks_security_model');
        $CI->dhanbooks_security_model->log_audit(
            is_staff_logged_in() ? 'staff' : 'contact',
            is_staff_logged_in() ? (int) get_staff_user_id() : (int) get_contact_user_id(),
            'subscription_limit_blocked',
            $payload['resource'],
            null,
            ['package' => $payload['current_package_name'], 'limit' => $payload['allowed_limit'], 'usage' => $payload['current_usage']]
        );

        $accept = (string) ($CI->input->get_request_header('Accept') ?? '');
        if ($CI->input->is_ajax_request() || stripos($accept, 'application/json') !== false) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($payload);
            exit;
        }

        $CI->session->set_flashdata('db_limit_popup', json_encode($payload));
        set_alert('danger', $payload['message']);
        redirect($redirectUrl ?: (previous_url() ?: admin_url()));
        exit;
    }
}

// Enforce Business User vs Accountant limits before creating/updating/reactivating staff
hooks()->add_filter('before_create_staff_member', function ($data) {
    $CI = &get_instance();
    $CI->load->model('dhanbooks_subscription_model');
    $isAccountant = $CI->dhanbooks_subscription_model->is_accountant_role_id($data['role'] ?? null);
    $resource     = $isAccountant ? 'accountants' : 'business_users';
    $limitCheck   = $CI->dhanbooks_subscription_model->check_resource_limit($resource, null, true);

    if (!$limitCheck['allowed']) {
        dhanbooks_trigger_limit_exceeded_response($limitCheck, admin_url('staff'));
    }
    return $data;
}, -1);

hooks()->add_filter('before_update_staff_member', function ($data, $id) {
    $CI = &get_instance();
    $CI->load->model('dhanbooks_subscription_model');
    $existing = $CI->db->select('staffid, role, active')->where('staffid', (int) $id)->get(db_prefix() . 'staff')->row();
    if (!$existing) {
        return $data;
    }

    $wasAcc = $CI->dhanbooks_subscription_model->is_accountant_role_id($existing->role);
    $newRole = isset($data['role']) ? $data['role'] : $existing->role;
    $nowAcc = $CI->dhanbooks_subscription_model->is_accountant_role_id($newRole);
    $nowActive = isset($data['active']) ? (int) (bool) $data['active'] : (int) $existing->active;

    if ($nowActive === 1 && ((int) $existing->active === 0 || $wasAcc !== $nowAcc)) {
        $resource   = $nowAcc ? 'accountants' : 'business_users';
        $limitCheck = $CI->dhanbooks_subscription_model->check_resource_limit($resource, null, true);
        if (!$limitCheck['allowed']) {
            dhanbooks_trigger_limit_exceeded_response($limitCheck, admin_url('staff/member/' . $id));
        }
    }
    return $data;
}, -1, 2);

hooks()->add_filter('before_staff_status_change', function ($status, $id) {
    if ((int) $status === 1) {
        $CI = &get_instance();
        $CI->load->model('dhanbooks_subscription_model');
        $existing = $CI->db->select('staffid, role, active')->where('staffid', (int) $id)->get(db_prefix() . 'staff')->row();
        if ($existing && (int) $existing->active === 0) {
            $isAcc      = $CI->dhanbooks_subscription_model->is_accountant_role_id($existing->role);
            $limitCheck = $CI->dhanbooks_subscription_model->check_resource_limit($isAcc ? 'accountants' : 'business_users', null, true);
            if (!$limitCheck['allowed']) {
                dhanbooks_trigger_limit_exceeded_response($limitCheck, admin_url('staff'));
            }
        }
    }
    return $status;
}, -1, 2);

// Enforce Annual Invoice Limit before creating an invoice (skip SaaS subscription billing invoices)
hooks()->add_filter('before_invoice_added', function ($hookData) {
    $data    = $hookData['data'] ?? [];
    $saasCol = function_exists('perfex_saas_column') ? perfex_saas_column('packageid') : 'perfex_saas_packageid';
    if (!empty($data[$saasCol])) {
        return $hookData;
    }

    $CI = &get_instance();
    $CI->load->model('dhanbooks_subscription_model');
    $limitCheck = $CI->dhanbooks_subscription_model->check_resource_limit('annual_invoices', null, true);
    if (!$limitCheck['allowed']) {
        dhanbooks_trigger_limit_exceeded_response($limitCheck, admin_url('invoices'));
    }
    return $hookData;
}, -1);

// Enforce Company Profile limit inside Perfex SaaS company creation
hooks()->add_filter('perfex_saas_module_tenant_data_payload', function ($payload) {
    $data   = $payload['data'] ?? [];
    $tenant = $payload['tenant'] ?? null;
    if (empty($tenant->id) && !empty($data['clientid'])) {
        $CI = &get_instance();
        $CI->load->model('dhanbooks_subscription_model');
        $limitCheck = $CI->dhanbooks_subscription_model->check_resource_limit('company_profiles', (int) $data['clientid'], true);
        if (!$limitCheck['allowed']) {
            $payload['error'] = $limitCheck['message'];
        }
    }
    return $payload;
}, -1);

// Render Upgrade Popup Modal & Single-Session JS Heartbeat in Admin Footer
hooks()->add_action('app_admin_footer', function () {
    $CI = &get_instance();
    $CI->load->view('includes/subscription_limit_modal');
    $initialPopup = $CI->session->flashdata('db_limit_popup');
    $jsV          = @filemtime(FCPATH . 'assets/js/dhanbooks-subscription-popup.js') ?: '1.0';
    echo '<script>';
    if (function_exists('is_staff_logged_in') && is_staff_logged_in()) {
        echo 'window.DHANBOOKS_SESSION_CHECK_URL = ' . json_encode(site_url('session_security/check?area=admin')) . ';';
    }
    if (!empty($initialPopup)) {
        echo 'window.DHANBOOKS_INITIAL_LIMIT_POPUP = ' . $initialPopup . ';';
    }
    echo '</script>';
    echo '<script src="' . base_url('assets/js/dhanbooks-subscription-popup.js') . '?v=' . $jsV . '"></script>';
}, 99);

// Render Upgrade Popup Modal & Single-Session JS Heartbeat in Client Portal Footer
hooks()->add_action('app_customers_footer', function () {
    $CI = &get_instance();
    $CI->load->view('includes/subscription_limit_modal');
    $initialPopup = $CI->session->flashdata('db_limit_popup');
    $jsV          = @filemtime(FCPATH . 'assets/js/dhanbooks-subscription-popup.js') ?: '1.0';
    echo '<script>';
    if (function_exists('is_client_logged_in') && is_client_logged_in()) {
        echo 'window.DHANBOOKS_SESSION_CHECK_URL = ' . json_encode(site_url('session_security/check?area=client')) . ';';
    }
    if (!empty($initialPopup)) {
        echo 'window.DHANBOOKS_INITIAL_LIMIT_POPUP = ' . $initialPopup . ';';
    }
    echo '</script>';
    echo '<script src="' . base_url('assets/js/dhanbooks-subscription-popup.js') . '?v=' . $jsV . '"></script>';
}, 99);

// Activate subscription upgrade automatically once payment is recorded & invoice is Paid
hooks()->add_action('after_payment_added', function ($paymentId) {
    $CI = &get_instance();
    $CI->load->model('payments_model');
    $CI->load->model('invoices_model');
    $CI->load->model('dhanbooks_payment_model');
    $payment = $CI->payments_model->get($paymentId);
    if (!$payment || empty($payment->invoiceid)) {
        return;
    }
    $invoice = $CI->invoices_model->get($payment->invoiceid);
    if (!$invoice || !$CI->dhanbooks_payment_model->is_subscription_invoice($invoice)) {
        return;
    }
    if ((int) $invoice->status === (int) Invoices_model::STATUS_PAID) {
        $CI->dhanbooks_payment_model->activate_subscription_for_paid_invoice((int) $invoice->id, [
            'gateway'                => $payment->paymentmode,
            'gateway_transaction_id' => $payment->transactionid ?? ('PAY-' . $paymentId),
            'payment_method'         => $payment->paymentmethod ?? $payment->paymentmode,
            'amount'                 => (float) $payment->amount,
        ]);
    }
});
