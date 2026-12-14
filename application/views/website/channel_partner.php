<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$activeTrack = $active_track ?? 'channel';
$activeMeta  = $active_meta ?? ($partner_tracks['channel'] ?? []);
?>

<!-- Channel Partner Hero Section (Inspired by HisabKitab Channel Partner Architecture) -->
<section class="db-cp-hero">
    <div class="db-container">
        <div class="db-cp-hero-grid">
            <div class="db-cp-hero-copy">
                <div class="db-cp-rating-pill">
                    <span class="db-cp-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span>Rated 4.9/5 by Chartered Accountants &amp; MSMEs</span>
                </div>

                <h1>Accounting Software Channel Partner Program. <span>Earn on Every Referral</span></h1>
                <p class="db-cp-hero-sub">
                    <?= e($activeMeta['description'] ?? 'Join the DhanBooks Channel Partner Program and earn recurring commission by recommending India\'s modern AI accounting, GST billing, inventory, and CRM platform. Free to join for CAs, tax consultants, IT resellers, advisors, and tech partners.'); ?>
                </p>

                <div class="db-cp-track-pills" role="navigation" aria-label="Partner Categories">
                    <?php foreach (($partner_tracks ?? []) as $tKey => $tItem) { ?>
                    <a href="<?= site_url($tItem['url']); ?>"
                       class="db-cp-track-pill <?= $activeTrack === $tKey ? 'is-active' : ''; ?>">
                        <i class="<?= e($tItem['icon']); ?>"></i> <?= e($tItem['title']); ?>
                    </a>
                    <?php } ?>
                    <a href="#become-a-partner" class="db-cp-track-pill is-apply">
                        <i class="fa-solid fa-rocket"></i> Become a Partner
                    </a>
                    <a href="<?= site_url('authentication/login'); ?>" class="db-cp-track-pill">
                        <i class="fa-solid fa-right-to-bracket"></i> Partner Login
                    </a>
                </div>

                <div class="db-cp-hero-actions">
                    <a href="#become-a-partner" class="db-btn db-btn-primary">
                        <i class="fa-solid fa-handshake"></i> Become a Partner
                    </a>
                    <a href="<?= site_url('book-free-demo'); ?>" class="db-btn db-btn-outline" data-open-demo-modal="1">
                        <i class="fa-regular fa-calendar-check"></i> Book a Call with Our Team
                    </a>
                    <a href="<?= site_url('authentication/login'); ?>" class="db-btn db-btn-ghost">
                        Partner Login <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="db-cp-hero-card">
                <div class="db-cp-card-head">
                    <span class="db-cp-card-badge"><?= e($activeMeta['title'] ?? 'Channel Partner'); ?></span>
                    <span class="db-cp-card-free">Free to Join</span>
                </div>
                <h3><?= e($activeMeta['subtitle'] ?? 'Build compounding recurring revenue'); ?></h3>
                <p class="db-cp-card-tagline"><?= e($activeMeta['badge'] ?? 'Up to 30% Recurring Commission'); ?></p>

                <div class="db-cp-metric-grid">
                    <div class="db-cp-metric">
                        <strong>Up to 30%</strong>
                        <span>Recurring Partner Share</span>
                    </div>
                    <div class="db-cp-metric">
                        <strong>Annual+</strong>
                        <span>Commission on Renewals</span>
                    </div>
                    <div class="db-cp-metric">
                        <strong>&#8377;0</strong>
                        <span>Zero Onboarding Fee</span>
                    </div>
                    <div class="db-cp-metric">
                        <strong>100%</strong>
                        <span>Demos Handled by Us</span>
                    </div>
                </div>

                <ul class="db-cp-card-list">
                    <?php foreach (($activeMeta['highlights'] ?? []) as $hl) { ?>
                    <li><i class="fa-solid fa-circle-check"></i> <?= e($hl); ?></li>
                    <?php } ?>
                </ul>

                <div class="db-cp-card-foot">
                    <a href="#become-a-partner" class="db-btn db-btn-primary" style="width:100%; justify-content:center;">
                        Apply for <?= e($activeMeta['title'] ?? 'Partner Program'); ?> &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Partner With DhanBooks (6 Benefit Cards) -->
