<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-section db-mbb-page-section">
    <div class="db-container">
        <div class="db-breadcrumb" style="justify-content:center; margin-bottom:14px;">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span> <span>Pricing Plans</span>
        </div>
        <?php $this->load->view('website/partials/pricing_section', ['pricing' => $pricing, 'show_comparison' => true, 'show_header' => true]); ?>
    </div>
</section>

<?php if (!empty($faqs)) { ?>
<section class="db-section">
    <div class="db-container" style="max-width:860px;">
        <div class="db-section-head">
            <span class="db-section-tag">Billing Questions</span>
            <h2>Pricing &amp; Subscription FAQs</h2>
        </div>
        <div class="db-faq-list">
            <?php foreach ($faqs as $idx => $faq) { ?>
            <div class="db-faq-item <?= $idx === 0 ? 'is-open' : ''; ?>">
                <button type="button" class="db-faq-btn">
                    <span><?= e($faq['question']); ?></span>
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="db-faq-panel"><?= nl2br(e($faq['answer'])); ?></div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>
