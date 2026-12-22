<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12 tw-mb-4 tw-flex tw-items-center tw-justify-between tw-flex-wrap tw-gap-2">
                <div>
                    <h4 class="tw-my-0 tw-font-bold tw-text-xl">Blogger Login Account (Blog-Only Access)</h4>
                    <p class="text-muted tw-mb-0 tw-mt-1">Create or reset separate credentials scoped strictly to writing &amp; publishing blog posts. CRM billing, clients, and settings stay completely hidden.</p>
                </div>
                <div>
                    <a href="<?= admin_url('website_content/blogs'); ?>" class="btn btn-default">
                        &larr; Back to Blog Posts
                    </a>
                </div>
            </div>

            <div class="col-md-5">
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="tw-font-bold tw-mt-0 tw-mb-3">
                            <?= !empty($edit_user) ? 'Update Blogger Account' : 'Create Separate Blogger Account'; ?>
                        </h4>

                        <div class="alert alert-info">
                            <strong>Dedicated Blog Login URL:</strong><br>
                            <div style="display:flex; gap:8px; align-items:center; margin-top:6px;">
                                <input type="text" readonly class="form-control input-sm" id="db-blog-login-url" value="<?= e($blogger_url); ?>">
                                <button type="button" class="btn btn-default btn-xs" onclick="navigator.clipboard && navigator.clipboard.writeText(document.getElementById('db-blog-login-url').value); this.textContent='Copied!';">
                                    Copy
                                </button>
                            </div>
                        </div>

                        <?= form_open(admin_url('website_content/blogger_account')); ?>
                        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                        <input type="hidden" name="staffid" value="<?= (int) ($edit_user->staffid ?? 0); ?>">

                        <div class="row">
                            <div class="col-md-6">
                                <?= render_input('firstname', 'First Name *', $edit_user->firstname ?? 'DhanBooks'); ?>
                            </div>
                            <div class="col-md-6">
                                <?= render_input('lastname', 'Last Name *', $edit_user->lastname ?? 'Blogger'); ?>
                            </div>
                        </div>

                        <?= render_input('email', 'Blogger Email *', $edit_user->email ?? 'blog@dhanbooks.com', 'email'); ?>

                        <div class="form-group">
                            <label for="password" class="control-label">
                                <?= !empty($edit_user) ? 'New Password (leave blank to keep current)' : 'Password *'; ?>
                            </label>
                            <input type="password" name="password" id="password" class="form-control" autocomplete="new-password" <?= empty($edit_user) ? 'required' : ''; ?> placeholder="Minimum 6 characters">
                        </div>

                        <div class="checkbox checkbox-primary">
                            <input type="checkbox" name="active" id="active" value="1" <?= empty($edit_user) || (int) $edit_user->active === 1 ? 'checked' : ''; ?>>
                            <label for="active">Account Active</label>
                        </div>

                        <div class="text-right tw-mt-4">
                            <?php if (!empty($edit_user)) { ?>
                            <a href="<?= admin_url('website_content/blogger_account'); ?>" class="btn btn-default">Cancel Edit</a>
                            <?php } ?>
                            <button type="submit" class="btn btn-primary">
                                <?= !empty($edit_user) ? 'Save Blogger Credentials' : 'Create Blogger Account'; ?>
                            </button>
                        </div>
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="tw-font-bold tw-mt-0 tw-mb-3">Existing Blog-Only Accounts</h4>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Last Login</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($bloggers)) { ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No blogger-only account created yet. Use the form on the left to create one.
                                        </td>
                                    </tr>
                                    <?php } else { foreach ($bloggers as $b) { ?>
                                    <tr>
                                        <td><strong><?= e(trim(($b['firstname'] ?? '') . ' ' . ($b['lastname'] ?? ''))); ?></strong></td>
                                        <td><?= e($b['email']); ?></td>
                                        <td>
                                            <?php if ((int) ($b['active'] ?? 0) === 1) { ?>
                                            <span class="label label-success">Active</span>
                                            <?php } else { ?>
                                            <span class="label label-default">Inactive</span>
                                            <?php } ?>
                                        </td>
                                        <td><?= !empty($b['last_login']) ? e($b['last_login']) : '<span class="text-muted">Never</span>'; ?></td>
                                        <td class="text-right">
                                            <a href="<?= admin_url('website_content/blogger_account?edit=' . (int) $b['staffid']); ?>" class="btn btn-default btn-xs">Edit / Reset Password</a>
                                            <?= form_open(admin_url('website_content/blogger_account'), ['style' => 'display:inline;']); ?>
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="staffid" value="<?= (int) $b['staffid']; ?>">
                                                <input type="hidden" name="active" value="<?= (int) ($b['active'] ?? 0) === 1 ? 0 : 1; ?>">
                                                <button type="submit" class="btn btn-xs <?= (int) ($b['active'] ?? 0) === 1 ? 'btn-warning' : 'btn-success'; ?>">
                                                    <?= (int) ($b['active'] ?? 0) === 1 ? 'Deactivate' : 'Activate'; ?>
                                                </button>
                                            <?= form_close(); ?>
                                        </td>
                                    </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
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
