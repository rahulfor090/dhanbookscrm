<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dhan Books — Cloud Accounting & Business Management'); ?></title>
    <meta name="description" content="<?= e($description ?? 'Simplify your business with Dhan Books — complete accounting, invoicing, CRM, and business management platform.'); ?>">
    <?php
        $meta_title       = $title ?? 'Dhan Books — Cloud Accounting & Business Management';
        $meta_description = $description ?? 'Simplify your business with Dhan Books — complete accounting, invoicing, CRM, and business management platform.';
        $meta_url         = $og_url ?? current_url();
        $meta_type        = $og_type ?? 'website';
        $meta_image       = $og_image ?? dhanbooks_logo_url();
        $meta_image_alt   = $og_image_alt ?? $meta_title;
    ?>
    <link rel="canonical" href="<?= e($meta_url); ?>">
    <meta property="og:site_name" content="Dhan Books">
    <meta property="og:type" content="<?= e($meta_type); ?>">
    <meta property="og:title" content="<?= e($meta_title); ?>">
    <meta property="og:description" content="<?= e($meta_description); ?>">
    <meta property="og:url" content="<?= e($meta_url); ?>">
    <meta property="og:image" content="<?= e($meta_image); ?>">
    <?php if (stripos($meta_image, 'https://') === 0) { ?>
    <meta property="og:image:secure_url" content="<?= e($meta_image); ?>">
    <?php } ?>
    <meta property="og:image:alt" content="<?= e($meta_image_alt); ?>">
    <?php if (!empty($og_image_meta['width']) && !empty($og_image_meta['height'])) { ?>
    <meta property="og:image:width" content="<?= (int) $og_image_meta['width']; ?>">
    <meta property="og:image:height" content="<?= (int) $og_image_meta['height']; ?>">
    <?php } ?>
    <?php if (!empty($og_image_meta['type'])) { ?>
    <meta property="og:image:type" content="<?= e($og_image_meta['type']); ?>">
    <?php } ?>
    <?php if ($meta_type === 'article' && !empty($article_meta)) { ?>
        <?php if (!empty($article_meta['published_time'])) { ?>
    <meta property="article:published_time" content="<?= e($article_meta['published_time']); ?>">
        <?php } ?>
        <?php if (!empty($article_meta['section'])) { ?>
    <meta property="article:section" content="<?= e($article_meta['section']); ?>">
        <?php } ?>
        <?php if (!empty($article_meta['author'])) { ?>
    <meta property="article:author" content="<?= e($article_meta['author']); ?>">
        <?php } ?>
    <?php } ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($meta_title); ?>">
    <meta name="twitter:description" content="<?= e($meta_description); ?>">
    <meta name="twitter:image" content="<?= e($meta_image); ?>">
    <meta name="twitter:image:alt" content="<?= e($meta_image_alt); ?>">
    <link rel="icon" type="image/png" href="<?= e(dhanbooks_favicon_url()); ?>">
    <link rel="apple-touch-icon" href="<?= e(dhanbooks_logo_url()); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/font-awesome/css/all.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/dhanbooks-website.css'); ?>?v=<?= @filemtime(FCPATH . 'assets/css/dhanbooks-website.css') ?: '2.1'; ?>">
</head>
<body class="db-site">

