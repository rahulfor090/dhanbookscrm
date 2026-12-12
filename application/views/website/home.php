<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- Design 1: DhanBooks Hero Section & Workspace Dashboard Preview -->
<section class="db-home-hero">
    <div class="db-home-hero-container">
        <!-- LEFT SIDE: HERO CONTENT -->
        <div class="db-hero-content">
            <div class="db-badge">
                ACCOUNTING &bull; ERP &bull; CRM &bull; AI AUTOMATION
            </div>

            <h1>
                Powerful Accounting &amp;
                <span class="db-highlight">
                    Business Management Software
                </span>
            </h1>

            <div class="db-tagline">
                Manage Smarter. Grow Faster.
            </div>

            <p class="db-description">
                Simplify your business with <strong>DhanBooks</strong>,
                an intelligent, all-in-one cloud-based accounting
                and business management platform. Manage accounting,
                GST billing, invoicing, inventory, sales, customer
                relationships, ERP, financial reporting and business
                operations &mdash; all from one powerful workspace.
            </p>

            <div class="db-buttons">
                <a href="<?= site_url('authentication/register'); ?>" class="db-hero-cta-primary">
                    Get Started &nbsp; &#8594;
                </a>

                <a href="<?= site_url('book-free-demo'); ?>" class="db-hero-cta-secondary" data-open-demo-modal="1">
                    Book a Free Demo &nbsp; &#8599;
                </a>
            </div>

            <div class="db-hero-checklist">
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    AI-Powered Accounting
                </div>
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    GST &amp; e-Invoicing
                </div>
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    Integrated ERP &amp; CRM
                </div>
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    Inventory &amp; Sales Management
                </div>
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    Virtual Accountant &amp; CFO
                </div>
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    Real-Time Financial Insights
                </div>
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    Business Process Automation
                </div>
                <div class="db-hero-check-item">
                    <span class="db-check">&#10003;</span>
                    Cloud-Based Business Workspace
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE: WORKSPACE DASHBOARD PREVIEW -->
        <div class="db-home-dashboard" aria-label="DhanBooks Business Workspace Preview">
            <div class="db-home-dashboard-header">
                <div class="db-window-dots" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div class="db-home-dashboard-title">
                    DhanBooks Business Workspace
                </div>
                <span class="db-live">
                    Dashboard Preview
                </span>
            </div>

            <div class="db-metrics">
                <div class="db-metric">
                    <div class="db-metric-label">Accounting</div>
                    <div class="db-metric-value">Smart</div>
                    <div class="db-metric-subtitle">AI Automation</div>
                </div>
                <div class="db-metric">
                    <div class="db-metric-label">GST &amp; Tax</div>
                    <div class="db-metric-value">Integrated</div>
                    <div class="db-metric-subtitle">Tax Management</div>
                </div>
                <div class="db-metric">
                    <div class="db-metric-label">ERP &amp; CRM</div>
                    <div class="db-metric-value">Unified</div>
                    <div class="db-metric-subtitle">Business Suite</div>
                </div>
            </div>

            <div class="db-chart">
                <div class="db-chart-header">
                    <span>Business Performance Overview</span>
                    <span class="db-chart-preview">Financial Insights</span>
                </div>

                <div class="db-dash-bars" role="img" aria-label="Illustrative income and expense chart">
                    <div class="db-dash-bar" style="height:40%;"></div>
                    <div class="db-dash-bar" style="height:25%;"></div>
                    <div class="db-dash-bar" style="height:58%;"></div>
                    <div class="db-dash-bar" style="height:35%;"></div>
                    <div class="db-dash-bar" style="height:75%;"></div>
                    <div class="db-dash-bar" style="height:43%;"></div>
                    <div class="db-dash-bar" style="height:95%;"></div>
                    <div class="db-dash-bar" style="height:53%;"></div>
                </div>

                <div class="db-chart-legend">
                    <span>
                        <i class="db-legend-dot" style="background:#258878;"></i>
                        Income
                    </span>
                    <span>
                        <i class="db-legend-dot" style="background:#efbb28;"></i>
                        Expenses
                    </span>
                    <span>Illustrative Data</span>
                </div>
            </div>

            <div class="db-modules">
                <div class="db-module">
                    <div class="db-module-icon">&#128202;</div>
                    <div class="db-module-content">
                        <div class="db-module-name">Smart Accounting &amp; Bookkeeping</div>
                        <div class="db-module-description">Transaction recording and financial management</div>
                    </div>
                    <span class="db-status">Accounting</span>
                </div>

                <div class="db-module">
                    <div class="db-module-icon">&#128196;</div>
                    <div class="db-module-content">
                        <div class="db-module-name">GST Billing &amp; e-Invoicing</div>
                        <div class="db-module-description">Invoices, quotations and tax management</div>
                    </div>
                    <span class="db-status">GST</span>
                </div>

                <div class="db-module">
                    <div class="db-module-icon">&#128230;</div>
                    <div class="db-module-content">
                        <div class="db-module-name">Inventory &amp; ERP Management</div>
                        <div class="db-module-description">Purchases, stock and business operations</div>
                    </div>
                    <span class="db-status db-status-blue">ERP</span>
                </div>

                <div class="db-module">
                    <div class="db-module-icon">&#128101;</div>
                    <div class="db-module-content">
                        <div class="db-module-name">CRM &amp; Sales Management</div>
                        <div class="db-module-description">Leads, customers and sales pipelines</div>
                    </div>
                    <span class="db-status db-status-blue">CRM</span>
                </div>

                <div class="db-module">
                    <div class="db-module-icon">&#128200;</div>
                    <div class="db-module-content">
                        <div class="db-module-name">Virtual Accountant &amp; Virtual CFO</div>
                        <div class="db-module-description">Financial reporting, MIS and decision support</div>
                    </div>
                    <span class="db-status db-status-gold">CFO</span>
                </div>

                <div class="db-module">
                    <div class="db-module-icon">&#129302;</div>
                    <div class="db-module-content">
                        <div class="db-module-name">AI-Powered Business Automation</div>
                        <div class="db-module-description">Intelligent workflows and business insights</div>
                    </div>
                    <span class="db-status db-status-gold">AI</span>
                </div>
            </div>

            <div class="db-home-dashboard-footer">
                DhanBooks &mdash; One Platform. Complete Business Control.
            </div>
        </div>
    </div>
