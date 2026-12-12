<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$canAdd = empty($limit_check['enforced']) || !empty($limit_check['allowed']);
$pkgName = $ctx['package']->name ?? 'Standard';
$whLimit = (int) ($limit_check['limit'] ?? -1);
$whUsed  = (int) ($limit_check['usage'] ?? 0);
$whMode  = $ctx['limits']['warehouse_mode'] ?? 'multiple';
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-flex tw-flex-wrap tw-justify-between tw-items-center tw-gap-3 tw-mb-4">
                    <div>
                        <h4 class="tw-my-0 tw-font-bold tw-text-lg text-primary">
                            <i class="fa-solid fa-warehouse tw-mr-1"></i>
                            Warehouse Management
                        </h4>
                        <p class="text-muted tw-mb-0" style="font-size:13px;">
                            Plan Mode: <strong><?= e(ucfirst($whMode)); ?> Warehouse<?= $whMode === 'multiple' ? 's' : ''; ?></strong>
                            <?php if (!empty($limit_check['enforced'])) { ?>
                                &bull; Package: <strong><?= e($pkgName); ?></strong>
                                &bull; Usage: <strong><?= $whUsed; ?> / <?= $whLimit === -1 ? 'Unlimited' : $whLimit; ?></strong>
                            <?php } ?>
                        </p>
                    </div>
                    <div class="tw-flex tw-gap-2">
                        <?php if (is_admin() || staff_can('create', 'warehouses')) { ?>
                        <button type="button"
                                class="btn btn-primary <?= !$canAdd ? 'db-trigger-limit-popup' : ''; ?>"
                                <?php if ($canAdd) { ?>
                                    onclick="dbOpenWarehouseModal()"
                                <?php } else { ?>
                                    data-limit-payload="<?= e(json_encode(dhanbooks_format_limit_popup_payload($limit_check))); ?>"
                                <?php } ?>>
                            <i class="fa-regular fa-plus tw-mr-1"></i> Add Warehouse
                        </button>
                        <?php } ?>
                    </div>
                </div>

                <div class="panel_s">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped dt-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Location</th>
                                        <th>Contact</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($warehouses as $wh) { ?>
                                    <tr>
                                        <td>
                                            <strong><?= e($wh['name']); ?></strong>
                                            <?php if (!empty($wh['is_default'])) { ?>
                                                <span class="label label-info tw-ml-1">Default</span>
                                            <?php } ?>
                                        </td>
                                        <td><code><?= e($wh['code']); ?></code></td>
                                        <td>
                                            <?= e(implode(', ', array_filter([$wh['address'], $wh['city'], $wh['state'], $wh['pincode']]))); ?>
                                        </td>
                                        <td>
                                            <?= e($wh['contact_person']); ?>
                                            <?php if (!empty($wh['phone'])) { ?>
                                                <small class="text-muted tw-block"><?= e($wh['phone']); ?></small>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <span class="label <?= !empty($wh['active']) ? 'label-success' : 'label-default'; ?>">
                                                <?= !empty($wh['active']) ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (is_admin() || staff_can('edit', 'warehouses')) { ?>
                                            <button type="button" class="btn btn-default btn-xs"
                                                onclick='dbOpenWarehouseModal(<?= json_encode($wh); ?>)'>
                                                <i class="fa-regular fa-pen-to-square"></i> Edit
                                            </button>
                                            <?php } ?>
                                            <?php if (is_admin() || staff_can('delete', 'warehouses')) { ?>
                                            <a href="<?= admin_url('warehouses/delete/' . (int) $wh['id']); ?>"
                                               class="btn btn-danger btn-xs _delete">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                            <?php } ?>
                                        </td>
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

<!-- Warehouse Add/Edit Modal -->
<div class="modal fade" id="dbWarehouseModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <?= form_open(admin_url('warehouses/save'), ['id' => 'dbWarehouseForm']); ?>
        <input type="hidden" name="id" id="wh_id" value="">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="dbWarehouseModalTitle">Add Warehouse</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="wh_name">Warehouse Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="wh_name" required>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="wh_code">Warehouse Code</label>
                            <input type="text" class="form-control" name="code" id="wh_code" placeholder="Auto if blank">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="wh_address">Address</label>
                    <input type="text" class="form-control" name="address" id="wh_address">
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="wh_city">City</label>
                            <input type="text" class="form-control" name="city" id="wh_city">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="wh_state">State</label>
                            <input type="text" class="form-control" name="state" id="wh_state">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="wh_pincode">Pincode</label>
                            <input type="text" class="form-control" name="pincode" id="wh_pincode">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="wh_contact">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" id="wh_contact">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="wh_phone">Phone</label>
                            <input type="text" class="form-control" name="phone" id="wh_phone">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="checkbox checkbox-primary">
                            <input type="checkbox" name="is_default" id="wh_default" value="1">
                            <label for="wh_default">Set as Default Warehouse</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="checkbox checkbox-primary">
                            <input type="checkbox" name="active" id="wh_active" value="1" checked>
                            <label for="wh_active">Active</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Warehouse</button>
            </div>
        </div>
        <?= form_close(); ?>
    </div>
</div>

<?php init_tail(); ?>
<script>
function dbOpenWarehouseModal(wh) {
    wh = wh || null;
    $('#dbWarehouseModalTitle').text(wh ? 'Edit Warehouse' : 'Add Warehouse');
    $('#wh_id').val(wh ? wh.id : '');
    $('#wh_name').val(wh ? wh.name : '');
    $('#wh_code').val(wh ? wh.code : '');
    $('#wh_address').val(wh ? wh.address : '');
    $('#wh_city').val(wh ? wh.city : '');
    $('#wh_state').val(wh ? wh.state : '');
    $('#wh_pincode').val(wh ? wh.pincode : '');
    $('#wh_contact').val(wh ? wh.contact_person : '');
    $('#wh_phone').val(wh ? wh.phone : '');
    $('#wh_default').prop('checked', wh ? parseInt(wh.is_default, 10) === 1 : false);
    $('#wh_active').prop('checked', wh ? parseInt(wh.active, 10) === 1 : true);
    $('#dbWarehouseModal').modal('show');
}
</script>
</body>
</html>
