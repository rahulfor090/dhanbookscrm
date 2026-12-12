<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- B. Hero Section -->
<section class="db-hero">
    <div class="db-container">
        <div class="db-hero-grid">
            <div>
                <span class="db-eyebrow">
                    <i class="fa-solid fa-sparkles"></i> Cloud Accounting, Invoicing &amp; CRM Suite
                </span>
                <h1>Simplify Your Business with <span>Dhan Books</span></h1>
                <p class="db-hero-lead">
                    Run your entire business from one intelligent cloud workspace — manage accounting, tax-ready invoicing, online payments, customer relationships, projects, and real-time analytics effortlessly.
                </p>
                <div class="db-hero-actions">
                    <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold db-btn-lg">
                        Get Started <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-outline-light db-btn-lg" data-open-demo-modal="1">
                        Book Free Demo
                    </a>
                    <a href="<?= site_url('solutions'); ?>" class="db-btn db-btn-outline-light db-btn-lg">
                        Explore Solutions <i class="fa-solid fa-compass"></i>
                    </a>
                </div>
                <div class="db-hero-highlights">
                    <span><i class="fa-solid fa-circle-check"></i> GST &amp; e-Invoice Ready</span>
                    <span><i class="fa-solid fa-circle-check"></i> Multi-Tenant Cloud Workspaces</span>
                    <span><i class="fa-solid fa-circle-check"></i> Real-Time Financial Reports</span>
                </div>
            </div>

            <div>
                <div class="db-mockup" aria-label="Dhan Books Financial and Business Dashboard Preview">
                    <div class="db-mockup-top">
                        <div class="db-mockup-dots"><span></span><span></span><span></span></div>
                        <span style="font-size:0.78rem; font-weight:700; color:#0B3558;">
                            <i class="fa-solid fa-lock" style="color:#0D9488;"></i> Dhan Books Workspace
                        </span>
                        <span class="db-pill db-pill-green">Live Sync</span>
                    </div>

                    <div class="db-mockup-kpis">
                        <div class="db-kpi">
                            <div class="db-kpi-label">Invoices Collected</div>
                            <div class="db-kpi-val">94.8%</div>
                            <div class="db-kpi-tag"><i class="fa-solid fa-arrow-trend-up"></i> Automated</div>
                        </div>
                        <div class="db-kpi">
                            <div class="db-kpi-label">e-Invoice &amp; Tax</div>
                            <div class="db-kpi-val">Ready</div>
                            <div class="db-kpi-tag" style="color:#0284C7;">Multi-Tax Rules</div>
                        </div>
                        <div class="db-kpi">
                            <div class="db-kpi-label">Active Modules</div>
                            <div class="db-kpi-val"><?= count($solutions_catalog ?? []); ?>+</div>
                            <div class="db-kpi-tag" style="color:#B45309;">All-in-One CRM</div>
                        </div>
                    </div>

                    <div class="db-mockup-chart">
                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.78rem; font-weight:700; color:#334155;">
                            <span>Income vs. Expenses Overview</span>
                            <span style="color:#0D9488;">Real-Time Ledger</span>
                        </div>
                        <div class="db-bars">
                            <div class="db-bar" style="height:48%;"></div>
                            <div class="db-bar gold" style="height:32%;"></div>
                            <div class="db-bar" style="height:64%;"></div>
                            <div class="db-bar gold" style="height:38%;"></div>
                            <div class="db-bar" style="height:78%;"></div>
                            <div class="db-bar gold" style="height:42%;"></div>
                            <div class="db-bar" style="height:92%;"></div>
                        </div>
                    </div>

                    <div class="db-mockup-list">
                        <div class="db-mockup-row">
                            <span><strong>Recurring Invoicing</strong> &mdash; Auto-dispatch &amp; reminders</span>
                            <span class="db-pill db-pill-green">Active</span>
                        </div>
                        <div class="db-mockup-row">
                            <span><strong>Proposals &amp; Estimates</strong> &mdash; 1-click invoice convert</span>
                            <span class="db-pill db-pill-blue">Synced</span>
                        </div>
                        <div class="db-mockup-row">
                            <span><strong>Client &amp; Lead CRM</strong> &mdash; Self-service portal</span>
                            <span class="db-pill db-pill-gold">Enabled</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- C. Key Features Section -->