</section>

<!-- Design 2: Key Features Section -->
<section class="db-home-features-sec" id="features" aria-labelledby="db-features-title">
    <header>
        <p class="db-home-pill">Key Features</p>
        <h2 id="db-features-title">Manage Your Finances and Operations in One Place</h2>
        <p class="db-home-sub">
            Connect accounting, sales, and project workflows so your team can see what&rsquo;s billed, what&rsquo;s due, and what needs attention.
        </p>
    </header>
    <div class="db-home-card-grid">
        <article>
            <span class="db-feat-icon" aria-hidden="true">&#8635;</span>
            <h3>AI-Powered Transaction Recording</h3>
            <p>Record transactions with AI assistance and review entries as part of your daily bookkeeping.</p>
        </article>
        <article>
            <span class="db-feat-icon" aria-hidden="true">&#8377;</span>
            <h3>Invoicing, Billing &amp; GST e-Invoicing</h3>
            <p>Create invoices and credit notes, manage recurring billing, and handle GST e-invoicing where applicable.</p>
        </article>
        <article>
            <span class="db-feat-icon" aria-hidden="true">&#8644;</span>
            <h3>Payments &amp; Expense Tracking</h3>
            <p>Track customer payments, partial settlements, vendor expenses, and outstanding balances.</p>
        </article>
        <article>
            <span class="db-feat-icon" aria-hidden="true">&#9678;</span>
            <h3>Customer &amp; Lead CRM</h3>
            <p>Capture leads, manage proposals, and track opportunities through your sales pipeline.</p>
        </article>
        <article>
            <span class="db-feat-icon" aria-hidden="true">&#10003;</span>
            <h3>Projects, Tasks &amp; Contracts</h3>
            <p>Track milestones and billable hours, and manage client contracts alongside project billing.</p>
        </article>
        <article>
            <span class="db-feat-icon" aria-hidden="true">&#9637;</span>
            <h3>Business Reports &amp; Exports</h3>
            <p>Review sales, compare income and expenses, and export reports for further analysis.</p>
        </article>
    </div>
</section>