<section class="db-section db-cp-why-sec">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-eyebrow">Why Partner with DhanBooks?</span>
            <h2>Why CAs, Consultants &amp; Resellers Recommend DhanBooks</h2>
            <p>Help your clients switch from spreadsheets and legacy desktop software to an all-in-one cloud accounting and CRM platform.</p>
        </div>

        <div class="db-cp-why-grid">
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#EFF6FF; color:#2563EB;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h3>Built for GST &amp; Audit Readiness</h3>
                <p>Designed around real Indian SME compliance with HSN/SAC codes, BillBook invoice layouts, party ledgers, and clean financial reporting.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#ECFDF5; color:#059669;"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                <h3>AI-Powered Accounting &amp; CRM</h3>
                <p>Unified GST billing, multi-warehouse stock control, vendor purchases, bank reconciliation, and built-in customer management.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#F5F3FF; color:#7C3AED;"><i class="fa-solid fa-chart-line"></i></div>
                <h3>Massive MSME Opportunity</h3>
                <p>65M+ Indian SMBs, traders, manufacturers, and service providers are actively upgrading to cloud GST and inventory workflows.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#FFFBEB; color:#D97706;"><i class="fa-solid fa-coins"></i></div>
                <h3>Recurring Commission Model</h3>
                <p>Earn on every new paid subscription, on every annual renewal, and whenever a referred customer upgrades to Gold or Platinum.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#ECFEFF; color:#0891B2;"><i class="fa-solid fa-headset"></i></div>
                <h3>Low Effort, High Conversion</h3>
                <p>Just make the introduction. Our product specialists handle live demos, data migration, onboarding, and ongoing customer support.</p>
            </article>
            <article class="db-cp-why-card">
                <div class="db-cp-why-icon" style="background:#FFF1F2; color:#E11D48;"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Trusted Enterprise Security</h3>
                <p>Role-based permissions, single active session protection, IP audit history, and encrypted online payments out of the box.</p>
            </article>
        </div>
    </div>
</section>

