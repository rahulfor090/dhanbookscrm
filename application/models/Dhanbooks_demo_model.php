<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Book Free Demo Scheduling, Time-Slot Concurrency, Timezone Normalization & Admin Management Model.
 */
class Dhanbooks_demo_model extends App_Model
{
    const DEFAULT_TIMEZONE = 'Asia/Kolkata';

    const STATUSES = [
        'Pending',
        'Confirmed',
        'Completed',
        'Cancelled',
        'Rescheduled',
        'No Show',
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get PDO connection to master DB (demo bookings live centrally on master).
     *
     * @return PDO
     */
    private function get_master_pdo()
    {
        if (function_exists('perfex_saas_get_pdo_conn') && function_exists('perfex_saas_master_dsn')) {
            $pdo = perfex_saas_get_pdo_conn(perfex_saas_master_dsn(), true);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            return $pdo;
        }

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            APP_DB_HOSTNAME_DEFAULT,
            APP_DB_NAME_DEFAULT,
            APP_DB_CHARSET
        );

        return new PDO($dsn, APP_DB_USERNAME_DEFAULT, APP_DB_PASSWORD_DEFAULT, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ]);
    }

    /**
     * Master DB prefix.
     *
     * @return string
     */
    private function get_master_prefix()
    {
        $prefix = function_exists('perfex_saas_master_db_prefix')
            ? perfex_saas_master_db_prefix()
            : (defined('APP_DB_PREFIX') ? APP_DB_PREFIX : 'tbl');

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $prefix)) {
            $prefix = 'tbl';
        }

        return $prefix;
    }

    /**
     * Ensure demo booking tables exist and seed initial configurable time slots.
     *
     * @return void
     */
    public function ensure_tables()
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }

        $pdo     = $this->get_master_pdo();
        $prefix  = $this->get_master_prefix();
        $charset = defined('APP_DB_CHARSET') ? APP_DB_CHARSET : 'utf8mb4';
        $collate = defined('APP_DB_COLLATION') ? APP_DB_COLLATION : 'utf8mb4_unicode_ci';

        $slotsTable   = $prefix . 'dhanbooks_demo_time_slots';
        $blockedTable = $prefix . 'dhanbooks_demo_blocked_dates';
        $bookingsTable = $prefix . 'dhanbooks_demo_bookings';

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$slotsTable}` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `slot_label` VARCHAR(100) NOT NULL,
            `start_time` TIME NOT NULL,
            `end_time` TIME NOT NULL,
            `max_bookings` INT UNSIGNED NOT NULL DEFAULT 1,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_active_sort` (`is_active`, `sort_order`, `start_time`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$blockedTable}` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `blocked_date` DATE NOT NULL,
            `reason` VARCHAR(255) NULL DEFAULT NULL,
            `created_by` INT UNSIGNED NULL DEFAULT NULL,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_blocked_date` (`blocked_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$bookingsTable}` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `booking_code` VARCHAR(32) NOT NULL,
            `full_name` VARCHAR(150) NOT NULL,
            `mobile_number` VARCHAR(30) NOT NULL,
            `email` VARCHAR(150) NOT NULL,
            `company_name` VARCHAR(200) NOT NULL,
            `business_type` VARCHAR(100) NOT NULL,
            `employees_count` VARCHAR(50) NULL DEFAULT NULL,
            `requirements` TEXT NULL DEFAULT NULL,
            `demo_date` DATE NOT NULL,
            `slot_id` INT UNSIGNED NOT NULL,
            `slot_label` VARCHAR(100) NOT NULL,
            `timezone` VARCHAR(64) NOT NULL DEFAULT 'Asia/Kolkata',
            `scheduled_start_utc` DATETIME NOT NULL,
            `scheduled_end_utc` DATETIME NOT NULL,
            `status` ENUM('Pending','Confirmed','Completed','Cancelled','Rescheduled','No Show') NOT NULL DEFAULT 'Confirmed',
            `assigned_staff_id` INT UNSIGNED NULL DEFAULT NULL,
            `admin_notes` TEXT NULL DEFAULT NULL,
            `manage_token` CHAR(64) NOT NULL,
            `ip_address` VARCHAR(45) NULL DEFAULT NULL,
            `created_at` DATETIME NOT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_booking_code` (`booking_code`),
            KEY `idx_date_slot_status` (`demo_date`, `slot_id`, `status`),
            KEY `idx_email_date` (`email`, `demo_date`),
            KEY `idx_phone_date` (`mobile_number`, `demo_date`),
            KEY `idx_status_date` (`status`, `demo_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collate}");

        // Seed initial configurable time slots once if table is empty
        $count = (int) $pdo->query("SELECT COUNT(*) FROM `{$slotsTable}`")->fetchColumn();
        if ($count === 0) {
            $now   = gmdate('Y-m-d H:i:s');
            $slots = [
                ['10:00 AM – 10:30 AM', '10:00:00', '10:30:00', 1, 1],
                ['11:00 AM – 11:30 AM', '11:00:00', '11:30:00', 1, 2],
                ['12:00 PM – 12:30 PM', '12:00:00', '12:30:00', 1, 3],
                ['02:00 PM – 02:30 PM', '14:00:00', '14:30:00', 1, 4],
                ['03:00 PM – 03:30 PM', '15:00:00', '15:30:00', 1, 5],
                ['04:00 PM – 04:30 PM', '16:00:00', '16:30:00', 1, 6],
                ['05:00 PM – 05:30 PM', '17:00:00', '17:30:00', 1, 7],
            ];
            $stmt = $pdo->prepare(
                "INSERT INTO `{$slotsTable}` (`slot_label`, `start_time`, `end_time`, `max_bookings`, `is_active`, `sort_order`, `created_at`)
                 VALUES (?, ?, ?, ?, 1, ?, ?)"
            );
            foreach ($slots as $s) {
                $stmt->execute([$s[0], $s[1], $s[2], $s[3], $s[4], $now]);
            }
        }

        $ensured = true;
    }

    /**
     * Supported timezones list with Asia/Kolkata default first.
     *
     * @return array<string,string>
     */
    public function get_supported_timezones()
    {
        return [
            'Asia/Kolkata'     => 'Asia/Kolkata (IST, UTC+05:30)',
            'Asia/Dubai'       => 'Asia/Dubai (GST, UTC+04:00)',
            'Asia/Singapore'   => 'Asia/Singapore (SGT, UTC+08:00)',
            'Europe/London'    => 'Europe/London (GMT/BST)',
            'America/New_York' => 'America/New_York (EST/EDT)',
            'UTC'              => 'UTC (Coordinated Universal Time)',
        ];
    }

    /**
     * Normalize timezone string safely.
     *
     * @param string|null $tz
     * @return string
     */
    public function normalize_timezone($tz = null)
    {
        $tz      = trim((string) $tz);
        $allowed = array_keys($this->get_supported_timezones());
        if ($tz !== '' && in_array($tz, $allowed, true)) {
            return $tz;
        }
        return self::DEFAULT_TIMEZONE;
    }

    /**
     * Return allowed business weekdays (1=Mon..7=Sun). Defaults to Mon-Sat (1..6).
     *
     * @return int[]
     */
    public function get_allowed_weekdays()
    {
        $raw = trim((string) get_option('dhanbooks_demo_allowed_weekdays'));
        if ($raw === '') {
            return [1, 2, 3, 4, 5, 6];
        }
        $days = array_values(array_filter(array_map('intval', explode(',', $raw)), function ($d) {
            return $d >= 1 && $d <= 7;
        }));
        return !empty($days) ? $days : [1, 2, 3, 4, 5, 6];
    }

    /**
     * Get all configured time slots.
     *
     * @param bool $onlyActive
     * @return array
     */
    public function get_time_slots($onlyActive = false)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_time_slots';
        $sql   = "SELECT * FROM `{$table}`" . ($onlyActive ? " WHERE `is_active` = 1" : "") . " ORDER BY `sort_order` ASC, `start_time` ASC";
        return $pdo->query($sql)->fetchAll();
    }

    /**
     * Save or update a time slot.
     *
     * @param array    $data
     * @param int|null $id
     * @return bool|int
     */
    public function save_time_slot(array $data, $id = null)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_time_slots';

        $startTime = date('H:i:s', strtotime((string) ($data['start_time'] ?? '10:00')));
        $endTime   = date('H:i:s', strtotime((string) ($data['end_time'] ?? '10:30')));
        $label     = trim((string) ($data['slot_label'] ?? ''));
        if ($label === '') {
            $label = date('h:i A', strtotime($startTime)) . ' – ' . date('h:i A', strtotime($endTime));
        }
        $maxBookings = max(1, (int) ($data['max_bookings'] ?? 1));
        $isActive    = isset($data['is_active']) ? (int) (bool) $data['is_active'] : 1;
        $sortOrder   = (int) ($data['sort_order'] ?? 0);

        if ($id) {
            $stmt = $pdo->prepare(
                "UPDATE `{$table}` SET `slot_label` = ?, `start_time` = ?, `end_time` = ?, `max_bookings` = ?, `is_active` = ?, `sort_order` = ? WHERE `id` = ?"
            );
            return $stmt->execute([$label, $startTime, $endTime, $maxBookings, $isActive, $sortOrder, (int) $id]);
        }

        $stmt = $pdo->prepare(
            "INSERT INTO `{$table}` (`slot_label`, `start_time`, `end_time`, `max_bookings`, `is_active`, `sort_order`, `created_at`)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$label, $startTime, $endTime, $maxBookings, $isActive, $sortOrder, gmdate('Y-m-d H:i:s')]);
        return (int) $pdo->lastInsertId();
    }

    /**
     * Delete a time slot (only if no bookings reference it, else deactivate).
     *
     * @param int $id
     * @return bool
     */
    public function delete_time_slot($id)
    {
        $this->ensure_tables();
        $pdo           = $this->get_master_pdo();
        $slotsTable    = $this->get_master_prefix() . 'dhanbooks_demo_time_slots';
        $bookingsTable = $this->get_master_prefix() . 'dhanbooks_demo_bookings';

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `{$bookingsTable}` WHERE `slot_id` = ?");
        $stmt->execute([(int) $id]);
        if ((int) $stmt->fetchColumn() > 0) {
            $upd = $pdo->prepare("UPDATE `{$slotsTable}` SET `is_active` = 0 WHERE `id` = ?");
            return $upd->execute([(int) $id]);
        }

        $del = $pdo->prepare("DELETE FROM `{$slotsTable}` WHERE `id` = ?");
        return $del->execute([(int) $id]);
    }

    /**
     * Get blocked dates (optionally from today forward).
     *
     * @param bool $upcomingOnly
     * @return array
     */
    public function get_blocked_dates($upcomingOnly = false)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_blocked_dates';
        $sql   = "SELECT * FROM `{$table}`";
        $params = [];
        if ($upcomingOnly) {
            $todayIst = (new DateTime('now', new DateTimeZone(self::DEFAULT_TIMEZONE)))->format('Y-m-d');
            $sql .= " WHERE `blocked_date` >= ?";
            $params[] = $todayIst;
        }
        $sql .= " ORDER BY `blocked_date` ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Block a date from demo bookings.
     *
     * @param string   $date
     * @param string   $reason
     * @param int|null $staffId
     * @return bool
     */
    public function block_date($date, $reason = '', $staffId = null)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date)) {
            return false;
        }
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_blocked_dates';
        $stmt  = $pdo->prepare(
            "INSERT INTO `{$table}` (`blocked_date`, `reason`, `created_by`, `created_at`)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE `reason` = VALUES(`reason`)"
        );
        return $stmt->execute([$date, trim((string) $reason), $staffId ? (int) $staffId : null, gmdate('Y-m-d H:i:s')]);
    }

    /**
     * Unblock a date by ID.
     *
     * @param int $id
     * @return bool
     */
    public function unblock_date($id)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_blocked_dates';
        $stmt  = $pdo->prepare("DELETE FROM `{$table}` WHERE `id` = ?");
        return $stmt->execute([(int) $id]);
    }

    /**
     * Validate whether a date is eligible for demo booking in Asia/Kolkata business calendar.
     *
     * @param string $date YYYY-MM-DD
     * @return array{valid:bool,reason:string}
     */
    public function validate_booking_date($date)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date)) {
            return ['valid' => false, 'reason' => 'Please select a valid demo date.'];
        }

        $istTz    = new DateTimeZone(self::DEFAULT_TIMEZONE);
        $selected = DateTimeImmutable::createFromFormat('Y-m-d', $date, $istTz);
        if (!$selected || $selected->format('Y-m-d') !== $date) {
            return ['valid' => false, 'reason' => 'Invalid calendar date selected.'];
        }

        $today = new DateTimeImmutable('today', $istTz);
        if ($selected < $today) {
            return ['valid' => false, 'reason' => 'Past dates cannot be selected for a demo booking.'];
        }

        $weekday         = (int) $selected->format('N');
        $allowedWeekdays = $this->get_allowed_weekdays();
        if (!in_array($weekday, $allowedWeekdays, true)) {
            return ['valid' => false, 'reason' => 'Demos are not scheduled on this day of the week. Please pick another business day.'];
        }

        $this->ensure_tables();
        $pdo          = $this->get_master_pdo();
        $blockedTable = $this->get_master_prefix() . 'dhanbooks_demo_blocked_dates';
        $stmt         = $pdo->prepare("SELECT `reason` FROM `{$blockedTable}` WHERE `blocked_date` = ? LIMIT 1");
        $stmt->execute([$date]);
        $blocked = $stmt->fetch();
        if ($blocked) {
            $reason = $blocked->reason ? ' (' . $blocked->reason . ')' : '';
            return ['valid' => false, 'reason' => 'Selected date is unavailable for demos' . $reason . '.'];
        }

        return ['valid' => true, 'reason' => ''];
    }

    /**
     * Get real-time slot availability for a date and timezone.
     *
     * @param string   $date
     * @param string   $timezone
     * @param int|null $excludeBookingId
     * @return array
     */
    public function get_available_slots_for_date($date, $timezone = self::DEFAULT_TIMEZONE, $excludeBookingId = null)
    {
        $this->ensure_tables();
        $timezone  = $this->normalize_timezone($timezone);
        $dateCheck = $this->validate_booking_date($date);

        if (!$dateCheck['valid']) {
            return [
                'date'          => $date,
                'date_valid'    => false,
                'date_message'  => $dateCheck['reason'],
                'timezone'      => $timezone,
                'slots'         => [],
            ];
        }

        $pdo           = $this->get_master_pdo();
        $slotsTable    = $this->get_master_prefix() . 'dhanbooks_demo_time_slots';
        $bookingsTable = $this->get_master_prefix() . 'dhanbooks_demo_bookings';

        $slots = $pdo->query("SELECT * FROM `{$slotsTable}` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `start_time` ASC")->fetchAll();

        $sql    = "SELECT `slot_id`, COUNT(*) AS `booked_count`
                   FROM `{$bookingsTable}`
                   WHERE `demo_date` = ? AND `status` != 'Cancelled'";
        $params = [$date];
        if ($excludeBookingId) {
            $sql .= " AND `id` != ?";
            $params[] = (int) $excludeBookingId;
        }
        $sql .= " GROUP BY `slot_id`";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $bookedMap = [];
        foreach ($stmt->fetchAll() as $row) {
            $bookedMap[(int) $row->slot_id] = (int) $row->booked_count;
        }

        $istTz    = new DateTimeZone(self::DEFAULT_TIMEZONE);
        $targetTz = new DateTimeZone($timezone);
        $nowIst   = new DateTimeImmutable('now', $istTz);
        $cutoff   = $nowIst->modify('+15 minutes');

        $resultSlots = [];
        foreach ($slots as $slot) {
            $startIst = new DateTimeImmutable($date . ' ' . $slot->start_time, $istTz);
            $endIst   = new DateTimeImmutable($date . ' ' . $slot->end_time, $istTz);

            $isPastSlot  = $startIst <= $cutoff;
            $bookedCount = $bookedMap[(int) $slot->id] ?? 0;
            $maxCap      = max(1, (int) $slot->max_bookings);
            $remaining   = max(0, $maxCap - $bookedCount);
            $available   = !$isPastSlot && $remaining > 0;

            $displayLabel = $slot->slot_label;
            if ($timezone !== self::DEFAULT_TIMEZONE) {
                $localStart   = $startIst->setTimezone($targetTz)->format('h:i A');
                $localEnd     = $endIst->setTimezone($targetTz)->format('h:i A');
                $displayLabel = "{$localStart} – {$localEnd} ({$timezone})";
            }

            $resultSlots[] = [
                'id'            => (int) $slot->id,
                'slot_label'    => $slot->slot_label,
                'display_label' => $displayLabel,
                'start_time'    => $slot->start_time,
                'end_time'      => $slot->end_time,
                'max_bookings'  => $maxCap,
                'booked_count'  => $bookedCount,
                'remaining'     => $remaining,
                'is_past'       => $isPastSlot,
                'available'     => $available,
                'status_text'   => $isPastSlot ? 'Passed' : ($remaining > 0 ? 'Available' : 'Booked'),
            ];
        }

        return [
            'date'         => $date,
            'date_valid'   => true,
            'date_message' => '',
            'timezone'     => $timezone,
            'slots'        => $resultSlots,
        ];
    }

    /**
     * Create a demo booking atomically inside a MySQL transaction with row-level locking.
     *
     * @param array $data
     * @return array{success:bool,message:string,booking?:object}
     */
    public function create_booking(array $data)
    {
        $this->ensure_tables();

        $date     = trim((string) ($data['demo_date'] ?? ''));
        $slotId   = (int) ($data['slot_id'] ?? 0);
        $timezone = $this->normalize_timezone($data['timezone'] ?? self::DEFAULT_TIMEZONE);
        $email    = strtolower(trim((string) ($data['email'] ?? '')));
        $mobile   = preg_replace('/\s+/', '', trim((string) ($data['mobile_number'] ?? '')));

        $dateCheck = $this->validate_booking_date($date);
        if (!$dateCheck['valid']) {
            return ['success' => false, 'message' => $dateCheck['reason']];
        }

        $pdo           = $this->get_master_pdo();
        $slotsTable    = $this->get_master_prefix() . 'dhanbooks_demo_time_slots';
        $bookingsTable = $this->get_master_prefix() . 'dhanbooks_demo_bookings';

        $istTz = new DateTimeZone(self::DEFAULT_TIMEZONE);
        $utcTz = new DateTimeZone('UTC');
        $nowIst = new DateTimeImmutable('now', $istTz);

        $pdo->beginTransaction();
        try {
            // Lock the slot row
            $slotStmt = $pdo->prepare("SELECT * FROM `{$slotsTable}` WHERE `id` = ? AND `is_active` = 1 FOR UPDATE");
            $slotStmt->execute([$slotId]);
            $slot = $slotStmt->fetch();

            if (!$slot) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Selected time slot is invalid or no longer active.'];
            }

            $startIst = new DateTimeImmutable($date . ' ' . $slot->start_time, $istTz);
            $endIst   = new DateTimeImmutable($date . ' ' . $slot->end_time, $istTz);
            if ($startIst <= $nowIst->modify('+15 minutes')) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Selected time slot has already passed. Please choose an upcoming slot.'];
            }

            // Prevent duplicate active bookings by same email or mobile on the same date
            $dupStmt = $pdo->prepare(
                "SELECT `id`, `booking_code`, `slot_label`
                 FROM `{$bookingsTable}`
                 WHERE `demo_date` = ? AND `status` IN ('Pending','Confirmed','Rescheduled')
                   AND (LOWER(`email`) = ? OR `mobile_number` = ?)
                 LIMIT 1
                 FOR UPDATE"
            );
            $dupStmt->execute([$date, $email, $mobile]);
            $dup = $dupStmt->fetch();
            if ($dup) {
                $pdo->rollBack();
                return [
                    'success' => false,
                    'message' => "You already have an active demo booking ({$dup->booking_code} at {$dup->slot_label}) on {$date}. Please reschedule your existing booking instead.",
                ];
            }

            // Lock and count active bookings for this date + slot to prevent concurrent overbooking
            $capStmt = $pdo->prepare(
                "SELECT COUNT(*) FROM `{$bookingsTable}` WHERE `demo_date` = ? AND `slot_id` = ? AND `status` != 'Cancelled' FOR UPDATE"
            );
            $capStmt->execute([$date, $slotId]);
            $currentCount = (int) $capStmt->fetchColumn();
            if ($currentCount >= max(1, (int) $slot->max_bookings)) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'This time slot has just been booked by another user. Please choose another available slot.'];
            }

            $manualApproval = get_option('dhanbooks_demo_manual_approval') == '1';
            $status         = $manualApproval ? 'Pending' : 'Confirmed';
            $bookingCode    = 'DB-DEMO-' . str_replace('-', '', $date) . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
            $manageToken    = bin2hex(random_bytes(32));
            $nowUtc         = gmdate('Y-m-d H:i:s');

            $displayLabel = $slot->slot_label;
            if ($timezone !== self::DEFAULT_TIMEZONE) {
                $targetTz     = new DateTimeZone($timezone);
                $displayLabel = $startIst->setTimezone($targetTz)->format('h:i A') . ' – ' . $endIst->setTimezone($targetTz)->format('h:i A') . " ({$timezone})";
            }

            $ins = $pdo->prepare(
                "INSERT INTO `{$bookingsTable}`
                (`booking_code`, `full_name`, `mobile_number`, `email`, `company_name`, `business_type`,
                 `employees_count`, `requirements`, `demo_date`, `slot_id`, `slot_label`, `timezone`,
                 `scheduled_start_utc`, `scheduled_end_utc`, `status`, `manage_token`, `ip_address`, `created_at`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $ins->execute([
                $bookingCode,
                trim((string) ($data['full_name'] ?? '')),
                $mobile,
                $email,
                trim((string) ($data['company_name'] ?? '')),
                trim((string) ($data['business_type'] ?? '')),
                trim((string) ($data['employees_count'] ?? '')) ?: null,
                trim((string) ($data['requirements'] ?? '')) ?: null,
                $date,
                $slotId,
                $displayLabel,
                $timezone,
                $startIst->setTimezone($utcTz)->format('Y-m-d H:i:s'),
                $endIst->setTimezone($utcTz)->format('Y-m-d H:i:s'),
                $status,
                $manageToken,
                (string) ($this->input->ip_address() ?: '127.0.0.1'),
                $nowUtc,
            ]);
            $newId = (int) $pdo->lastInsertId();
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            log_message('error', 'Dhanbooks_demo_model::create_booking error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Could not complete demo booking. Please try again.'];
        }

        $booking = $this->get_booking_by_id($newId);
        if ($booking) {
            $this->send_booking_notifications($booking, 'created');
            $this->load->model('dhanbooks_security_model');
            $this->dhanbooks_security_model->log_audit(
                'customer',
                null,
                'demo_booked',
                'demo_booking',
                (string) $booking->booking_code,
                ['demo_date' => $booking->demo_date, 'slot_label' => $booking->slot_label, 'email' => $booking->email]
            );
        }

        return [
            'success' => true,
            'message' => 'Your Free CRM Demo has been successfully booked!',
            'booking' => $booking,
        ];
    }

    /**
     * Reschedule a booking atomically.
     *
     * @param int|string $idOrCode
     * @param string     $newDate
     * @param int        $newSlotId
     * @param string|null $timezone
     * @param string     $actor
     * @return array{success:bool,message:string,booking?:object}
     */
    public function reschedule_booking($idOrCode, $newDate, $newSlotId, $timezone = null, $actor = 'customer')
    {
        $this->ensure_tables();
        $dateCheck = $this->validate_booking_date($newDate);
        if (!$dateCheck['valid']) {
            return ['success' => false, 'message' => $dateCheck['reason']];
        }

        $pdo           = $this->get_master_pdo();
        $slotsTable    = $this->get_master_prefix() . 'dhanbooks_demo_time_slots';
        $bookingsTable = $this->get_master_prefix() . 'dhanbooks_demo_bookings';

        $istTz  = new DateTimeZone(self::DEFAULT_TIMEZONE);
        $utcTz  = new DateTimeZone('UTC');
        $nowIst = new DateTimeImmutable('now', $istTz);

        $pdo->beginTransaction();
        try {
            $col  = is_numeric($idOrCode) ? 'id' : 'booking_code';
            $bStmt = $pdo->prepare("SELECT * FROM `{$bookingsTable}` WHERE `{$col}` = ? LIMIT 1 FOR UPDATE");
            $bStmt->execute([$idOrCode]);
            $booking = $bStmt->fetch();

            if (!$booking) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Booking record not found.'];
            }
            if ($booking->status === 'Completed') {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Completed demo bookings cannot be rescheduled.'];
            }

            $slotStmt = $pdo->prepare("SELECT * FROM `{$slotsTable}` WHERE `id` = ? AND `is_active` = 1 FOR UPDATE");
            $slotStmt->execute([(int) $newSlotId]);
            $slot = $slotStmt->fetch();
            if (!$slot) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Selected time slot is unavailable.'];
            }

            $startIst = new DateTimeImmutable($newDate . ' ' . $slot->start_time, $istTz);
            $endIst   = new DateTimeImmutable($newDate . ' ' . $slot->end_time, $istTz);
            if ($startIst <= $nowIst->modify('+15 minutes')) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Selected time slot has already passed.'];
            }

            $capStmt = $pdo->prepare(
                "SELECT COUNT(*) FROM `{$bookingsTable}` WHERE `demo_date` = ? AND `slot_id` = ? AND `id` != ? AND `status` != 'Cancelled' FOR UPDATE"
            );
            $capStmt->execute([$newDate, (int) $newSlotId, (int) $booking->id]);
            if ((int) $capStmt->fetchColumn() >= max(1, (int) $slot->max_bookings)) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Target time slot is already full.'];
            }

            $tz           = $this->normalize_timezone($timezone ?: $booking->timezone);
            $displayLabel = $slot->slot_label;
            if ($tz !== self::DEFAULT_TIMEZONE) {
                $targetTz     = new DateTimeZone($tz);
                $displayLabel = $startIst->setTimezone($targetTz)->format('h:i A') . ' – ' . $endIst->setTimezone($targetTz)->format('h:i A') . " ({$tz})";
            }

            $upd = $pdo->prepare(
                "UPDATE `{$bookingsTable}`
                 SET `demo_date` = ?, `slot_id` = ?, `slot_label` = ?, `timezone` = ?,
                     `scheduled_start_utc` = ?, `scheduled_end_utc` = ?, `status` = 'Rescheduled', `updated_at` = ?
                 WHERE `id` = ?"
            );
            $upd->execute([
                $newDate,
                (int) $newSlotId,
                $displayLabel,
                $tz,
                $startIst->setTimezone($utcTz)->format('Y-m-d H:i:s'),
                $endIst->setTimezone($utcTz)->format('Y-m-d H:i:s'),
                gmdate('Y-m-d H:i:s'),
                (int) $booking->id,
            ]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['success' => false, 'message' => 'Failed to reschedule booking: ' . $e->getMessage()];
        }

        $updated = $this->get_booking_by_id((int) $booking->id);
        if ($updated) {
            $this->send_booking_notifications($updated, 'rescheduled');
        }

        return ['success' => true, 'message' => 'Demo booking rescheduled successfully.', 'booking' => $updated];
    }

    /**
     * Cancel a booking.
     *
     * @param int|string $idOrCode
     * @param string     $reason
     * @return array{success:bool,message:string}
     */
    public function cancel_booking($idOrCode, $reason = '')
    {
        $this->ensure_tables();
        $pdo           = $this->get_master_pdo();
        $bookingsTable = $this->get_master_prefix() . 'dhanbooks_demo_bookings';
        $col           = is_numeric($idOrCode) ? 'id' : 'booking_code';

        $stmt = $pdo->prepare("SELECT * FROM `{$bookingsTable}` WHERE `{$col}` = ? LIMIT 1");
        $stmt->execute([$idOrCode]);
        $booking = $stmt->fetch();
        if (!$booking) {
            return ['success' => false, 'message' => 'Booking not found.'];
        }

        $notes = trim((string) ($booking->admin_notes ?? ''));
        if ($reason !== '') {
            $notes = ($notes !== '' ? $notes . "\n" : '') . 'Cancellation note: ' . $reason;
        }

        $upd = $pdo->prepare("UPDATE `{$bookingsTable}` SET `status` = 'Cancelled', `admin_notes` = ?, `updated_at` = ? WHERE `id` = ?");
        $upd->execute([$notes ?: null, gmdate('Y-m-d H:i:s'), (int) $booking->id]);

        $updated = $this->get_booking_by_id((int) $booking->id);
        if ($updated) {
            $this->send_booking_notifications($updated, 'cancelled');
        }

        return ['success' => true, 'message' => 'Demo booking cancelled successfully.'];
    }

    /**
     * Admin update of booking status, assigned sales rep, and notes.
     *
     * @param int         $id
     * @param string      $status
     * @param int|null    $assignedStaffId
     * @param string|null $adminNotes
     * @return bool
     */
    public function admin_update_booking($id, $status, $assignedStaffId = null, $adminNotes = null)
    {
        $this->ensure_tables();
        if (!in_array($status, self::STATUSES, true)) {
            return false;
        }

        $pdo           = $this->get_master_pdo();
        $bookingsTable = $this->get_master_prefix() . 'dhanbooks_demo_bookings';
        $stmt          = $pdo->prepare(
            "UPDATE `{$bookingsTable}`
             SET `status` = ?, `assigned_staff_id` = ?, `admin_notes` = ?, `updated_at` = ?
             WHERE `id` = ?"
        );
        $ok = $stmt->execute([
            $status,
            $assignedStaffId ? (int) $assignedStaffId : null,
            $adminNotes !== null ? trim((string) $adminNotes) : null,
            gmdate('Y-m-d H:i:s'),
            (int) $id,
        ]);

        if ($ok && function_exists('get_staff_user_id')) {
            $this->load->model('dhanbooks_security_model');
            $this->dhanbooks_security_model->log_audit(
                'staff',
                (int) get_staff_user_id(),
                'demo_booking_updated',
                'demo_booking',
                (string) $id,
                ['status' => $status, 'assigned_staff_id' => $assignedStaffId]
            );
        }

        return $ok;
    }

    /**
     * Get booking by numeric ID.
     *
     * @param int $id
     * @return object|null
     */
    public function get_booking_by_id($id)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_bookings';
        $stmt  = $pdo->prepare("SELECT * FROM `{$table}` WHERE `id` = ? LIMIT 1");
        $stmt->execute([(int) $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Get booking by code + manage token (or code + email/mobile).
     *
     * @param string      $code
     * @param string|null $token
     * @return object|null
     */
    public function get_booking_by_code($code, $token = null)
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_bookings';
        if ($token !== null) {
            $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE `booking_code` = ? AND `manage_token` = ? LIMIT 1");
            $stmt->execute([trim((string) $code), trim((string) $token)]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE `booking_code` = ? LIMIT 1");
            $stmt->execute([trim((string) $code)]);
        }
        return $stmt->fetch() ?: null;
    }

    /**
     * List demo bookings for Admin panel.
     *
     * @param array $filters
     * @return array
     */
    public function get_bookings(array $filters = [])
    {
        $this->ensure_tables();
        $pdo   = $this->get_master_pdo();
        $table = $this->get_master_prefix() . 'dhanbooks_demo_bookings';

        $sql    = "SELECT * FROM `{$table}` WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND `status` = ?";
            $params[] = (string) $filters['status'];
        }
        if (!empty($filters['scope'])) {
            $today = (new DateTimeImmutable('today', new DateTimeZone(self::DEFAULT_TIMEZONE)))->format('Y-m-d');
            if ($filters['scope'] === 'upcoming') {
                $sql .= " AND `demo_date` >= ? AND `status` IN ('Pending','Confirmed','Rescheduled')";
                $params[] = $today;
            } elseif ($filters['scope'] === 'completed') {
                $sql .= " AND `status` = 'Completed'";
            }
        }
        if (!empty($filters['q'])) {
            $q = '%' . trim((string) $filters['q']) . '%';
            $sql .= " AND (`booking_code` LIKE ? OR `full_name` LIKE ? OR `email` LIKE ? OR `mobile_number` LIKE ? OR `company_name` LIKE ?)";
            array_push($params, $q, $q, $q, $q, $q);
        }

        $sql .= " ORDER BY `demo_date` DESC, `slot_id` ASC, `id` DESC LIMIT 250";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Send confirmation email, optional SMS/WhatsApp webhook, and CRM admin notification.
     *
     * @param object $booking
     * @param string $event created|rescheduled|cancelled
     * @return array{email_sent:bool,webhook_sent:bool,admin_notified:bool}
     */
    public function send_booking_notifications($booking, $event = 'created')
    {
        $result = ['email_sent' => false, 'webhook_sent' => false, 'admin_notified' => false];

        // 1. In-app CRM notifications for Admins
        try {
            $prefix     = $this->get_master_prefix();
            $staffTable = $prefix . 'staff';
            $pdo        = $this->get_master_pdo();
            $admins     = $pdo->query("SELECT `staffid` FROM `{$staffTable}` WHERE `admin` = 1 AND `active` = 1")->fetchAll();
            $notifTable = $prefix . 'notifications';

            $desc = sprintf(
                'Demo %s: %s (%s) — %s at %s [%s]',
                ucfirst($event),
                $booking->full_name,
                $booking->company_name,
                $booking->demo_date,
                $booking->slot_label,
                $booking->booking_code
            );

            $ins = $pdo->prepare(
                "INSERT INTO `{$notifTable}` (`isread`, `isread_inline`, `date`, `description`, `fromuserid`, `fromclientid`, `from_fullname`, `touserid`, `link`, `additional_data`)
                 VALUES (0, 0, ?, ?, 0, 0, ?, ?, ?, NULL)"
            );
            foreach ($admins as $adm) {
                $ins->execute([
                    date('Y-m-d H:i:s'),
                    $desc,
                    $booking->full_name,
                    (int) $adm->staffid,
                    'demo_bookings',
                ]);
            }
            $result['admin_notified'] = count($admins) > 0;
        } catch (\Throwable $e) {
            log_message('error', 'Demo admin notification error: ' . $e->getMessage());
        }

        // 2. Customer & Admin Email (if SMTP is configured)
        $smtpHost = trim((string) get_option('smtp_host'));
        $fromMail = trim((string) get_option('smtp_email')) ?: 'no-reply@dhanbooks.in';
        if ($smtpHost !== '') {
            try {
                $this->load->library('email');
                $manageUrl = site_url('book-free-demo/manage?code=' . urlencode($booking->booking_code) . '&token=' . urlencode($booking->manage_token));
                $subject   = $event === 'cancelled'
                    ? "DhanBooks Demo Cancelled [{$booking->booking_code}]"
                    : ($event === 'rescheduled'
                        ? "DhanBooks Demo Rescheduled [{$booking->booking_code}]"
                        : "Your Free DhanBooks CRM Demo is Booked! [{$booking->booking_code}]");

                $body = "<div style='font-family:sans-serif;max-width:560px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:10px;'>
                    <h2 style='color:#0B3558;margin-top:0;'>DhanBooks Free Demo Confirmation</h2>
                    <p>Hi " . html_escape($booking->full_name) . ",</p>
                    <p>Your Free CRM Demo status is: <strong>" . html_escape($booking->status) . "</strong></p>
                    <table style='width:100%;border-collapse:collapse;margin:16px 0;'>
                        <tr><td style='padding:8px;border-bottom:1px solid #f1f5f9;'><strong>Booking ID</strong></td><td style='padding:8px;border-bottom:1px solid #f1f5f9;'>" . html_escape($booking->booking_code) . "</td></tr>
                        <tr><td style='padding:8px;border-bottom:1px solid #f1f5f9;'><strong>Demo Date</strong></td><td style='padding:8px;border-bottom:1px solid #f1f5f9;'>" . html_escape($booking->demo_date) . "</td></tr>
                        <tr><td style='padding:8px;border-bottom:1px solid #f1f5f9;'><strong>Demo Time</strong></td><td style='padding:8px;border-bottom:1px solid #f1f5f9;'>" . html_escape($booking->slot_label) . "</td></tr>
                        <tr><td style='padding:8px;border-bottom:1px solid #f1f5f9;'><strong>Time Zone</strong></td><td style='padding:8px;border-bottom:1px solid #f1f5f9;'>" . html_escape($booking->timezone) . "</td></tr>
                    </table>
                    <p>Need to reschedule or cancel? <a href='" . html_escape($manageUrl) . "'>Manage your booking</a></p>
                    <p style='color:#64748b;font-size:12px;'>Our team will connect with you at your scheduled time.</p>
                </div>";

                $this->email->clear();
                $this->email->from($fromMail, get_option('companyname') ?: 'DhanBooks');
                $this->email->to($booking->email);
                $this->email->subject($subject);
                $this->email->message($body);
                $result['email_sent'] = (bool) @$this->email->send();

                // Notify admin email if configured
                $adminAlertEmail = trim((string) get_option('dhanbooks_demo_notify_email')) ?: $fromMail;
                if ($adminAlertEmail !== '' && $adminAlertEmail !== $booking->email) {
                    $this->email->clear();
                    $this->email->from($fromMail, get_option('companyname') ?: 'DhanBooks');
                    $this->email->to($adminAlertEmail);
                    $this->email->subject("[Sales Alert] {$subject} - {$booking->company_name}");
                    $this->email->message($body . "<p><strong>Mobile:</strong> " . html_escape($booking->mobile_number) . "<br><strong>Email:</strong> " . html_escape($booking->email) . "</p>");
                    @$this->email->send();
                }
            } catch (\Throwable $e) {
                log_message('error', 'Demo email send error: ' . $e->getMessage());
            }
        }

        // 3. Optional SMS / WhatsApp Webhook Integration if configured by Admin
        $webhookUrl = trim((string) get_option('dhanbooks_demo_whatsapp_webhook'));
        if ($webhookUrl !== '' && filter_var($webhookUrl, FILTER_VALIDATE_URL)) {
            try {
                $payload = json_encode([
                    'event'         => 'demo_' . $event,
                    'booking_code'  => $booking->booking_code,
                    'full_name'     => $booking->full_name,
                    'mobile_number' => $booking->mobile_number,
                    'email'         => $booking->email,
                    'company_name'  => $booking->company_name,
                    'demo_date'     => $booking->demo_date,
                    'slot_label'    => $booking->slot_label,
                    'timezone'      => $booking->timezone,
                    'status'        => $booking->status,
                ]);
                $ch = curl_init($webhookUrl);
                curl_setopt_array($ch, [
                    CURLOPT_POST           => true,
                    CURLOPT_POSTFIELDS     => $payload,
                    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT        => 4,
                ]);
                @curl_exec($ch);
                $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                $result['webhook_sent'] = ($code >= 200 && $code < 300);
            } catch (\Throwable $e) {
                log_message('error', 'Demo SMS/WhatsApp webhook error: ' . $e->getMessage());
            }
        }

        return $result;
    }
}