<!-- Design 3: Why Choose DhanBooks? -->
<section class="db-home-why" id="why-dhanbooks" aria-labelledby="db-why-title">
    <header>
        <p class="db-home-pill">Why Choose DhanBooks?</p>
        <h2 id="db-why-title">
            Designed for Clarity, Speed <span>&amp; Financial Control</span>
        </h2>
        <p class="db-home-sub">
            Bring accounting, billing, sales, and daily operations together in one AI-powered workspace.
        </p>
    </header>
    <div class="db-home-card-grid">
        <article>
            <h3>Business Management</h3>
            <p>Manage customers, team roles, projects, and contracts from one workspace.</p>
        </article>
        <article>
            <h3>Accounting &amp; Financial Control</h3>
            <p>Use AI-assisted transaction recording and keep income, expenses, taxes, and credit notes organised.</p>
        </article>
        <article>
            <h3>Invoicing &amp; Collections</h3>
            <p>Create GST invoices, record payments, and see which customer balances are overdue.</p>
        </article>
        <article>
            <h3>Customer Relationship Management</h3>
            <p>Capture leads, manage proposals, and track the next step for each opportunity.</p>
        </article>
        <article>
            <h3>Business Automation</h3>
            <p>Schedule recurring invoices and payment reminders to reduce routine follow-up.</p>
        </article>
        <article>
            <h3>Reports &amp; Analytics</h3>
            <p>Review cash flow, profitability, and sales trends to make informed business decisions.</p>
        </article>
    </div>
</section>

<!-- Platform Business Solutions (Live CRM Modules) -->
<section class="db-section" id="solutions">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-section-tag">Business Solutions</span>
            <h2>Complete Modules Built Into Your DhanBooks Platform</h2>
            <p>Every solution below is powered directly by the active features and modules inside our cloud platform.</p>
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

<!-- Dynamic SaaS Pricing Section -->
<section class="db-section db-section-alt" id="pricing">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-section-tag">Transparent SaaS Pricing</span>
            <h2>Plans That Scale With Your Business</h2>
            <p>Live pricing packages synced directly from our subscription catalog.</p>
        </div>

        <?php $this->load->view('website/partials/pricing_section', ['pricing' => $pricing, 'show_comparison' => false, 'show_header' => false]); ?>
    </div>
</section>

<!-- Design 4: Testimonials Section -->
<section class="db-home-testimonials" id="testimonials" aria-labelledby="db-testimonials-title">
    <header>
        <span class="db-home-pill">Testimonials</span>
        <h2 id="db-testimonials-title">What Business Leaders Say About <span>DhanBooks</span></h2>
        <p class="db-home-sub">Trusted by directors and business leaders unifying billing, accounting, and collections.</p>
    </header>
    <div class="db-home-card-grid">
        <figure>
            <blockquote>&ldquo;DhanBooks gives our team one place to manage billing and track payments. It&rsquo;s easy to see what&rsquo;s been invoiced and what still needs a follow-up.&rdquo;</blockquote>
            <figcaption>
                <strong>Sunil Kumar Tripathi</strong>
                <span>Managing Director, Knowledge Ocean Education Technologies Private Limited</span>
            </figcaption>
        </figure>
        <figure>
            <blockquote>&ldquo;Having client invoices, project expenses, and outstanding payments in one workspace makes it easier for us to stay on top of each assignment.&rdquo;</blockquote>
            <figcaption>
                <strong>Rakesh Chaturvedi</strong>
                <span>Managing Director, Eleven Rudra Media Private Limited</span>
            </figcaption>
        </figure>
        <figure>
            <blockquote>&ldquo;The AI-assisted accounting workflow makes day-to-day bookkeeping easier. Our team can review entries and find the records we need without searching across spreadsheets.&rdquo;</blockquote>
            <figcaption>
                <strong>Chittisantoshkumar Kakinada</strong>
                <span>Managing Director, Ecodelinfotel Private Limited</span>
            </figcaption>
        </figure>
        <figure>
            <blockquote>&ldquo;DhanBooks gives us a clearer view of receipts and expenses. Having those records together makes it easier to prepare for internal financial reviews.&rdquo;</blockquote>
            <figcaption>
                <strong>Vishwanath Shivalingayya Hiremath</strong>
                <span>Managing Director, Dr. Hiremath Foundation</span>
            </figcaption>
        </figure>
        <figure>
            <blockquote>&ldquo;We like being able to follow a lead through to invoicing and payment. DhanBooks gives our sales and finance teams a shared view of where each customer stands.&rdquo;</blockquote>
            <figcaption>
                <strong>Ojha Shweta</strong>
                <span>Managing Director, Aspiretechno Global Private Limited</span>
            </figcaption>
        </figure>
        <figure>
            <blockquote>&ldquo;The reporting tools help us review sales, expenses, and outstanding receivables in one place. That gives us a clearer picture when we plan the next month.&rdquo;</blockquote>
            <figcaption>
                <strong>Pradeep Kumar</strong>
                <span>Whole-Time Director, Electrowain Technologies Private Limited</span>
            </figcaption>
        </figure>
    </div>
