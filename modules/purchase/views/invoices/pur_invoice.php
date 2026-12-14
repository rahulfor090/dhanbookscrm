<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
  <div class="content">
    <div class="row">
      <?php echo form_open_multipart(admin_url('purchase/pur_invoice_form'), ['id' => 'pur_invoice-form', 'class' => '_pur_invoice_form _transaction_form']); ?>
      <?php if (isset($pur_invoice)) {
          echo form_hidden('isedit');
      } ?>
      <?php $additional_discount = 0; ?>
      <input type="hidden" name="additional_discount" value="<?php echo pur_html_entity_decode($additional_discount); ?>">
      <input type="hidden" name="tags" value="<?php echo isset($pur_invoice) ? pur_html_entity_decode(prep_tags_input(get_tags_in($pur_invoice->id, 'pur_invoice'))) : ''; ?>">
      <?php echo form_hidden('id', (isset($pur_invoice) ? $pur_invoice->id : '')); ?>

      <?php
        $prefix         = get_purchase_option('pur_inv_prefix');
        $next_number    = get_purchase_option('next_inv_number');
        $number         = (isset($pur_invoice) ? $pur_invoice->number : $next_number);
        $invoice_number = (isset($pur_invoice) ? $pur_invoice->invoice_number : $prefix . str_pad($next_number, 5, '0', STR_PAD_LEFT));
        $vendor_invoice_number = (isset($pur_invoice) && $pur_invoice->vendor_invoice_number != '') ? $pur_invoice->vendor_invoice_number : $invoice_number;
        echo form_hidden('number', $number);

        $base_currency = get_base_currency();
        $po_currency   = $base_currency;
        if (isset($pur_invoice) && $pur_invoice->currency != 0) {
            $po_currency = pur_get_currency_by_id($pur_invoice->currency);
        }
        $from_currency = (isset($pur_invoice) && $pur_invoice->from_currency != null) ? $pur_invoice->from_currency : $base_currency->id;
        echo form_hidden('from_currency', $from_currency);

        $vCompany = isset($selected_vendor) ? ($selected_vendor->company ?? '') : '';
        $vStreet  = isset($selected_vendor) ? ($selected_vendor->billing_street ?? ($selected_vendor->address ?? '--')) : '--';
        $vCity    = isset($selected_vendor) ? ($selected_vendor->billing_city ?? ($selected_vendor->city ?? '--')) : '--';
        $vState   = isset($selected_vendor) ? ($selected_vendor->billing_state ?? ($selected_vendor->state ?? '--')) : '--';
        $vCountry = isset($selected_vendor) ? get_country_short_name($selected_vendor->billing_country ?? ($selected_vendor->country ?? 0)) : '--';
        $vZip     = isset($selected_vendor) ? ($selected_vendor->billing_zip ?? ($selected_vendor->zip ?? '--')) : '--';
        $vVat     = isset($selected_vendor) ? ($selected_vendor->vat ?? '') : '';

        $sStreet  = isset($selected_vendor) ? ($selected_vendor->shipping_street ?? '--') : '--';
        $sCity    = isset($selected_vendor) ? ($selected_vendor->shipping_city ?? '--') : '--';
        $sState   = isset($selected_vendor) ? ($selected_vendor->shipping_state ?? '--') : '--';
        $sCountry = isset($selected_vendor) ? get_country_short_name($selected_vendor->shipping_country ?? 0) : '--';
        $sZip     = isset($selected_vendor) ? ($selected_vendor->shipping_zip ?? '--') : '--';
      ?>

      <div class="col-md-12">
        <h4 class="tw-mt-0 tw-font-bold tw-text-lg tw-text-neutral-700 tw-flex tw-items-center tw-space-x-2">
          <span>
            <?php echo isset($pur_invoice) ? ('Edit Purchase Invoice - ' . pur_html_entity_decode($pur_invoice->invoice_number)) : 'Create New Purchase Invoice'; ?>
          </span>
        </h4>

        <div class="panel_s invoice accounting-template estimate">
          <div class="panel-body">
            <!-- Top Banner matching Sales Invoice Template Design Card -->
            <div class="tw-mb-6 tw-p-4 tw-rounded-xl tw-border tw-border-solid" style="background: linear-gradient(135deg, #f0f5ff 0%, #f7f9ff 100%); border-color: #d6e2ff;">
              <div class="tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-3">
                <div class="tw-flex tw-items-center tw-gap-3">
                  <div class="tw-w-10 tw-h-10 tw-rounded-lg tw-flex tw-items-center tw-justify-center tw-text-white" style="background:#172b53;">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                  </div>
                  <div>
                    <div class="tw-font-bold tw-text-neutral-900 tw-text-sm">Purchase Invoice Entry</div>
                    <div class="tw-text-xs tw-text-neutral-600">Record vendor bills, GST input tax, HSN/SAC &amp; discounts</div>
                  </div>
                </div>
                <div class="tw-flex tw-items-center tw-gap-2">
                  <span class="tw-px-3 tw-py-1.5 tw-bg-white tw-rounded-lg tw-border tw-border-solid tw-border-neutral-200 tw-text-xs tw-font-semibold tw-text-neutral-700">
                    Code: <strong class="tw-text-primary"><?php echo pur_html_entity_decode($invoice_number); ?></strong>
                  </span>
                </div>
              </div>
            </div>

            <div class="row">
              <!-- Left Column -->
              <div class="col-md-6">
                <div class="f_client_id">
                  <div class="form-group select-placeholder">
                    <label for="vendor" class="control-label">
                      <span class="text-danger">* </span><?php echo _l('pur_vendor'); ?>
                    </label>
                    <div class="input-group input-group-select">
                      <select name="vendor" id="vendor" class="selectpicker" onchange="pur_vendor_change(this); return false;" required="true" data-live-search="true" data-width="100%" data-none-selected-text="Select and begin typing">
                        <option value=""></option>
                        <?php foreach ($vendors as $ven) { ?>
                        <option value="<?php echo pur_html_entity_decode($ven['userid']); ?>" <?php if (isset($pur_invoice) && $pur_invoice->vendor == $ven['userid']) { echo 'selected'; } ?>>
                          <?php echo pur_html_entity_decode(($ven['vendor_code'] ?? '') . ' ' . $ven['company']); ?>
                        </option>
                        <?php } ?>
                      </select>
                      <?php if (has_permission('purchase_vendors', '', 'create') || is_admin()) { ?>
                      <div class="input-group-btn">
                        <a href="#" id="db-pur-add-vendor-btn" class="btn btn-default" title="Create New Vendor / Party" data-toggle="modal" data-target="#db_billbook_party_modal">
                          <i class="fa fa-plus"></i>
                        </a>
                      </div>
                      <?php } ?>
                    </div>
                  </div>
                </div>

                <div class="row" id="db-pur-vendor-address-box">
                  <div class="col-md-12">
                    <hr class="hr-10" />
                  </div>
                  <div class="col-md-6">
                    <p class="bold">Bill From</p>
                    <address class="tw-text-neutral-500 tw-text-xs">
                      <span class="pur_billing_street"><?php echo pur_html_entity_decode($vStreet ?: '--'); ?></span><br />
                      <span class="pur_billing_city"><?php echo pur_html_entity_decode($vCity ?: '--'); ?></span>,
                      <span class="pur_billing_state"><?php echo pur_html_entity_decode($vState ?: '--'); ?></span><br />
                      <span class="pur_billing_country"><?php echo pur_html_entity_decode($vCountry ?: '--'); ?></span>,
                      <span class="pur_billing_zip"><?php echo pur_html_entity_decode($vZip ?: '--'); ?></span>
                      <?php if ($vVat !== '') { ?><br /><span class="pur_billing_gstin">GSTIN: <?php echo pur_html_entity_decode($vVat); ?></span><?php } else { ?><br /><span class="pur_billing_gstin"></span><?php } ?>
                    </address>
                  </div>
                  <div class="col-md-6">
                    <p class="bold">Ship To</p>
                    <address class="tw-text-neutral-500 tw-text-xs">
                      <span class="pur_shipping_street"><?php echo pur_html_entity_decode($sStreet ?: '--'); ?></span><br />
                      <span class="pur_shipping_city"><?php echo pur_html_entity_decode($sCity ?: '--'); ?></span>,
                      <span class="pur_shipping_state"><?php echo pur_html_entity_decode($sState ?: '--'); ?></span><br />
                      <span class="pur_shipping_country"><?php echo pur_html_entity_decode($sCountry ?: '--'); ?></span>,
                      <span class="pur_shipping_zip"><?php echo pur_html_entity_decode($sZip ?: '--'); ?></span>
                    </address>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="invoice_number"><span class="text-danger">* </span><?php echo _l('invoice_code'); ?></label>
                      <input type="text" id="invoice_number" name="invoice_number" class="form-control" value="<?php echo pur_html_entity_decode($invoice_number); ?>" readonly required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <?php echo render_input('vendor_invoice_number', 'invoice_number', $vendor_invoice_number, 'text'); ?>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <?php $invoice_date = (isset($pur_invoice) ? _d($pur_invoice->invoice_date) : _d(date('Y-m-d'))); ?>
                    <?php echo render_date_input('invoice_date', '<span class="text-danger">* </span>' . _l('invoice_date'), $invoice_date, ['required' => 'true']); ?>
                  </div>
                  <div class="col-md-6">
                    <?php $duedate = (isset($pur_invoice) ? _d($pur_invoice->duedate) : _d(date('Y-m-d'))); ?>
                    <?php echo render_date_input('duedate', _l('pur_due_date'), $duedate); ?>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="pur_order"><?php echo _l('pur_order'); ?></label>
                      <select name="pur_order" id="pur_order" class="selectpicker" onchange="pur_order_change(this); return false;" data-live-search="true" data-width="100%" data-none-selected-text="<?php echo _l('ticket_settings_none_assigned'); ?>">
                        <option value=""></option>
                        <?php foreach ($pur_orders as $ct) { ?>
                        <option value="<?php echo pur_html_entity_decode($ct['id']); ?>" <?php if (isset($pur_invoice) && $pur_invoice->pur_order == $ct['id']) { echo 'selected'; } ?>>
                          <?php echo pur_html_entity_decode($ct['pur_order_number']); ?>
                        </option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="contract"><?php echo _l('contract'); ?></label>
                      <select name="contract" id="contract" class="selectpicker" onchange="contract_change(this); return false;" data-live-search="true" data-width="100%" data-none-selected-text="<?php echo _l('ticket_settings_none_assigned'); ?>">
                        <option value=""></option>
                        <?php foreach ($contracts as $ct) { ?>
                        <option value="<?php echo pur_html_entity_decode($ct['id']); ?>" <?php if (isset($pur_invoice) && $pur_invoice->contract == $ct['id']) { echo 'selected'; } ?>>
                          <?php echo pur_html_entity_decode($ct['contract_number']); ?>
                        </option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Right Column (matching Sales Invoice spacing & structure) -->
              <div class="col-md-6">
                <div class="tw-ml-3">
                  <div class="row">
                    <div class="col-md-6">
                      <?php
                        $currency_attr = ['data-show-subtext' => true, 'required' => true];
                        $selected      = '';
                        foreach ($currencies as $currency) {
                            if (isset($pur_invoice) && $pur_invoice->currency != 0) {
                                if ($currency['id'] == $pur_invoice->currency) {
                                    $selected = $currency['id'];
                                }
                            } else {
                                if ($currency['isdefault'] == 1) {
                                    $selected = $currency['id'];
                                }
                            }
                        }
                      ?>
                      <div class="form-group select-placeholder">
                        <label for="currency" class="control-label"><span class="text-danger">* </span><?php echo _l('invoice_add_edit_currency'); ?></label>
                        <?php echo render_select('currency', $currencies, ['id', 'name', 'symbol'], '', $selected, $currency_attr); ?>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div id="recurring_div" class="<?php if (isset($pur_invoice) && $pur_invoice->pur_order != null) { echo 'hide'; } ?>">
                        <div class="form-group select-placeholder">
                          <label for="recurring" class="control-label"><?php echo _l('invoice_add_edit_recurring'); ?></label>
                          <select name="recurring" id="recurring" class="selectpicker" data-live-search="true" data-width="100%" data-none-selected-text="<?php echo _l('ticket_settings_none_assigned'); ?>">
                            <?php for ($i = 0; $i <= 12; $i++) {
                                $recSel = (isset($pur_invoice) && $pur_invoice->recurring == $i) ? 'selected' : '';
                                if ($i == 0) {
                                    $recStr = _l('invoice_add_edit_recurring_no');
                                } elseif ($i == 1) {
                                    $recStr = _l('invoice_add_edit_recurring_month', $i);
                                } else {
                                    $recStr = _l('invoice_add_edit_recurring_months', $i);
                                }
                            ?>
                            <option value="<?php echo $i; ?>" <?php echo $recSel; ?>><?php echo $recStr; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div id="cycles_wrapper" class="<?php if (!isset($pur_invoice) || (isset($pur_invoice) && $pur_invoice->recurring == 0)) { echo 'hide'; } ?>">
                    <?php $cVal = (isset($pur_invoice) ? $pur_invoice->cycles : 0); ?>
                    <div class="form-group recurring-cycles">
                      <label for="cycles">
                        <?php echo _l('recurring_total_cycles'); ?>
                        <?php if (isset($pur_invoice) && $pur_invoice->total_cycles > 0) {
                            echo '<small>' . _l('cycles_passed', $pur_invoice->total_cycles) . '</small>';
                        } ?>
                      </label>
                      <div class="input-group">
                        <input type="number" class="form-control" <?php if ($cVal == 0) { echo 'disabled'; } ?> name="cycles" id="cycles" value="<?php echo $cVal; ?>" <?php if (isset($pur_invoice) && $pur_invoice->total_cycles > 0) { echo 'min="' . ($pur_invoice->total_cycles) . '"'; } ?>>
                        <div class="input-group-addon">
                          <div class="checkbox">
                            <input type="checkbox" <?php if ($cVal == 0) { echo 'checked'; } ?> id="unlimited_cycles">
                            <label for="unlimited_cycles"><?php echo _l('cycles_infinity'); ?></label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group select-placeholder">
                        <label for="discount_type" class="control-label"><?php echo _l('discount_type'); ?></label>
                        <select name="discount_type" class="selectpicker" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                          <option value="before_tax" <?php if (isset($pur_invoice) && $pur_invoice->discount_type == 'before_tax') { echo 'selected'; } ?>><?php echo _l('discount_type_before_tax'); ?></option>
                          <option value="after_tax" <?php if (!isset($pur_invoice) || (isset($pur_invoice) && ($pur_invoice->discount_type == 'after_tax' || $pur_invoice->discount_type == null))) { echo 'selected'; } ?>><?php echo _l('discount_type_after_tax'); ?></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <?php $transactionid = (isset($pur_invoice) ? $pur_invoice->transactionid : ''); ?>
                      <?php echo render_input('transactionid', 'transaction_id', $transactionid); ?>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <?php $transaction_date = (isset($pur_invoice) ? $pur_invoice->transaction_date : ''); ?>
                      <?php echo render_date_input('transaction_date', 'transaction_date', $transaction_date); ?>
                    </div>
                    <div class="col-md-6">
                      <div class="attachments">
                        <div class="attachment">
                          <div class="form-group">
                            <label for="attachment" class="control-label"><?php echo _l('ticket_add_attachments'); ?></label>
                            <div class="input-group">
                              <input type="file" extension="<?php echo str_replace('.', '', get_option('ticket_attachments_file_extensions')); ?>" filesize="<?php echo file_upload_max_size(); ?>" class="form-control" name="attachments[0]" accept="<?php echo get_ticket_form_accepted_mimes(); ?>">
                              <span class="input-group-btn">
                                <button class="btn btn-success add_more_attachments p8-half" data-max="10" type="button"><i class="fa fa-plus"></i></button>
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <?php $adminnote = (isset($pur_invoice) ? $pur_invoice->adminnote : ''); ?>
                  <?php echo render_textarea('adminnote', 'invoice_add_edit_admin_note', $adminnote, ['rows' => 3]); ?>
                </div>
              </div>
            </div>

            <?php $rel_id = (isset($pur_invoice) ? $pur_invoice->id : false); ?>
            <?php echo render_custom_fields('pur_invoice', $rel_id); ?>
          </div>

          <hr class="hr-panel-separator" />

          <!-- BillBook Item Section -->
          <div class="panel-body invoice-item">
            <div class="row">
              <div class="col-md-4">
                <?php $this->load->view('purchase/item_include/main_item_select', ['pur_enable_quick_add_item' => true]); ?>
              </div>
              <div class="col-md-8 <?php if ($po_currency->id == $base_currency->id) { echo 'hide'; } ?>" id="currency_rate_div">
                <div class="col-md-10 text-right">
                  <p class="mtop10"><?php echo _l('currency_rate'); ?><span id="convert_str"><?php echo ' (' . $base_currency->name . ' => ' . $po_currency->name . '): '; ?></span></p>
                </div>
                <div class="col-md-2 pull-right">
                  <?php $currency_rate = 1;
                    if (isset($pur_invoice) && $pur_invoice->currency != 0) {
                        $currency_rate = pur_get_currency_rate($base_currency->name, $po_currency->name);
                    }
                    echo render_input('currency_rate', '', $currency_rate, 'number', [], [], '', 'text-right');
                  ?>
                </div>
              </div>
            </div>

            <div class="table-responsive s_table db-bb-table-wrap">
              <table class="table invoice-items-table items table-main-invoice-edit has-calculations no-mtop db-pur-bb-items-table">
                <thead>
                  <tr>
                    <th width="4%" align="center">NO</th>
                    <th width="21%" align="left">ITEMS</th>
                    <th width="11%" align="left">HSN/SAC</th>
                    <th width="11%" align="right" class="qty">QTY</th>
                    <th width="12%" align="right">PRICE/ITEM (<span class="th_currency"><?php echo $po_currency->symbol ?: $po_currency->name; ?></span>)</th>
                    <th width="13%" align="right">DISCOUNT</th>
                    <th width="14%" align="right">TAX (GST)</th>
                    <th width="10%" align="right">AMOUNT (<span class="th_currency"><?php echo $po_currency->symbol ?: $po_currency->name; ?></span>)</th>
                    <th width="4%" align="center"><i class="fa fa-cog"></i></th>
                  </tr>
                </thead>
                <tbody>
                  <?php echo $pur_invoice_row_template; ?>
                </tbody>
              </table>
            </div>

            <!-- BillBook Add Item + Scan Barcode Action Bar -->
            <div class="db-bb-items-actions-bar">
              <button type="button" id="db-pur-add-item-btn" class="db-bb-add-item-dashed" title="Add Item (Shift + M)">
                <span>+ Add Item</span>
                <kbd class="db-bb-shortcut-hint">Shift + M</kbd>
              </button>
              <button type="button" id="db-scan-barcode-btn" class="btn btn-default db-bb-barcode-btn" data-toggle="modal" data-target="#db_barcode_scan_modal">
                <i class="fa-solid fa-barcode"></i> Scan Barcode
              </button>
            </div>

            <!-- BillBook Inline Subtotal Strip -->
            <div class="db-bb-subtotal-bar">
              <div class="db-bb-sub-cell db-bb-sub-title">Subtotal</div>
              <div class="db-bb-sub-cell">
                <span class="text-muted">Total Discount:</span>
                <strong id="db-pur-bb-total-discount"><?php echo e($po_currency->symbol ?? '₹'); ?> 0.00</strong>
              </div>
              <div class="db-bb-sub-cell">
                <span class="text-muted">GST / Tax:</span>
                <strong id="db-pur-bb-total-tax"><?php echo e($po_currency->symbol ?? '₹'); ?> 0.00</strong>
              </div>
              <div class="db-bb-sub-cell">
                <span class="text-muted">Grand Total:</span>
                <strong id="db-pur-bb-total-amount"><?php echo e($po_currency->symbol ?? '₹'); ?> 0.00</strong>
              </div>
            </div>

            <div class="col-md-8 col-md-offset-4">
              <table class="table text-right">
                <tbody>
                  <tr id="subtotal">
                    <td>
                      <span class="bold tw-text-neutral-700"><?php echo _l('subtotal'); ?> :</span>
                      <?php echo form_hidden('total_mn', ''); ?>
                    </td>
                    <td class="wh-subtotal"></td>
                  </tr>

                  <tr id="order_discount_percent">
                    <td>
                      <div class="row">
                        <div class="col-md-7">
                          <span class="bold tw-text-neutral-700"><?php echo _l('pur_discount'); ?> <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top" title="<?php echo _l('discount_percent_note'); ?>"></i></span>
                        </div>
                        <div class="col-md-3">
                          <?php $discount_total = isset($pur_invoice) ? $pur_invoice->discount_total : ''; ?>
                          <?php echo render_input('order_discount', '', $discount_total, 'number', ['onchange' => 'pur_calculate_total()', 'onblur' => 'pur_calculate_total()']); ?>
                        </div>
                        <div class="col-md-2">
                          <select name="add_discount_type" id="add_discount_type" class="selectpicker" onchange="pur_calculate_total(); return false;" data-width="100%" data-none-selected-text="<?php echo _l('ticket_settings_none_assigned'); ?>">
                            <option value="percent">%</option>
                            <option value="amount" selected><?php echo _l('amount'); ?></option>
                          </select>
                        </div>
                      </div>
                    </td>
                    <td class="order_discount_value"></td>
                  </tr>

                  <tr id="total_discount">
                    <td>
                      <span class="bold tw-text-neutral-700"><?php echo _l('total_discount'); ?> :</span>
                      <?php echo form_hidden('dc_total', ''); ?>
                    </td>
                    <td class="wh-total_discount"></td>
                  </tr>

                  <tr>
                    <td>
                      <div class="row">
                        <div class="col-md-7">
                          <span class="bold tw-text-neutral-700"><?php echo _l('pur_shipping_fee'); ?></span>
                        </div>
                        <div class="col-md-5">
                          <input type="number" onchange="pur_calculate_total()" onblur="pur_calculate_total()" value="<?php if (isset($pur_invoice)) { echo $pur_invoice->shipping_fee; } else { echo '0'; } ?>" class="form-control pull-left text-right" name="shipping_fee">
                        </div>
                      </div>
                    </td>
                    <td class="shiping_fee"></td>
                  </tr>

                  <tr id="totalmoney">
                    <td>
                      <span class="bold tw-text-neutral-700"><?php echo _l('grand_total'); ?> :</span>
                      <?php echo form_hidden('grand_total', ''); ?>
                    </td>
                    <td class="wh-total"></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div id="removed-items"></div>
          </div>

          <hr class="hr-panel-separator" />

          <div class="panel-body">
            <?php $vendor_note = (isset($pur_invoice) ? $pur_invoice->vendor_note : ''); ?>
            <?php echo render_textarea('vendor_note', 'vendor_note', $vendor_note, ['rows' => 4]); ?>
            <?php $terms = (isset($pur_invoice) ? $pur_invoice->terms : ''); ?>
            <?php echo render_textarea('terms', 'terms_and_conditions', $terms, ['rows' => 4], [], 'mtop15'); ?>
          </div>
        </div>

        <div class="btn-bottom-pusher"></div>
        <div class="btn-bottom-toolbar text-right">
          <a href="<?php echo admin_url('purchase/invoices'); ?>" class="btn btn-default mright5">Cancel</a>
          <button type="button" class="btn-tr save_detail btn btn-primary transaction-submit">
            <?php echo _l('submit'); ?>
          </button>
        </div>
      </div>

      <?php echo form_close(); ?>

      <?php
        $this->load->view('admin/invoice_items/item', [
            'taxes'         => $taxes ?? [],
            'currencies'    => $currencies ?? [],
            'items_groups'  => $items_groups ?? [],
            'base_currency' => $base_currency ?? null,
        ]);
        $this->load->view('admin/invoices/billbook_party_modal', [
            'db_party_action'       => admin_url('purchase/quick_create_vendor'),
            'db_party_default_type' => 'supplier',
            'db_party_title'        => 'Create New Vendor / Party',
            'customer_groups'       => $vendor_categories ?? [],
            'countries'             => $countries ?? [],
        ]);
      ?>

      <!-- Scan Barcode Modal -->
      <div class="modal fade" id="db_barcode_scan_modal" tabindex="-1" role="dialog" aria-labelledby="dbPurBarcodeScanTitle">
        <div class="modal-dialog modal-sm" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title" id="dbPurBarcodeScanTitle"><i class="fa-solid fa-barcode tw-mr-1"></i> Scan or Enter Barcode</h4>
            </div>
            <div class="modal-body">
              <div id="db_pur_barcode_error" class="alert alert-danger hide"></div>
              <div class="form-group">
                <label for="db_pur_barcode_input">Barcode / SKU / HSN / Item Name</label>
                <input type="text" id="db_pur_barcode_input" class="form-control" placeholder="Scan barcode or type code..." autocomplete="off">
              </div>
              <p class="text-muted tw-text-xs tw-mb-0">Works with USB barcode scanners (press Enter) or manual lookup.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" id="db_pur_barcode_lookup_btn" class="btn btn-primary">Add Item</button>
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
<?php require 'modules/purchase/assets/js/pur_invoice_js.php'; ?>
