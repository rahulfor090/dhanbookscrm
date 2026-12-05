<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span> <span>Pricing</span>
        </div>
        <h1>Simple, Transparent SaaS Pricing</h1>
        <p>Every plan, price, billing cycle, and module allowance below is pulled dynamically from our live Perfex CRM package database.</p>
    </div>
</section>

<section class="db-section db-section-alt">
    <div class="db-container">
        <?php $this->load->view('website/partials/pricing_section', ['pricing' => $pricing]); ?>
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