<header class="db-header" id="db-header">
    <div class="db-container">
        <div class="db-nav-inner">
            <a href="<?= site_url(); ?>" class="db-brand">
                <img src="<?= e(dhanbooks_logo_url()); ?>" alt="DhanBooks — Powerful Accounting Platform" style="height:46px; width:auto; max-width:210px; border-radius:6px; border:0; object-fit:contain;">
            </a>

            <ul class="db-nav-links">
                <li class="db-nav-item">
                    <a href="<?= site_url(); ?>" class="db-nav-link <?= ($current_nav ?? '') === 'home' ? 'is-active' : ''; ?>">Home</a>
                </li>

                <li class="db-nav-item has-dropdown">
                    <button type="button" class="db-nav-link <?= ($current_nav ?? '') === 'solutions' ? 'is-active' : ''; ?>">
                        Solutions <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-dropdown db-mega-dropdown">
                        <?php foreach ($solutions_by_category as $cat_name => $cat_items) { ?>
                        <div>
                            <h5 class="db-dd-cat-title"><?= e($cat_name); ?></h5>
                            <?php foreach ($cat_items as $sol) { ?>
                            <a href="<?= site_url('solutions/' . $sol['slug']); ?>" class="db-dd-link">
                                <span class="db-dd-icon"><i class="<?= e($sol['icon']); ?>"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;"><?= e($sol['title']); ?></span>
                                    <span class="db-dd-sub" style="display:block;"><?= e(mb_strimwidth($sol['short_desc'], 0, 56, '...')); ?></span>
                                </span>
                            </a>
                            <?php } ?>
                        </div>
                        <?php } ?>
                        <div class="db-dd-footer">
                            <span style="color:#64748B;">All modules powered by your live Perfex CRM engine.</span>
                            <a href="<?= site_url('solutions'); ?>" style="color:#0B3558; font-weight:700;">
                                View All <?= count($solutions_catalog); ?> Solutions <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </li>

                <li class="db-nav-item has-dropdown">
                    <button type="button" class="db-nav-link <?= ($current_nav ?? '') === 'resources' ? 'is-active' : ''; ?>">
                        Resources <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-dropdown db-simple-dropdown">
                        <a href="<?= site_url('resources/blog'); ?>" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-regular fa-newspaper"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">Blogs</span>
                                <span class="db-dd-sub" style="display:block;">Accounting, GST &amp; growth articles</span>
                            </span>
                        </a>
                        <a href="<?= site_url('resources/help-center'); ?>" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-solid fa-book-open"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">Help Centre</span>
                                <span class="db-dd-sub" style="display:block;">Documentation &amp; Knowledge Centre</span>
                            </span>
                        </a>
                        <a href="<?= site_url('resources/faqs'); ?>" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-regular fa-circle-question"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">FAQs</span>
                                <span class="db-dd-sub" style="display:block;">Answers to common questions</span>
                            </span>
                        </a>
                    </div>
                </li>

                <li class="db-nav-item has-dropdown">
                    <button type="button" class="db-nav-link">
                        Partner With Us <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-dropdown db-simple-dropdown">
                        <a href="<?= site_url('#partner-program'); ?>" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-solid fa-handshake"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">Channel Partner Program</span>
                                <span class="db-dd-sub" style="display:block;">CA, Referral &amp; Technology Partners</span>
                            </span>
                        </a>
                        <a href="https://wa.me/919076690716?text=Hello%20DhanBooks%2C%20I%20would%20like%20to%20join%20the%20Channel%20Partner%20Program." target="_blank" rel="noopener" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-brands fa-whatsapp"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">Become a Partner</span>
                                <span class="db-dd-sub" style="display:block;">Apply or request a founder call</span>
                            </span>
                        </a>
                        <a href="<?= site_url('authentication/login'); ?>" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-solid fa-right-to-bracket"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">Partner Login</span>
                                <span class="db-dd-sub" style="display:block;">Access partner portal account</span>
                            </span>
                        </a>
                    </div>
                </li>

                <li class="db-nav-item">
                    <a href="<?= site_url('pricing'); ?>" class="db-nav-link <?= ($current_nav ?? '') === 'pricing' ? 'is-active' : ''; ?>">Pricing</a>
                </li>

                <li class="db-nav-item has-dropdown">
                    <button type="button" class="db-nav-link">
                        About <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-dropdown db-simple-dropdown">
                        <a href="<?= site_url('#why-dhanbooks'); ?>" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-solid fa-building"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">About DhanBooks</span>
                                <span class="db-dd-sub" style="display:block;">Why choose our AI workspace</span>
                            </span>
                        </a>
                        <a href="<?= site_url('#testimonials'); ?>" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-solid fa-star"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">Customer Stories</span>
                                <span class="db-dd-sub" style="display:block;">What business leaders say</span>
                            </span>
                        </a>
                        <a href="<?= site_url('book-free-demo'); ?>" data-open-demo-modal="1" class="db-dd-link">
                            <span class="db-dd-icon"><i class="fa-regular fa-envelope"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;">Contact &amp; Book Demo</span>
                                <span class="db-dd-sub" style="display:block;">Schedule a 1-on-1 walkthrough</span>
                            </span>
                        </a>
                    </div>
                </li>
            </ul>

            <div class="db-nav-actions">
                <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-demo-nav db-btn-sm" data-open-demo-modal="1">
                    Book Free Demo
                </a>
                <?php if (is_staff_logged_in()) { ?>
                    <a href="<?= admin_url(); ?>" class="db-btn db-btn-ghost db-btn-sm">
                        <i class="fa-solid fa-gauge-high"></i> Admin Panel
                    </a>
                <?php } elseif (is_client_logged_in()) { ?>
                    <a href="<?= site_url('clients'); ?>" class="db-btn db-btn-ghost db-btn-sm">
                        <i class="fa-solid fa-building"></i> Client Portal
                    </a>
                <?php } else { ?>
                    <a href="<?= admin_url('authentication'); ?>" class="db-btn db-btn-ghost db-btn-sm">
                        Login
                    </a>
                <?php } ?>
                <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold db-btn-sm">
                    Register <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <button type="button" class="db-mobile-toggle" id="db-mobile-toggle" aria-label="Toggle Menu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    <div class="db-mobile-menu" id="db-mobile-menu">
        <div class="db-mobile-group">
            <a href="<?= site_url(); ?>" class="db-mobile-trigger">Home</a>
        </div>
        <div class="db-mobile-group">
            <button type="button" class="db-mobile-trigger">
                Solutions <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="db-mobile-sub">
                <a href="<?= site_url('solutions'); ?>" style="font-weight:700; color:#0B3558;">All Solutions Overview</a>
                <?php foreach ($solutions_catalog as $sol) { ?>
                <a href="<?= site_url('solutions/' . $sol['slug']); ?>"><?= e($sol['title']); ?></a>
                <?php } ?>
            </div>
        </div>
        <div class="db-mobile-group">
            <button type="button" class="db-mobile-trigger">
                Resources <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="db-mobile-sub">
                <a href="<?= site_url('resources/blog'); ?>">Blog</a>
                <a href="<?= site_url('resources/help-center'); ?>">Help Center</a>
                <a href="<?= site_url('resources/faqs'); ?>">FAQs</a>
            </div>
        </div>
        <div class="db-mobile-group">
            <button type="button" class="db-mobile-trigger">
                Partner With Us <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="db-mobile-sub">
                <a href="<?= site_url('#partner-program'); ?>">Channel Partner Program</a>
                <a href="https://wa.me/919076690716?text=Hello%20DhanBooks%2C%20I%20would%20like%20to%20join%20the%20Channel%20Partner%20Program." target="_blank" rel="noopener">Become a Partner</a>
                <a href="<?= site_url('authentication/login'); ?>">Partner Login</a>
            </div>
        </div>
        <div class="db-mobile-group">
            <a href="<?= site_url('pricing'); ?>" class="db-mobile-trigger">Pricing</a>
        </div>
        <div class="db-mobile-group">
            <button type="button" class="db-mobile-trigger">
                About <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="db-mobile-sub">
                <a href="<?= site_url('#why-dhanbooks'); ?>">About DhanBooks</a>
                <a href="<?= site_url('#testimonials'); ?>">Testimonials</a>
                <a href="<?= site_url('book-free-demo'); ?>" data-open-demo-modal="1">Contact &amp; Book Demo</a>
            </div>
        </div>
        <div style="display:flex; gap:10px; margin-top:16px; flex-wrap:wrap;">
            <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-outline" style="flex:1 1 100%;" data-open-demo-modal="1">
                Book Free Demo
            </a>
            <a href="<?= is_staff_logged_in() ? admin_url() : admin_url('authentication'); ?>" class="db-btn db-btn-outline" style="flex:1;">
                <?= is_staff_logged_in() ? 'Admin Panel' : 'Login'; ?>
            </a>
            <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold" style="flex:1;">
                Register
            </a>
        </div>
    </div>
</header>
