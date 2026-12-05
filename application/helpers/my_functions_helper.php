<?php

defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('dhanbooks_logo_url')) {
    function dhanbooks_logo_url()
    {
        return base_url('assets/images/dhanbooks-logo.jpg');
    }
}

if (!function_exists('dhanbooks_favicon_url')) {
    function dhanbooks_favicon_url()
    {
        if (file_exists(FCPATH . 'assets/images/dhanbooks-favicon.png')) {
            return base_url('assets/images/dhanbooks-favicon.png');
        }
        return base_url('assets/images/dhanbooks-logo.jpg');
    }
}

if (!function_exists('dhanbooks_is_public_saas_site')) {
    function dhanbooks_is_public_saas_site()
    {
        return !function_exists('perfex_saas_is_tenant') || !perfex_saas_is_tenant();
    }
}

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
