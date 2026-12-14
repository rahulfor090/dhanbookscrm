<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- BillBook-style Create / Edit Item Modal -->
<div class="modal fade db-bb-modal" id="sales_item_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg db-bb-modal-dialog" role="document">
        <div class="modal-content db-bb-modal-content">
            <div class="modal-header db-bb-modal-header">
                <h4 class="modal-title" id="myModalLabel">
                    <span class="edit-title">Edit Item</span>
                    <span class="add-title">Create New Item</span>
                </h4>
                <button type="button" class="close db-bb-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?= form_open('admin/invoice_items/manage', ['id' => 'invoice_item_form']); ?>
            <?= form_hidden('itemid'); ?>
            <input type="hidden" name="party_wise_prices" id="bb_item_party_wise_prices" value="">
            <div class="modal-body db-bb-modal-body">
                <div class="alert alert-warning affect-warning hide">
                    <?= _l('changing_items_affect_warning'); ?>
                </div>
                <div id="db_item_error_box" class="alert alert-danger hide" role="alert"></div>

                <div class="db-bb-split">
                    <!-- Left Sidebar Tabs -->
                    <nav class="db-bb-sidebar" aria-label="Item sections">
                        <button type="button" class="db-bb-tab is-active" data-bb-pane="item-basic">
                            <span class="db-bb-tab-ico"><i class="fa-regular fa-file-lines"></i></span>
                            <span>Basic Details <em class="text-danger">*</em></span>
                        </button>

                        <div class="db-bb-sidebar-section">Advance Details</div>

                        <button type="button" class="db-bb-tab" data-bb-pane="item-stock">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-boxes-stacked"></i></span>
                            <span>Stock Details</span>
                        </button>
                        <button type="button" class="db-bb-tab" data-bb-pane="item-pricing">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-indian-rupee-sign"></i></span>
                            <span>Pricing Details</span>
                        </button>
                        <button type="button" class="db-bb-tab" data-bb-pane="item-party-prices">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-tags"></i></span>
                            <span>Party Wise Prices</span>
                        </button>
                        <button type="button" class="db-bb-tab" data-bb-pane="item-custom">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-layer-group"></i></span>
                            <span>Custom Fields</span>
                        </button>
                    </nav>

                    <!-- Right Content Area -->
                    <div class="db-bb-main">
                        <!-- Pane 1: Basic Details -->
                        <div class="db-bb-pane is-active" data-bb-pane-id="item-basic">
                            <div class="db-bb-card">
                                <div class="row db-bb-row-gap">
                                    <div class="col-sm-4 col-xs-6">
                                        <label class="control-label">Item Type <span class="text-danger">*</span></label>
                                        <label class="db-bb-radio-card">
                                            <input type="radio" name="item_type" value="product" checked>
                                            <span>Product</span>
                                            <span class="db-bb-radio-dot"></span>
                                        </label>
                                    </div>
                                    <div class="col-sm-4 col-xs-6">
                                        <label class="control-label">&nbsp;</label>
                                        <label class="db-bb-radio-card">
                                            <input type="radio" name="item_type" value="service">
                                            <span>Service</span>
                                            <span class="db-bb-radio-dot"></span>
                                        </label>
                                    </div>
                                    <div class="col-sm-4 col-xs-12">
                                        <div class="form-group mbot0">
                                            <label for="group_id" class="control-label">Category</label>
                                            <select name="group_id" id="group_id" class="selectpicker db-bb-select" data-width="100%" data-live-search="true" data-none-selected-text="Search Categories">
                                                <option value="">Search Categories</option>
                                                <?php foreach (($items_groups ?? []) as $ig) { ?>
                                                <option value="<?= (int) $ig['id']; ?>"><?= e($ig['name']); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mtop15">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_item_name" class="control-label">Item Name <span class="text-danger">*</span></label>
                                            <input type="text" id="bb_item_name" name="description" class="form-control db-bb-input" placeholder="ex: Maggie 20gm" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_item_hsn" class="control-label">HSN / SAC Code</label>
                                            <input type="text" id="bb_item_hsn" name="hsn_sac" class="form-control db-bb-input" placeholder="ex: 190230 / 998314">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="rate" class="control-label">Sales Price (<?= e($base_currency->symbol ?? '₹'); ?>)</label>
                                            <div class="db-bb-combo-input">
                                                <span class="db-bb-prefix"><?= e($base_currency->symbol ?? '₹'); ?></span>
                                                <input type="number" step="0.01" id="rate" name="rate" class="form-control" placeholder="ex: 200" value="">
                                                <select name="tax_inclusive" id="bb_item_tax_inclusive" class="db-bb-inline-select">
                                                    <option value="1">With Tax</option>
                                                    <option value="0" selected>Without Tax</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="control-label" for="bb_item_tax">GST Tax Rate (%)</label>
                                            <select class="selectpicker display-block db-bb-select" data-width="100%" name="tax" id="bb_item_tax" data-none-selected-text="None">
                                                <option value="">None</option>
                                                <?php foreach (($taxes ?? []) as $tax) { ?>
                                                <option value="<?= e($tax['id']); ?>" data-taxrate="<?= e($tax['taxrate']); ?>" data-subtext="<?= e($tax['name']); ?>">
                                                    <?= e($tax['name']); ?> (<?= e($tax['taxrate']); ?>%)
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_item_unit" class="control-label">Measuring Unit</label>
                                            <select id="bb_item_unit_select" class="selectpicker db-bb-select" data-width="100%" data-live-search="true">
                                                <option value="PCS" selected>Pieces (PCS)</option>
                                                <option value="BOX">Box (BOX)</option>
                                                <option value="KG">Kilogram (KG)</option>
                                                <option value="GM">Gram (GM)</option>
                                                <option value="LTR">Litre (LTR)</option>
                                                <option value="MTR">Meter (MTR)</option>
                                                <option value="NOS">Numbers (NOS)</option>
                                                <option value="SET">Set (SET)</option>
                                                <option value="HRS">Hours (HRS)</option>
                                                <option value="BAG">Bag (BAG)</option>
                                                <option value="">Custom / Other</option>
                                            </select>
                                            <input type="text" id="bb_item_unit" name="unit" class="form-control db-bb-input mtop5" value="PCS" placeholder="Unit code (e.g. PCS, KG)">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_opening_stock" class="control-label">Opening Stock</label>
                                            <div class="db-bb-combo-input">
                                                <input type="number" step="0.01" id="bb_opening_stock" name="opening_stock" class="form-control" placeholder="ex: 150" value="0">
                                                <span class="db-bb-suffix" id="bb_opening_stock_unit">PCS</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tw-flex tw-items-center tw-justify-between tw-pt-2">
                                    <span class="tw-text-sm tw-font-medium tw-text-neutral-700">Show Item in Online Store</span>
                                    <label class="db-bb-switch">
                                        <input type="checkbox" name="show_in_online_store" value="1">
                                        <span class="db-bb-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 2: Stock Details -->
                        <div class="db-bb-pane" data-bb-pane-id="item-stock">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Stock &amp; Identification</h5>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_minimum_stock" class="control-label">Minimum Stock Alert</label>
                                            <input type="number" step="0.01" id="bb_minimum_stock" name="minimum_stock" class="form-control db-bb-input" value="0" placeholder="e.g. 10">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_item_barcode" class="control-label">Barcode / SKU</label>
                                            <input type="text" id="bb_item_barcode" name="barcode" class="form-control db-bb-input" placeholder="Scan or enter barcode">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group mbot0">
                                            <label for="long_description" class="control-label">Internal Description / Notes</label>
                                            <textarea id="long_description" name="long_description" rows="3" class="form-control" placeholder="Optional internal item notes"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 3: Pricing Details -->
                        <div class="db-bb-pane" data-bb-pane-id="item-pricing">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Purchase, Discount &amp; Secondary Tax</h5>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_purchase_price" class="control-label">Purchase Price (<?= e($base_currency->symbol ?? '₹'); ?>)</label>
                                            <input type="number" step="0.01" id="bb_purchase_price" name="purchase_price" class="form-control db-bb-input" value="0" placeholder="ex: 150">
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="bb_item_discount_pct" class="control-label">Discount (%)</label>
                                            <input type="number" step="0.01" min="0" max="100" id="bb_item_discount_pct" name="discount_percent" class="form-control db-bb-input" value="0" placeholder="0%">
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="bb_item_discount_amt" class="control-label">Flat Discount</label>
                                            <input type="number" step="0.01" min="0" id="bb_item_discount_amt" name="discount_amount" class="form-control db-bb-input" value="0" placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="control-label" for="tax2"><?= _l('tax_2'); ?> (Optional)</label>
                                            <select class="selectpicker display-block" data-width="100%" name="tax2" id="tax2" data-none-selected-text="<?= _l('no_tax'); ?>">
                                                <option value=""></option>
                                                <?php foreach (($taxes ?? []) as $tax) { ?>
                                                <option value="<?= e($tax['id']); ?>" data-subtext="<?= e($tax['name']); ?>">
                                                    <?= e($tax['taxrate']); ?>%
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_new_item_group" class="control-label">Or Create New Category</label>
                                            <input type="text" id="bb_new_item_group" name="new_group_name" class="form-control db-bb-input" placeholder="e.g. Electronics">
                                        </div>
                                    </div>
                                </div>
                                <?php foreach (($currencies ?? []) as $currency) {
                                    if ($currency['isdefault'] == 0 && total_rows(db_prefix() . 'clients', ['default_currency' => $currency['id']]) > 0) { ?>
                                <div class="form-group">
                                    <label for="rate_currency_<?= e($currency['id']); ?>" class="control-label">
                                        <?= e(_l('invoice_item_add_edit_rate_currency', $currency['name'])); ?>
                                    </label>
                                    <input type="number" id="rate_currency_<?= e($currency['id']); ?>" name="rate_currency_<?= e($currency['id']); ?>" class="form-control db-bb-input" value="">
                                </div>
                                <?php }
                                } ?>
                            </div>
                        </div>

                        <!-- Pane 4: Party Wise Prices -->
                        <div class="db-bb-pane" data-bb-pane-id="item-party-prices">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Party Wise Pricing Tiers</h5>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_wholesale_price" class="control-label">Wholesale Rate (<?= e($base_currency->symbol ?? '₹'); ?>)</label>
                                            <input type="number" step="0.01" id="bb_wholesale_price" class="form-control db-bb-input bb-party-tier-input" data-tier="wholesale" placeholder="Optional wholesale rate">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_retail_price" class="control-label">Distributor / VIP Rate (<?= e($base_currency->symbol ?? '₹'); ?>)</label>
                                            <input type="number" step="0.01" id="bb_retail_price" class="form-control db-bb-input bb-party-tier-input" data-tier="distributor" placeholder="Optional distributor rate">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 5: Custom Fields -->
                        <div class="db-bb-pane" data-bb-pane-id="item-custom">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Custom Fields</h5>
                                <div id="custom_fields_items">
                                    <?= render_custom_fields('items'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer db-bb-modal-footer">
                <button type="button" class="btn btn-default db-bb-btn-cancel" data-dismiss="modal">Cancel</button>
                <div class="db-bb-footer-actions">
                    <button type="button" id="db_item_save_and_new_btn" class="btn btn-default db-bb-btn-ghost">Save &amp; New</button>
                    <button type="submit" id="db_item_save_btn" class="btn btn-primary db-bb-btn-primary">Save Item</button>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>
<script>
    window.__dbItemSaveAndNew = false;

    if (typeof(jQuery) != 'undefined') {
        init_item_js();
    } else {
        window.addEventListener('load', function() {
            var initItemsJsInterval = setInterval(function() {
                if (typeof(jQuery) != 'undefined') {
                    init_item_js();
                    clearInterval(initItemsJsInterval);
                }
            }, 1000);
        });
    }

    function _dbSyncPartyWisePricesJson() {
        var tiers = {};
        $('#sales_item_modal .bb-party-tier-input').each(function() {
            var k = $(this).data('tier');
            var v = $(this).val();
            if (k && v !== '') tiers[k] = parseFloat(v);
        });
        $('#bb_item_party_wise_prices').val(Object.keys(tiers).length ? JSON.stringify(tiers) : '');
    }

    function _dbResetBillBookItemModal() {
        var $itemModal = $('#sales_item_modal');
        $('input[name="itemid"]').val('');
        $itemModal.find('input').not('input[type="hidden"], input[type="radio"], input[type="checkbox"]').val('');
        $itemModal.find('input[name="item_type"][value="product"]').prop('checked', true);
        $itemModal.find('input[name="show_in_online_store"]').prop('checked', false);
        $itemModal.find('textarea').val('');
        $('#bb_item_tax_inclusive').val('0');
        $('#bb_item_unit_select').selectpicker('val', 'PCS').selectpicker('refresh');
        $('#bb_item_unit').val('PCS');
        $('#bb_opening_stock_unit').text('PCS');
        $('#bb_opening_stock, #bb_minimum_stock, #bb_purchase_price, #bb_item_discount_pct, #bb_item_discount_amt').val('0');
        $itemModal.find('select.selectpicker').not('#bb_item_unit_select').selectpicker('val', '').selectpicker('refresh');
        $('select[name="tax2"]').selectpicker('val', '').change();
        $('select[name="tax"]').selectpicker('val', '').change();
        $('#db_item_error_box').addClass('hide').text('');
        $itemModal.find('[data-bb-pane="item-basic"]').trigger('click');
    }

    // Items add/edit
    function manage_invoice_items(form) {
        _dbSyncPartyWisePricesJson();
        var data = $(form).serialize();
        var url = form.action;
        $.post(url, data).done(function(response) {
            if (typeof response === 'string') {
                response = JSON.parse(response);
            }
            if (response.success == true) {
                var item_select = $('#item_select');
                if ($("body").find('.accounting-template').length > 0 && response.item) {
                    if (!item_select.hasClass('ajax-search')) {
                        var groupId = response.item.group_id || 0;
                        var group = item_select.find('[data-group-id="' + groupId + '"]');
                        var optHtml = '<option data-subtext="' + (response.item.long_description || '') +
                            '" value="' + response.item.itemid + '">(' + accounting.formatNumber(
                                response.item.rate) + ') ' + response.item.description + '</option>';
                        if (group.length == 0) {
                            var _grpHtml = '<optgroup label="' + (response.item.group_name == null ? '' :
                                    response.item.group_name) + '" data-group-id="' + groupId +
                                '">' + optHtml + '</optgroup>';
                            if (item_select.find('[data-group-id="0"]').length == 0) {
                                item_select.find('option:first-child').after(_grpHtml);
                            } else {
                                item_select.find('[data-group-id="0"]').after(_grpHtml);
                            }
                        } else {
                            group.prepend(optHtml);
                        }
                        item_select.selectpicker('refresh');
                    } else {
                        item_select.contents().filter(function() {
                            return !$(this).is('.newitem') && !$(this).is('.newitem-divider');
                        }).remove();

                        var clonedItemsAjaxSearchSelect = item_select.clone();
                        item_select.selectpicker('destroy').remove();
                        $("body").find('.items-select-wrapper').append(clonedItemsAjaxSearchSelect);
                        init_ajax_search('items', '#item_select.ajax-search', undefined, admin_url +
                            'items/search');
                    }

                    // Auto-populate and immediately insert newly created item into the Invoice Item Table
                    if (typeof window.dbAddCreatedItemToInvoice === 'function') {
                        window.dbAddCreatedItemToInvoice(response.item);
                    } else {
                        add_item_to_preview(response.item.itemid);
                    }
                } else if ($('.table-invoice-items').length) {
                    $('.table-invoice-items').DataTable().ajax.reload(null, false);
                }
                alert_float('success', response.message);
                if (window.__dbItemSaveAndNew) {
                    window.__dbItemSaveAndNew = false;
                    _dbResetBillBookItemModal();
                    $('#bb_item_name').focus();
                } else {
                    $('#sales_item_modal').modal('hide');
                }
            } else {
                $('#db_item_error_box').removeClass('hide').text(response.message || 'Could not save item.');
                window.__dbItemSaveAndNew = false;
            }
        }).fail(function(data) {
            window.__dbItemSaveAndNew = false;
            $('#db_item_error_box').removeClass('hide').text(data.responseText || 'Error saving item.');
        });
        return false;
    }

    function init_item_js() {
        $("body").on('change', 'select[name="item_select"]', function() {
            if ($('#pur_invoice-form').length) {
                return;
            }
            var itemid = $(this).selectpicker('val');
            if (itemid != '') {
                add_item_to_preview(itemid);
            }
        });

        $("body").on('change', '#bb_item_unit_select', function() {
            var v = $(this).val();
            if (v !== '') {
                $('#bb_item_unit').val(v);
                $('#bb_opening_stock_unit').text(v);
            }
        });

        $("body").on('input', '#bb_item_unit', function() {
            $('#bb_opening_stock_unit').text($(this).val().trim() || 'PCS');
        });

        $("body").on('click', '#db_item_save_and_new_btn', function() {
            window.__dbItemSaveAndNew = true;
            $('#invoice_item_form').trigger('submit');
        });

        // Items modal show action
        $("body").on('show.bs.modal', '#sales_item_modal', function(event) {
            $('.affect-warning').addClass('hide');
            var $itemModal = $('#sales_item_modal');
            _dbResetBillBookItemModal();
            $itemModal.find('.add-title').removeClass('hide');
            $itemModal.find('.edit-title').addClass('hide');

            var id = $(event.relatedTarget).data('id');
            if (typeof(id) !== 'undefined') {
                $('.affect-warning').removeClass('hide');
                $('input[name="itemid"]').val(id);

                requestGetJSON('invoice_items/get_item_by_id/' + id).done(function(response) {
                    $itemModal.find('input[name="description"]').val(response.description);
                    $itemModal.find('input[name="hsn_sac"]').val(response.hsn_sac || '');
                    $itemModal.find('input[name="item_type"][value="' + (response.item_type === 'service' ? 'service' : 'product') + '"]').prop('checked', true);
                    $itemModal.find('input[name="show_in_online_store"]').prop('checked', String(response.show_in_online_store) === '1');
                    $itemModal.find('textarea[name="long_description"]').val((response.long_description || '')
                        .replace(/(<|&lt;)br\s*\/*(>|&gt;)/g, " "));
                    $itemModal.find('input[name="rate"]').val(response.rate);
                    $itemModal.find('input[name="purchase_price"]').val(response.purchase_price || 0);
                    $itemModal.find('select[name="tax_inclusive"]').val(String(response.tax_inclusive || '0'));
                    $itemModal.find('input[name="discount_percent"]').val(response.discount_percent || 0);
                    $itemModal.find('input[name="discount_amount"]').val(response.discount_amount || 0);
                    $itemModal.find('input[name="opening_stock"]').val(response.opening_stock || 0);
                    $itemModal.find('input[name="minimum_stock"]').val(response.minimum_stock || 0);
                    $itemModal.find('input[name="barcode"]').val(response.barcode || '');
                    $itemModal.find('input[name="unit"]').val(response.unit || 'PCS');
                    $('#bb_opening_stock_unit').text(response.unit || 'PCS');

                    if (response.party_wise_prices) {
                        try {
                            var tiers = JSON.parse(response.party_wise_prices);
                            $.each(tiers, function(tk, tv) {
                                $itemModal.find('.bb-party-tier-input[data-tier="' + tk + '"]').val(tv);
                            });
                        } catch (e) {}
                    }

                    $('select[name="tax"]').selectpicker('val', response.taxid).change();
                    $('select[name="tax2"]').selectpicker('val', response.taxid_2).change();
                    $itemModal.find('#group_id').selectpicker('val', response.group_id);
                    $.each(response, function(column, value) {
                        if (column.indexOf('rate_currency_') > -1) {
                            $itemModal.find('input[name="' + column + '"]').val(value);
                        }
                    });

                    $('#custom_fields_items').html(response.custom_fields_html);
                    init_selectpicker();
                    init_color_pickers();
                    init_datepicker();

                    $itemModal.find('.add-title').addClass('hide');
                    $itemModal.find('.edit-title').removeClass('hide');
                    validate_item_form();
                });
            }
        });

        $("body").on("hidden.bs.modal", '#sales_item_modal', function() {
            $('#item_select').selectpicker('val', '');
        });

        validate_item_form();
    }

    function validate_item_form() {
        appValidateForm($('#invoice_item_form'), {
            description: 'required',
            rate: {
                required: true,
            }
        }, manage_invoice_items);
    }
</script>
