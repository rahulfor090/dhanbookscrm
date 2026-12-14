<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$activeAbout = $active_about ?? 'about-us';
$meta        = $about_meta ?? [];
?>

<!-- Company & About Header Banner -->
<section class="db-cp-hero db-ab-hero">
    <div class="db-container">
        <div class="db-ab-hero-inner">
            <span class="db-hk-pill">
                <i class="fa-solid fa-building"></i> <?= e($meta['eyebrow'] ?? 'About DhanBooks'); ?>
            </span>
            <h1><?= e($meta['heading'] ?? 'About DhanBooks Technologies'); ?></h1>
            <p class="db-cp-hero-sub" style="margin-inline:auto;"><?= e($meta['subtitle'] ?? ''); ?></p>

            <nav class="db-ab-tabs" aria-label="About DhanBooks Sections">
                <a href="<?= site_url('about-us'); ?>" class="db-cp-track-pill <?= $activeAbout === 'about-us' ? 'is-active' : ''; ?>">
                    <i class="fa-solid fa-building"></i> About Us
                </a>
                <a href="<?= site_url('about/our-mission-and-vision'); ?>" class="db-cp-track-pill <?= $activeAbout === 'our-mission-and-vision' ? 'is-active' : ''; ?>">
                    <i class="fa-solid fa-compass"></i> Our Mission &amp; Vision
                </a>
                <a href="<?= site_url('about/leadership-team'); ?>" class="db-cp-track-pill <?= $activeAbout === 'leadership-team' ? 'is-active' : ''; ?>">
                    <i class="fa-solid fa-users-gear"></i> Leadership Team
                </a>
                <a href="<?= site_url('about/careers'); ?>" class="db-cp-track-pill <?= $activeAbout === 'careers' ? 'is-active' : ''; ?>">
                    <i class="fa-solid fa-briefcase"></i> Careers
                </a>
                <a href="<?= site_url('about/news-and-media'); ?>" class="db-cp-track-pill <?= $activeAbout === 'news-and-media' ? 'is-active' : ''; ?>">
                    <i class="fa-regular fa-newspaper"></i> News &amp; Media
                </a>
                <a href="<?= site_url('about/contact-us'); ?>" class="db-cp-track-pill <?= $activeAbout === 'contact-us' ? 'is-active' : ''; ?>">
                    <i class="fa-regular fa-envelope"></i> Contact Us
                </a>
            </nav>
        </div>
    </div>
</section>

