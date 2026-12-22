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
    $route['industries']                                = 'website/industries';
    $route['industries/(:any)']                         = 'website/industry/$1';
    $route['pricing']                                   = 'website/pricing';
    $route['channel-partner']                           = 'website/channel_partner';
    $route['partner/channel-partner']                   = 'website/channel_partner/channel';
    $route['partner/ca-partner']                        = 'website/channel_partner/ca';
    $route['partner/referral-partner']                  = 'website/channel_partner/referral';
    $route['partner/technology-partner']                = 'website/channel_partner/technology';
    $route['partner/become-a-partner']                  = 'website/channel_partner/apply';
    $route['partner/apply']                             = 'website/submit_partner_application';
    $route['about']                                     = 'website/about/about-us';
    $route['about-us']                                  = 'website/about/about-us';
    $route['about/about-us']                            = 'website/about/about-us';
    $route['about/leadership-team']                     = 'website/about/leadership-team';
    $route['about/careers']                             = 'website/about/careers';
    $route['about/contact-us']                          = 'website/about/contact-us';
    $route['about/news-and-media']                      = 'website/about/news-and-media';
    $route['about/our-mission-and-vision']              = 'website/about/our-mission-and-vision';
    $route['about/contact-submit']                      = 'website/submit_contact_inquiry';
    $route['book-free-demo']                            = 'website/book_demo';
    $route['book-free-demo/slots']                      = 'website/demo_slots';
    $route['book-free-demo/submit']                     = 'website/submit_demo';
    $route['book-free-demo/manage']                     = 'website/manage_demo';
    $route['book-free-demo/reschedule']                 = 'website/reschedule_demo';
    $route['book-free-demo/cancel']                     = 'website/cancel_demo';
    $route['resources/blog']                            = 'website/blog';
    $route['resources/blog/(:any)']                     = 'website/blog_post/$1';
    $route['resources/knowledge-centre']                = 'website/knowledge_centre';
    $route['resources/help-center']                     = 'website/help_center';
    $route['resources/help-center/search']              = 'website/help_search';
    $route['resources/help-center/category/(:any)']     = 'website/help_category/$1';
    $route['resources/help-center/article/(:any)']      = 'website/help_article/$1';
    $route['resources/video-tutorials']                 = 'website/video_tutorials';
    $route['resources/free-business-tools']             = 'website/free_business_tools';
    $route['resources/tools/gst-calculator']            = 'website/gst_calculator';
    $route['resources/tools/income-tax-calculator']     = 'website/income_tax_calculator';
    $route['resources/tools/invoice-templates']         = 'website/invoice_templates';
    $route['resources/invoice-templates']               = 'website/invoice_templates';
    $route['resources/faqs']                            = 'website/faqs';
    $route['resources/product-updates']                 = 'website/product_updates';
    $route['resources/webinars']                        = 'website/webinars';
    $route['refund-and-cancellation-policy']            = 'website/refund_policy';
    $route['newsletter/subscribe']                      = 'website/subscribe_newsletter';
    $route['sitemap\.xml']                              = 'website/sitemap';
    $route['blog-login']                                = 'admin/authentication/blog_login';
    $route['blogger-login']                             = 'admin/authentication/blog_login';
    $route['admin/website_content']                     = 'admin/website_content/blogs';
}