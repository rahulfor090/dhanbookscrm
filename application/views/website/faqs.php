<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span> <span>Resources</span> <span>/</span> <span>FAQs</span>
        </div>
        <h1>Frequently Asked Questions</h1>
        <p>Quick, clear answers about Dhan Books cloud accounting, CRM modules, packages, and security.</p>

        <form method="get" action="<?= site_url('resources/faqs'); ?>" class="db-search-box" style="margin-top:24px;">
            <input type="text" name="q" value="<?= e($search_query ?? ''); ?>" placeholder="Search questions or keywords...">
            <?php if (!empty($active_category)) { ?>
            <input type="hidden" name="category" value="<?= e($active_category); ?>">
            <?php } ?>
            <button type="submit" class="db-btn db-btn-gold db-btn-sm">
                <i class="fa-solid fa-magnifying-glass"></i> Search
            </button>
        </form>
    </div>
</section>

<section class="db-section">
    <div class="db-container" style="max-width:960px;">
        <?php if (!empty($categories)) { ?>
        <div class="db-tabs" style="justify-content:flex-start;">
            <a href="<?= site_url('resources/faqs' . (!empty($search_query) ? '?q=' . urlencode($search_query) : '')); ?>"
               class="db-tab-btn <?= empty($active_category) ? 'is-active' : ''; ?>">All Topics</a>
            <?php foreach ($categories as $cat) { ?>
            <a href="<?= site_url('resources/faqs?category=' . urlencode($cat['category']) . (!empty($search_query) ? '&q=' . urlencode($search_query) : '')); ?>"
               class="db-tab-btn <?= ($active_category ?? '') === $cat['category'] ? 'is-active' : ''; ?>">
                <?= e($cat['category']); ?> (<?= (int)$cat['total']; ?>)
            </a>
            <?php } ?>
        </div>
        <?php } ?>

        <?php if (empty($grouped_faqs)) { ?>
        <div class="db-card" style="text-align:center; padding:44px 24px;">
            <h3>No FAQs matched your query</h3>
            <p style="margin-bottom:16px;">Clear your filters to see all available answers.</p>
            <a href="<?= site_url('resources/faqs'); ?>" class="db-btn db-btn-primary">Show All FAQs</a>
        </div>
        <?php } else { ?>
        <?php foreach ($grouped_faqs as $cat_name => $items) { ?>
        <div style="margin-bottom:38px;">
            <h2 style="font-size:1.35rem; font-weight:800; color:#0B3558; margin-bottom:16px;">
                <?= e($cat_name); ?>
            </h2>
            <div class="db-faq-list">
                <?php foreach ($items as $idx => $faq) { ?>
                <div class="db-faq-item <?= $idx === 0 ? 'is-open' : ''; ?>">
                    <button type="button" class="db-faq-btn">
                        <span><?= e($faq['question']); ?></span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="db-faq-panel">
                        <?= nl2br(e($faq['answer'])); ?>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>
        <?php } ?>

        <div class="db-cta-band" style="margin-top:42px;">
            <div>
                <h2>Still Have Questions?</h2>
                <p>Explore our Help Center documentation or register to start using Dhan Books right away.</p>
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="<?= site_url('resources/help-center'); ?>" class="db-btn db-btn-outline-light">Open Help Center</a>
                <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