<?php if ($activeAbout === 'about-us') { ?>
<!-- About Us Section -->
<section class="db-section">
    <div class="db-container">
        <div class="db-ab-story-grid">
            <div>
                <span class="db-eyebrow">Who We Are</span>
                <h2>Built to Give Every Entrepreneur Financial Clarity</h2>
                <p class="db-ab-lead">
                    At <strong>DhanBooks Technologies Pvt Ltd</strong>, we believe that every business deserves access to reliable financial information, efficient systems and professional guidance. Entrepreneurs should have the clarity to understand their financial position, the confidence to plan ahead and the time to focus on building their businesses.
                </p>
                <p class="db-ab-body">
                    Our purpose is to make accounting and financial management more accessible, organised and useful. By bringing together digital bookkeeping, AI-assisted accounting, business automation and Virtual CFO support, we help startups, MSMEs and growing enterprises turn everyday financial records into informed business decisions.
                </p>
                <div class="db-ab-actions">
                    <a href="<?= site_url('about/our-mission-and-vision'); ?>" class="db-btn db-btn-primary">
                        Read Our Mission &amp; Vision <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-outline" data-open-demo-modal="1">
                        Book Free Demo
                    </a>
                </div>
            </div>
            <div class="db-ab-stats-card">
                <div class="db-cp-metric-grid" style="margin-bottom:18px;">
                    <div class="db-cp-metric">
                        <strong>All-in-One</strong>
                        <span>Accounting, GST &amp; CRM</span>
                    </div>
                    <div class="db-cp-metric">
                        <strong>8 Layouts</strong>
                        <span>BillBook &amp; GST Print Templates</span>
                    </div>
                    <div class="db-cp-metric">
                        <strong>Virtual CFO</strong>
                        <span>Built-in CA &amp; Advisory Desk</span>
                    </div>
                    <div class="db-cp-metric">
                        <strong>Single-Session</strong>
                        <span>Enterprise Security Controls</span>
                    </div>
                </div>
                <p style="font-size:0.9rem; color:#475569; margin:0 0 14px; line-height:1.55;">
                    Explore our 35+ industry solutions, Silver/Gold/Platinum SaaS packages, or connect directly with our leadership and partner desk.
                </p>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="<?= site_url('solutions'); ?>" class="db-btn db-btn-ghost db-btn-sm">Explore Solutions</a>
                    <a href="<?= site_url('about/contact-us'); ?>" class="db-btn db-btn-outline db-btn-sm">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php } elseif ($activeAbout === 'our-mission-and-vision') { ?>
<!-- Our Mission & Vision (Full Structured Content from Our Mission & Vision Document) -->
<section class="db-section">
    <div class="db-container">
        <div class="db-ab-mv-intro">
            <span class="db-eyebrow">Our Purpose</span>
            <h2>Empowering businesses with simpler accounting, smarter technology and financial clarity.</h2>
            <p>
                At DhanBooks Technologies Pvt Ltd, we believe that every business deserves access to reliable financial information, efficient systems and professional guidance. Entrepreneurs should have the clarity to understand their financial position, the confidence to plan ahead and the time to focus on building their businesses.
            </p>
            <p>
                Our purpose is to make accounting and financial management more accessible, organised and useful. By bringing together digital bookkeeping, AI-assisted accounting, business automation and Virtual CFO support, we aim to help startups, MSMEs and growing enterprises turn everyday financial records into informed business decisions.
            </p>
        </div>

        <!-- Our Mission -->
        <div class="db-ab-mv-banner">
            <div>
                <span class="db-ab-tag">Our Mission</span>
                <h3>To simplify accounting, financial management and business operations through accessible technology and professional expertise, enabling businesses to operate efficiently and grow with confidence.</h3>
                <p>Our mission goes beyond recording transactions. We strive to help business owners understand what their numbers mean, identify areas that need attention and build better financial practices from the beginning.</p>
            </div>
        </div>

        <div class="db-section-head" style="margin-top:44px;">
            <span class="db-eyebrow">Mission Priorities</span>
            <h2>We Pursue This Mission Through Six Priorities</h2>
        </div>

        <div class="db-cp-why-grid">
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#EFF6FF; color:#2563EB;"><strong>1</strong></div>
                <h3>1. Simplifying Everyday Accounting</h3>
                <p>We aim to make bookkeeping and accounting easier to manage through clear workflows, organised records and intuitive digital tools. By reducing unnecessary complexity, we help businesses maintain their books consistently and access the information they need.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#ECFDF5; color:#059669;"><strong>2</strong></div>
                <h3>2. Making Financial Expertise Accessible</h3>
                <p>Growing businesses often need financial guidance before they are ready to build a full internal finance team. Through virtual accounting and Virtual CFO support, we seek to make professional expertise accessible to businesses at different stages of growth. Our focus is on helping entrepreneurs with budgeting, cash flow planning, financial reporting and performance analysis so that their decisions are supported by a clearer understanding of their finances.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#F5F3FF; color:#7C3AED;"><strong>3</strong></div>
                <h3>3. Reducing Repetitive Work Through Technology</h3>
                <p>We aim to use AI-assisted tools and automation to reduce routine data handling, streamline recurring processes and support timely financial reporting. We believe technology delivers the greatest value when it works alongside professional judgment, appropriate review and human accountability.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#FFFBEB; color:#D97706;"><strong>4</strong></div>
                <h3>4. Connecting Finance with Business Operations</h3>
                <p>Accounting becomes more useful when it reflects what is happening across the business. Our mission is to bring greater consistency to the flow of information between sales, purchases, expenses, customer management and financial reporting. Through connected ERP, CRM and accounting workflows, we aim to help teams coordinate their work and give business owners a more complete view of operations.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#ECFEFF; color:#0891B2;"><strong>5</strong></div>
                <h3>5. Supporting Better Financial Decisions</h3>
                <p>We strive to turn financial data into understandable, practical insights. Whether a business is reviewing outstanding receivables, controlling costs, planning expenditure or assessing profitability, our goal is to help its owners recognise priorities and take informed action.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#FFF1F2; color:#E11D48;"><strong>6</strong></div>
                <h3>6. Building Financial Discipline for Sustainable Growth</h3>
                <p>We encourage businesses to adopt structured processes, maintain supporting documentation and review their financial performance regularly. These practices support compliance preparation, stronger internal controls and more dependable planning as the business grows.</p>
            </article>
        </div>
    </div>
</section>

<!-- Our Vision + 5 Aspirations -->
<section class="db-section db-section-soft">
    <div class="db-container">
        <div class="db-ab-mv-banner is-vision">
            <div>
                <span class="db-ab-tag">Our Vision</span>
                <h3>To become a trusted financial technology partner for businesses across India, making organised accounting, meaningful financial insights and professional guidance accessible to every entrepreneur.</h3>
                <p>We envision a future in which business owners can understand their finances without being overwhelmed by complex systems or scattered information. A future where financial management is a continuous part of running a business, helping entrepreneurs prepare for challenges and recognise opportunities.</p>
            </div>
        </div>

        <div class="db-section-head" style="margin-top:44px;">
            <span class="db-eyebrow">Long-Term Aspirations</span>
            <h2>Our Vision Is Built Around Five Long-Term Aspirations</h2>
        </div>

        <div class="db-ab-vision-grid">
            <article class="db-cp-why-card">
                <h3>1. Financial Clarity for Every Entrepreneur</h3>
                <p>We want business owners to have a clear understanding of their income, expenses, cash position, receivables and profitability. Financial information should be understandable and useful to the people making everyday business decisions.</p>
            </article>
            <article class="db-cp-why-card">
                <h3>2. A Connected Business Environment</h3>
                <p>We aspire to help businesses move towards connected digital workflows that bring teams, records and reporting together. Greater visibility across operations can help entrepreneurs manage complexity as their businesses expand.</p>
            </article>
            <article class="db-cp-why-card">
                <h3>3. Technology Guided by Human Expertise</h3>
                <p>We see the future of accounting as a partnership between intelligent technology and skilled professionals. Automation can support speed and consistency, while professional review provides context, judgment and accountability.</p>
            </article>
            <article class="db-cp-why-card">
                <h3>4. Stronger Startups and MSMEs</h3>
                <p>We aim to contribute to a business environment where startups and MSMEs can build sound financial foundations early. Access to appropriate tools and guidance can help them manage resources, prepare for expansion and respond to changing business conditions.</p>
            </article>
            <article class="db-cp-why-card">
                <h3>5. Lasting Trust Through Responsible Innovation</h3>
                <p>We aspire to earn long-term trust through useful products, clear communication, responsible handling of business information and continuous improvement. As technology evolves, our focus will remain on solving practical problems for the businesses we serve.</p>
            </article>
        </div>
    </div>
</section>

<!-- Values & Our Commitment -->
<section class="db-section">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-eyebrow">Core Principles</span>
            <h2>The Values That Guide Us</h2>
        </div>

        <div class="db-ab-values-grid">
            <div class="db-ab-val-card"><strong>Simplicity</strong><span>Make financial processes easier to understand and use.</span></div>
            <div class="db-ab-val-card"><strong>Integrity</strong><span>Communicate honestly and act responsibly.</span></div>
            <div class="db-ab-val-card"><strong>Accuracy and accountability</strong><span>Encourage reliable records, appropriate checks and professional review.</span></div>
            <div class="db-ab-val-card"><strong>Customer focus</strong><span>Build solutions around the everyday needs of entrepreneurs and their teams.</span></div>
            <div class="db-ab-val-card"><strong>Purposeful innovation</strong><span>Adopt technology where it improves business outcomes.</span></div>
            <div class="db-ab-val-card"><strong>Confidentiality</strong><span>Treat business and financial information with care.</span></div>
            <div class="db-ab-val-card"><strong>Sustainable growth</strong><span>Support decisions that strengthen businesses over time.</span></div>
        </div>

        <div class="db-ab-commit-card">
            <span class="db-partner-dd-pill">Our Commitment</span>
            <h3>At DhanBooks, we are committed to helping businesses build a stronger relationship with their finances.</h3>
            <p>We aim to combine practical technology with professional support so that entrepreneurs can spend less time managing administrative complexity and more time serving customers, developing their teams and growing their businesses.</p>
            <div class="db-ab-commit-sign">DhanBooks &mdash; Simplifying Accounting. Empowering Growth.</div>
        </div>
    </div>
</section>

<?php } elseif ($activeAbout === 'leadership-team') { ?>
<!-- Leadership Team Section -->
<section class="db-section">
    <div class="db-container">
        <div class="db-ab-leader-grid">
            <article class="db-ab-leader-card">
                <div class="db-ab-avatar">DO</div>
                <span class="db-ab-role-pill">Founder &amp; Managing Director</span>
                <h3>CA Dhananjay Ojha</h3>
                <p>Practising Chartered Accountant and startup strategist leading DhanBooks Technologies Pvt Ltd with the mission of uniting accessible AI accounting software with real Virtual CFO discipline for Indian MSMEs.</p>
                <a href="https://wa.me/919076690716?text=Hello%20DhanBooks%2C%20I%20would%20like%20to%20connect%20with%20CA%20Dhananjay%20Ojha." target="_blank" rel="noopener" class="db-cp-track-link">
                    Request a Founder Call &rarr;
                </a>
            </article>
            <article class="db-ab-leader-card">
                <div class="db-ab-avatar is-blue">PE</div>
                <span class="db-ab-role-pill">Product &amp; Cloud Engineering</span>
                <h3>Platform Architecture Team</h3>
                <p>Dedicated engineering group maintaining multi-tenant SaaS infrastructure, single-session login security, online payment verification, and responsive GST/CRM workflows.</p>
            </article>
            <article class="db-ab-leader-card">
                <div class="db-ab-avatar is-mint">CA</div>
                <span class="db-ab-role-pill">Compliance &amp; Advisory Practice</span>
                <h3>Virtual Accountant &amp; CFO Desk</h3>
                <p>Chartered Accountants and tax domain specialists guiding product design, HSN/SAC compliance readiness, MIS reporting templates, and CA Partner onboarding across India.</p>
            </article>
        </div>
    </div>
</section>

<?php } elseif ($activeAbout === 'careers') { ?>
<!-- Careers Section -->
<section class="db-section">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-eyebrow">Join Our Team</span>
            <h2>Open Opportunities at DhanBooks</h2>
            <p>Help us simplify everyday accounting and operations for ambitious businesses across India.</p>
        </div>
        <div class="db-ab-jobs-list">
            <article class="db-ab-job-card">
                <div>
                    <span class="db-ab-role-pill">Engineering &bull; Full-Time</span>
                    <h3>Senior PHP / Full-Stack Engineer</h3>
                    <p>Build scalable accounting APIs, SaaS billing integrations, inventory engines, and responsive CRM interfaces.</p>
                </div>
                <a href="<?= site_url('about/contact-us?subject=Application%3A+Senior+PHP+Engineer'); ?>" class="db-btn db-btn-outline">Apply Now</a>
            </article>
            <article class="db-ab-job-card">
                <div>
                    <span class="db-ab-role-pill">Finance &amp; Advisory &bull; Full-Time</span>
                    <h3>Chartered Accountant &mdash; Virtual CFO Specialist</h3>
                    <p>Partner with MSME founders on MIS reporting, budgeting, cash-flow planning, GST compliance reviews, and accounting automation.</p>
                </div>
                <a href="<?= site_url('about/contact-us?subject=Application%3A+Virtual+CFO+Specialist'); ?>" class="db-btn db-btn-outline">Apply Now</a>
            </article>
            <article class="db-ab-job-card">
                <div>
                    <span class="db-ab-role-pill">Customer Success &bull; Full-Time</span>
                    <h3>Product Demo &amp; Partner Onboarding Specialist</h3>
                    <p>Lead live 1-on-1 product walkthroughs, guide new businesses during onboarding, and support CA &amp; Channel Partners.</p>
                </div>
                <a href="<?= site_url('about/contact-us?subject=Application%3A+Onboarding+Specialist'); ?>" class="db-btn db-btn-outline">Apply Now</a>
            </article>
        </div>
    </div>
</section>

<?php } elseif ($activeAbout === 'news-and-media') { ?>
<!-- News & Media Section -->
<section class="db-section">
    <div class="db-container">
        <div class="db-cp-why-grid">
            <article class="db-cp-why-card">
                <span class="db-ab-role-pill">Product Milestone</span>
                <h3>DhanBooks Launches BillBook-Style Invoicing &amp; 8 Print Templates</h3>
                <p>Businesses can now switch seamlessly across Stylish, Tally, GST, BillBook A4/A5, Modern, and Simple layouts with HSN/SAC codes and online payment links.</p>
                <a href="<?= site_url('resources/invoice-templates'); ?>" class="db-cp-track-link" style="display:inline-block; margin-top:12px;">Preview 8 Invoice Layouts &rarr;</a>
            </article>
            <article class="db-cp-why-card">
                <span class="db-ab-role-pill">Partner Ecosystem</span>
                <h3>Channel, CA, Referral &amp; Technology Partner Program Live</h3>
                <p>Empowering Chartered Accountants, SME advisors, and IT consultants to deliver cloud GST accounting and earn compounding annual commissions.</p>
                <a href="<?= site_url('channel-partner'); ?>" class="db-cp-track-link" style="display:inline-block; margin-top:12px;">Explore Partner Program &rarr;</a>
            </article>
            <article class="db-cp-why-card">
                <span class="db-ab-role-pill">Security &amp; Governance</span>
                <h3>Single-Session Login &amp; Package Access Controls Deployed</h3>
                <p>Enterprise session governance ensures one active login per user with IP audit trails alongside configurable Silver, Gold, and Platinum workspace limits.</p>
                <a href="<?= site_url('pricing'); ?>" class="db-cp-track-link" style="display:inline-block; margin-top:12px;">View SaaS Plans &rarr;</a>
            </article>
        </div>
    </div>
</section>

<?php } else { ?>
<!-- Contact Us Section -->
<section class="db-section" id="contact-us-form">
    <div class="db-container">
        <div class="db-cp-apply-grid">
            <div class="db-cp-apply-info">
                <span class="db-eyebrow">Contact DhanBooks</span>
                <h2>We&rsquo;re Here to Help Your Business Grow</h2>
                <p>Reach out to our team for sales inquiries, CA partnerships, Virtual CFO advisory, careers, or technical support.</p>
                <div class="db-cp-apply-perks">
                    <div><i class="fa-solid fa-building"></i> DhanBooks Technologies Private Limited</div>
                    <div><i class="fa-regular fa-envelope"></i> support@dhanbooks.in</div>
                    <div><i class="fa-brands fa-whatsapp"></i> +91 90766 90716 (Partner &amp; Demo Desk)</div>
                </div>
                <div class="db-cp-apply-alt">
                    <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-primary" data-open-demo-modal="1">
                        <i class="fa-regular fa-calendar-check"></i> Book Free Demo
                    </a>
                    <a href="https://wa.me/919076690716" target="_blank" rel="noopener" class="db-btn db-btn-outline">
                        <i class="fa-brands fa-whatsapp" style="color:#16A34A;"></i> WhatsApp Team
                    </a>
                </div>
            </div>

            <div class="db-cp-form-card">
                <?php if ($this->session->flashdata('contact_success')) { ?>
                <div class="db-alert db-alert-success" style="margin-bottom:14px;">
                    <?= e($this->session->flashdata('contact_success')); ?>
                </div>
                <?php } ?>
                <?php if ($this->session->flashdata('contact_error')) { ?>
                <div class="db-alert db-alert-error" style="margin-bottom:14px;">
                    <?= e($this->session->flashdata('contact_error')); ?>
                </div>
                <?php } ?>

                <form id="db-contact-form" action="<?= site_url('about/contact-submit'); ?>" method="post">
                    <input type="hidden" name="<?= e($this->security->get_csrf_token_name()); ?>" value="<?= e($this->security->get_csrf_hash()); ?>">
                    <div class="db-cp-form-row">
                        <div class="db-cp-field">
                            <label for="db-contact-name">Full Name *</label>
                            <input type="text" name="full_name" id="db-contact-name" placeholder="Your full name" required>
                        </div>
                        <div class="db-cp-field">
                            <label for="db-contact-email">Email Address *</label>
                            <input type="email" name="email" id="db-contact-email" placeholder="you@business.com" required>
                        </div>
                    </div>
                    <div class="db-cp-form-row">
                        <div class="db-cp-field">
                            <label for="db-contact-phone">Phone / WhatsApp</label>
                            <input type="tel" name="phone" id="db-contact-phone" placeholder="+91 98XXXXXXXX">
                        </div>
                        <div class="db-cp-field">
                            <label for="db-contact-company">Company / Firm Name</label>
                            <input type="text" name="company_name" id="db-contact-company" placeholder="Your organization">
                        </div>
                    </div>
                    <div class="db-cp-field">
                        <label for="db-contact-subject">Subject</label>
                        <input type="text" name="subject" id="db-contact-subject" value="<?= e($this->input->get('subject', true) ?: 'General Business Inquiry'); ?>">
                    </div>
                    <div class="db-cp-field">
                        <label for="db-contact-message">Message *</label>
                        <textarea name="message" id="db-contact-message" rows="4" placeholder="How can our team assist you?" required></textarea>
                    </div>
                    <button type="submit" class="db-btn db-btn-primary" id="db-contact-submit-btn" style="width:100%; justify-content:center;">
                        <i class="fa-solid fa-paper-plane"></i> Send Message
                    </button>
                    <p id="db-contact-msg" class="db-cp-apply-msg" role="status" aria-live="polite" style="display:none;"></p>
                </form>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('db-contact-form');
    var msgBox = document.getElementById('db-contact-msg');
    var btn = document.getElementById('db-contact-submit-btn');
    if (form && msgBox && btn) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            btn.disabled = true;
            var orig = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
            msgBox.style.display = 'none';

            fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: new FormData(form)
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                msgBox.style.display = 'block';
                msgBox.className = 'db-cp-apply-msg ' + (data && data.success ? 'is-ok' : 'is-err');
                msgBox.textContent = (data && data.message) ? data.message : 'Unable to send message right now.';
                if (data && data.success) form.reset();
            })
            .catch(function () {
                msgBox.style.display = 'block';
                msgBox.className = 'db-cp-apply-msg is-err';
                msgBox.textContent = 'Network error. Please try again.';
            })
            .finally(function () {
                btn.disabled = false;
                btn.innerHTML = orig;
            });
        });
    }
});
</script>
<?php } ?>