<section class="db-section">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-section-tag">Key Features</span>
            <h2>Everything You Need to Manage Finances &amp; Operations</h2>
            <p>Built on a battle-tested business architecture so your finance, sales, and delivery teams work from one source of truth.</p>
        </div>

        <div class="db-grid-3">
            <div class="db-card">
                <div class="db-icon-box"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h3>Smart Invoicing &amp; Billing</h3>
                <p>Generate tax-ready invoices, schedule recurring billing, attach itemized catalogs, and issue credit notes in seconds.</p>
            </div>
            <div class="db-card">
                <div class="db-icon-box" style="background:#ECFDF5; color:#0D9488;"><i class="fa-solid fa-credit-card"></i></div>
                <h3>Payments &amp; Expense Control</h3>
                <p>Track incoming payments, partial settlements, vendor expenses, billable project costs, and digital receipts effortlessly.</p>
            </div>
            <div class="db-card">
                <div class="db-icon-box" style="background:#FEF3C7; color:#B45309;"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>e-Invoice &amp; Tax Compliance</h3>
                <p>Use the integrated e-Invoice module, configurable multi-tax definitions, and multi-currency formatting for audit-ready books.</p>
            </div>
            <div class="db-card">
                <div class="db-icon-box" style="background:#F5F3FF; color:#6D28D9;"><i class="fa-solid fa-users"></i></div>
                <h3>360&deg; Customer &amp; Lead CRM</h3>
                <p>Capture inbound leads, manage sales pipelines, send interactive proposals, and empower clients through a dedicated portal.</p>
            </div>
            <div class="db-card">
                <div class="db-icon-box" style="background:#EFF6FF; color:#1D4ED8;"><i class="fa-solid fa-diagram-project"></i></div>
                <h3>Projects, Tasks &amp; Contracts</h3>
                <p>Track milestones, task timers, billable hours, and digitally signed client contracts directly alongside billing.</p>
            </div>
            <div class="db-card">
                <div class="db-icon-box" style="background:#ECFDF5; color:#059669;"><i class="fa-solid fa-chart-pie"></i></div>
                <h3>Reports, Goals &amp; Exports</h3>
                <p>Monitor sales, expenses vs. income, conversion funnels, target Goals, and export clean CSV datasets anytime.</p>
            </div>
        </div>
    </div>
</section>

<!-- D. Why Choose Dhan Books? -->
<section class="db-section db-section-alt">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-section-tag">Why Choose Dhan Books?</span>
            <h2>Designed for Clarity, Speed &amp; Financial Control</h2>
            <p>Replace disconnected spreadsheets and fragmented tools with a cohesive platform built for modern businesses.</p>
        </div>

        <div class="db-grid-3">
            <div class="db-benefit-card">
                <div class="db-benefit-num">01</div>
                <div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:#0F172A;">Easy Business Management</h3>
                    <p style="margin:0; font-size:0.9rem; color:#64748B;">Manage customers, staff roles, projects, contracts, and tickets from a clean, intuitive cloud interface.</p>
                </div>
            </div>
            <div class="db-benefit-card">
                <div class="db-benefit-num">02</div>
                <div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:#0F172A;">Accounting &amp; Financial Management</h3>
                    <p style="margin:0; font-size:0.9rem; color:#64748B;">Maintain structured income, expense, tax, credit note, and currency records with complete audit trails.</p>
                </div>
            </div>
            <div class="db-benefit-card">
                <div class="db-benefit-num">03</div>
                <div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:#0F172A;">Invoice &amp; Payment Management</h3>
                    <p style="margin:0; font-size:0.9rem; color:#64748B;">Speed up receivables with online invoice portals, PDF receipts, scheduled follow-ups, and gateway payments.</p>
                </div>
            </div>
            <div class="db-benefit-card">
                <div class="db-benefit-num">04</div>
                <div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:#0F172A;">Customer Relationship Management</h3>
                    <p style="margin:0; font-size:0.9rem; color:#64748B;">Turn leads into long-term clients with Web-to-Lead forms, proposals, estimates, and shared client portals.</p>
                </div>
            </div>
            <div class="db-benefit-card">
                <div class="db-benefit-num">05</div>
                <div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:#0F172A;">Business Automation</h3>
                    <p style="margin:0; font-size:0.9rem; color:#64748B;">Automate recurring invoices, subscription renewals, email reminders, AI-assisted replies, and scheduled backups.</p>
                </div>
            </div>
            <div class="db-benefit-card">
                <div class="db-benefit-num">06</div>
                <div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:#0F172A;">Reports &amp; Analytics</h3>
                    <p style="margin:0; font-size:0.9rem; color:#64748B;">Gain instant visibility into cash flow, profitability, sales trends, and team utilization with live reports.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- E. Business Solutions Section (Real Perfex CRM Modules) -->
