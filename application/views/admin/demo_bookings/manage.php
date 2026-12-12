<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$activeTab = $this->input->get('tab', true) ?: 'bookings';
$staffMap  = [];
foreach ($staff_members as $st) {
    $staffMap[(int) $st['staffid']] = $st['firstname'] . ' ' . $st['lastname'];
}
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-flex tw-flex-wrap tw-justify-between tw-items-center tw-gap-3 tw-mb-4">
                    <div>
                        <h4 class="tw-my-0 tw-font-bold tw-text-lg text-primary">
                            <i class="fa-regular fa-calendar-check tw-mr-1"></i>
                            Demo Booking Management
                        </h4>
                        <p class="text-muted tw-mb-0" style="font-size:13px;">
                            Manage scheduled CRM demos, assign sales reps, configure IST time slots, capacity, and blocked dates.
                        </p>
                    </div>
                    <a href="<?= site_url('book-free-demo'); ?>" target="_blank" class="btn btn-default btn-sm">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Public Demo Page
                    </a>
                </div>

                <!-- Summary Stats -->
                <div class="row tw-mb-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s"><div class="panel-body">
                            <span class="text-muted tw-text-xs tw-uppercase tw-font-semibold">Total Bookings</span>
                            <h3 class="tw-mt-1 tw-mb-0 tw-font-bold"><?= (int) $stats['total']; ?></h3>
                        </div></div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s"><div class="panel-body">
                            <span class="text-muted tw-text-xs tw-uppercase tw-font-semibold">Upcoming Demos</span>
                            <h3 class="tw-mt-1 tw-mb-0 tw-font-bold text-primary"><?= (int) $stats['upcoming']; ?></h3>
                        </div></div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s"><div class="panel-body">
                            <span class="text-muted tw-text-xs tw-uppercase tw-font-semibold">Pending Approval</span>
                            <h3 class="tw-mt-1 tw-mb-0 tw-font-bold text-warning"><?= (int) $stats['pending']; ?></h3>
                        </div></div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="panel_s"><div class="panel-body">
                            <span class="text-muted tw-text-xs tw-uppercase tw-font-semibold">Completed Demos</span>
                            <h3 class="tw-mt-1 tw-mb-0 tw-font-bold text-success"><?= (int) $stats['completed']; ?></h3>
                        </div></div>
                    </div>
                </div>

                <div class="panel_s">
                    <div class="panel-body">
                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" class="<?= $activeTab === 'bookings' ? 'active' : ''; ?>">
                                <a href="#tab_demo_bookings" role="tab" data-toggle="tab">Demo Bookings</a>
                            </li>
                            <li role="presentation" class="<?= $activeTab === 'slots' ? 'active' : ''; ?>">
                                <a href="#tab_demo_slots" role="tab" data-toggle="tab">Time Slots &amp; Capacity</a>
                            </li>
                            <li role="presentation" class="<?= $activeTab === 'settings' ? 'active' : ''; ?>">
                                <a href="#tab_demo_settings" role="tab" data-toggle="tab">Blocked Dates &amp; Rules</a>
                            </li>
                        </ul>

                        <div class="tab-content tw-mt-4">
                            <!-- TAB 1: Bookings -->
                            <div role="tabpanel" class="tab-pane <?= $activeTab === 'bookings' ? 'active' : ''; ?>" id="tab_demo_bookings">
                                <form method="get" class="form-inline tw-mb-4" style="display:flex; gap:10px; flex-wrap:wrap;">
                                    <select name="scope" class="form-control input-sm">
                                        <option value="">All Dates</option>
                                        <option value="upcoming" <?= $filter_scope === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                        <option value="completed" <?= $filter_scope === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                    <select name="status" class="form-control input-sm">
                                        <option value="">All Statuses</option>
                                        <?php foreach ($statuses as $st) { ?>
                                        <option value="<?= e($st); ?>" <?= $filter_status === $st ? 'selected' : ''; ?>><?= e($st); ?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="text" name="q" class="form-control input-sm" value="<?= e($filter_q); ?>" placeholder="Search Booking ID, name, email, company">
                                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                    <a href="<?= admin_url('demo_bookings'); ?>" class="btn btn-default btn-sm">Reset</a>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped dt-table">
                                        <thead>
                                            <tr>
                                                <th>Booking ID</th>
                                                <th>Customer &amp; Company</th>
                                                <th>Schedule</th>
                                                <th>Assigned Rep</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($bookings as $b) {
                                                $sClass = 'label-info';
                                                if ($b->status === 'Confirmed' || $b->status === 'Completed') $sClass = 'label-success';
                                                elseif ($b->status === 'Pending' || $b->status === 'Rescheduled') $sClass = 'label-warning';
                                                elseif ($b->status === 'Cancelled' || $b->status === 'No Show') $sClass = 'label-danger';
                                            ?>
                                            <tr>
                                                <td>
                                                    <strong><?= e($b->booking_code); ?></strong>
                                                    <small class="text-muted tw-block"><?= e($b->created_at); ?> UTC</small>
                                                </td>
                                                <td>
                                                    <strong><?= e($b->full_name); ?></strong> &bull; <?= e($b->company_name); ?>
                                                    <small class="text-muted tw-block"><?= e($b->mobile_number); ?> &bull; <?= e($b->email); ?></small>
                                                    <small class="text-muted tw-block"><?= e($b->business_type); ?><?= $b->employees_count ? ' (' . e($b->employees_count) . ' emp)' : ''; ?></small>
                                                </td>
                                                <td>
                                                    <strong><?= e($b->demo_date); ?></strong>
                                                    <span class="tw-block"><?= e($b->slot_label); ?></span>
                                                    <small class="text-muted"><?= e($b->timezone); ?></small>
                                                </td>
                                                <td>
                                                    <?= !empty($b->assigned_staff_id) && isset($staffMap[(int) $b->assigned_staff_id])
                                                        ? e($staffMap[(int) $b->assigned_staff_id])
                                                        : '<span class="text-muted">Unassigned</span>'; ?>
                                                </td>
                                                <td><span class="label <?= $sClass; ?>"><?= e($b->status); ?></span></td>
                                                <td>
                                                    <button type="button" class="btn btn-default btn-xs"
                                                        onclick='dbOpenManageBooking(<?= json_encode($b); ?>)'>
                                                        <i class="fa-solid fa-sliders"></i> Manage
                                                    </button>
                                                    <button type="button" class="btn btn-info btn-xs"
                                                        onclick='dbOpenReschedBooking(<?= json_encode($b); ?>)'>
                                                        <i class="fa-regular fa-calendar"></i> Reschedule
                                                    </button>
                                                    <?php if ($b->status !== 'Cancelled') { ?>
                                                    <a href="<?= admin_url('demo_bookings/cancel/' . (int) $b->id); ?>"
                                                       class="btn btn-danger btn-xs _delete">Cancel</a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- TAB 2: Time Slots -->
                            <div role="tabpanel" class="tab-pane <?= $activeTab === 'slots' ? 'active' : ''; ?>" id="tab_demo_slots">
                                <div class="row">
                                    <div class="col-md-7">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Label</th>
                                                    <th>IST Window</th>
                                                    <th>Max Bookings</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($slots as $s) { ?>
                                                <tr>
                                                    <td><strong><?= e($s->slot_label); ?></strong></td>
                                                    <td><?= e(substr($s->start_time, 0, 5)); ?> - <?= e(substr($s->end_time, 0, 5)); ?></td>
                                                    <td><span class="badge"><?= (int) $s->max_bookings; ?></span></td>
                                                    <td>
                                                        <span class="label <?= $s->is_active ? 'label-success' : 'label-default'; ?>">
                                                            <?= $s->is_active ? 'Active' : 'Disabled'; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-default btn-xs"
                                                            onclick='dbEditSlot(<?= json_encode($s); ?>)'>Edit</button>
                                                        <a href="<?= admin_url('demo_bookings/delete_slot/' . (int) $s->id); ?>"
                                                           class="btn btn-danger btn-xs _delete">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-5">
                                        <div style="border:1px solid #E2E8F0; border-radius:10px; padding:18px; background:#F8FAFC;">
                                            <h4 class="tw-mt-0" id="slot_form_title">Add / Edit Time Slot (IST)</h4>
                                            <?= form_open(admin_url('demo_bookings/save_slot')); ?>
                                                <input type="hidden" name="id" id="slot_id" value="">
                                                <div class="form-group">
                                                    <label>Display Label (optional)</label>
                                                    <input type="text" name="slot_label" id="slot_label" class="form-control" placeholder="e.g. 10:00 AM – 10:30 AM">
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>Start Time</label>
                                                            <input type="time" name="start_time" id="slot_start" class="form-control" value="10:00" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>End Time</label>
                                                            <input type="time" name="end_time" id="slot_end" class="form-control" value="10:30" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>Max Bookings / Slot</label>
                                                            <input type="number" min="1" name="max_bookings" id="slot_max" class="form-control" value="1" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-6">
                                                        <div class="form-group">
                                                            <label>Sort Order</label>
                                                            <input type="number" name="sort_order" id="slot_order" class="form-control" value="10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="checkbox checkbox-primary">
                                                    <input type="checkbox" name="is_active" id="slot_active" value="1" checked>
                                                    <label for="slot_active">Active</label>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Save Time Slot</button>
                                            <?= form_close(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 3: Blocked Dates & Rules -->
                            <div role="tabpanel" class="tab-pane <?= $activeTab === 'settings' ? 'active' : ''; ?>" id="tab_demo_settings">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4>Block Unavailable Dates</h4>
                                        <?= form_open(admin_url('demo_bookings/block_date'), ['class' => 'form-inline tw-mb-4']); ?>
                                            <input type="date" name="blocked_date" class="form-control" required>
                                            <input type="text" name="reason" class="form-control" placeholder="Holiday / Maintenance reason">
                                            <button type="submit" class="btn btn-warning">Block Date</button>
                                        <?= form_close(); ?>

                                        <table class="table table-bordered">
                                            <thead><tr><th>Date</th><th>Reason</th><th>Action</th></tr></thead>
                                            <tbody>
                                                <?php if (empty($blocked_dates)) { ?>
                                                <tr><td colspan="3" class="text-muted">No dates currently blocked.</td></tr>
                                                <?php } ?>
                                                <?php foreach ($blocked_dates as $bd) { ?>
                                                <tr>
                                                    <td><strong><?= e($bd->blocked_date); ?></strong></td>
                                                    <td><?= e($bd->reason ?: '-'); ?></td>
                                                    <td><a href="<?= admin_url('demo_bookings/unblock_date/' . (int) $bd->id); ?>" class="btn btn-default btn-xs">Unblock</a></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h4>Booking Rules &amp; Integrations</h4>
                                        <?= form_open(admin_url('demo_bookings/save_settings')); ?>
                                            <div class="checkbox checkbox-primary">
                                                <input type="checkbox" name="manual_approval" id="manual_approval" value="1" <?= $manual_approval ? 'checked' : ''; ?>>
                                                <label for="manual_approval">Require Manual Admin Approval (new bookings start as <strong>Pending</strong>)</label>
                                            </div>
                                            <div class="form-group tw-mt-3">
                                                <label>Allowed Business Days (IST)</label>
                                                <div>
                                                    <?php
                                                    $dayNames = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
                                                    foreach ($dayNames as $dNum => $dLbl) { ?>
                                                    <label class="checkbox-inline">
                                                        <input type="checkbox" name="allowed_weekdays[]" value="<?= $dNum; ?>" <?= in_array($dNum, $allowed_weekdays, true) ? 'checked' : ''; ?>> <?= $dLbl; ?>
                                                    </label>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Admin / Sales Alert Email</label>
                                                <input type="email" name="notify_email" class="form-control" value="<?= e($notify_email); ?>" placeholder="sales@dhanbooks.in">
                                            </div>
                                            <div class="form-group">
                                                <label>SMS / WhatsApp Webhook URL (Optional Integration)</label>
                                                <input type="url" name="whatsapp_webhook" class="form-control" value="<?= e($whatsapp_webhook); ?>" placeholder="https://api.provider.com/webhook">
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save Settings</button>
                                        <?= form_close(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Manage Booking Modal -->
<div class="modal fade" id="dbManageBookingModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <?= form_open(admin_url('demo_bookings/update_booking')); ?>
        <input type="hidden" name="id" id="mb_id" value="">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Manage Demo Booking <span id="mb_code"></span></h4>
            </div>
            <div class="modal-body">
                <p id="mb_customer_info" class="text-muted"></p>
                <p id="mb_requirements" style="background:#F8FAFC; padding:10px; border-radius:8px; font-size:13px;"></p>
                <div class="form-group">
                    <label>Booking Status</label>
                    <select name="status" id="mb_status" class="form-control">
                        <?php foreach ($statuses as $st) { ?>
                        <option value="<?= e($st); ?>"><?= e($st); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Assign Sales Representative</label>
                    <select name="assigned_staff_id" id="mb_staff" class="form-control">
                        <option value="">-- Unassigned --</option>
                        <?php foreach ($staff_members as $st) { ?>
                        <option value="<?= (int) $st['staffid']; ?>"><?= e($st['firstname'] . ' ' . $st['lastname']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Admin Notes</label>
                    <textarea name="admin_notes" id="mb_notes" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Update Booking</button>
            </div>
        </div>
        <?= form_close(); ?>
    </div>
</div>

<!-- Reschedule Booking Modal -->
<div class="modal fade" id="dbReschedBookingModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <?= form_open(admin_url('demo_bookings/reschedule')); ?>
        <input type="hidden" name="id" id="rb_id" value="">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Reschedule Demo <span id="rb_code"></span></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>New Demo Date</label>
                    <input type="date" name="demo_date" id="rb_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Time Slot (IST)</label>
                    <select name="slot_id" id="rb_slot" class="form-control" required>
                        <?php foreach ($slots as $s) { ?>
                        <option value="<?= (int) $s->id; ?>"><?= e($s->slot_label); ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Confirm Reschedule</button>
            </div>
        </div>
        <?= form_close(); ?>
    </div>
</div>

<?php init_tail(); ?>
<script>
function dbOpenManageBooking(b) {
    $('#mb_id').val(b.id);
    $('#mb_code').text('(' + b.booking_code + ')');
    $('#mb_customer_info').text(b.full_name + ' • ' + b.company_name + ' • ' + b.email + ' • ' + b.mobile_number);
    $('#mb_requirements').text(b.requirements ? ('Requirements: ' + b.requirements) : 'No additional requirements provided.');
    $('#mb_status').val(b.status);
    $('#mb_staff').val(b.assigned_staff_id || '');
    $('#mb_notes').val(b.admin_notes || '');
    $('#dbManageBookingModal').modal('show');
}
function dbOpenReschedBooking(b) {
    $('#rb_id').val(b.id);
    $('#rb_code').text('(' + b.booking_code + ')');
    $('#rb_date').val(b.demo_date);
    $('#rb_slot').val(b.slot_id);
    $('#dbReschedBookingModal').modal('show');
}
function dbEditSlot(s) {
    $('#slot_form_title').text('Edit Time Slot #' + s.id);
    $('#slot_id').val(s.id);
    $('#slot_label').val(s.slot_label);
    $('#slot_start').val((s.start_time || '').substring(0, 5));
    $('#slot_end').val((s.end_time || '').substring(0, 5));
    $('#slot_max').val(s.max_bookings);
    $('#slot_order').val(s.sort_order);
    $('#slot_active').prop('checked', parseInt(s.is_active, 10) === 1);
}
</script>
</body>
</html>
