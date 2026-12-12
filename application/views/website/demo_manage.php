<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$CI_dm    = &get_instance();
$csrfName = $CI_dm->security->get_csrf_token_name();
$csrfHash = $CI_dm->security->get_csrf_hash();
$istToday = (new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
?>
<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> &rsaquo;
            <a href="<?= site_url('book-free-demo'); ?>">Book Free Demo</a> &rsaquo;
            <span>Manage Booking</span>
        </div>
        <h1>Manage Your Free Demo Booking</h1>
        <p>View your scheduled demo details, reschedule to a different date/slot, or cancel your booking.</p>
    </div>
</section>

<section class="db-section db-section-alt">
    <div class="db-container" style="max-width:860px;">
        <?php if (!empty($error_msg)) { ?>
        <div class="db-card" style="border-left:4px solid #DC2626; margin-bottom:20px; padding:16px 20px; color:#991B1B;">
            <i class="fa-solid fa-circle-exclamation"></i> <?= e($error_msg); ?>
        </div>
        <?php } ?>

        <?php if (!$booking) { ?>
        <div class="db-card" style="padding:28px;">
            <h3 style="margin-top:0;">Find Your Booking</h3>
            <p style="color:#64748B;">Enter the Booking ID and Email Address used when booking your demo.</p>
            <form method="get" action="<?= site_url('book-free-demo/manage'); ?>" style="display:grid; gap:14px; max-width:480px;">
                <div class="db-demo-field">
                    <label>Booking ID</label>
                    <input type="text" name="code" class="db-demo-input" value="<?= e($lookup_code ?? ''); ?>" placeholder="e.g. DB-DEMO-20261215-A1B2" required>
                </div>
                <div class="db-demo-field">
                    <label>Email Address</label>
                    <input type="email" name="email" class="db-demo-input" value="<?= e($lookup_email ?? ''); ?>" placeholder="you@company.in" required>
                </div>
                <button type="submit" class="db-btn db-btn-primary">Find Booking</button>
            </form>
        </div>
        <?php } else { ?>
        <div class="db-card" style="padding:28px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
                <div>
                    <span class="db-pill db-pill-blue">Booking ID: <?= e($booking->booking_code); ?></span>
                    <h2 style="margin:8px 0 0;"><?= e($booking->company_name); ?></h2>
                </div>
                <span class="db-pill <?= $booking->status === 'Cancelled' ? 'db-pill-gold' : 'db-pill-green'; ?>" style="font-size:0.9rem; padding:6px 14px;">
                    Status: <?= e($booking->status); ?>
                </span>
            </div>

            <div class="db-demo-confirm-details" style="margin-bottom:22px;">
                <div><span>Customer</span><strong><?= e($booking->full_name); ?></strong></div>
                <div><span>Scheduled Date</span><strong><?= e($booking->demo_date); ?></strong></div>
                <div><span>Time Slot</span><strong><?= e($booking->slot_label); ?></strong></div>
                <div><span>Time Zone</span><strong><?= e($booking->timezone); ?></strong></div>
            </div>

            <div id="db-manage-msg" style="display:none; margin-bottom:16px;"></div>

            <?php if (!in_array($booking->status, ['Cancelled', 'Completed'], true)) { ?>
            <hr style="border:0; border-top:1px solid #E2E8F0; margin:20px 0;">
            <h3 style="margin-top:0;">Reschedule Demo</h3>
            <form id="db-reschedule-form" style="display:grid; gap:14px;">
                <input type="hidden" name="<?= e($csrfName); ?>" value="<?= e($csrfHash); ?>">
                <input type="hidden" name="booking_code" value="<?= e($booking->booking_code); ?>">
                <input type="hidden" name="manage_token" value="<?= e($booking->manage_token); ?>">

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
                    <div class="db-demo-field">
                        <label>New Date</label>
                        <input type="date" name="demo_date" id="db-resched-date" class="db-demo-input" min="<?= e($istToday); ?>" value="<?= e($booking->demo_date >= $istToday ? $booking->demo_date : $istToday); ?>" required>
                    </div>
                    <div class="db-demo-field">
                        <label>Time Zone</label>
                        <select name="timezone" id="db-resched-tz" class="db-demo-input">
                            <?php foreach (($demo_timezones ?? []) as $k => $lbl) { ?>
                            <option value="<?= e($k); ?>" <?= $k === $booking->timezone ? 'selected' : ''; ?>><?= e($lbl); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="db-demo-field">
                        <label>Available Slot</label>
                        <select name="slot_id" id="db-resched-slot" class="db-demo-input" required></select>
                    </div>
                </div>

                <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:6px;">
                    <button type="submit" class="db-btn db-btn-primary">Confirm Reschedule</button>
                    <button type="button" id="db-cancel-booking-btn" class="db-btn db-btn-outline" style="border-color:#DC2626; color:#DC2626;">Cancel Booking</button>
                </div>
            </form>
            <?php } ?>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dateEl = document.getElementById('db-resched-date');
            var tzEl   = document.getElementById('db-resched-tz');
            var slotEl = document.getElementById('db-resched-slot');
            var msgEl  = document.getElementById('db-manage-msg');
            if (!dateEl || !slotEl) return;

            function loadSlots() {
                fetch('<?= e(site_url('book-free-demo/slots')); ?>?date=' + encodeURIComponent(dateEl.value) + '&timezone=' + encodeURIComponent(tzEl.value) + '&exclude_id=<?= (int) $booking->id; ?>')
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        slotEl.innerHTML = '';
                        if (!res.date_valid) {
                            var opt = document.createElement('option');
                            opt.value = '';
                            opt.textContent = res.date_message || 'Date unavailable';
                            slotEl.appendChild(opt);
                            return;
                        }
                        (res.slots || []).forEach(function (s) {
                            var opt = document.createElement('option');
                            opt.value = s.id;
                            opt.disabled = !s.available;
                            opt.textContent = s.display_label + (!s.available ? ' (' + s.status_text + ')' : '');
                            slotEl.appendChild(opt);
                        });
                    });
            }
            dateEl.addEventListener('change', loadSlots);
            tzEl.addEventListener('change', loadSlots);
            loadSlots();

            var form = document.getElementById('db-reschedule-form');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                fetch('<?= e(site_url('book-free-demo/reschedule')); ?>', {
                    method: 'POST',
                    body: new FormData(form)
                }).then(function (r) { return r.json(); }).then(function (res) {
                    msgEl.style.display = 'block';
                    msgEl.className = 'db-demo-alert ' + (res.success ? 'is-success' : 'is-error');
                    msgEl.textContent = res.message || '';
                    if (res.success) setTimeout(function () { window.location.reload(); }, 900);
                });
            });

            var cancelBtn = document.getElementById('db-cancel-booking-btn');
            cancelBtn.addEventListener('click', function () {
                if (!confirm('Are you sure you want to cancel this demo booking?')) return;
                var fd = new FormData(form);
                fd.append('reason', 'Cancelled by customer');
                fetch('<?= e(site_url('book-free-demo/cancel')); ?>', {
                    method: 'POST',
                    body: fd
                }).then(function (r) { return r.json(); }).then(function (res) {
                    msgEl.style.display = 'block';
                    msgEl.className = 'db-demo-alert ' + (res.success ? 'is-success' : 'is-error');
                    msgEl.textContent = res.message || '';
                    if (res.success) setTimeout(function () { window.location.reload(); }, 900);
                });
            });
        });
        </script>
        <?php } ?>
    </div>
</section>
