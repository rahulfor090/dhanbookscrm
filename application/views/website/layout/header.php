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
                    <div class="db-dropdown db-mega-dropdown db-hk-mega">
                        <div class="db-hk-mega-left">
                            <div class="db-hk-mega-head">
                                <h5 class="db-dd-cat-title" style="margin:0; padding:0;">Core Platform Solutions</h5>
                                <a href="<?= site_url('solutions#core-solutions'); ?>" class="db-hk-mini-all">View All Modules <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <div class="db-hk-mega-grid">
                                <?php foreach (($featured_solutions ?? array_slice($solutions_catalog, 0, 10)) as $sol) { ?>
                                <a href="<?= site_url('solutions/' . $sol['slug']); ?>" class="db-dd-link db-hk-dd-item">
                                    <span class="db-dd-icon" style="color:<?= e($sol['accent'] ?? '#0B3558'); ?>;"><i class="<?= e($sol['icon']); ?>"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;"><?= e($sol['title']); ?></span>
                                        <span class="db-dd-sub" style="display:block;"><?= e(mb_strimwidth($sol['short_desc'], 0, 44, '...')); ?></span>
                                    </span>
                                </a>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="db-hk-mega-right">
                            <div class="db-hk-mega-head">
                                <h5 class="db-dd-cat-title" style="margin:0; padding:0;">By Industry</h5>
                                <a href="<?= site_url('industries'); ?>" class="db-hk-mini-all"><?= count($industries_catalog ?? []); ?>+ Sectors <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <div class="db-hk-ind-nav-groups">
                                <?php foreach (($industries_by_category ?? []) as $indCat => $indList) { ?>
                                <div class="db-hk-ind-nav-group">
                                    <a href="<?= site_url('industries?sector=' . urlencode($indCat)); ?>" class="db-hk-ind-group-title">
                                        <span><?= e($indCat); ?></span>
                                        <span class="db-hk-ind-count"><?= count($indList); ?></span>
                                    </a>
                                    <div class="db-hk-ind-chips">
                                        <?php foreach (array_slice($indList, 0, 5) as $indItem) { ?>
                                        <a href="<?= site_url('industries/' . $indItem['slug']); ?>" class="db-hk-ind-chip">
                                            <i class="<?= e($indItem['icon']); ?>"></i> <?= e($indItem['title']); ?>
                                        </a>
                                        <?php } ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="db-dd-footer">
                            <span style="color:#64748B;">AI Accounting, GST Billing, Inventory, CRM &amp; Industry Playbooks.</span>
                            <div style="display:flex; gap:16px; align-items:center;">
                                <a href="<?= site_url('industries'); ?>" style="color:#0B3558; font-weight:700;">
                                    Explore Industries <i class="fa-solid fa-building"></i>
                                </a>
                                <a href="<?= site_url('solutions'); ?>" style="color:#0B3558; font-weight:700;">
                                    All Solutions <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </li>

                <li class="db-nav-item has-dropdown">
                    <button type="button" class="db-nav-link <?= ($current_nav ?? '') === 'resources' ? 'is-active' : ''; ?>">
                        Resources <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-dropdown db-mega-dropdown db-res-mega">
                        <div>
                            <h5 class="db-dd-cat-title">Learn &amp; Support</h5>
                            <a href="<?= site_url('resources/blog'); ?>" class="db-dd-link">
                                <span class="db-dd-icon"><i class="fa-regular fa-newspaper"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Blogs</span>
                                    <span class="db-dd-sub" style="display:block;">Accounting, GST &amp; growth articles</span>
                                </span>
                            </a>
                            <a href="<?= site_url('resources/knowledge-centre'); ?>" class="db-dd-link">
                                <span class="db-dd-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Knowledge Centre</span>
                                    <span class="db-dd-sub" style="display:block;">GST guides &amp; business playbooks</span>
                                </span>
                            </a>
                            <a href="<?= site_url('resources/help-center'); ?>" class="db-dd-link">
                                <span class="db-dd-icon"><i class="fa-solid fa-book-open"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Help Centre</span>
                                    <span class="db-dd-sub" style="display:block;">Step-by-step product documentation</span>
                                </span>
                            </a>
                            <a href="<?= site_url('resources/video-tutorials'); ?>" class="db-dd-link">
                                <span class="db-dd-icon"><i class="fa-solid fa-circle-play"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Video Tutorials</span>
                                    <span class="db-dd-sub" style="display:block;">Guided CRM &amp; billing walkthroughs</span>
                                </span>
                            </a>
                        </div>

                        <div class="db-res-tools-col">
                            <div class="db-hk-mega-head" style="margin-bottom:8px;">
                                <h5 class="db-dd-cat-title" style="margin:0; padding:0;">Free Business Tools</h5>
                                <a href="<?= site_url('resources/free-business-tools'); ?>" class="db-hk-mini-all">All Tools <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <a href="<?= site_url('resources/tools/gst-calculator'); ?>" class="db-dd-link">
                                <span class="db-dd-icon" style="color:#059669;"><i class="fa-solid fa-percent"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">GST Calculator</span>
                                    <span class="db-dd-sub" style="display:block;">CGST, SGST &amp; IGST calculator</span>
                                </span>
                            </a>
                            <a href="<?= site_url('resources/tools/income-tax-calculator'); ?>" class="db-dd-link">
                                <span class="db-dd-icon" style="color:#4338CA;"><i class="fa-solid fa-calculator"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Income Tax Calculator</span>
                                    <span class="db-dd-sub" style="display:block;">New vs Old Regime comparison</span>
                                </span>
                            </a>
                            <a href="<?= site_url('resources/tools/invoice-templates'); ?>" class="db-dd-link">
                                <span class="db-dd-icon" style="color:#D97706;"><i class="fa-solid fa-palette"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Invoice Templates <span class="db-res-badge">8 Layouts</span></span>
                                    <span class="db-dd-sub" style="display:block;">Preview live A4 &amp; A5 invoice designs</span>
                                </span>
                            </a>
                        </div>

                        <div>
                            <h5 class="db-dd-cat-title">Community &amp; Updates</h5>
                            <a href="<?= site_url('resources/faqs'); ?>" class="db-dd-link">
                                <span class="db-dd-icon"><i class="fa-regular fa-circle-question"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">FAQs</span>
                                    <span class="db-dd-sub" style="display:block;">Answers to common questions</span>
                                </span>
                            </a>
                            <a href="<?= site_url('resources/product-updates'); ?>" class="db-dd-link">
                                <span class="db-dd-icon" style="color:#0284C7;"><i class="fa-solid fa-rocket"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Product Updates</span>
                                    <span class="db-dd-sub" style="display:block;">Latest features &amp; release notes</span>
                                </span>
                            </a>
                            <a href="<?= site_url('resources/webinars'); ?>" class="db-dd-link">
                                <span class="db-dd-icon" style="color:#7C3AED;"><i class="fa-solid fa-video"></i></span>
                                <span>
                                    <span class="db-dd-title" style="display:block;">Webinars</span>
                                    <span class="db-dd-sub" style="display:block;">Live GST, AI &amp; CFO sessions</span>
                                </span>
                            </a>
                        </div>

                        <div class="db-dd-footer">
                            <span style="color:#64748B;">Interactive GST tools &amp; 8 ready-to-print Invoice Design Layouts.</span>
                            <a href="<?= site_url('resources/invoice-templates'); ?>" style="color:#0B3558; font-weight:700;">
                                Display Invoice Design Layouts <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </li>

                <li class="db-nav-item has-dropdown">
                    <button type="button" class="db-nav-link <?= ($current_nav ?? '') === 'partner' ? 'is-active' : ''; ?>">
                        Partner With Us <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-dropdown db-partner-dropdown">
                        <div class="db-partner-dd-grid">
                            <div>
                                <h5 class="db-dd-cat-title">Partner Tracks</h5>
                                <a href="<?= site_url('channel-partner'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon"><i class="fa-solid fa-handshake"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Channel Partner</span>
                                        <span class="db-dd-sub" style="display:block;">Resellers &amp; IT solution providers</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('partner/ca-partner'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="color:#059669;"><i class="fa-solid fa-user-tie"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">CA Partner</span>
                                        <span class="db-dd-sub" style="display:block;">Chartered Accountants &amp; Tax Consultants</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('partner/referral-partner'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="color:#7C3AED;"><i class="fa-solid fa-share-nodes"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Referral Partner</span>
                                        <span class="db-dd-sub" style="display:block;">SME advisors, affiliates &amp; consultants</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('partner/technology-partner'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="color:#D97706;"><i class="fa-solid fa-microchip"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Technology Partner</span>
                                        <span class="db-dd-sub" style="display:block;">POS, payments &amp; SaaS integrations</span>
                                    </span>
                                </a>
                            </div>
                            <div class="db-partner-dd-side">
                                <h5 class="db-dd-cat-title">Onboarding &amp; Portal</h5>
                                <a href="<?= site_url('partner/become-a-partner#become-a-partner'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="background:#EFF6FF; color:#2563EB;"><i class="fa-solid fa-rocket"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Become a Partner</span>
                                        <span class="db-dd-sub" style="display:block;">Apply free &amp; earn recurring commission</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('authentication/login'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon"><i class="fa-solid fa-right-to-bracket"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Partner Login</span>
                                        <span class="db-dd-sub" style="display:block;">Access partner dashboard &amp; referrals</span>
                                    </span>
                                </a>
                                <div class="db-partner-dd-callout">
                                    <span class="db-partner-dd-pill">Up to 30% Recurring</span>
                                    <p>Earn on first subscriptions, annual renewals &amp; plan upgrades.</p>
                                    <a href="<?= site_url('channel-partner'); ?>">Explore Program <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <li class="db-nav-item">
                    <a href="<?= site_url('pricing'); ?>" class="db-nav-link <?= ($current_nav ?? '') === 'pricing' ? 'is-active' : ''; ?>">Pricing</a>
                </li>

                <li class="db-nav-item has-dropdown">
                    <button type="button" class="db-nav-link <?= ($current_nav ?? '') === 'about' ? 'is-active' : ''; ?>">
                        About <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-dropdown db-about-dropdown">
                        <div class="db-partner-dd-grid">
                            <div>
                                <h5 class="db-dd-cat-title">Company &amp; Purpose</h5>
                                <a href="<?= site_url('about-us'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon"><i class="fa-solid fa-building"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">About Us</span>
                                        <span class="db-dd-sub" style="display:block;">Who we are &amp; our SaaS platform</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('about/our-mission-and-vision'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="color:#059669;"><i class="fa-solid fa-compass"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Our Mission &amp; Vision</span>
                                        <span class="db-dd-sub" style="display:block;">Purpose, 6 mission priorities &amp; values</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('about/leadership-team'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="color:#2563EB;"><i class="fa-solid fa-users-gear"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Leadership Team</span>
                                        <span class="db-dd-sub" style="display:block;">CA founders, product &amp; advisory leaders</span>
                                    </span>
                                </a>
                            </div>
                            <div class="db-partner-dd-side">
                                <h5 class="db-dd-cat-title">Connect &amp; Updates</h5>
                                <a href="<?= site_url('about/careers'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="color:#7C3AED;"><i class="fa-solid fa-briefcase"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Careers</span>
                                        <span class="db-dd-sub" style="display:block;">Open roles across tech &amp; finance</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('about/news-and-media'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon" style="color:#D97706;"><i class="fa-regular fa-newspaper"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">News &amp; Media</span>
                                        <span class="db-dd-sub" style="display:block;">Announcements &amp; press releases</span>
                                    </span>
                                </a>
                                <a href="<?= site_url('about/contact-us'); ?>" class="db-dd-link">
                                    <span class="db-dd-icon"><i class="fa-regular fa-envelope"></i></span>
                                    <span>
                                        <span class="db-dd-title" style="display:block;">Contact Us</span>
                                        <span class="db-dd-sub" style="display:block;">Reach support, sales &amp; founder desk</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="db-dd-footer">
                            <a href="<?= site_url('#testimonials'); ?>" style="color:#64748B;">Customer Stories &amp; Reviews</a>
                            <a href="<?= site_url('book-free-demo'); ?>" data-open-demo-modal="1" style="color:#0B3558; font-weight:700;">
                                Book Free Demo <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="db-nav-actions">
                <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-demo-nav db-btn-sm" data-open-demo-modal="1">
                    Book Free Demo
                </a>
                <?php if (is_client_logged_in()) { ?>
                    <a href="<?= site_url('clients'); ?>" class="db-btn db-btn-ghost db-btn-sm db-nav-login">
                        <i class="fa-solid fa-building"></i> Client Portal
                    </a>
                <?php } else { ?>
                    <a href="<?= site_url('authentication/login'); ?>" class="db-btn db-btn-ghost db-btn-sm db-nav-login">
                        Login
                    </a>
                <?php } ?>
                <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold db-btn-sm db-nav-cta">
                    Register <span class="db-nav-cta-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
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
                <a href="<?= site_url('industries'); ?>" style="font-weight:700; color:#0B3558;">Accounting Software by Industry (<?= count($industries_catalog ?? []); ?>+)</a>
                <a href="<?= site_url('solutions'); ?>" style="font-weight:700; color:#0B3558;">All Solutions Overview</a>
                <?php foreach (($featured_solutions ?? $solutions_catalog) as $sol) { ?>
                <a href="<?= site_url('solutions/' . $sol['slug']); ?>"><?= e($sol['title']); ?></a>
                <?php } ?>
            </div>
        </div>
        <div class="db-mobile-group">
            <button type="button" class="db-mobile-trigger">
                Resources <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="db-mobile-sub">
                <a href="<?= site_url('resources/blog'); ?>">Blogs</a>
                <a href="<?= site_url('resources/knowledge-centre'); ?>">Knowledge Centre</a>
                <a href="<?= site_url('resources/help-center'); ?>">Help Centre</a>
                <a href="<?= site_url('resources/video-tutorials'); ?>">Video Tutorials</a>
                <a href="<?= site_url('resources/free-business-tools'); ?>" style="font-weight:700; color:#0B3558;">Free Business Tools</a>
                <a href="<?= site_url('resources/tools/gst-calculator'); ?>">&bull; GST Calculator</a>
                <a href="<?= site_url('resources/tools/income-tax-calculator'); ?>">&bull; Income Tax Calculator</a>
                <a href="<?= site_url('resources/tools/invoice-templates'); ?>">&bull; Invoice Templates (8 Layouts)</a>
                <a href="<?= site_url('resources/faqs'); ?>">FAQs</a>
                <a href="<?= site_url('resources/product-updates'); ?>">Product Updates</a>
                <a href="<?= site_url('resources/webinars'); ?>">Webinars</a>
            </div>
        </div>
        <div class="db-mobile-group">
            <button type="button" class="db-mobile-trigger">
                Partner With Us <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="db-mobile-sub">
                <a href="<?= site_url('channel-partner'); ?>">Channel Partner</a>
                <a href="<?= site_url('partner/ca-partner'); ?>">CA Partner</a>
                <a href="<?= site_url('partner/referral-partner'); ?>">Referral Partner</a>
                <a href="<?= site_url('partner/technology-partner'); ?>">Technology Partner</a>
                <a href="<?= site_url('partner/become-a-partner#become-a-partner'); ?>" style="font-weight:700; color:#0B3558;">Become a Partner</a>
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
                <a href="<?= site_url('about-us'); ?>">About Us</a>
                <a href="<?= site_url('about/our-mission-and-vision'); ?>" style="font-weight:700; color:#0B3558;">Our Mission &amp; Vision</a>
                <a href="<?= site_url('about/leadership-team'); ?>">Leadership Team</a>
                <a href="<?= site_url('about/careers'); ?>">Careers</a>
                <a href="<?= site_url('about/news-and-media'); ?>">News &amp; Media</a>
                <a href="<?= site_url('about/contact-us'); ?>">Contact Us</a>
            </div>
        </div>
        <div style="display:flex; gap:10px; margin-top:16px; flex-wrap:wrap;">
            <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-outline" style="flex:1 1 100%;" data-open-demo-modal="1">
                Book Free Demo
            </a>
            <?php if (is_client_logged_in()) { ?>
            <a href="<?= site_url('clients'); ?>" class="db-btn db-btn-outline" style="flex:1;">
                Client Portal
            </a>
            <?php } else { ?>
            <a href="<?= site_url('authentication/login'); ?>" class="db-btn db-btn-outline" style="flex:1;">
                Login
            </a>
            <?php } ?>
            <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold" style="flex:1;">
                Register
            </a>
        </div>
    </div>
</header>
