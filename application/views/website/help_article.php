<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container" style="max-width:980px;">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span>
            <a href="<?= site_url('resources/help-center'); ?>">Help Center</a> <span>/</span>
            <span><?= e($article->group_name ?? 'Article'); ?></span>
        </div>
        <h1><?= e($article->subject); ?></h1>
    </div>
</section>

<section class="db-section">
    <div class="db-container" style="max-width:980px;">
        <div class="db-grid-2" style="grid-template-columns:<?= !empty($related_articles) ? '1.45fr 0.75fr' : '1fr'; ?>; align-items:start;">
            <div class="db-card">
                <div style="font-size:1.02rem; line-height:1.8; color:#334155;">
                    <?= $article->description; ?>
                </div>

                <div style="margin-top:32px; padding-top:22px; border-top:1px solid #E2E8F0;">
                    <h4 style="margin:0 0 12px; color:#0B3558;">Did you find this article helpful?</h4>
                    <div id="kb-feedback-msg" style="margin-bottom:10px; font-size:0.9rem; color:#0D9488; font-weight:600;"></div>
                    <div style="display:flex; gap:10px;">
                        <button type="button" class="db-btn db-btn-primary db-btn-sm kb-vote-btn" data-answer="1">
                            <i class="fa-regular fa-thumbs-up"></i> Yes
                        </button>
                        <button type="button" class="db-btn db-btn-outline db-btn-sm kb-vote-btn" data-answer="0">
                            <i class="fa-regular fa-thumbs-down"></i> No
                        </button>
                    </div>
                </div>
            </div>

            <?php if (!empty($related_articles)) { ?>
            <div class="db-card">
                <h3 style="margin:0 0 14px; font-size:1.08rem;">Related Documentation</h3>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px;">
                    <?php foreach ($related_articles as $rel) { ?>
                    <li style="border-bottom:1px solid #F1F5F9; padding-bottom:10px;">
                        <a href="<?= site_url('resources/help-center/article/' . $rel['slug']); ?>" style="font-weight:700; color:#0B3558; display:block; margin-bottom:4px;">
                            <?= e($rel['subject']); ?>
                        </a>
                        <span style="font-size:0.83rem; color:#64748B;">
                            <?= e(mb_substr(strip_tags($rel['description']), 0, 90)); ?>...
                        </span>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.kb-vote-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var formData = new FormData();
        formData.append('articleid', '<?= (int)$article->articleid; ?>');
        formData.append('answer', btn.getAttribute('data-answer'));
        formData.append('<?= $this->security->get_csrf_token_name(); ?>', '<?= $this->security->get_csrf_hash(); ?>');
        fetch('<?= site_url('knowledge_base/add_kb_answer'); ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        }).then(function (r) { return r.json(); }).then(function (res) {
            document.getElementById('kb-feedback-msg').textContent = res.message || 'Thank you for your feedback!';
        }).catch(function () {
            document.getElementById('kb-feedback-msg').textContent = 'Thank you for your feedback!';
        });
    });
});
</script>
