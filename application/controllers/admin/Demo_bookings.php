<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Admin Demo Booking Management, Slot Configuration, Blocked Dates & Sales Rep Assignment.
 */
class Demo_bookings extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        if (function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant()) {
            access_denied('Demo Bookings');
        }
        if (!is_admin() && staff_cant('view', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        $this->load->model('dhanbooks_demo_model');
        $this->load->model('staff_model');
    }

    /**
     * Render Demo Bookings Management dashboard & configuration.
     *
     * @return void
     */
    public function index()
    {
        $scope  = trim((string) $this->input->get('scope', true));
        $status = trim((string) $this->input->get('status', true));
        $q      = trim((string) $this->input->get('q', true));

        $allBookings = $this->dhanbooks_demo_model->get_bookings([]);
        $stats = ['total' => count($allBookings), 'upcoming' => 0, 'pending' => 0, 'completed' => 0];
        $today = (new DateTimeImmutable('today', new DateTimeZone(Dhanbooks_demo_model::DEFAULT_TIMEZONE)))->format('Y-m-d');
        foreach ($allBookings as $b) {
            if ($b->status === 'Pending') {
                $stats['pending']++;
            }
            if ($b->status === 'Completed') {
                $stats['completed']++;
            }
            if ($b->demo_date >= $today && in_array($b->status, ['Pending', 'Confirmed', 'Rescheduled'], true)) {
                $stats['upcoming']++;
            }
        }

        $data['title']          = 'Demo Booking Management';
        $data['bookings']       = $this->dhanbooks_demo_model->get_bookings(['scope' => $scope, 'status' => $status, 'q' => $q]);
        $data['slots']          = $this->dhanbooks_demo_model->get_time_slots(false);
        $data['blocked_dates']  = $this->dhanbooks_demo_model->get_blocked_dates(false);
        $data['staff_members']  = $this->staff_model->get('', ['active' => 1]);
        $data['statuses']       = Dhanbooks_demo_model::STATUSES;
        $data['stats']          = $stats;
        $data['filter_scope']   = $scope;
        $data['filter_status']  = $status;
        $data['filter_q']       = $q;
        $data['manual_approval'] = get_option('dhanbooks_demo_manual_approval') == '1';
        $data['allowed_weekdays'] = $this->dhanbooks_demo_model->get_allowed_weekdays();
        $data['notify_email']   = get_option('dhanbooks_demo_notify_email');
        $data['whatsapp_webhook'] = get_option('dhanbooks_demo_whatsapp_webhook');

        $this->load->view('admin/demo_bookings/manage', $data);
    }

    /**
     * Update booking status, assigned sales rep, or admin notes.
     *
     * @return void
     */
    public function update_booking()
    {
        if (!is_admin() && staff_cant('edit', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        if ($this->input->post()) {
            $id         = (int) $this->input->post('id');
            $status     = trim((string) $this->input->post('status', true));
            $assigned   = $this->input->post('assigned_staff_id') ? (int) $this->input->post('assigned_staff_id') : null;
            $notes      = $this->input->post('admin_notes', true);

            if ($this->dhanbooks_demo_model->admin_update_booking($id, $status, $assigned, $notes)) {
                set_alert('success', 'Demo booking updated successfully.');
            } else {
                set_alert('danger', 'Unable to update booking.');
            }
        }
        redirect(admin_url('demo_bookings'));
    }

    /**
     * Admin reschedule booking.
     *
     * @return void
     */
    public function reschedule()
    {
        if (!is_admin() && staff_cant('edit', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        if ($this->input->post()) {
            $id     = (int) $this->input->post('id');
            $date   = trim((string) $this->input->post('demo_date', true));
            $slotId = (int) $this->input->post('slot_id');
            $res    = $this->dhanbooks_demo_model->reschedule_booking($id, $date, $slotId, null, 'admin');
            set_alert($res['success'] ? 'success' : 'danger', $res['message']);
        }
        redirect(admin_url('demo_bookings'));
    }

    /**
     * Quick cancel booking.
     *
     * @param int $id
     * @return void
     */
    public function cancel($id)
    {
        if (!is_admin() && staff_cant('delete', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        $res = $this->dhanbooks_demo_model->cancel_booking((int) $id, 'Cancelled by Admin');
        set_alert($res['success'] ? 'success' : 'danger', $res['message']);
        redirect(admin_url('demo_bookings'));
    }

    /**
     * Add or update a demo time slot.
     *
     * @return void
     */
    public function save_slot()
    {
        if (!is_admin() && staff_cant('edit', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        if ($this->input->post()) {
            $id = $this->input->post('id') ? (int) $this->input->post('id') : null;
            $this->dhanbooks_demo_model->save_time_slot([
                'slot_label'   => $this->input->post('slot_label', true),
                'start_time'   => $this->input->post('start_time', true),
                'end_time'     => $this->input->post('end_time', true),
                'max_bookings' => $this->input->post('max_bookings', true),
                'is_active'    => $this->input->post('is_active') ? 1 : 0,
                'sort_order'   => $this->input->post('sort_order', true),
            ], $id);
            set_alert('success', 'Demo time slot saved.');
        }
        redirect(admin_url('demo_bookings?tab=slots'));
    }

    /**
     * Delete or deactivate a demo time slot.
     *
     * @param int $id
     * @return void
     */
    public function delete_slot($id)
    {
        if (!is_admin() && staff_cant('delete', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        $this->dhanbooks_demo_model->delete_time_slot((int) $id);
        set_alert('success', 'Time slot removed.');
        redirect(admin_url('demo_bookings?tab=slots'));
    }

    /**
     * Block an unavailable calendar date.
     *
     * @return void
     */
    public function block_date()
    {
        if (!is_admin() && staff_cant('edit', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        if ($this->input->post()) {
            $date   = trim((string) $this->input->post('blocked_date', true));
            $reason = trim((string) $this->input->post('reason', true));
            if ($this->dhanbooks_demo_model->block_date($date, $reason, get_staff_user_id())) {
                set_alert('success', "Date {$date} blocked for demo bookings.");
            } else {
                set_alert('danger', 'Invalid date format.');
            }
        }
        redirect(admin_url('demo_bookings?tab=settings'));
    }

    /**
     * Unblock a date.
     *
     * @param int $id
     * @return void
     */
    public function unblock_date($id)
    {
        if (!is_admin() && staff_cant('edit', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        $this->dhanbooks_demo_model->unblock_date((int) $id);
        set_alert('success', 'Blocked date removed.');
        redirect(admin_url('demo_bookings?tab=settings'));
    }

    /**
     * Save global demo booking rules & notifications.
     *
     * @return void
     */
    public function save_settings()
    {
        if (!is_admin() && staff_cant('edit', 'demo_bookings')) {
            access_denied('Demo Bookings');
        }
        if ($this->input->post()) {
            $manual   = $this->input->post('manual_approval') ? '1' : '0';
            $weekdays = implode(',', array_map('intval', (array) ($this->input->post('allowed_weekdays') ?: [1, 2, 3, 4, 5, 6])));
            $notify   = trim((string) $this->input->post('notify_email', true));
            $webhook  = trim((string) $this->input->post('whatsapp_webhook', true));

            $saveOpt = function ($name, $val) {
                if (get_option($name) === '') {
                    add_option($name, $val);
                } else {
                    update_option($name, $val);
                }
            };
            $saveOpt('dhanbooks_demo_manual_approval', $manual);
            $saveOpt('dhanbooks_demo_allowed_weekdays', $weekdays);
            $saveOpt('dhanbooks_demo_notify_email', $notify);
            $saveOpt('dhanbooks_demo_whatsapp_webhook', $webhook);

            set_alert('success', 'Demo booking settings saved.');
        }
        redirect(admin_url('demo_bookings?tab=settings'));
    }
}
