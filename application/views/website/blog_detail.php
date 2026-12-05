<?php defined('BASEPATH') or exit('No direct script access allowed');
$img = !empty($post['image']) ? base_url($post['image']) : base_url('assets/images/blog-invoicing.svg');
if (preg_match('/^https?:\/\//i', $post['image'] ?? '')) {
    $img = $post['image'];
}
?>

<section class="db-page-hero">
    <div class="db-container" style="max-width:920px;">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span>
            <a href="<?= site_url('resources/blog'); ?>">Blog</a> <span>/</span>
            <span><?= e($post['category']); ?></span>
        </div>
        <span class="db-pill db-pill-gold" style="margin-bottom:14px; display:inline-block;"><?= e($post['category']); ?></span>
        <h1><?= e($post['title']); ?></h1>
        <div style="display:flex; flex-wrap:wrap; gap:18px; margin-top:14px; font-size:0.9rem; color:rgba(255,255,255,0.8);">
            <span><i class="fa-regular fa-user"></i> <?= e($post['author_name']); ?></span>
            <span><i class="fa-regular fa-calendar"></i> <?= date('F d, Y', strtotime($post['published_at'])); ?></span>
            <span><i class="fa-regular fa-clock"></i> <?= e($post['read_time']); ?></span>
        </div>
    </div>
</section>

<section class="db-section">
    <div class="db-container" style="max-width:920px;">
        <div class="db-card" style="padding:0; overflow:hidden;">
            <div style="max-height:400px; overflow:hidden; background:#0B3558;">
                <img src="<?= e($img); ?>" alt="<?= e($post['title']); ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div style="padding:36px;">
                <?php if (!empty($post['excerpt'])) { ?>
                <p style="font-size:1.12rem; font-weight:600; color:#0B3558; border-left:4px solid #F5C443; padding-left:16px; margin-top:0; margin-bottom:24px;">
                    <?= e($post['excerpt']); ?>
                </p>
                <?php } ?>

                <div class="db-article-content" style="font-size:1.02rem; line-height:1.8; color:#334155;">
                    <?= $post['content']; ?>
                </div>

                <div style="margin-top:34px; padding-top:20px; border-top:1px solid #E2E8F0; display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                    <a href="<?= site_url('resources/blog'); ?>" class="db-btn db-btn-outline">&larr; Back to All Posts</a>
                    <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold">Start Free with Dhan Books &rarr;</a>
                </div>
            </div>
        </div>

        <?php if (!empty($related_posts)) { ?>
        <div style="margin-top:52px;">
            <h2 style="font-size:1.5rem; font-weight:800; color:#0B3558; margin-bottom:20px;">Related Articles</h2>
            <div class="db-grid-3">
                <?php foreach ($related_posts as $rel) {
                    $rimg = !empty($rel['image']) ? base_url($rel['image']) : base_url('assets/images/blog-invoicing.svg');
                ?>
                <article class="db-blog-card">
                    <a href="<?= site_url('resources/blog/' . $rel['slug']); ?>" class="db-blog-thumb" style="height:150px;">
                        <img src="<?= e($rimg); ?>" alt="<?= e($rel['title']); ?>">
                    </a>
                    <div class="db-blog-body">
                        <span class="db-pill db-pill-blue" style="align-self:flex-start; margin-bottom:8px;"><?= e($rel['category']); ?></span>
                        <h3 style="margin:0 0 8px; font-size:1rem;">
                            <a href="<?= site_url('resources/blog/' . $rel['slug']); ?>"><?= e($rel['title']); ?></a>
                        </h3>
                        <a href="<?= site_url('resources/blog/' . $rel['slug']); ?>" style="font-weight:700; font-size:0.85rem; color:#0B3558;">Read &rarr;</a>
                    </div>
                </article>
                <?php } ?>
            </div>
        </div>
        <?php } ?>
    </div>
</section>
