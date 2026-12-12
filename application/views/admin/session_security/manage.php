<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-flex tw-flex-wrap tw-justify-between tw-items-center tw-gap-3 tw-mb-4">
                    <div>
                        <h4 class="tw-my-0 tw-font-bold tw-text-lg text-primary">
                            <i class="fa-solid fa-shield-halved tw-mr-1"></i>
                            Login Sessions &amp; IP Security Monitor
                        </h4>
                        <p class="text-muted tw-mb-0" style="font-size:13px;">
                            Single-device active login enforcement is active. New logins automatically invalidate prior browser/device sessions.
                        </p>
                    </div>
                    <div class="tw-flex tw-gap-2">
                        <a href="<?= admin_url('session_security'); ?>" class="btn btn-default btn-sm">All Logs</a>
                        <a href="<?= admin_url('session_security?suspicious=1'); ?>" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            Suspicious Alerts (<?= (int) $suspicious_count; ?>)
                        </a>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row tw-mb-4">
                    <div class="col-md-4 col-sm-6">
                        <div class="panel_s">
                            <div class="panel-body">
                                <span class="text-muted tw-text-xs tw-uppercase tw-font-semibold">Active Single Sessions</span>
                                <h3 class="tw-mt-1 tw-mb-0 tw-font-bold text-success"><?= count($active_sessions); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="panel_s">
                            <div class="panel-body">
                                <span class="text-muted tw-text-xs tw-uppercase tw-font-semibold">Suspicious IP / Burst Alerts</span>
                                <h3 class="tw-mt-1 tw-mb-0 tw-font-bold text-warning"><?= (int) $suspicious_count; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="panel_s">
                            <div class="panel-body">
                                <span class="text-muted tw-text-xs tw-uppercase tw-font-semibold">Recorded Login Events</span>
                                <h3 class="tw-mt-1 tw-mb-0 tw-font-bold text-info"><?= count($login_history); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="panel_s">
                    <div class="panel-body">
                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" class="active">
                                <a href="#tab_active_sessions" role="tab" data-toggle="tab">
                                    Active Sessions (<?= count($active_sessions); ?>)
                                </a>
                            </li>
                            <li role="presentation">
                                <a href="#tab_login_history" role="tab" data-toggle="tab">
                                    Login History &amp; IP Activity
                                </a>
                            </li>
                            <li role="presentation">
                                <a href="#tab_audit_logs" role="tab" data-toggle="tab">
                                    Security &amp; Subscription Audit Logs
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content tw-mt-4">
                            <!-- Active Sessions -->
                            <div role="tabpanel" class="tab-pane active" id="tab_active_sessions">
                                <div class="table-responsive">
                                    <table class="table table-striped dt-table">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Type / Scope</th>
                                                <th>Device &amp; Browser</th>
                                                <th>IP Address</th>
                                                <th>Last Activity (UTC)</th>
                                                <th>Expires (UTC)</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($active_sessions as $sess) {
                                                $isCurrent = $current_hash !== '' && hash_equals($current_hash, (string) $sess->session_token_hash);
                                            ?>
                                            <tr>
                                                <td>
                                                    <strong><?= e($sess->email ?: ('User #' . $sess->user_id)); ?></strong>
                                                    <?php if ($isCurrent) { ?>
                                                        <span class="label label-success tw-ml-1">This Session</span>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <span class="label label-default"><?= e(ucfirst($sess->user_type)); ?></span>
                                                    <small class="text-muted tw-block"><?= $sess->tenant_slug ? 'Tenant: ' . e($sess->tenant_slug) : 'Master'; ?></small>
                                                </td>
                                                <td>
                                                    <?= e($sess->browser); ?> &bull; <?= e($sess->os); ?>
                                                    <small class="text-muted tw-block"><?= e($sess->device_type); ?></small>
                                                </td>
                                                <td><code><?= e($sess->ip_address); ?></code></td>
                                                <td><?= e($sess->last_activity_at); ?></td>
                                                <td><?= e($sess->expires_at); ?></td>
                                                <td>
                                                    <?php if (!$isCurrent) { ?>
                                                    <a href="<?= admin_url('session_security/revoke/' . (int) $sess->id); ?>"
                                                       class="btn btn-danger btn-xs _delete"
                                                       title="Terminate this active session">
                                                        <i class="fa-solid fa-power-off"></i> Force Logout
                                                    </a>
                                                    <?php } else { ?>
                                                        <span class="text-muted tw-text-xs">Current</span>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Login History -->
                            <div role="tabpanel" class="tab-pane" id="tab_login_history">
                                <div class="table-responsive">
                                    <table class="table table-striped dt-table">
                                        <thead>
                                            <tr>
                                                <th>Email / User</th>
                                                <th>Status</th>
                                                <th>IP Address</th>
                                                <th>Device / Browser</th>
                                                <th>Suspicious / Notes</th>
                                                <th>Login Time (UTC)</th>
                                                <th>Logout Time (UTC)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($login_history as $h) {
                                                $badge = 'label-success';
                                                if ($h->status === 'failed' || $h->status === 'blocked') {
                                                    $badge = 'label-danger';
                                                } elseif ($h->status === 'suspicious' || $h->is_suspicious) {
                                                    $badge = 'label-warning';
                                                } elseif ($h->status === 'forced_logout') {
                                                    $badge = 'label-info';
                                                }
                                            ?>
                                            <tr>
                                                <td>
                                                    <strong><?= e($h->email); ?></strong>
                                                    <small class="text-muted tw-block"><?= e(ucfirst($h->user_type)); ?><?= $h->tenant_slug ? ' &bull; ' . e($h->tenant_slug) : ''; ?></small>
                                                </td>
                                                <td><span class="label <?= $badge; ?>"><?= e(strtoupper(str_replace('_', ' ', $h->status))); ?></span></td>
                                                <td>
                                                    <code><?= e($h->ip_address); ?></code>
                                                    <?php if (!empty($h->previous_ip) && $h->previous_ip !== $h->ip_address) { ?>
                                                        <small class="text-muted tw-block">Prev: <?= e($h->previous_ip); ?></small>
                                                    <?php } ?>
                                                </td>
                                                <td><?= e($h->browser); ?> (<?= e($h->os); ?> / <?= e($h->device_type); ?>)</td>
                                                <td>
                                                    <?php if ($h->is_suspicious || !empty($h->suspicious_reason)) { ?>
                                                        <span class="text-warning"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($h->suspicious_reason); ?></span>
                                                    <?php } else { ?>
                                                        <span class="text-muted">Normal</span>
                                                    <?php } ?>
                                                </td>
                                                <td><?= e($h->login_time); ?></td>
                                                <td><?= $h->logout_time ? e($h->logout_time) : '<span class="text-success">Active / Open</span>'; ?></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Audit Logs -->
                            <div role="tabpanel" class="tab-pane" id="tab_audit_logs">
                                <div class="table-responsive">
                                    <table class="table table-striped dt-table">
                                        <thead>
                                            <tr>
                                                <th>Timestamp (UTC)</th>
                                                <th>Actor</th>
                                                <th>Action</th>
                                                <th>Entity</th>
                                                <th>Details</th>
                                                <th>IP</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($audit_logs as $log) { ?>
                                            <tr>
                                                <td><?= e($log->created_at); ?></td>
                                                <td><?= e(ucfirst($log->actor_type)); ?> #<?= (int) $log->actor_id; ?></td>
                                                <td><code><?= e($log->action); ?></code></td>
                                                <td><?= e($log->entity_type); ?> <?= $log->entity_id ? '#' . e($log->entity_id) : ''; ?></td>
                                                <td><small><?= e($log->details); ?></small></td>
                                                <td><code><?= e($log->ip_address); ?></code></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
