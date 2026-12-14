<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<footer class="db-footer">
    <div class="db-container">
        <div class="db-footer-grid">
            <div>
                <a href="<?= site_url(); ?>" class="db-brand" style="background:#FFFFFF; padding:8px 14px; border-radius:10px; display:inline-flex; margin-bottom:14px;">
                    <img src="<?= e(dhanbooks_logo_url()); ?>" alt="DhanBooks — Powerful Accounting Platform" style="height:42px; width:auto; max-width:200px; border-radius:6px; border:0; object-fit:contain;">
                </a>
                <p style="font-size:0.9rem; color:rgba(255,255,255,0.72); max-width:340px; margin:10px 0 0;">
                    Dhan Books is a modern cloud accounting, invoicing, and business management platform built to simplify operations, accelerate collections, and unify customer relationships.
                </p>
                <div class="db-socials">
                    <a href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="https://twitter.com" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://www.facebook.com" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.youtube.com" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div>
                <h4>Solutions</h4>
                <ul>
                    <?php foreach (array_slice($solutions_catalog ?? [], 0, 6) as $sol) { ?>
                    <li><a href="<?= site_url('solutions/' . $sol['slug']); ?>"><?= e($sol['title']); ?></a></li>
                    <?php } ?>
                    <li><a href="<?= site_url('solutions'); ?>" style="color:#F5C443; font-weight:600;">Explore All Solutions &rarr;</a></li>
                </ul>
            </div>

            <div>
                <h4>Resources &amp; Plans</h4>
                <ul>
                    <li><a href="<?= site_url('pricing'); ?>">Pricing &amp; Packages</a></li>
                    <li><a href="<?= site_url('book-free-demo'); ?>" data-open-demo-modal="1">Book Free Demo</a></li>
                    <li><a href="<?= site_url('resources/blog'); ?>">Blog &amp; Insights</a></li>
                    <li><a href="<?= site_url('resources/knowledge-centre'); ?>">Knowledge Centre</a></li>
                    <li><a href="<?= site_url('resources/help-center'); ?>">Help Center</a></li>
                    <li><a href="<?= site_url('resources/free-business-tools'); ?>">Free Business Tools</a></li>
                    <li><a href="<?= site_url('resources/invoice-templates'); ?>">Invoice Templates (8 Layouts)</a></li>
                    <li><a href="<?= site_url('resources/faqs'); ?>">FAQs</a></li>
                    <li><a href="<?= site_url('resources/product-updates'); ?>">Product Updates</a></li>
                    <li><a href="<?= site_url('resources/webinars'); ?>">Webinars</a></li>
                    <li><a href="<?= site_url('channel-partner'); ?>">Channel Partner</a></li>
                    <li><a href="<?= site_url('partner/ca-partner'); ?>">CA Partner</a></li>
                    <li><a href="<?= site_url('partner/referral-partner'); ?>">Referral Partner</a></li>
                    <li><a href="<?= site_url('partner/technology-partner'); ?>">Technology Partner</a></li>
                    <li><a href="<?= site_url('partner/become-a-partner#become-a-partner'); ?>">Become a Partner</a></li>
                    <li><a href="<?= site_url('authentication/login'); ?>">Partner Login</a></li>
                    <li><a href="<?= admin_url('authentication'); ?>">Admin Login</a></li>
                    <li><a href="<?= site_url('authentication/login'); ?>">Client Portal Login</a></li>
                    <li><a href="<?= site_url('authentication/register'); ?>">Register Account</a></li>
                </ul>
            </div>

            <div>
                <h4>Company &amp; Contact</h4>
                <ul>
                    <li><i class="fa-solid fa-building" style="color:#F5C443; width:18px;"></i> DhanBooks Technologies Pvt. Ltd.</li>
                    <li><a href="mailto:support@dhanbooks.in"><i class="fa-regular fa-envelope" style="color:#F5C443; width:18px;"></i> support@dhanbooks.in</a></li>
                    <li><a href="<?= site_url('about-us'); ?>">About Us</a></li>
                    <li><a href="<?= site_url('about/our-mission-and-vision'); ?>">Our Mission &amp; Vision</a></li>
                    <li><a href="<?= site_url('about/leadership-team'); ?>">Leadership Team</a></li>
                    <li><a href="<?= site_url('about/careers'); ?>">Careers</a></li>
                    <li><a href="<?= site_url('about/news-and-media'); ?>">News &amp; Media</a></li>
                    <li><a href="<?= site_url('about/contact-us'); ?>">Contact Us</a></li>
                    <li style="margin-top:6px;"><a href="<?= site_url('privacy-policy'); ?>">Privacy Policy</a></li>
                    <li><a href="<?= site_url('terms-and-conditions'); ?>">Terms &amp; Conditions</a></li>
                    <li><a href="<?= site_url('refund-and-cancellation-policy'); ?>">Refund &amp; Cancellation Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="db-footer-bottom">
            <span>Copyright &copy; <?= date('Y'); ?> DhanBooks Technologies Private Limited. All rights reserved.</span>
            <span>Powered by Dhan Books Cloud Accounting &amp; Perfex CRM</span>
        </div>
    </div>
</footer>

<!-- Book Free Demo Modal -->
<div class="db-demo-modal-backdrop" id="dbDemoModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="dbDemoModalHeading">
    <div class="db-demo-modal-dialog">
        <div class="db-demo-modal-header">
            <div>
                <span class="db-demo-modal-eyebrow">Personalized 30-Min Live Walkthrough</span>
                <h2 id="dbDemoModalHeading">Book Your Free Dhan Books Demo</h2>
            </div>
            <button type="button" class="db-demo-modal-close" id="db-close-demo-modal" aria-label="Close Demo Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="db-demo-modal-body">
            <?php $this->load->view('website/partials/demo_booking_widget', ['widget_id' => 'db-demo-widget-modal']); ?>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/dhanbooks-website.js'); ?>?v=<?= @filemtime(FCPATH . 'assets/js/dhanbooks-website.js') ?: '2.1'; ?>"></script>
</body>
</html>
