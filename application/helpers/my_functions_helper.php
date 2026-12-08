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

hooks()->add_action('app_admin_head', function () {
    if (dhanbooks_is_public_saas_site()) {
        echo '<link rel="icon" type="image/png" href="' . e(dhanbooks_favicon_url()) . '">';
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
        echo '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">';
    }
});

hooks()->add_action('app_admin_assets_added', function () {
    if (dhanbooks_is_public_saas_site()) {
        $CI = &get_instance();
        $cssV = @filemtime(FCPATH . 'assets/css/dhanbooks-admin.css') ?: '2.1';
        $jsV  = @filemtime(FCPATH . 'assets/js/dhanbooks-admin.js') ?: '2.1';
        $CI->app_css->add('dhanbooks-admin-css', base_url('assets/css/dhanbooks-admin.css') . '?v=' . $cssV, 'admin', ['app-css']);
        $CI->app_scripts->add('dhanbooks-admin-js', base_url('assets/js/dhanbooks-admin.js') . '?v=' . $jsV, 'admin', ['app-js']);
    }
});

hooks()->add_action('before_start_render_dashboard_content', function () {
    if (!dhanbooks_is_public_saas_site()) {
        return;
    }
    $staff_name = function_exists('get_staff_full_name') ? get_staff_full_name() : 'Admin';
    echo '<div class="col-md-12"><div class="db-admin-banner">';
    echo '<div>';
    echo '<h2>Welcome back, ' . e($staff_name) . '</h2>';
    echo '<p>Dhan Books Admin Workspace &mdash; Manage invoices, GSTIN clients, SaaS packages, blog content, and analytics.</p>';
    echo '</div>';
    echo '<div class="db-admin-banner-actions">';
    if (staff_can('create', 'invoices')) {
        echo '<a href="' . admin_url('invoices/invoice') . '" class="db-admin-pill-btn db-admin-pill-gold"><i class="fa-solid fa-plus"></i> New Invoice</a>';
    }
    if (staff_can('create', 'customers')) {
        echo '<a href="' . admin_url('clients/client') . '" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-solid fa-user-plus"></i> New Customer</a>';
    }
    if (is_admin()) {
        echo '<a href="' . admin_url('website_content/blogs') . '" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-regular fa-newspaper"></i> Blog CMS</a>';
    }
    echo '<a href="' . site_url() . '" target="_blank" class="db-admin-pill-btn db-admin-pill-glass"><i class="fa-solid fa-globe"></i> View Website</a>';
    echo '</div></div></div>';
}, 5);

hooks()->add_action('app_admin_authentication_head', function () {
    if (dhanbooks_is_public_saas_site()) {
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
    if (!is_admin()) {
        return;
    }
    $CI = &get_instance();
    $CI->app_menu->add_sidebar_menu_item('dhanbooks_website', [
        'name'     => 'Website Content',
        'icon'     => 'fa-solid fa-globe',
        'position' => 35,
    ]);
    $CI->app_menu->add_sidebar_children_item('dhanbooks_website', [
        'slug'     => 'dhanbooks_blogs',
        'name'     => 'Blog Posts',
        'icon'     => 'fa-regular fa-newspaper',
        'href'     => admin_url('website_content/blogs'),
        'position' => 1,
    ]);
    $CI->app_menu->add_sidebar_children_item('dhanbooks_website', [
        'slug'     => 'dhanbooks_faqs',
        'name'     => 'FAQs',
        'icon'     => 'fa-regular fa-circle-question',
        'href'     => admin_url('website_content/faqs'),
        'position' => 2,
    ]);
    $CI->app_menu->add_sidebar_children_item('dhanbooks_website', [
        'slug'     => 'dhanbooks_help_center',
        'name'     => 'Help Center (KB)',
        'icon'     => 'fa-solid fa-book-open',
        'href'     => admin_url('knowledge_base'),
        'position' => 3,
    ]);
});
