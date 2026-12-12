<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI_dw           = &get_instance();
$csrfName        = $CI_dw->security->get_csrf_token_name();
$csrfHash        = $CI_dw->security->get_csrf_hash();
$timezones       = $demo_timezones ?? ['Asia/Kolkata' => 'Asia/Kolkata (IST, UTC+05:30)'];
$blockedDates    = $demo_blocked_dates ?? [];
$allowedWeekdays = $demo_allowed_weekdays ?? [1, 2, 3, 4, 5, 6];
$istToday        = (new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
$widgetId        = $widget_id ?? 'db-demo-widget-main';
?>
<div class="db-demo-widget"
     id="<?= e($widgetId); ?>"
     data-slots-url="<?= e(site_url('book-free-demo/slots')); ?>"
     data-submit-url="<?= e(site_url('book-free-demo/submit')); ?>"
     data-today-ist="<?= e($istToday); ?>"
     data-blocked-dates="<?= e(json_encode(array_values($blockedDates))); ?>"
     data-allowed-weekdays="<?= e(json_encode(array_values($allowedWeekdays))); ?>">

    <div class="db-demo-form-pane">
        <div class="db-demo-alert" role="alert" style="display:none;"></div>

        <form class="db-demo-form" novalidate>
            <input type="hidden" name="<?= e($csrfName); ?>" value="<?= e($csrfHash); ?>">
            <input type="hidden" name="demo_date" class="db-demo-date-input" value="">
            <input type="hidden" name="slot_id" class="db-demo-slot-input" value="">

            <div class="db-demo-layout">
                <!-- Left: Calendar & Time Slots -->
                <div class="db-demo-schedule-col">
                    <div class="db-demo-step-badge">1. Select Demo Date &amp; Time Slot</div>

                    <div class="db-demo-cal-card">
                        <div class="db-demo-cal-head">
                            <button type="button" class="db-cal-nav-btn" data-cal-nav="-1" aria-label="Previous Month">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <strong class="db-cal-month-label"></strong>
                            <button type="button" class="db-cal-nav-btn" data-cal-nav="1" aria-label="Next Month">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                        <div class="db-demo-cal-weekdays">
                            <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
                        </div>
                        <div class="db-demo-cal-days"></div>
                    </div>

                    <div class="db-demo-tz-row">
                        <label for="<?= e($widgetId); ?>-tz">Preferred Time Zone</label>
                        <select name="timezone" id="<?= e($widgetId); ?>-tz" class="db-demo-input db-demo-tz-select">
                            <?php foreach ($timezones as $tzKey => $tzLabel) { ?>
                            <option value="<?= e($tzKey); ?>" <?= $tzKey === 'Asia/Kolkata' ? 'selected' : ''; ?>>
                                <?= e($tzLabel); ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="db-demo-slots-wrap">
                        <div class="db-demo-slots-label">
                            <span>Available Time Slots</span>
                            <small class="db-demo-selected-date-text"></small>
                        </div>
                        <div class="db-demo-slots-grid"></div>
                    </div>
                </div>

                <!-- Right: Customer Information -->
                <div class="db-demo-fields-col">
                    <div class="db-demo-step-badge">2. Enter Your Business Details</div>

                    <div class="db-demo-fields-grid">
                        <div class="db-demo-field">
                            <label>Full Name <span class="req">*</span></label>
                            <input type="text" name="full_name" class="db-demo-input" placeholder="e.g. Rajesh Sharma" required>
                        </div>
                        <div class="db-demo-field">
                            <label>Mobile Number <span class="req">*</span></label>
                            <input type="tel" name="mobile_number" class="db-demo-input" placeholder="+91 98765 43210" required>
                        </div>
                        <div class="db-demo-field">
                            <label>Email Address <span class="req">*</span></label>
                            <input type="email" name="email" class="db-demo-input" placeholder="rajesh@company.in" required>
                        </div>
                        <div class="db-demo-field">
                            <label>Company / Business Name <span class="req">*</span></label>
                            <input type="text" name="company_name" class="db-demo-input" placeholder="e.g. Sharma Traders Pvt. Ltd." required>
                        </div>
                        <div class="db-demo-field">
                            <label>Business Type <span class="req">*</span></label>
                            <select name="business_type" class="db-demo-input" required>
                                <option value="">Select Business Type</option>
                                <option value="Retail / Wholesale Shop">Retail / Wholesale Shop</option>
                                <option value="Trading & Distribution">Trading &amp; Distribution</option>
                                <option value="Manufacturing">Manufacturing</option>
                                <option value="Services & Agency">Services &amp; Agency</option>
                                <option value="MSME / Startup">MSME / Startup</option>
                                <option value="CA / Accounting Firm">CA / Accounting Firm</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="db-demo-field">
                            <label>Number of Employees <small>(optional)</small></label>
                            <select name="employees_count" class="db-demo-input">
                                <option value="">Prefer not to say</option>
                                <option value="1-5">1 - 5</option>
                                <option value="6-20">6 - 20</option>
                                <option value="21-50">21 - 50</option>
                                <option value="51-200">51 - 200</option>
                                <option value="200+">200+</option>
                            </select>
                        </div>
                    </div>

                    <div class="db-demo-field" style="margin-top:12px;">
                        <label>Additional Requirements <small>(optional)</small></label>
                        <textarea name="requirements" rows="3" class="db-demo-input" placeholder="Share any specific workflows (GST billing, multi-warehouse inventory, e-Invoicing, team roles, etc.)"></textarea>
                    </div>

                    <div class="db-demo-submit-bar">
                        <button type="submit" class="db-btn db-btn-primary db-demo-submit-btn" style="width:100%; justify-content:center; padding:14px 20px;">
                            <i class="fa-regular fa-calendar-check"></i> Confirm Free Demo Booking
                        </button>
                        <p class="db-demo-footnote">
                            <i class="fa-solid fa-shield-halved" style="color:#0D9488;"></i>
                            100% free 1-on-1 live walkthrough. Need to modify an existing booking?
                            <a href="<?= site_url('book-free-demo/manage'); ?>" style="color:#0B3558; font-weight:700;">Reschedule or Cancel</a>
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Confirmation View -->
    <div class="db-demo-confirm-pane" style="display:none;">
        <div class="db-demo-confirm-box">
            <div class="db-demo-confirm-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3>Your Free CRM Demo has been successfully booked!</h3>
            <p class="db-demo-confirm-sub">Our team will connect with you at your scheduled time.</p>

            <div class="db-demo-confirm-details">
                <div><span>Your Demo Date</span><strong data-confirm-field="demo_date"></strong></div>
                <div><span>Your Demo Time</span><strong data-confirm-field="slot_label"></strong></div>
                <div><span>Booking ID</span><strong data-confirm-field="booking_code"></strong></div>
                <div><span>Status</span><strong data-confirm-field="status"></strong></div>
            </div>

            <div class="db-demo-confirm-actions">
                <a href="#" class="db-btn db-btn-outline db-demo-manage-link">
                    <i class="fa-regular fa-calendar"></i> Reschedule / Cancel Booking
                </a>
                <button type="button" class="db-btn db-btn-gold db-demo-book-another">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
