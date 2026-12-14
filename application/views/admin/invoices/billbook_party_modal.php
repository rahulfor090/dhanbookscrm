<?php defined('BASEPATH') or exit('No direct script access allowed');
$dbPartyInline      = !empty($db_party_inline);
$dbPartyTitle       = $db_party_title ?? 'Create New Party';
$dbPartyAction      = $db_party_action ?? admin_url('invoices/quick_create_customer');
$dbPartyDefaultType = ($db_party_default_type ?? 'customer') === 'supplier' ? 'supplier' : 'customer';
?>
<!-- BillBook-style Create New Party <?= $dbPartyInline ? 'Page Card' : 'Modal'; ?> -->
<?php if ($dbPartyInline) { ?>
<div class="db-bb-modal db-bb-inline-party" id="db_billbook_party_inline_card" data-default-party-type="<?= e($dbPartyDefaultType); ?>">
    <div class="db-bb-modal-dialog" role="document">
        <div class="db-bb-modal-content">
            <div class="db-bb-modal-header">
                <h4 class="modal-title" id="dbBillbookPartyTitle"><?= e($dbPartyTitle); ?></h4>
                <a href="<?= admin_url('clients'); ?>" class="close db-bb-close" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </a>
            </div>
<?php } else { ?>
<div class="modal fade db-bb-modal" id="db_billbook_party_modal" data-default-party-type="<?= e($dbPartyDefaultType); ?>" tabindex="-1" role="dialog" aria-labelledby="dbBillbookPartyTitle">
    <div class="modal-dialog modal-lg db-bb-modal-dialog" role="document">
        <div class="modal-content db-bb-modal-content">
            <div class="modal-header db-bb-modal-header">
                <h4 class="modal-title" id="dbBillbookPartyTitle"><?= e($dbPartyTitle); ?></h4>
                <button type="button" class="close db-bb-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
<?php } ?>

            <?= form_open($dbPartyAction, ['id' => 'db_billbook_party_form']); ?>
            <div class="modal-body db-bb-modal-body">
                <div class="db-bb-split">
                    <!-- Left Vertical Sidebar -->
                    <nav class="db-bb-sidebar" aria-label="Party sections">
                        <button type="button" class="db-bb-tab is-active" data-bb-pane="party-basic">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-user-plus"></i></span>
                            <span>Basic Details<em class="text-danger">*</em></span>
                        </button>
                        <button type="button" class="db-bb-tab" data-bb-pane="party-address">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-at"></i></span>
                            <span>Address</span>
                        </button>

                        <div class="db-bb-sidebar-section">Advance Details</div>

                        <button type="button" class="db-bb-tab" data-bb-pane="party-credit">
                            <span class="db-bb-tab-ico"><i class="fa-regular fa-credit-card"></i></span>
                            <span>Credit Settings</span>
                        </button>
                        <button type="button" class="db-bb-tab" data-bb-pane="party-contact">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-phone-volume"></i></span>
                            <span>Contact Person Details</span>
                        </button>
                        <button type="button" class="db-bb-tab" data-bb-pane="party-bank">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-building-columns"></i></span>
                            <span>Party Bank Account</span>
                        </button>
                        <button type="button" class="db-bb-tab" data-bb-pane="party-custom">
                            <span class="db-bb-tab-ico"><i class="fa-solid fa-layer-group"></i></span>
                            <span>Custom Fields</span>
                        </button>
                    </nav>

                    <!-- Right Content Area -->
                    <div class="db-bb-main">
                        <div id="db_party_error_box" class="alert alert-danger hide" role="alert"></div>

                        <!-- Pane 1: Basic Details -->
                        <div class="db-bb-pane is-active" data-bb-pane-id="party-basic">
                            <div class="db-bb-card">
                                <div class="row db-bb-row-gap">
                                    <div class="col-sm-4 col-xs-6">
                                        <label class="db-bb-radio-card">
                                            <input type="radio" name="party_type" value="customer" <?= $dbPartyDefaultType === 'customer' ? 'checked' : ''; ?>>
                                            <span>Customer</span>
                                            <span class="db-bb-radio-dot"></span>
                                        </label>
                                    </div>
                                    <div class="col-sm-4 col-xs-6">
                                        <label class="db-bb-radio-card">
                                            <input type="radio" name="party_type" value="supplier" <?= $dbPartyDefaultType === 'supplier' ? 'checked' : ''; ?>>
                                            <span>Supplier</span>
                                            <span class="db-bb-radio-dot"></span>
                                        </label>
                                    </div>
                                    <div class="col-sm-4 col-xs-12">
                                        <select name="groups_in[]" id="bb_party_category" class="selectpicker db-bb-select" data-width="100%" data-live-search="true" data-none-selected-text="Search Categories">
                                            <option value="">Search Categories</option>
                                            <?php foreach (($customer_groups ?? []) as $cg) { ?>
                                            <option value="<?= (int) $cg['id']; ?>"><?= e($cg['name']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mtop15">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_party_company" class="control-label">Party Name<span class="text-danger">*</span></label>
                                            <input type="text" id="bb_party_company" name="company" class="form-control db-bb-input" placeholder="Enter Name" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_party_mobile" class="control-label">Mobile Number</label>
                                            <input type="text" id="bb_party_mobile" name="phonenumber" class="form-control db-bb-input" placeholder="Enter Mobile Number">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group mbot5">
                                            <label for="bb_party_gstin" class="control-label">GSTIN</label>
                                            <input type="text" id="bb_party_gstin" name="vat" class="form-control db-bb-input" placeholder="EX: 29XXXXX94381XX" maxlength="15" style="text-transform:uppercase;">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mbot5">
                                            <label for="bb_party_pan" class="control-label">PAN Number</label>
                                            <input type="text" id="bb_party_pan" name="pan_number" class="form-control db-bb-input" placeholder="Enter PAN Number" maxlength="10" style="text-transform:uppercase;">
                                        </div>
                                    </div>
                                </div>
                                <p class="db-bb-note"><strong>Note:</strong> PAN &amp; state auto-populate from valid 15-character GSTIN.</p>
                            </div>

                            <div class="db-bb-card mtop15">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group mbot0">
                                            <label for="bb_party_email" class="control-label">Email</label>
                                            <input type="email" id="bb_party_email" name="email" class="form-control db-bb-input" placeholder="Enter Email">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mbot0">
                                            <label for="bb_party_opening_balance" class="control-label">Opening Balance</label>
                                            <div class="db-bb-combo-input">
                                                <span class="db-bb-prefix">&#8377;</span>
                                                <input type="number" step="0.01" id="bb_party_opening_balance" name="opening_balance" class="form-control" value="0">
                                                <select name="balance_type" class="db-bb-inline-select">
                                                    <option value="to_collect" selected>To Collect</option>
                                                    <option value="to_pay">To Pay</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="db-bb-card mtop15">
                                <div class="form-group mbot0">
                                    <label for="bb_party_new_category" class="control-label">Or Add New Customer Category (optional)</label>
                                    <input type="text" id="bb_party_new_category" name="new_category_name" class="form-control db-bb-input" placeholder="e.g. Wholesale Buyers">
                                </div>
                            </div>
                        </div>

                        <!-- Pane 2: Address -->
                        <div class="db-bb-pane" data-bb-pane-id="party-address">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Billing Address</h5>
                                <div class="form-group">
                                    <label for="bb_billing_street" class="control-label">Billing Address</label>
                                    <textarea id="bb_billing_street" name="billing_street" rows="2" class="form-control" placeholder="Building, Street, Area"></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_billing_state" class="control-label">State</label>
                                            <input type="text" id="bb_billing_state" name="billing_state" class="form-control db-bb-input" placeholder="Enter State">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_billing_city" class="control-label">City</label>
                                            <input type="text" id="bb_billing_city" name="billing_city" class="form-control db-bb-input" placeholder="Enter City">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_billing_zip" class="control-label">PIN Code</label>
                                            <input type="text" id="bb_billing_zip" name="billing_zip" class="form-control db-bb-input" placeholder="Enter PIN Code">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_billing_country" class="control-label">Country</label>
                                            <select id="bb_billing_country" name="billing_country" class="selectpicker db-bb-select" data-width="100%" data-live-search="true">
                                                <option value="0">Select Country</option>
                                                <?php foreach (($countries ?? []) as $ct) {
                                                    $sel = (strcasecmp($ct['short_name'] ?? '', 'India') === 0) ? 'selected' : '';
                                                ?>
                                                <option value="<?= (int) $ct['country_id']; ?>" <?= $sel; ?>><?= e($ct['short_name']); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="db-bb-card mtop15">
                                <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
                                    <h5 class="tw-my-0 tw-font-semibold">Shipping Address</h5>
                                    <label class="tw-flex tw-items-center tw-gap-2 tw-m-0 tw-font-normal tw-cursor-pointer">
                                        <input type="checkbox" name="same_as_billing" id="bb_same_as_billing" value="1" checked>
                                        <span>Same as Billing Address</span>
                                    </label>
                                </div>
                                <div id="bb_shipping_fields_wrap" class="hide">
                                    <div class="form-group">
                                        <label for="bb_shipping_street" class="control-label">Shipping Address</label>
                                        <textarea id="bb_shipping_street" name="shipping_street" rows="2" class="form-control" placeholder="Building, Street, Area"></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="bb_shipping_state" class="control-label">State</label>
                                                <input type="text" id="bb_shipping_state" name="shipping_state" class="form-control db-bb-input" placeholder="Enter State">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="bb_shipping_city" class="control-label">City</label>
                                                <input type="text" id="bb_shipping_city" name="shipping_city" class="form-control db-bb-input" placeholder="Enter City">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="bb_shipping_zip" class="control-label">PIN Code</label>
                                                <input type="text" id="bb_shipping_zip" name="shipping_zip" class="form-control db-bb-input" placeholder="Enter PIN Code">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="bb_shipping_country" class="control-label">Country</label>
                                                <select id="bb_shipping_country" name="shipping_country" class="selectpicker db-bb-select" data-width="100%" data-live-search="true">
                                                    <option value="0">Select Country</option>
                                                    <?php foreach (($countries ?? []) as $ct) {
                                                        $sel = (strcasecmp($ct['short_name'] ?? '', 'India') === 0) ? 'selected' : '';
                                                    ?>
                                                    <option value="<?= (int) $ct['country_id']; ?>" <?= $sel; ?>><?= e($ct['short_name']); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 3: Credit Settings -->
                        <div class="db-bb-pane" data-bb-pane-id="party-credit">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Credit Settings</h5>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_credit_period" class="control-label">Credit Period (Days)</label>
                                            <input type="number" min="0" id="bb_credit_period" name="credit_period_days" class="form-control db-bb-input" value="30" placeholder="e.g. 30">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_credit_limit" class="control-label">Credit Limit</label>
                                            <div class="db-bb-combo-input">
                                                <span class="db-bb-prefix">&#8377;</span>
                                                <input type="number" min="0" step="0.01" id="bb_credit_limit" name="credit_limit" class="form-control" value="0" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 4: Contact Person Details -->
                        <div class="db-bb-pane" data-bb-pane-id="party-contact">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Contact Person Details</h5>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_cp_name" class="control-label">Contact Person Name</label>
                                            <input type="text" id="bb_cp_name" name="contact_person_name" class="form-control db-bb-input" placeholder="Full Name">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_cp_phone" class="control-label">Contact Phone</label>
                                            <input type="text" id="bb_cp_phone" name="contact_person_phone" class="form-control db-bb-input" placeholder="Mobile Number">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group mbot0">
                                            <label for="bb_cp_email" class="control-label">Contact Email</label>
                                            <input type="email" id="bb_cp_email" name="contact_person_email" class="form-control db-bb-input" placeholder="contact@company.com">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 5: Party Bank Account -->
                        <div class="db-bb-pane" data-bb-pane-id="party-bank">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Party Bank Account</h5>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_bank_holder" class="control-label">Account Holder Name</label>
                                            <input type="text" id="bb_bank_holder" name="bank_account_holder" class="form-control db-bb-input" placeholder="Account Holder Name">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_bank_acc" class="control-label">Bank Account Number</label>
                                            <input type="text" id="bb_bank_acc" name="bank_account_number" class="form-control db-bb-input" placeholder="Account Number">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_bank_ifsc" class="control-label">IFSC Code</label>
                                            <input type="text" id="bb_bank_ifsc" name="bank_ifsc" class="form-control db-bb-input" placeholder="e.g. HDFC0001234" style="text-transform:uppercase;">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="bb_bank_name" class="control-label">Bank Name</label>
                                            <input type="text" id="bb_bank_name" name="bank_name" class="form-control db-bb-input" placeholder="Bank Name">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mbot0">
                                            <label for="bb_bank_branch" class="control-label">Branch Name</label>
                                            <input type="text" id="bb_bank_branch" name="bank_branch" class="form-control db-bb-input" placeholder="Branch">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mbot0">
                                            <label for="bb_upi_id" class="control-label">UPI ID</label>
                                            <input type="text" id="bb_upi_id" name="upi_id" class="form-control db-bb-input" placeholder="name@upi">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pane 6: Custom Fields -->
                        <div class="db-bb-pane" data-bb-pane-id="party-custom">
                            <div class="db-bb-card">
                                <h5 class="tw-mt-0 tw-mb-3 tw-font-semibold">Custom Fields</h5>
                                <div id="bb_party_custom_fields_wrap">
                                    <?= render_custom_fields('customers'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer db-bb-modal-footer">
                <?php if ($dbPartyInline) { ?>
                <a href="<?= admin_url('clients'); ?>" class="btn btn-default db-bb-btn-cancel">Cancel</a>
                <?php } else { ?>
                <button type="button" class="btn btn-default db-bb-btn-cancel" data-dismiss="modal">Cancel</button>
                <?php } ?>
                <div class="db-bb-footer-actions">
                    <button type="button" id="db_party_save_and_new_btn" class="btn btn-default db-bb-btn-ghost">Save &amp; New</button>
                    <button type="submit" id="db_party_save_btn" class="btn btn-primary db-bb-btn-primary">Save</button>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>
