<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span> <span>Resources</span> <span>/</span> <span>Help Center</span>
        </div>
        <h1>Dhan Books Help Center</h1>
        <p>Documentation, setup guides, and Knowledge Base articles synced live with Perfex CRM.</p>

        <form method="get" action="<?= site_url('resources/help-center'); ?>" class="db-search-box" style="margin-top:24px;">
            <input type="text" name="q" value="<?= e($search_query ?? ''); ?>" placeholder="Search help articles, setup guides, or topics...">
            <button type="submit" class="db-btn db-btn-gold db-btn-sm">
                <i class="fa-solid fa-magnifying-glass"></i> Search Docs
            </button>
        </form>
    </div>
</section>

<section class="db-section">
    <div class="db-container">
        <?php if (!empty($active_slug) || !empty($search_query)) { ?>
        <div style="margin-bottom:24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <span style="font-weight:700; color:#0B3558;">
                <?php if (!empty($search_query)) { ?>
                    Showing Help Center results for "<?= e($search_query); ?>"
                <?php } else { ?>
                    Category Documentation
                <?php } ?>
            </span>
            <a href="<?= site_url('resources/help-center'); ?>" class="db-btn db-btn-outline db-btn-sm">&larr; All Help Categories</a>
        </div>
        <?php } ?>

        <?php if (empty($groups)) { ?>
        <div class="db-card" style="text-align:center; max-width:700px; margin:0 auto; padding:44px 28px;">
            <div class="db-icon-box" style="margin:0 auto 16px;">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <h3><?= !empty($search_query) ? 'No matching help articles found' : 'Help Center Knowledge Base is Ready'; ?></h3>
            <p style="margin-bottom:20px;">
                <?= !empty($search_query)
                    ? 'Try a different keyword or browse our Solutions and FAQs.'
                    : 'Articles created by your team under Perfex CRM Admin &rarr; Knowledge Base (with customer visibility enabled) automatically populate here.'; ?>
            </p>
            <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                <a href="<?= site_url('resources/faqs'); ?>" class="db-btn db-btn-primary">Browse FAQs</a>
                <a href="<?= site_url('solutions'); ?>" class="db-btn db-btn-outline">Explore Solutions</a>
                <?php if (is_staff_logged_in()) { ?>
                <a href="<?= admin_url('knowledge_base/article'); ?>" class="db-btn db-btn-gold">Add KB Article in Admin</a>
                <?php } ?>
            </div>
        </div>
        <?php } else { ?>
        <div class="db-grid-2">
            <?php foreach ($groups as $group) { ?>
            <div class="db-card">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                    <h2 style="margin:0; font-size:1.3rem; font-weight:800; color:#0B3558;">
                        <a href="<?= site_url('resources/help-center/category/' . $group['group_slug']); ?>">
                            <?= e($group['name']); ?>
                        </a>
                    </h2>
                    <span class="db-pill db-pill-blue"><?= count($group['articles']); ?> Articles</span>
                </div>
                <?php if (!empty($group['description'])) { ?>
                <p style="margin-bottom:16px;"><?= e($group['description']); ?></p>
                <?php } ?>

                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px;">
                    <?php foreach ($group['articles'] as $art) { ?>
                    <li style="border:1px solid #F1F5F9; border-radius:10px; padding:12px 14px; background:#F8FAFC;">
                        <a href="<?= site_url('resources/help-center/article/' . $art['slug']); ?>" style="font-weight:700; color:#0B3558; display:flex; justify-content:space-between; align-items:center; gap:10px;">
                            <span><i class="fa-regular fa-file-lines" style="color:#0D9488; margin-right:6px;"></i> <?= e($art['subject']); ?></span>
                            <i class="fa-solid fa-chevron-right" style="font-size:0.75rem; color:#64748B;"></i>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</section>