</section>

<!-- Design 5: Partner Program Section -->
<section class="db-home-partner-sec" id="partner-program" aria-labelledby="db-partner-title">
    <div class="db-home-partner-frame">
        <div class="db-home-partner">
            <div class="db-copy">
                <h2 id="db-partner-title">Ready to earn with<br>DhanBooks? Become<br>a partner today.</h2>
                <div class="db-links">
                    <a href="https://wa.me/919076690716?text=Hello%20DhanBooks%2C%20I%20would%20like%20to%20join%20the%20Channel%20Partner%20Program.%20Please%20share%20the%20application%20process." target="_blank" rel="noopener">
                        <span aria-hidden="true">&#8594;</span>Join the Channel Partner Program
                    </a>
                    <a href="https://wa.me/919076690716?text=Hello%20DhanBooks%2C%20I%20would%20like%20to%20schedule%20a%20call%20with%20CA%20Dhananjay%20Ojha%20about%20a%20partnership.%20Please%20share%20available%20times." target="_blank" rel="noopener">
                        Request a Call with the Founder
                    </a>
                </div>
            </div>
            <div class="db-hand" role="img" aria-label="Illustrative DhanBooks mobile dashboard with sample sales and expenses">
                <div class="db-screen">
                    <header>Dhan<b>Books</b></header>
                    <div class="db-balance">Total sales<strong>&#8377;2,48,500</strong>
                        <svg viewBox="0 0 100 29"><path d="M0 26L12 19 21 22 36 10 50 16 63 7 74 11 85 5 98 2" stroke="#63eac6" fill="none" stroke-width="2.5"/></svg>
                    </div>
                    <div class="db-line">Received <b>&#8377;2,00,000</b></div>
                    <div class="db-line">Due <b>&#8377;48,500</b></div>
                    <div class="db-line">Expenses <b>&#8377;71,200</b></div>
                    <div class="db-create">&#65291; New Invoice</div>
                    <small>Sample data</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Design 6: Newsletter Subscription Section -->
<section class="db-home-newsletter" id="newsletter" aria-labelledby="db-newsletter-title">
    <div class="db-home-newsletter__box">
        <div>
            <h2 id="db-newsletter-title">Get DhanBooks Updates</h2>
            <p>Get product updates and practical tips on accounting, GST billing, and business automation in your inbox.</p>
        </div>

        <div>
            <?= form_open(site_url('newsletter/subscribe'), ['id' => 'db-newsletter-form', 'method' => 'post']); ?>
                <label for="db-newsletter-email">Email address</label>
                <div class="db-home-newsletter__fields">
                    <input
                        id="db-newsletter-email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="you@example.com"
                        required
                    >
                    <button type="submit">Subscribe</button>
                </div>
                <?php if ($this->session->flashdata('newsletter_success')) { ?>
                    <div id="db-newsletter-feedback" class="db-newsletter-feedback is-success"><?= e($this->session->flashdata('newsletter_success')); ?></div>
                <?php } elseif ($this->session->flashdata('newsletter_error')) { ?>
                    <div id="db-newsletter-feedback" class="db-newsletter-feedback is-error"><?= e($this->session->flashdata('newsletter_error')); ?></div>
                <?php } else { ?>
                    <div id="db-newsletter-feedback" class="db-newsletter-feedback" style="display:none;"></div>
                <?php } ?>
            <?= form_close(); ?>
        </div>
    </div>
</section>

<!-- Resources Section (Blog, Help Center, FAQs) -->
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
                <p style="margin-bottom:16px;">Browse step-by-step documentation organized by topic and powered by our live Knowledge Base.</p>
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
                        Help articles published in Knowledge Base appear here automatically.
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

<!-- Final Conversion CTA & Legal Links -->
<section class="db-section db-section-alt">
    <div class="db-container">
        <div class="db-cta-band">
            <div>
                <h2>Ready to Simplify Your Accounting &amp; Business Operations?</h2>
                <p>Create your DhanBooks account today and launch your cloud workspace with integrated invoicing, CRM, and analytics.</p>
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
