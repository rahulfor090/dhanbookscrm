<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span>
            <a href="<?= site_url(!empty($is_industry) ? 'industries' : 'solutions'); ?>"><?= !empty($is_industry) ? 'Industries' : 'Solutions'; ?></a> <span>/</span>
            <span><?= e($solution['title']); ?></span>
        </div>
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:12px;">
            <span class="db-pill db-pill-gold"><?= e($solution['category']); ?></span>
        </div>
        <h1><?= e($solution['title']); ?></h1>
        <p><?= e($solution['short_desc']); ?></p>
    </div>
</section>

<section class="db-section">
    <div class="db-container">
        <div class="db-grid-2" style="grid-template-columns:1.35fr 0.85fr; align-items:start;">
            <div class="db-card">
                <div class="db-icon-box" style="color:<?= e($solution['accent']); ?>; width:58px; height:58px; font-size:1.45rem;">
                    <i class="<?= e($solution['icon']); ?>"></i>
                </div>
                <h2 style="margin:0 0 12px; font-size:1.65rem; color:#0B3558;">Overview &amp; Capabilities</h2>
                <p style="font-size:1.02rem; color:#334155; margin-bottom:24px;"><?= e($solution['description']); ?></p>

                <h3 style="font-size:1.1rem; color:#0B3558; margin-bottom:14px;">Included Functionalities</h3>
                <ul class="db-feature-list" style="margin-top:0;">
                    <?php foreach ($solution['highlights'] as $item) { ?>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?= e($item); ?></span>
                    </li>
                    <?php } ?>
                </ul>

                <?php if (!empty($solution['related_controllers'])) { ?>
                <div style="margin-top:22px; padding-top:18px; border-top:1px solid #E2E8F0;">
                    <div style="font-size:0.82rem; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:10px;">
                        Backed by Installed Perfex CRM Components
                    </div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        <?php foreach ($solution['related_controllers'] as $comp) { ?>
                        <span class="db-pill db-pill-blue"><?= e($comp); ?></span>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div style="display:flex; flex-direction:column; gap:20px;">
                <div class="db-card" style="background:linear-gradient(135deg, #07223B, #0B3558); color:#FFFFFF; border:0;">
                    <h3 style="color:#FFFFFF; margin:0 0 10px;">Start Using <?= e($solution['title']); ?></h3>
                    <p style="color:rgba(255,255,255,0.82); margin-bottom:20px;">
                        Register your Dhan Books account to launch your workspace or explore available SaaS packages.
                    </p>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold">
                            Get Started Free <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="<?= site_url('pricing'); ?>" class="db-btn db-btn-outline-light">
                            Compare Pricing Plans
                        </a>
                    </div>
                </div>

                <div class="db-card">
                    <h3 style="margin:0 0 12px; font-size:1.05rem;">More in <?= e($solution['category']); ?></h3>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <?php
                            $siblingList = !empty($is_industry)
                                ? array_slice($industries_by_category[$solution['category']] ?? [], 0, 5)
                                : ($solutions_by_category[$solution['category']] ?? []);
                            foreach ($siblingList as $sibling) {
                                if ($sibling['slug'] === $solution['slug']) continue;
                                $sibUrl = site_url((!empty($is_industry) ? 'industries/' : 'solutions/') . $sibling['slug']);
                        ?>
                        <a href="<?= $sibUrl; ?>" class="db-dd-link" style="border:1px solid #F1F5F9;">
                            <span class="db-dd-icon"><i class="<?= e($sibling['icon']); ?>"></i></span>
                            <span>
                                <span class="db-dd-title" style="display:block;"><?= e($sibling['title']); ?></span>
                                <span class="db-dd-sub" style="display:block;"><?= e(mb_strimwidth($sibling['short_desc'], 0, 58, '...')); ?></span>
                            </span>
                        </a>
                        <?php } ?>
                        <a href="<?= site_url(!empty($is_industry) ? 'industries' : 'solutions'); ?>" style="font-weight:700; font-size:0.88rem; color:#0B3558; margin-top:4px;">
                            &larr; Back to All <?= !empty($is_industry) ? 'Industries' : 'Solutions'; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
