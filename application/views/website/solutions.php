<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span> <span>Solutions</span>
        </div>
        <h1>Business Solutions Powered by Dhan Books</h1>
        <p>Every capability listed below is actively built into our Perfex CRM &amp; SaaS platform — organized for accounting, sales, projects, automation, and customer support.</p>
    </div>
</section>

<section class="db-section">
    <div class="db-container">
        <?php foreach ($solutions_by_category as $category => $items) { ?>
        <div style="margin-bottom:56px;">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:22px; padding-bottom:12px; border-bottom:1px solid #E2E8F0;">
                <div>
                    <span class="db-section-tag" style="margin-bottom:4px;">Category</span>
                    <h2 style="margin:0; font-size:1.65rem; font-weight:800; color:#0B3558;"><?= e($category); ?></h2>
                </div>
                <span class="db-pill db-pill-blue"><?= count($items); ?> Modules</span>
            </div>

            <div class="db-grid-3">
                <?php foreach ($items as $sol) { ?>
                <div class="db-card" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div class="db-icon-box" style="color:<?= e($sol['accent']); ?>;">
                            <i class="<?= e($sol['icon']); ?>"></i>
                        </div>
                        <h3><?= e($sol['title']); ?></h3>
                        <p style="margin-bottom:16px;"><?= e($sol['short_desc']); ?></p>
                    </div>
                    <a href="<?= site_url('solutions/' . $sol['slug']); ?>" style="font-weight:700; font-size:0.88rem; color:#0B3558; display:inline-flex; align-items:center; gap:6px;">
                        View Solution Details <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>

        <div class="db-cta-band">
            <div>
                <h2>Ready to Put These Solutions to Work?</h2>
                <p>Register your Dhan Books account and select a plan tailored to your team.</p>
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="<?= site_url('pricing'); ?>" class="db-btn db-btn-outline-light">View Pricing</a>
                <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
