<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-hk-hero">
    <div class="db-container">
        <div class="db-hk-hero-inner">
            <span class="db-hk-pill">
                <i class="fa-solid fa-sparkles"></i> Industries &amp; Solutions
            </span>
            <h1>Accounting &amp; Business Software by Industry</h1>
            <p>How leading businesses across India &amp; global markets run AI Accounting, GST Billing, Inventory, CRM, Payroll, and Virtual CFO workflows on DhanBooks.</p>

            <div class="db-hk-hero-controls">
                <div class="db-hk-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="db-hk-industry-search" placeholder="Search your industry (e.g. Retail, Pharma, Manufacturing, IT, Architects)..." autocomplete="off">
                </div>
                <div class="db-hk-jump-links">
                    <a href="#industries-showcase" class="db-hk-jump-btn is-primary">Browse <?= count($industries_catalog ?? []); ?>+ Industries</a>
                    <a href="#core-solutions" class="db-hk-jump-btn">Explore Core Platform Modules</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HisabKitab-Style Accounting Software by Industry Showcase -->
<section class="db-section db-hk-industries-section" id="industries-showcase">
    <div class="db-container">
        <div class="db-hk-filter-bar">
            <div class="db-hk-filter-tabs" role="tablist" aria-label="Industry Sectors">
                <button type="button" class="db-hk-tab is-active" data-hk-sector="all">
                    All Industries <span><?= count($industries_catalog ?? []); ?></span>
                </button>
                <?php foreach (($industries_by_category ?? []) as $sectorName => $sectorItems) { ?>
                <button type="button" class="db-hk-tab" data-hk-sector="<?= e($sectorName); ?>">
                    <?= e($sectorName); ?> <span><?= count($sectorItems); ?></span>
                </button>
                <?php } ?>
            </div>
        </div>

        <div id="db-hk-no-results" class="db-hk-empty" style="display:none;">
            <i class="fa-regular fa-folder-open"></i>
            <p>No matching industries found. Try a broader keyword or clear the search box.</p>
        </div>

        <?php foreach (($industries_by_category ?? []) as $sectorName => $sectorItems) { ?>
        <div class="db-hk-sector-block" data-hk-sector-block="<?= e($sectorName); ?>">
            <div class="db-hk-sector-head">
                <div>
                    <span class="db-hk-sector-eyebrow"><?= e($sectorItems[0]['badge'] ?? 'Industry Solutions'); ?></span>
                    <h2><?= e($sectorName); ?></h2>
                </div>
                <span class="db-hk-sector-count"><?= count($sectorItems); ?> Industries</span>
            </div>

            <div class="db-hk-ind-grid">
                <?php foreach ($sectorItems as $ind) { ?>
                <a href="<?= site_url('industries/' . $ind['slug']); ?>"
                   class="db-hk-ind-card"
                   data-hk-industry-title="<?= e(strtolower($ind['title'])); ?>"
                   data-hk-industry-sector="<?= e($sectorName); ?>">
                    <div class="db-hk-ind-visual" style="background: radial-gradient(circle at 50% 35%, #ffffff 0%, <?= e($ind['card_bg']); ?> 100%);">
                        <span class="db-hk-ind-badge"><?= e($ind['badge']); ?></span>
                        <div class="db-hk-ind-emblem" style="color: <?= e($ind['accent']); ?>;">
                            <i class="<?= e($ind['icon']); ?>"></i>
                        </div>
                    </div>
                    <div class="db-hk-ind-nameplate">
                        <span class="db-hk-ind-title"><?= e($ind['title']); ?></span>
                        <span class="db-hk-ind-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </a>
                <?php } ?>
            </div>
        </div>
        <?php } ?>
    </div>
</section>

<!-- Core Platform Solutions Suite (AI Accounting, GST Billing, Inventory, CRM, Payroll, Virtual CFO...) -->
<section class="db-section db-hk-core-section" id="core-solutions">
    <div class="db-container">
        <div class="db-hk-core-head">
            <span class="db-hk-pill"><i class="fa-solid fa-cubes"></i> Platform Capabilities</span>
            <h2>Complete Accounting, CRM &amp; Advisory Modules</h2>
            <p>Every tool your business and Chartered Accountant need — built into one connected DhanBooks workspace.</p>
        </div>

        <div class="db-hk-core-grid">
            <?php foreach (($featured_solutions ?? array_slice($solutions_catalog, 0, 10)) as $sol) { ?>
            <a href="<?= site_url('solutions/' . $sol['slug']); ?>" class="db-hk-core-card">
                <div class="db-hk-core-top">
                    <div class="db-icon-box" style="color:<?= e($sol['accent']); ?>; margin-bottom:0;">
                        <i class="<?= e($sol['icon']); ?>"></i>
                    </div>
                    <span class="db-hk-core-cat"><?= e($sol['category']); ?></span>
                </div>
                <h3><?= e($sol['title']); ?></h3>
                <p><?= e($sol['short_desc']); ?></p>
                <span class="db-hk-core-more">
                    Explore <?= e($sol['title']); ?> <i class="fa-solid fa-arrow-right"></i>
                </span>
            </a>
            <?php } ?>
        </div>

        <?php
            $otherSolutions = array_values(array_filter($solutions_catalog ?? [], function ($item) {
                return empty($item['is_featured']);
            }));
        ?>
        <?php if (!empty($otherSolutions)) { ?>
        <div class="db-hk-more-modules">
            <h3>Additional Built-In CRM &amp; Compliance Modules</h3>
            <div class="db-grid-3">
                <?php foreach ($otherSolutions as $sol) { ?>
                <div class="db-card" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div class="db-icon-box" style="color:<?= e($sol['accent']); ?>;">
                            <i class="<?= e($sol['icon']); ?>"></i>
                        </div>
                        <h3><?= e($sol['title']); ?></h3>
                        <p style="margin-bottom:16px;"><?= e($sol['short_desc']); ?></p>
                    </div>
                    <a href="<?= site_url('solutions/' . $sol['slug']); ?>" style="font-weight:700; font-size:0.88rem; color:#0B3558; display:inline-flex; align-items:center; gap:6px;">
                        View Details <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>

        <div class="db-cta-band" style="margin-top:54px;">
            <div>
                <h2>Ready to Streamline Your Business Operations?</h2>
                <p>Book a personalized 30-minute walkthrough or start your DhanBooks account right away.</p>
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="<?= site_url('book-free-demo'); ?>" data-open-demo-modal="1" class="db-btn db-btn-outline-light">Book Free Demo</a>
                <a href="<?= site_url('pricing'); ?>" class="db-btn db-btn-outline-light">View Pricing</a>
                <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
