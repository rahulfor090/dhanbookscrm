<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span> <span>Resources</span> <span>/</span> <span>Blog</span>
        </div>
        <h1>Dhan Books Blog &amp; Insights</h1>
        <p>Practical workflows, accounting automation tips, and product guides to help your business grow smarter.</p>

        <form method="get" action="<?= site_url('resources/blog'); ?>" class="db-search-box" style="margin-top:24px;">
            <input type="text" name="q" value="<?= e($search_query ?? ''); ?>" placeholder="Search articles by keyword...">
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
    <div class="db-container">
        <?php if (!empty($categories)) { ?>
        <div class="db-tabs" style="justify-content:flex-start;">
            <a href="<?= site_url('resources/blog' . (!empty($search_query) ? '?q=' . urlencode($search_query) : '')); ?>"
               class="db-tab-btn <?= empty($active_category) ? 'is-active' : ''; ?>">All Categories</a>
            <?php foreach ($categories as $cat) { ?>
            <a href="<?= site_url('resources/blog?category=' . urlencode($cat['category']) . (!empty($search_query) ? '&q=' . urlencode($search_query) : '')); ?>"
               class="db-tab-btn <?= ($active_category ?? '') === $cat['category'] ? 'is-active' : ''; ?>">
                <?= e($cat['category']); ?> (<?= (int)$cat['total']; ?>)
            </a>
            <?php } ?>
        </div>
        <?php } ?>

        <?php if (empty($blogs)) { ?>
        <div class="db-card" style="text-align:center; padding:48px 24px;">
            <h3>No matching articles found</h3>
            <p style="margin-bottom:18px;">Try clearing your search filter or browse all published posts.</p>
            <a href="<?= site_url('resources/blog'); ?>" class="db-btn db-btn-primary">Reset Filters</a>
        </div>
        <?php } else { ?>
        <div class="db-grid-3">
            <?php foreach ($blogs as $post) {
                $img = !empty($post['image']) ? base_url($post['image']) : base_url('assets/images/blog-invoicing.svg');
                if (preg_match('/^https?:\/\//i', $post['image'] ?? '')) {
                    $img = $post['image'];
                }
            ?>
            <article class="db-blog-card">
                <a href="<?= site_url('resources/blog/' . $post['slug']); ?>" class="db-blog-thumb">
                    <img src="<?= e($img); ?>" alt="<?= e($post['title']); ?>">
                </a>
                <div class="db-blog-body">
                    <div class="db-blog-meta">
                        <span class="db-pill db-pill-gold"><?= e($post['category']); ?></span>
                        <span><i class="fa-regular fa-calendar"></i> <?= date('M d, Y', strtotime($post['published_at'])); ?></span>
                        <span>&middot; <?= e($post['read_time']); ?></span>
                    </div>
                    <h3 style="margin:0 0 10px; font-size:1.15rem; line-height:1.35;">
                        <a href="<?= site_url('resources/blog/' . $post['slug']); ?>"><?= e($post['title']); ?></a>
                    </h3>
                    <p style="font-size:0.92rem; color:#64748B; margin:0 0 18px; flex:1;"><?= e($post['excerpt']); ?></p>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid #F1F5F9;">
                        <span style="font-size:0.8rem; color:#64748B;">By <?= e($post['author_name']); ?></span>
                        <a href="<?= site_url('resources/blog/' . $post['slug']); ?>" style="font-weight:700; font-size:0.88rem; color:#0B3558;">
                            Read More &rarr;
                        </a>
                    </div>
                </div>
            </article>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</section>
