<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span>
            <span>Resources</span> <span>/</span>
            <span><?= e($eyebrow ?? 'Resources'); ?></span>
        </div>
        <h1><?= e($heading ?? 'DhanBooks Resources'); ?></h1>
        <p><?= e($lead ?? ''); ?></p>
    </div>
</section>

<section class="db-section">
    <div class="db-container">
        <div class="db-grid-2" style="gap:22px;">
            <?php foreach (($cards ?? []) as $card) { ?>
            <div class="db-card" style="display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px;">
                        <div class="db-icon-box" style="color:<?= e($card['accent']); ?>; margin-bottom:0;">
                            <i class="<?= e($card['icon']); ?>"></i>
                        </div>
                        <span class="db-pill db-pill-blue"><?= e($card['badge']); ?></span>
                    </div>
                    <h3 style="margin:0 0 8px; font-size:1.18rem; color:#0B3558;"><?= e($card['title']); ?></h3>
                    <p style="margin:0 0 18px; color:#475569;"><?= e($card['desc']); ?></p>
                </div>
                <a href="<?= e($card['cta_url']); ?>" style="font-weight:700; font-size:0.9rem; color:#0B3558; display:inline-flex; align-items:center; gap:6px;">
                    <?= e($card['cta_label']); ?> <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <?php } ?>
        </div>

        <?php if (!empty($templates)) { ?>
        <div style="margin-top:56px;">
            <div style="display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:22px;">
                <div>
                    <span class="db-hk-pill" style="margin-bottom:8px;"><i class="fa-solid fa-palette"></i> Ready-to-Print Invoice Design Layouts</span>
                    <h2 style="margin:0; font-size:1.6rem; font-weight:800; color:#0B3558;">Choose &amp; Preview All 8 Invoice Templates</h2>
                </div>
                <a href="<?= site_url('resources/invoice-templates'); ?>" class="db-btn db-btn-outline db-btn-sm">
                    Open Full Live Layout Preview <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="db-tpl-showcase-grid">
                <?php foreach ($templates as $slug => $meta) { ?>
                <a href="<?= site_url('resources/invoice-templates?template=' . urlencode($slug)); ?>" class="db-tpl-showcase-card" style="text-decoration:none;">
                    <div class="db-tpl-showcase-thumb">
                        <img src="<?= e($meta['thumbnail_url']); ?>" alt="<?= e($meta['name']); ?> Invoice Template" loading="lazy">
                    </div>
                    <div class="db-tpl-showcase-meta">
                        <span class="db-tpl-showcase-name"><?= e($meta['name']); ?></span>
                        <span class="db-tpl-showcase-pill"><?= e($meta['paper_size']); ?></span>
                    </div>
                    <p class="db-tpl-showcase-desc"><?= e($meta['description']); ?></p>
                </a>
                <?php } ?>
            </div>
        </div>
        <?php } ?>

        <div class="db-cta-band" style="margin-top:52px;">
            <div>
                <h2>Want a Live Personalized Walkthrough?</h2>
                <p>Book a free 30-minute session with our product experts or start using DhanBooks right away.</p>
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="<?= site_url('book-free-demo'); ?>" data-open-demo-modal="1" class="db-btn db-btn-outline-light">Book Free Demo</a>
                <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold">Start Free Trial <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