<!-- Who Can Become a Partner? (4 Requested Partner Tracks) -->
<section class="db-section db-section-soft" id="partner-tracks">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-eyebrow">Who Can Become a Partner?</span>
            <h2>Four Partner Categories Built for Growth</h2>
            <p>Choose the partnership track that fits your practice, advisory business, or technology ecosystem.</p>
        </div>

        <div class="db-cp-tracks-grid">
            <?php foreach (($partner_tracks ?? []) as $tKey => $tItem) { ?>
            <article id="<?= e($tItem['slug']); ?>" class="db-cp-track-card <?= $activeTrack === $tKey ? 'is-highlighted' : ''; ?>">
                <div class="db-cp-track-top">
                    <div class="db-cp-track-icon" style="background:<?= e($tItem['bg']); ?>; color:<?= e($tItem['accent']); ?>;">
                        <i class="<?= e($tItem['icon']); ?>"></i>
                    </div>
                    <span class="db-cp-track-badge" style="color:<?= e($tItem['accent']); ?>; background:<?= e($tItem['bg']); ?>;">
                        <?= e($tItem['badge']); ?>
                    </span>
                </div>
                <h3><?= e($tItem['title']); ?></h3>
                <p class="db-cp-track-sub"><?= e($tItem['subtitle']); ?></p>
                <p class="db-cp-track-desc"><?= e($tItem['description']); ?></p>
                <ul class="db-cp-track-points">
                    <?php foreach ($tItem['highlights'] as $pt) { ?>
                    <li><i class="fa-solid fa-check"></i> <?= e($pt); ?></li>
                    <?php } ?>
                </ul>
                <div class="db-cp-track-actions">
                    <button type="button" class="db-btn db-btn-outline db-cp-select-track-btn" data-select-partner-track="<?= e($tKey); ?>">
                        Apply as <?= e($tItem['title']); ?>
                    </button>
                    <a href="<?= site_url($tItem['url']); ?>" class="db-cp-track-link">View Track &rarr;</a>
                </div>
            </article>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Earn Once. Then Every Year. (Compounding Revenue + Interactive Estimator) -->
<section class="db-section db-cp-compound-sec">
    <div class="db-container">
        <div class="db-cp-compound-grid">
            <div class="db-cp-compound-copy">
                <span class="db-eyebrow">Earn Once. Then Every Year.</span>
                <h2>Your Commission Compounds as Referred Clients Renew</h2>
                <p>
                    Every business you refer pays you commission on its first DhanBooks subscription. When it renews next year, you earn again. Keep referring, and each year&rsquo;s renewals stack on top of your new referrals.
                </p>
                <ul class="db-cp-compound-list">
                    <li><i class="fa-solid fa-circle-check"></i> Commission on the first annual subscription (Silver, Gold, or Platinum)</li>
                    <li><i class="fa-solid fa-circle-check"></i> Commission again on every subsequent annual renewal</li>
                    <li><i class="fa-solid fa-circle-check"></i> Commission on upgraded plan value when clients scale</li>
                </ul>

                <div class="db-cp-calc-controls">
                    <div class="db-cp-calc-row">
                        <label for="db-cp-calc-clients">
                            New businesses referred per year: <strong id="db-cp-calc-clients-val">20</strong>
                        </label>
                        <input type="range" id="db-cp-calc-clients" min="5" max="100" step="5" value="20">
                    </div>
                    <div class="db-cp-calc-row">
                        <label for="db-cp-calc-plan">Average annual client plan:</label>
                        <select id="db-cp-calc-plan">
                            <option value="899">Silver Plan (&#8377;899 / yr)</option>
                            <option value="1699" selected>Gold Plan (&#8377;1,699 / yr)</option>
                            <option value="3299">Platinum Plan (&#8377;3,299 / yr)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="db-cp-chart-card">
                <div class="db-cp-chart-head">
                    <div>
                        <span class="db-cp-chart-eyebrow">4-Year Cumulative Earnings Illustration (25% Share)</span>
                        <h3 id="db-cp-y4-headline">&#8377;33,980 / yr by Year 4</h3>
                    </div>
                    <div class="db-cp-chart-legend">
                        <span><i class="is-new"></i> New Referrals</span>
                        <span><i class="is-ren"></i> Renewals</span>
                    </div>
                </div>

                <div class="db-cp-bars" id="db-cp-bars">
                    <?php for ($y = 1; $y <= 4; $y++) { ?>
                    <div class="db-cp-bar-col" data-year="<?= $y; ?>">
                        <div class="db-cp-bar-total" id="db-cp-total-y<?= $y; ?>">&#8377;0</div>
                        <div class="db-cp-bar-track">
                            <div class="db-cp-bar-stack">
                                <div class="db-cp-seg is-ren" id="db-cp-ren-y<?= $y; ?>" style="height:0%;"></div>
                                <div class="db-cp-seg is-new" id="db-cp-new-y<?= $y; ?>" style="height:25%;"></div>
                            </div>
                        </div>
                        <span class="db-cp-bar-lbl">Year <?= $y; ?></span>
                    </div>
                    <?php } ?>
                </div>
                <p class="db-cp-chart-note">
                    Illustrative estimate assuming consistent annual referrals and renewals at 25% partner commission. Final payout slab depends on partner tier and volume.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Tools & Support You Get + How It Works -->
<section class="db-section db-section-soft">
    <div class="db-container">
        <div class="db-cp-tools-wrap">
            <div class="db-cp-tools-copy">
                <span class="db-eyebrow">Tools &amp; Support You Get</span>
                <h2>Everything Needed to Close Clients Effortlessly</h2>
                <p>We equip every DhanBooks partner with real-time visibility, marketing assets, and human support.</p>
                <a href="<?= site_url('authentication/login'); ?>" class="db-btn db-btn-primary">
                    <i class="fa-solid fa-right-to-bracket"></i> Partner Login Portal
                </a>
            </div>
            <div class="db-cp-tools-list">
                <div class="db-cp-tool-item">
                    <i class="fa-solid fa-link"></i>
                    <div>
                        <h4>Personalized Referral Link &amp; Dashboard</h4>
                        <span>Share custom links and track every referred business from trial to paid conversion.</span>
                    </div>
                </div>
                <div class="db-cp-tool-item">
                    <i class="fa-solid fa-chart-pie"></i>
                    <div>
                        <h4>Real-Time Lead, Conversion &amp; Payout Tracking</h4>
                        <span>Monitor active subscriptions, upcoming renewals, and commission statements cleanly.</span>
                    </div>
                </div>
                <div class="db-cp-tool-item">
                    <i class="fa-solid fa-bullhorn"></i>
                    <div>
                        <h4>Sales Enablement Collateral</h4>
                        <span>Ready-to-share brochures, pitch decks, WhatsApp templates, and 8 Invoice Design previews.</span>
                    </div>
                </div>
                <div class="db-cp-tool-item">
                    <i class="fa-solid fa-user-shield"></i>
                    <div>
                        <h4>Dedicated Partner Manager &amp; Demo Support</h4>
                        <span>Our onboarding specialists run product demos and technical setup for every referral you introduce.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="db-section-head" style="margin-top:64px;">
            <span class="db-eyebrow">How It Works</span>
            <h2>Start Earning in Three Simple Steps</h2>
            <p>You make one introduction. DhanBooks handles the demo, onboarding, billing, and support.</p>
        </div>

        <div class="db-cp-steps-grid">
            <article class="db-cp-step-card">
                <span class="db-cp-step-num">01</span>
                <h3>Sign Up Free</h3>
                <p>Register in under 2 minutes as a Channel Partner, CA Partner, Referral Partner, or Technology Partner.</p>
            </article>
            <article class="db-cp-step-card">
                <span class="db-cp-step-num">02</span>
                <h3>Share or Introduce</h3>
                <p>Send your referral link or connect interested business owners directly with our product specialists.</p>
            </article>
            <article class="db-cp-step-card">
                <span class="db-cp-step-num">03</span>
                <h3>Earn Every Year</h3>
                <p>Receive transparent commissions on initial subscriptions, renewals, and plan upgrades.</p>
            </article>
        </div>

        <!-- The Partner Journey 5-Node Strip -->
        <div class="db-cp-journey">
            <div class="db-cp-journey-head">THE PARTNER JOURNEY</div>
            <div class="db-cp-journey-flow">
                <div class="db-cp-j-node">
                    <span><i class="fa-solid fa-user-check"></i></span>
                    <strong>You, the Partner</strong>
                    <small>Share link or make an intro</small>
                </div>
                <div class="db-cp-j-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                <div class="db-cp-j-node">
                    <span><i class="fa-solid fa-building"></i></span>
                    <strong>Business Signs Up</strong>
                    <small>Books demo via your referral</small>
                </div>
                <div class="db-cp-j-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                <div class="db-cp-j-node is-accent">
                    <span><i class="fa-solid fa-headset"></i></span>
                    <strong>DhanBooks Team</strong>
                    <small>Runs demo, onboarding &amp; support</small>
                </div>
                <div class="db-cp-j-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                <div class="db-cp-j-node">
                    <span><i class="fa-solid fa-credit-card"></i></span>
                    <strong>Client Subscribes</strong>
                    <small>Chooses Silver, Gold or Platinum</small>
                </div>
                <div class="db-cp-j-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                <div class="db-cp-j-node is-mint">
                    <span><i class="fa-solid fa-sack-dollar"></i></span>
                    <strong>You Earn</strong>
                    <small>Now &amp; on every annual renewal</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Become a Partner Application Form (#become-a-partner) -->
<section class="db-section db-cp-apply-sec" id="become-a-partner">
    <div class="db-container">
        <div class="db-cp-apply-grid">
            <div class="db-cp-apply-info">
                <span class="db-eyebrow">Become a Partner Today</span>
                <h2>Apply to Join the DhanBooks Partner Network</h2>
                <p>Fill out your details and our Partner Onboarding Team will activate your referral track and reach out within 24 hours.</p>

                <div class="db-cp-apply-perks">
                    <div><i class="fa-solid fa-check-double"></i> Works across Channel, CA, Referral &amp; Technology tracks</div>
                    <div><i class="fa-solid fa-check-double"></i> Zero joining fees or minimum volume targets</div>
                    <div><i class="fa-solid fa-check-double"></i> Direct founder &amp; partner manager support desk</div>
                </div>

                <div class="db-cp-apply-alt">
                    <a href="https://wa.me/919076690716?text=Hello%20DhanBooks%2C%20I%20would%20like%20to%20join%20the%20Channel%20Partner%20Program." target="_blank" rel="noopener" class="db-btn db-btn-outline">
                        <i class="fa-brands fa-whatsapp" style="color:#16A34A;"></i> Chat on WhatsApp
                    </a>
                    <a href="<?= site_url('authentication/login'); ?>" class="db-btn db-btn-ghost">
                        <i class="fa-solid fa-right-to-bracket"></i> Already a Partner? Partner Login
                    </a>
                </div>
            </div>

            <div class="db-cp-form-card">
                <?php if ($this->session->flashdata('partner_success')) { ?>
                <div class="db-alert db-alert-success" style="margin-bottom:14px;">
                    <?= e($this->session->flashdata('partner_success')); ?>
                </div>
                <?php } ?>
                <?php if ($this->session->flashdata('partner_error')) { ?>
                <div class="db-alert db-alert-error" style="margin-bottom:14px;">
                    <?= e($this->session->flashdata('partner_error')); ?>
                </div>
                <?php } ?>

                <form id="db-partner-apply-form" action="<?= site_url('partner/apply'); ?>" method="post">
                    <input type="hidden" name="<?= e($this->security->get_csrf_token_name()); ?>" value="<?= e($this->security->get_csrf_hash()); ?>">

                    <div class="db-cp-form-row">
                        <div class="db-cp-field">
                            <label for="db-partner-type">Partner Track *</label>
                            <select name="partner_type" id="db-partner-type" required>
                                <option value="channel" <?= $activeTrack === 'channel' ? 'selected' : ''; ?>>Channel Partner</option>
                                <option value="ca" <?= $activeTrack === 'ca' ? 'selected' : ''; ?>>CA Partner</option>
                                <option value="referral" <?= $activeTrack === 'referral' ? 'selected' : ''; ?>>Referral Partner</option>
                                <option value="technology" <?= $activeTrack === 'technology' ? 'selected' : ''; ?>>Technology Partner</option>
                            </select>
                        </div>
                        <div class="db-cp-field">
                            <label for="db-partner-name">Full Name *</label>
                            <input type="text" name="full_name" id="db-partner-name" placeholder="e.g. CA Ramesh Patel" required>
                        </div>
                    </div>

                    <div class="db-cp-form-row">
                        <div class="db-cp-field">
                            <label for="db-partner-email">Email Address *</label>
                            <input type="email" name="email" id="db-partner-email" placeholder="you@company.com" required>
                        </div>
                        <div class="db-cp-field">
                            <label for="db-partner-mobile">Mobile / WhatsApp Number *</label>
                            <input type="tel" name="mobile" id="db-partner-mobile" placeholder="+91 98XXXXXXXX" required>
                        </div>
                    </div>

                    <div class="db-cp-form-row">
                        <div class="db-cp-field">
                            <label for="db-partner-company">Firm / Company Name</label>
                            <input type="text" name="company_name" id="db-partner-company" placeholder="Your CA firm or agency name">
                        </div>
                        <div class="db-cp-field">
                            <label for="db-partner-city">City / State</label>
                            <input type="text" name="city" id="db-partner-city" placeholder="e.g. Mumbai, Maharashtra">
                        </div>
                    </div>

                    <div class="db-cp-field">
                        <label for="db-partner-clients">Expected Client Referrals / Year</label>
                        <select name="expected_clients" id="db-partner-clients">
                            <option value="1-10">1 &ndash; 10 businesses</option>
                            <option value="11-30" selected>11 &ndash; 30 businesses</option>
                            <option value="31-100">31 &ndash; 100 businesses</option>
                            <option value="100+">100+ businesses / API integration</option>
                        </select>
                    </div>

                    <div class="db-cp-field">
                        <label for="db-partner-notes">Partnership Goals / Notes (Optional)</label>
                        <textarea name="notes" id="db-partner-notes" rows="2" placeholder="Tell us about your SME client base or integration needs..."></textarea>
                    </div>

                    <button type="submit" class="db-btn db-btn-primary" id="db-partner-submit-btn" style="width:100%; justify-content:center;">
                        <i class="fa-solid fa-paper-plane"></i> Submit Partner Application
                    </button>
                    <p id="db-partner-apply-msg" class="db-cp-apply-msg" role="status" aria-live="polite" style="display:none;"></p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Partner Testimonials & FAQs -->
<section class="db-section db-section-soft">
    <div class="db-container">
        <div class="db-section-head">
            <span class="db-eyebrow">Partner Stories</span>
            <h2>What DhanBooks Partners Say</h2>
        </div>
        <div class="db-cp-testi-grid">
            <article class="db-cp-testi-card">
                <div class="db-cp-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>&ldquo;We moved 25+ SME clients to DhanBooks under the CA Partner program. Clean GST ledgers and included Accountant Login cut our monthly reconciliation effort in half while adding recurring partner income.&rdquo;</p>
                <strong>CA Sunil Kumar Tripathi</strong>
                <span>Chartered Accountant &amp; Tax Advisor</span>
            </article>
            <article class="db-cp-testi-card">
                <div class="db-cp-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>&ldquo;The Referral Partner track is effortless. We introduce our retail and trading clients to DhanBooks, their team conducts the entire demo and onboarding, and we earn consistently on every renewal.&rdquo;</p>
                <strong>Rakesh Chaturvedi</strong>
                <span>SME Business &amp; ERP Consultant</span>
            </article>
        </div>

        <div class="db-section-head" style="margin-top:56px;">
            <span class="db-eyebrow">Partner FAQs</span>
            <h2>Frequently Asked Questions</h2>
        </div>
        <div class="db-cp-faq-list">
            <?php foreach (($partner_faqs ?? []) as $idx => $faq) { ?>
            <details class="db-cp-faq-item" <?= $idx === 0 ? 'open' : ''; ?>>
                <summary><?= e($faq['q']); ?> <i class="fa-solid fa-chevron-down"></i></summary>
                <p><?= e($faq['a']); ?></p>
            </details>
            <?php } ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Partner Earnings Calculator
    var clientsSlider = document.getElementById('db-cp-calc-clients');
    var clientsLabel  = document.getElementById('db-cp-calc-clients-val');
    var planSelect    = document.getElementById('db-cp-calc-plan');
    var headlineEl    = document.getElementById('db-cp-y4-headline');

    function fmtInr(num) {
        return '\u20B9' + Math.round(num).toLocaleString('en-IN');
    }

    function updateChart() {
        if (!clientsSlider || !planSelect) return;
        var clientsPerYear = parseInt(clientsSlider.value, 10) || 20;
        var price = parseInt(planSelect.value, 10) || 1699;
        var rate = 0.25;
        if (clientsLabel) clientsLabel.textContent = clientsPerYear;

        var newPerYear = clientsPerYear * price * rate;
        var maxTotal   = newPerYear * 4;

        for (var y = 1; y <= 4; y++) {
            var renVal = newPerYear * (y - 1);
            var totVal = newPerYear + renVal;
            var newPct = Math.round((newPerYear / maxTotal) * 100);
            var renPct = Math.round((renVal / maxTotal) * 100);

            var newEl = document.getElementById('db-cp-new-y' + y);
            var renEl = document.getElementById('db-cp-ren-y' + y);
            var totEl = document.getElementById('db-cp-total-y' + y);
            if (newEl) newEl.style.height = newPct + '%';
            if (renEl) renEl.style.height = renPct + '%';
            if (totEl) totEl.textContent = fmtInr(totVal);
            if (y === 4 && headlineEl) {
                headlineEl.textContent = fmtInr(totVal) + ' / yr by Year 4';
            }
        }
    }
    if (clientsSlider && planSelect) {
        clientsSlider.addEventListener('input', updateChart);
        planSelect.addEventListener('change', updateChart);
        updateChart();
    }

    // 2. Apply-as-track preselect buttons
    document.querySelectorAll('[data-select-partner-track]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var track = btn.getAttribute('data-select-partner-track');
            var sel = document.getElementById('db-partner-type');
            var formSection = document.getElementById('become-a-partner');
            if (sel) sel.value = track;
            if (formSection) formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(function () {
                var nameInput = document.getElementById('db-partner-name');
                if (nameInput) nameInput.focus();
            }, 350);
        });
    });

    <?php if (!empty($scroll_to_form)) { ?>
    setTimeout(function () {
        var formSection = document.getElementById('become-a-partner');
        if (formSection) formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 120);
    <?php } ?>

    // 3. AJAX submission for Become a Partner form
    var form = document.getElementById('db-partner-apply-form');
    var msgBox = document.getElementById('db-partner-apply-msg');
    var submitBtn = document.getElementById('db-partner-submit-btn');
    if (form && msgBox && submitBtn) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            submitBtn.disabled = true;
            var origHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
            msgBox.style.display = 'none';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                msgBox.style.display = 'block';
                msgBox.className = 'db-cp-apply-msg ' + (data && data.success ? 'is-ok' : 'is-err');
                msgBox.textContent = (data && data.message) ? data.message : 'Unable to submit application right now.';
                if (data && data.success) {
                    form.reset();
                    var sel = document.getElementById('db-partner-type');
                    if (sel) sel.value = <?= json_encode($activeTrack); ?>;
                }
            })
            .catch(function () {
                msgBox.style.display = 'block';
                msgBox.className = 'db-cp-apply-msg is-err';
                msgBox.textContent = 'Network error. Please try again.';
            })
            .finally(function () {
                submitBtn.disabled = false;
                submitBtn.innerHTML = origHtml;
            });
        });
    }
});
</script>