<section class="db-section">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-section-tag">Business Solutions</span>
            <h2>Complete Modules Built Into Your Dhan Books Platform</h2>
            <p>Every solution below is powered directly by the active features and modules inside our Perfex CRM installation.</p>
        </div>

        <div class="db-tabs">
            <button type="button" class="db-tab-btn is-active" data-solution-tab="all">All Solutions</button>
            <?php foreach (array_keys($solutions_by_category) as $cat) { ?>
            <button type="button" class="db-tab-btn" data-solution-tab="<?= e($cat); ?>"><?= e($cat); ?></button>
            <?php } ?>
        </div>

        <div class="db-grid-3">
            <?php foreach ($solutions_catalog as $sol) { ?>
            <div class="db-card" data-solution-category="<?= e($sol['category']); ?>" style="display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px;">
                        <div class="db-icon-box" style="margin-bottom:0; color:<?= e($sol['accent']); ?>;">
                            <i class="<?= e($sol['icon']); ?>"></i>
                        </div>
                        <span class="db-pill db-pill-blue"><?= e($sol['category']); ?></span>
                    </div>
                    <h3><?= e($sol['title']); ?></h3>
                    <p><?= e($sol['short_desc']); ?></p>
                </div>
                <div style="margin-top:18px; padding-top:14px; border-top:1px solid #F1F5F9;">
                    <a href="<?= site_url('solutions/' . $sol['slug']); ?>" style="font-weight:700; font-size:0.88rem; color:#0B3558; display:inline-flex; align-items:center; gap:6px;">
                        Explore Solution <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- F. Dynamic Pricing Section -->
<section class="db-section db-section-alt" id="pricing">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-section-tag">Transparent SaaS Pricing</span>
            <h2>Plans That Scale With Your Business</h2>
            <p>Live pricing packages fetched directly from our Perfex SaaS package catalog.</p>
        </div>

        <?php $this->load->view('website/partials/pricing_section', ['pricing' => $pricing, 'show_comparison' => false, 'show_header' => false]); ?>
    </div>
</section>

<!-- G. Resources Section -->
<section class="db-section">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-section-tag">Resources &amp; Learning</span>
            <h2>Guides, Knowledge Base &amp; Expert Insights</h2>
            <p>Stay ahead with practical accounting guides, searchable Help Center documentation, and quick answers.</p>
        </div>

        <?php if (!empty($blogs)) { ?>
        <div class="db-grid-3" style="margin-bottom:44px;">
            <?php foreach ($blogs as $post) {
                $img = dhanbooks_blog_image_url($post['image'] ?? '');
            ?>
            <article class="db-blog-card">
                <a href="<?= site_url('resources/blog/' . $post['slug']); ?>" class="db-blog-thumb">
                    <img src="<?= e($img); ?>" alt="<?= e($post['title']); ?>">
                </a>
                <div class="db-blog-body">
                    <div class="db-blog-meta">
                        <span class="db-pill db-pill-gold"><?= e($post['category']); ?></span>
                        <span><?= date('M d, Y', strtotime($post['published_at'])); ?></span>
                    </div>
                    <h3 style="margin:0 0 10px; font-size:1.1rem; line-height:1.35;">
                        <a href="<?= site_url('resources/blog/' . $post['slug']); ?>"><?= e($post['title']); ?></a>
                    </h3>
                    <p style="font-size:0.9rem; color:#64748B; margin:0 0 16px; flex:1;"><?= e($post['excerpt']); ?></p>
                    <a href="<?= site_url('resources/blog/' . $post['slug']); ?>" style="font-weight:700; font-size:0.88rem; color:#0B3558;">
                        Read Article &rarr;
                    </a>
                </div>
            </article>
            <?php } ?>
        </div>
        <?php } ?>

        <div class="db-grid-2">
            <div class="db-card">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
                    <h3 style="margin:0;"><i class="fa-solid fa-book-open" style="color:#0D9488;"></i> Help Center</h3>
                    <a href="<?= site_url('resources/help-center'); ?>" style="font-size:0.88rem; font-weight:700; color:#0B3558;">Open Help Center &rarr;</a>
                </div>
                <p style="margin-bottom:16px;">Browse step-by-step documentation organized by topic and powered by our live Perfex CRM Knowledge Base.</p>
                <?php if (!empty($kb_groups)) { ?>
                    <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px;">
                        <?php foreach (array_slice($kb_groups, 0, 4) as $grp) { ?>
                        <li style="display:flex; justify-content:space-between; padding:10px 12px; background:#F8FAFC; border-radius:10px;">
                            <a href="<?= site_url('resources/help-center/category/' . $grp['group_slug']); ?>" style="font-weight:600; color:#0B3558;">
                                <?= e($grp['name']); ?>
                            </a>
                            <span class="db-pill db-pill-blue"><?= count($grp['articles']); ?> articles</span>
                        </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <div style="padding:14px; background:#F8FAFC; border-radius:10px; font-size:0.88rem; color:#64748B;">
                        Help articles published in Perfex CRM Knowledge Base appear here automatically.
                    </div>
                <?php } ?>
            </div>

            <div class="db-card">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
                    <h3 style="margin:0;"><i class="fa-regular fa-circle-question" style="color:#D97706;"></i> Frequently Asked Questions</h3>
                    <a href="<?= site_url('resources/faqs'); ?>" style="font-size:0.88rem; font-weight:700; color:#0B3558;">All FAQs &rarr;</a>
                </div>
                <div class="db-faq-list">
                    <?php foreach (array_slice($faqs ?? [], 0, 3) as $idx => $faq) { ?>
                    <div class="db-faq-item <?= $idx === 0 ? 'is-open' : ''; ?>">
                        <button type="button" class="db-faq-btn" style="padding:13px 16px; font-size:0.93rem;">
                            <span><?= e($faq['question']); ?></span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="db-faq-panel" style="padding:0 16px 14px; font-size:0.88rem;">
                            <?= nl2br(e($faq['answer'])); ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- H. Call-to-Action Section -->
<section class="db-section db-section-alt">
    <div class="db-container">
        <div class="db-cta-band">
            <div>
                <h2>Ready to Simplify Your Accounting &amp; Business Operations?</h2>
                <p>Create your Dhan Books account today and launch your cloud workspace with integrated invoicing, CRM, and analytics.</p>
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold db-btn-lg">
                    Get Started Free <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-outline-light db-btn-lg" data-open-demo-modal="1">
                    Book Free Demo
                </a>
                <a href="<?= admin_url('authentication'); ?>" class="db-btn db-btn-outline-light db-btn-lg">
                    Admin Login
                </a>
            </div>
        </div>
        <div style="margin-top:22px; display:flex; justify-content:center; flex-wrap:wrap; gap:20px; font-size:0.88rem; color:#64748B;">
            <a href="<?= site_url('privacy-policy'); ?>" style="font-weight:600; color:#0B3558;">Privacy Policy</a>
            <span>&middot;</span>
            <a href="<?= site_url('terms-and-conditions'); ?>" style="font-weight:600; color:#0B3558;">Terms &amp; Conditions</a>
            <span>&middot;</span>
            <a href="<?= site_url('refund-and-cancellation-policy'); ?>" style="font-weight:600; color:#0B3558;">Refund &amp; Cancellation Policy</a>
        </div>
    </div>
</section>
