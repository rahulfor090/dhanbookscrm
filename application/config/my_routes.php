<?php defined('BASEPATH') or exit('No direct script access allowed');//perfex-saas:start:my_routes.php
//dont remove/change above line
require_once(FCPATH.'modules/perfex_saas/config/my_routes.php');
//dont remove/change below line
//perfex-saas:end:my_routes.php

if (!function_exists('perfex_saas_is_tenant') || !perfex_saas_is_tenant()) {
    // Dhan Books Public Website Routes
    $route['default_controller']                        = 'website';
    $route['/']                                         = 'website/index';
    $route['solutions']                                 = 'website/solutions';
    $route['solutions/(:any)']                          = 'website/solution/$1';
    $route['pricing']                                   = 'website/pricing';
    $route['book-free-demo']                            = 'website/book_demo';
    $route['book-free-demo/slots']                      = 'website/demo_slots';
    $route['book-free-demo/submit']                     = 'website/submit_demo';
    $route['book-free-demo/manage']                     = 'website/manage_demo';
    $route['book-free-demo/reschedule']                 = 'website/reschedule_demo';
    $route['book-free-demo/cancel']                     = 'website/cancel_demo';
    $route['resources/blog']                            = 'website/blog';
    $route['resources/blog/(:any)']                     = 'website/blog_post/$1';
    $route['resources/help-center']                     = 'website/help_center';
    $route['resources/help-center/search']              = 'website/help_search';
    $route['resources/help-center/category/(:any)']     = 'website/help_category/$1';
    $route['resources/help-center/article/(:any)']      = 'website/help_article/$1';
    $route['resources/faqs']                            = 'website/faqs';
    $route['refund-and-cancellation-policy']            = 'website/refund_policy';
    $route['newsletter/subscribe']                      = 'website/subscribe_newsletter';
    $route['admin/website_content']                     = 'admin/website_content/blogs';
}