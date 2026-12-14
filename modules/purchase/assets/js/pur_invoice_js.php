<script>
(function($) {
  "use strict";

  $("input[data-type='currency']").on({
    keyup: function() {
      formatCurrency($(this));
    },
    blur: function() {
      formatCurrency($(this), "blur");
    }
  });

  init_pi_currency();

  <?php if (get_purchase_option('item_by_vendor') != 1) { ?>
    init_ajax_search('items', '#item_select.ajax-search', undefined, admin_url + 'purchase/pur_commodity_code_search');
  <?php } ?>

  $("body").on('change', 'select[name="item_select"]', function() {
    var itemid = $(this).selectpicker('val');
    if (itemid != '') {
      pur_add_item_to_preview(itemid);
    }
  });

  $("body").on('change', 'select.taxes', function() {
    pur_calculate_total();
  });

  $("body").on('change', 'select[name="currency"]', function() {
    var currency_id = $(this).val();
    if (currency_id != '') {
      $.post(admin_url + 'purchase/get_currency_rate/' + currency_id).done(function(response) {
        response = JSON.parse(response);
        if (response.currency_rate != 1) {
          $('#currency_rate_div').removeClass('hide');
          $('input[name="currency_rate"]').val(response.currency_rate).change();
          $('#convert_str').html(response.convert_str);
          $('.th_currency').html(response.currency_name);
        } else {
          $('input[name="currency_rate"]').val(response.currency_rate).change();
          $('#currency_rate_div').addClass('hide');
          $('#convert_str').html(response.convert_str);
          $('.th_currency').html(response.currency_name);
        }
      });
    } else {
      alert_float('warning', "<?php echo _l('please_select_currency'); ?>");
    }
    init_pi_currency();
  });

  $("input[name='currency_rate']").on('change', function() {
    var currency_rate = $(this).val();
    var rows = $('.table.has-calculations tbody tr.item');
    $.each(rows, function() {
      var old_price = $(this).find('td.rate input[name="og_price"]').val();
      if (old_price) {
        var new_price = currency_rate * old_price;
        $(this).find('td.rate input[type="number"]').val(accounting.toFixed(new_price, app.options.decimal_places)).change();
      }
    });
  });

  $("body").on("change", 'select[name="discount_type"]', function() {
    if ($(this).val() === "") {
      $('input[name="order_discount"]').val(0);
    }
    pur_calculate_total();
  });

  $("body").on("change", "#recurring", function() {
    var val = $(this).val();
    if (val == 0 || val === '') {
      $('#cycles_wrapper').addClass('hide');
    } else {
      $('#cycles_wrapper').removeClass('hide');
    }
  });

  $("body").on("change", "#unlimited_cycles", function() {
    $('#cycles').prop('disabled', $(this).is(':checked'));
    if ($(this).is(':checked')) {
      $('#cycles').val(0);
    }
  });

  // Live preview amount for tr.main preview row
  function updatePurMainPreviewTotals() {
    var $m = $('.invoice-item tr.main');
    if (!$m.length) return;
    var qty = parseFloat($m.find('input[name="quantity"]').val()) || 0;
    var rate = parseFloat($m.find('input[name="unit_price"]').val()) || 0;
    var discPct = parseFloat($m.find('input[name="preview_discount"]').val()) || 0;
    var discMoney = parseFloat($m.find('input[name="preview_discount_money"]').val()) || 0;
    var gross = qty * rate;
    if (discPct > 0) {
      discMoney = (gross * discPct) / 100;
      $m.find('input[name="preview_discount_money"]').val(discMoney.toFixed(2));
    }
    var taxSum = 0;
    var itemTaxes = $m.find('select.taxes').selectpicker('val') || [];
    $.each(itemTaxes, function(_, tVal) {
      var tr = parseFloat($m.find('select.taxes option[value="' + tVal + '"]').data('taxrate')) || 0;
      var taxBase = $('select[name="discount_type"]').val() === 'before_tax' ? Math.max(0, gross - discMoney) : gross;
      taxSum += (taxBase * tr) / 100;
    });
    $m.find('.tax_value input').val(taxSum.toFixed(2));
    var netAmt = Math.max(0, gross + taxSum - discMoney);
    $m.find('td.label_total_after_discount').html(typeof format_money === 'function' ? format_money(netAmt, true) : netAmt.toFixed(2));
  }

  $(document).on('input change', '.invoice-item tr.main input[name="quantity"], .invoice-item tr.main input[name="unit_price"], .invoice-item tr.main input[name="preview_discount"], .invoice-item tr.main input[name="preview_discount_money"], .invoice-item tr.main select.taxes', updatePurMainPreviewTotals);

  // + Add Item dashed button & Shift + M shortcut
  $(document).on('click', '#db-pur-add-item-btn', function() {
    var preview = pur_get_item_preview_values();
    var hasData = $.trim(preview.item_name || '') !== '' || parseFloat(preview.unit_price || 0) > 0;
    if (hasData) {
      pur_add_item_to_table(preview, undefined);
    } else {
      pur_add_item_to_table({
        item_name: '',
        description: '',
        hsn_sac: '',
        quantity: 1,
        unit_name: 'PCS',
        unit_price: 0,
        taxname: [],
        item_code: '',
        unit_id: '',
        tax_rate: '',
        discount: '',
        discount_money: ''
      }, 0, true);
    }
  });

  $(document).on('keydown', function(e) {
    if (e.shiftKey && !e.ctrlKey && !e.altKey && !e.metaKey && (e.key === 'M' || e.key === 'm')) {
      var activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
      if (activeTag !== 'input' && activeTag !== 'textarea' && !$('.modal.in').length) {
        e.preventDefault();
        $('#db-pur-add-item-btn').trigger('click');
      }
    }
  });

  // Scan Barcode modal & lookup for Purchase Invoice
  var $purBcModal = $('#db_barcode_scan_modal');
  $purBcModal.on('shown.bs.modal', function() {
    $('#db_pur_barcode_error').addClass('hide').text('');
    $('#db_pur_barcode_input').val('').trigger('focus');
  });

  function performPurBarcodeLookup() {
    var code = $.trim($('#db_pur_barcode_input').val());
    if (!code) {
      $('#db_pur_barcode_error').removeClass('hide').text('Please scan or enter a barcode, HSN/SAC, or item name.');
      return;
    }
    var $btn = $('#db_pur_barcode_lookup_btn');
    $btn.prop('disabled', true).text('Searching...');
    $('#db_pur_barcode_error').addClass('hide').text('');

    $.getJSON(admin_url + 'invoices/find_item_by_barcode', { code: code })
      .done(function(res) {
        if (res && res.found && res.item) {
          window.dbAddCreatedItemToInvoice(res.item);
          $purBcModal.modal('hide');
          if (typeof alert_float === 'function') {
            alert_float('success', 'Added item: ' + res.item.description);
          }
        } else {
          $('#db_pur_barcode_error').removeClass('hide').text((res && res.message) || 'Item not found.');
        }
      })
      .fail(function() {
        $('#db_pur_barcode_error').removeClass('hide').text('Error looking up barcode.');
      })
      .always(function() {
        $btn.prop('disabled', false).text('Add Item');
      });
  }

  $(document).on('click', '#db_pur_barcode_lookup_btn', performPurBarcodeLookup);
  $(document).on('keydown', '#db_pur_barcode_input', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      performPurBarcodeLookup();
    }
  });

  // Auto-commit filled tr.main item before submitting Purchase Invoice on Save
  var purAutoCommittingMain = false;
  document.addEventListener('click', function(e) {
    if (purAutoCommittingMain) return;
    var submitTrigger = e.target && e.target.closest ? e.target.closest('.transaction-submit') : null;
    if (!submitTrigger) return;
    var $form = $(submitTrigger).closest('#pur_invoice-form');
    if (!$form.length) return;

    var preview = pur_get_item_preview_values();
    var hasPreviewName = $.trim(preview.item_name || '') !== '';
    var hasPreviewRate = $.trim(String(preview.unit_price || '')) !== '' && parseFloat(preview.unit_price) > 0;
    if (!hasPreviewName && !hasPreviewRate) return;

    e.preventDefault();
    e.stopPropagation();
    if (typeof e.stopImmediatePropagation === 'function') {
      e.stopImmediatePropagation();
    }

    pur_add_item_to_table(preview, undefined);
    setTimeout(function() {
      purAutoCommittingMain = true;
      try {
        submitTrigger.click();
      } finally {
        setTimeout(function() { purAutoCommittingMain = false; }, 100);
      }
    }, 60);
  }, true);

  // Hook for BillBook Create New Item (#sales_item_modal) -> add directly to Purchase Invoice
  window.dbAddCreatedItemToInvoice = function(item) {
    if (!item) return;
    var taxSelected = [];
    if (item.taxname && item.taxrate) {
      taxSelected.push(item.taxname + '|' + item.taxrate);
    }
    if (item.taxname_2 && item.taxrate_2) {
      taxSelected.push(item.taxname_2 + '|' + item.taxrate_2);
    }
    var purRate = parseFloat(item.purchase_price || 0) > 0 ? item.purchase_price : (item.rate || 0);
    pur_add_item_to_table({
      item_name: item.description || '',
      description: (item.long_description || '').replace(/(<|&lt;)br\s*\/*(>|&gt;)/g, ' '),
      hsn_sac: item.hsn_sac || '',
      quantity: 1,
      unit_name: item.unit || 'PCS',
      unit_price: purRate,
      taxname: taxSelected,
      item_code: item.itemid || item.id || '',
      unit_id: '',
      tax_rate: item.taxrate || '',
      discount: item.discount_percent || ''
    }, item.itemid || item.id || 0);
  };
})(jQuery);

var lastAddedItemKey = null;

function formatNumber(n) {
  "use strict";
  return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, "<?php echo get_option('thousand_separator'); ?>");
}

function formatCurrency(input, blur) {
  "use strict";
  var input_val = input.val();
  if (input_val === "") { return; }
  var original_len = input_val.length;
  var caret_pos = input.prop("selectionStart");
  if (input_val.indexOf("<?php echo get_option('decimal_separator'); ?>") >= 0) {
    var decimal_pos = input_val.indexOf("<?php echo get_option('decimal_separator'); ?>");
    var left_side = formatNumber(input_val.substring(0, decimal_pos));
    var right_side = formatNumber(input_val.substring(decimal_pos)).substring(0, 2);
    input_val = left_side + "<?php echo get_option('decimal_separator'); ?>" + right_side;
  } else {
    input_val = formatNumber(input_val);
  }
  input.val(input_val);
  var updated_len = input_val.length;
  caret_pos = updated_len - original_len + caret_pos;
  input[0].setSelectionRange(caret_pos, caret_pos);
}

function numberWithCommas(x) {
  "use strict";
  x = x.toString().replace('.', "<?php echo get_option('decimal_separator'); ?>");
  return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "<?php echo get_option('thousand_separator'); ?>");
}

function removeCommas(str) {
  "use strict";
  var decimal_separator = '<?php echo get_option('decimal_separator'); ?>';
  if (decimal_separator == ',') {
    str = str.split('.').join('');
    return str.replace(',', '.');
  }
  return str.replace(/,/g, '');
}

function contract_change(el) {
  "use strict";
  if (el.value != '') {
    $.post(admin_url + 'purchase/contract_change/' + el.value).done(function(response) {
      response = JSON.parse(response);
      $('select[name="pur_order"]').val(response.purchase_order).change();
    });
  }
}

function pur_order_change(el) {
  "use strict";
  if (el.value != '') {
    $.post(admin_url + 'purchase/pur_order_change/' + el.value).done(function(response) {
      response = JSON.parse(response);
      if (response) {
        $('select[name="currency"]').val(response.currency).change();
        $('input[name="currency_rate"]').val(response.currency_rate).change();
        $('input[name="shipping_fee"]').val(response.shipping_fee);
        $('input[name="order_discount"]').val(response.order_discount);
        $('select[name="add_discount_type"]').val('amount');
        $('select[name="discount_type"]').val(response.discount_type).change();

        $('.invoice-item table.invoice-items-table.items tbody').html('');
        $('.invoice-item table.invoice-items-table.items tbody').append(response.list_item);

        $('input[name="discount_percent"]').val(response.discount_percent).change();

        setTimeout(function() {
          pur_calculate_total();
        }, 15);

        init_selectpicker();
        pur_reorder_items('.invoice-item');
        pur_clear_item_preview_values('.invoice-item');
        $('body').find('#items-warning').remove();
        $("body").find('.dt-loader').remove();
        $('#item_select').selectpicker('val', '');
      }
    });

    $('#recurring_div').addClass('hide');
    $('select[name="recurring"]').val(0).change();
  } else {
    $('#recurring_div').removeClass('hide');
    $('select[name="recurring"]').val(0).change();
  }
}

function pur_vendor_change(el) {
  "use strict";
  if (el.value != '') {
    $.post(admin_url + 'purchase/pur_vendors_change/' + el.value).done(function(response) {
      response = JSON.parse(response);
      $('select[name="currency"]').val(response.currency_id).change();

      if (response.vendor_info) {
        var vi = response.vendor_info;
        $('.pur_billing_street').text(vi.billing_street || '--');
        $('.pur_billing_city').text(vi.billing_city || '--');
        $('.pur_billing_state').text(vi.billing_state || '--');
        $('.pur_billing_country').text(vi.billing_country || '--');
        $('.pur_billing_zip').text(vi.billing_zip || '--');
        $('.pur_billing_gstin').text(vi.vat ? ('GSTIN: ' + vi.vat) : '');
        $('.pur_shipping_street').text(vi.shipping_street || vi.billing_street || '--');
        $('.pur_shipping_city').text(vi.shipping_city || vi.billing_city || '--');
        $('.pur_shipping_state').text(vi.shipping_state || vi.billing_state || '--');
        $('.pur_shipping_country').text(vi.shipping_country || vi.billing_country || '--');
        $('.pur_shipping_zip').text(vi.shipping_zip || vi.billing_zip || '--');
      }

      $('select[name="pur_order"]').html('');
      $('select[name="pur_order"]').append(response.po_html);
      $('select[name="pur_order"]').selectpicker('refresh');

      $('select[name="contract"]').html('');
      $('select[name="contract"]').append(response.html);
      $('select[name="contract"]').selectpicker('refresh');

      <?php if (get_purchase_option('item_by_vendor') == 1) { ?>
      if (response.option_html != '') {
        $('#item_select').html(response.option_html);
        $('.selectpicker').selectpicker('refresh');
      } else if (response.option_html == '') {
        init_ajax_search('items', '#item_select.ajax-search', undefined, admin_url + 'purchase/pur_commodity_code_search/purchase_price/can_be_purchased/' + el.value);
      }
      <?php } ?>
    });
  }
}

function subtotal_change(el) {
  "use strict";
  var tax = $('#tax').val();
  if (tax == '') { tax = '0'; }
  var total_value = parseFloat(removeCommas(el.value)) + parseFloat(removeCommas(tax));
  $('#total').val(numberWithCommas(total_value));
}

function tax_rate_change(el) {
  "use strict";
  var subtotal = $('#subtotal').val();
  if (el.value != '') {
    $.post(admin_url + 'purchase/tax_rate_change/' + el.value).done(function(response) {
      response = JSON.parse(response);
      var tax_value = parseFloat(removeCommas(subtotal) * response.rate) / 100;
      var total_value = parseFloat(removeCommas(subtotal)) + tax_value;
      $('#tax').val(numberWithCommas(tax_value));
      $('#total').val(numberWithCommas(total_value));
    });
  }
}

function pur_calculate_total(from_discount_money) {
  "use strict";
  if ($('body').hasClass('no-calculate-total')) {
    return false;
  }

  var calculated_tax,
    taxrate,
    item_taxes,
    row,
    _amount,
    _tax_name,
    taxes = {},
    subtotal = 0,
    total = 0,
    total_tax_money = 0,
    quantity = 1,
    total_discount_calculated = 0,
    item_total_payment,
    rows = $('.table.has-calculations tbody tr.item'),
    subtotal_area = $('#subtotal'),
    adjustment = $('input[name="adjustment"]').val(),
    discount_type = $('select[name="discount_type"]').val(),
    additional_discount = $('input[name="additional_discount"]').val() || 0,
    add_discount_type = $('select[name="add_discount_type"]').val();

  var shipping_fee = $('input[name="shipping_fee"]').val();
  if (shipping_fee == '' || isNaN(parseFloat(shipping_fee))) {
    shipping_fee = 0;
    $('input[name="shipping_fee"]').val(0);
  }

  $('.wh-tax-area').remove();

  $.each(rows, function() {
    var item_discount = 0;
    var item_discount_money = 0;
    var item_discount_from_percent = 0;
    var item_discount_percent = 0;
    var item_tax = 0,
        item_amount = 0;

    quantity = $(this).find('[data-quantity]').val();
    if (quantity === '') {
      quantity = 1;
      $(this).find('[data-quantity]').val(1);
    }

    item_discount_percent = $(this).find('input.db-pur-disc-pct').val();
    item_discount_money = $(this).find('input.db-pur-disc-money').val();

    if (isNaN(item_discount_percent) || item_discount_percent == '') {
      item_discount_percent = 0;
    }
    if (isNaN(item_discount_money) || item_discount_money == '') {
      item_discount_money = 0;
    }

    if (from_discount_money == 1 && item_discount_money > 0) {
      $(this).find('input.db-pur-disc-pct').val('');
      item_discount_percent = 0;
    }

    var rateVal = parseFloat($(this).find('td.rate input[type="number"]').val()) || 0;
    _amount = accounting.toFixed(rateVal * parseFloat(quantity), app.options.decimal_places);
    item_amount = _amount;
    _amount = parseFloat(_amount);

    $(this).find('td.into_money').html(format_money(_amount));
    $(this).find('td._into_money input').val(_amount);

    subtotal += _amount;
    row = $(this);
    item_taxes = $(this).find('select.taxes').val();

    if (discount_type == 'after_tax') {
      if (item_taxes) {
        $.each(item_taxes, function(i, taxname) {
          taxrate = parseFloat(row.find('select.taxes [value="' + taxname + '"]').data('taxrate')) || 0;
          calculated_tax = (_amount / 100 * taxrate);
          item_tax += calculated_tax;
          if (!taxes.hasOwnProperty(taxname)) {
            if (taxrate != 0) {
              _tax_name = taxname.split('|');
              var tax_row = '<tr class="wh-tax-area"><td>' + _tax_name[0] + ' (' + taxrate + '%)</td><td id="tax_id_' + slugify(taxname) + '"></td></tr>';
              $(subtotal_area).after(tax_row);
              taxes[taxname] = calculated_tax;
            }
          } else {
            taxes[taxname] += calculated_tax;
          }
        });
      }
    }

    if (item_discount_percent > 0 && from_discount_money != 1) {
      if (discount_type == 'after_tax') {
        item_discount_from_percent = (parseFloat(item_amount) + parseFloat(item_tax)) * parseFloat(item_discount_percent) / 100;
      } else if (discount_type == 'before_tax') {
        item_discount_from_percent = parseFloat(item_amount) * parseFloat(item_discount_percent) / 100;
      }
      if (item_discount_from_percent != item_discount_money) {
        item_discount_money = item_discount_from_percent;
      }
    }

    if (item_discount_money > 0) {
      item_discount = parseFloat(item_discount_money);
    }

    total_discount_calculated += parseFloat(item_discount);
    $(this).find('input.db-pur-disc-money').val(item_discount > 0 ? item_discount.toFixed(2) : '');

    if (discount_type == 'before_tax') {
      if (item_taxes) {
        var after_dc_amount = Math.max(0, _amount - parseFloat(item_discount));
        $.each(item_taxes, function(i, taxname) {
          taxrate = parseFloat(row.find('select.taxes [value="' + taxname + '"]').data('taxrate')) || 0;
          calculated_tax = (after_dc_amount / 100 * taxrate);
          item_tax += calculated_tax;
          if (!taxes.hasOwnProperty(taxname)) {
            if (taxrate != 0) {
              _tax_name = taxname.split('|');
              var tax_row = '<tr class="wh-tax-area"><td>' + _tax_name[0] + ' (' + taxrate + '%)</td><td id="tax_id_' + slugify(taxname) + '"></td></tr>';
              $(subtotal_area).after(tax_row);
              taxes[taxname] = calculated_tax;
            }
          } else {
            taxes[taxname] += calculated_tax;
          }
        });
      }
    }

    var after_tax = _amount + item_tax;
    item_total_payment = Math.max(0, parseFloat(item_amount) + parseFloat(item_tax) - parseFloat(item_discount));

    $(this).find('td.total_after_discount input').val(item_total_payment.toFixed(2));
    $(this).find('td.label_total_after_discount').html(format_money(item_total_payment));
    $(this).find('td._total').html(format_money(after_tax));
    $(this).find('td._total_after_tax input').val(after_tax.toFixed(2));
    $(this).find('.tax_value input').val(item_tax.toFixed(2));
  });

  var order_discount_percent = $('input[name="order_discount"]').val();
  var order_discount_percent_val = 0;

  if ((order_discount_percent !== '' && order_discount_percent != 0) && discount_type == 'before_tax' && add_discount_type == 'percent') {
    order_discount_percent_val = (subtotal * order_discount_percent) / 100;
    total_discount_calculated += parseFloat(order_discount_percent_val);
  } else if ((order_discount_percent !== '' && order_discount_percent != 0) && discount_type == 'before_tax' && add_discount_type == 'amount') {
    order_discount_percent_val = parseFloat(order_discount_percent);
    total_discount_calculated += order_discount_percent_val;
  }

  $.each(taxes, function(taxname, total_tax) {
    if ((order_discount_percent !== '' && order_discount_percent != 0) && discount_type == 'before_tax' && add_discount_type == 'percent') {
      total_tax = total_tax - (total_tax * order_discount_percent) / 100;
    } else if ((order_discount_percent !== '' && order_discount_percent != 0) && discount_type == 'before_tax' && add_discount_type == 'amount' && subtotal > 0) {
      var t = (order_discount_percent / subtotal) * 100;
      total_tax = total_tax - (total_tax * t) / 100;
    }
    total += total_tax;
    total_tax_money += total_tax;
    $('#tax_id_' + slugify(taxname)).html(format_money(total_tax));
  });

  total = total + subtotal;

  if ((order_discount_percent !== '' && order_discount_percent != 0) && discount_type == 'after_tax' && add_discount_type == 'percent') {
    order_discount_percent_val = (total * order_discount_percent) / 100;
    total_discount_calculated += parseFloat(order_discount_percent_val);
  } else if ((order_discount_percent !== '' && order_discount_percent != 0) && discount_type == 'after_tax' && add_discount_type == 'amount') {
    order_discount_percent_val = parseFloat(order_discount_percent);
    total_discount_calculated += order_discount_percent_val;
  }

  total = parseFloat(total) - parseFloat(total_discount_calculated) - parseFloat(additional_discount);
  adjustment = parseFloat(adjustment);
  if (!isNaN(adjustment)) {
    total = total + adjustment;
  }
  total += parseFloat(shipping_fee);

  var discount_html = '-' + format_money(parseFloat(total_discount_calculated) + parseFloat(additional_discount));
  $('input[name="discount_total"]').val(accounting.toFixed(total_discount_calculated, app.options.decimal_places));

  $('.shiping_fee').html(format_money(shipping_fee));
  $('.order_discount_value').html(format_money(order_discount_percent_val));
  $('.wh-total_discount').html(discount_html + hidden_input('dc_total', accounting.toFixed(order_discount_percent_val, app.options.decimal_places)));
  $('.adjustment').html(format_money(isNaN(adjustment) ? 0 : adjustment));
  $('.wh-subtotal').html(format_money(subtotal) + hidden_input('total_mn', accounting.toFixed(subtotal, app.options.decimal_places)));
  $('.wh-total').html(format_money(total) + hidden_input('grand_total', accounting.toFixed(total, app.options.decimal_places)));

  // Update BillBook inline subtotal strip
  $('#db-pur-bb-total-discount').html(format_money(parseFloat(total_discount_calculated) + parseFloat(additional_discount), true));
  $('#db-pur-bb-total-tax').html(format_money(total_tax_money, true));
  $('#db-pur-bb-total-amount').html(format_money(total, true));

  $(document).trigger('purchase-quotation-total-calculated');
}

function init_pi_currency(id, callback) {
  var $accountingTemplate = $("body").find('.accounting-template');
  if ($accountingTemplate.length || id) {
    var selectedCurrencyId = !id ? $accountingTemplate.find('select[name="currency"]').val() : id;
    requestGetJSON('misc/get_currency/' + selectedCurrencyId).done(function(currency) {
      accounting.settings.currency.decimal = currency.decimal_separator;
      accounting.settings.currency.thousand = currency.thousand_separator;
      accounting.settings.currency.symbol = currency.symbol;
      accounting.settings.currency.format = currency.placement == 'after' ? '%v %s' : '%s%v';
      pur_calculate_total();
      if (callback) {
        callback();
      }
    });
  }
}

function pur_add_item_to_preview(id) {
  "use strict";
  var currency_rate = $('input[name="currency_rate"]').val() || 1;
  requestGetJSON('purchase/get_item_by_id/' + id + '/' + currency_rate).done(function(response) {
    pur_clear_item_preview_values('.invoice-item');

    $('.main input[name="item_code"]').val(response.itemid || '');
    $('.main textarea[name="item_name"]').val(response.code_description || response.description || '');
    $('.main input[name="description"]').val((response.long_description || '').replace(/(<|&lt;)br\s*\/*(>|&gt;)/g, ' '));
    $('.main input[name="preview_hsn_sac"]').val(response.hsn_sac || '');
    $('.main input[name="unit_price"]').val(response.purchase_price || response.rate || 0);
    $('.main input[name="unit_name"]').val(response.unit_name || response.unit || 'PCS');
    $('.main input[name="unit_id"]').val(response.unit_id || '');
    $('.main input[name="quantity"]').val(1);
    $('.main input[name="preview_discount"]').val(response.discount_percent || '');
    $('.main input[name="preview_discount_money"]').val(response.discount_amount || '');

    var taxSelectedArray = [];
    if (response.taxname && response.taxrate) {
      taxSelectedArray.push(response.taxname + '|' + response.taxrate);
    }
    if (response.taxname_2 && response.taxrate_2) {
      taxSelectedArray.push(response.taxname_2 + '|' + response.taxrate_2);
    }
    $('.main select.taxes').selectpicker('val', taxSelectedArray);
    $('.main input[name="quantity"]').trigger('input');

    $(document).trigger({
      type: "item-added-to-preview",
      item: response,
      item_type: 'item',
    });
  });
}

function pur_add_item_to_table(data, itemid, allowBlank) {
  "use strict";

  data = typeof(data) == 'undefined' || data == 'undefined' ? pur_get_item_preview_values() : data;
  if (!allowBlank && data.quantity == "" && $.trim(data.item_name || '') == '') {
    return;
  }
  if (data.quantity === '' || isNaN(parseFloat(data.quantity))) {
    data.quantity = 1;
  }

  var currency_rate = $('input[name="currency_rate"]').val() || 1;
  var to_currency = $('select[name="currency"]').val() || '';
  var item_key = lastAddedItemKey ? (lastAddedItemKey += 1) : $("body").find('.invoice-items-table tbody .item').length + 1;
  lastAddedItemKey = item_key;
  $("body").append('<div class="dt-loader"></div>');

  pur_get_item_row_template('newitems[' + item_key + ']', data.item_name, data.description, data.quantity, data.unit_name, data.unit_price, data.taxname, data.item_code, data.unit_id, data.tax_rate, data.discount, itemid, currency_rate, to_currency, data.hsn_sac || '').done(function(output) {
    var $newTr = $(output);
    if (data.discount_money && parseFloat(data.discount_money) > 0) {
      $newTr.find('input.db-pur-disc-money').val(data.discount_money);
    }
    $('.invoice-item table.invoice-items-table.items tbody').append($newTr);

    setTimeout(function() {
      pur_calculate_total();
    }, 15);
    init_selectpicker();
    pur_reorder_items('.invoice-item');
    pur_clear_item_preview_values('.invoice-item');
    $('body').find('#items-warning').remove();
    $("body").find('.dt-loader').remove();
    $('#item_select').selectpicker('val', '');

    if (allowBlank) {
      $newTr.find('textarea[name*="[item_name]"]').trigger('focus');
    }
    return true;
  });
  return false;
}

function pur_get_item_preview_values() {
  "use strict";
  var response = {};
  response.item_name = $('.invoice-item .main textarea[name="item_name"]').val() || '';
  response.description = $('.invoice-item .main input[name="description"], .invoice-item .main textarea[name="description"]').val() || '';
  response.hsn_sac = $('.invoice-item .main input[name="preview_hsn_sac"]').val() || '';
  response.quantity = $('.invoice-item .main input[name="quantity"]').val() || 1;
  response.unit_name = $('.invoice-item .main input[name="unit_name"]').val() || '';
  response.unit_price = $('.invoice-item .main input[name="unit_price"]').val() || 0;
  response.taxname = $('.main select.taxes').selectpicker('val') || [];
  response.item_code = $('.invoice-item .main input[name="item_code"]').val() || '';
  response.unit_id = $('.invoice-item .main input[name="unit_id"]').val() || '';
  response.tax_rate = $('.invoice-item .main input[name="tax_rate"]').val() || '';
  response.discount = $('.invoice-item .main input[name="preview_discount"]').val() || '';
  response.discount_money = $('.invoice-item .main input[name="preview_discount_money"]').val() || '';
  return response;
}

function pur_clear_item_preview_values(parent) {
  "use strict";
  var previewArea = $(parent + ' .main');
  previewArea.find('input').val('');
  previewArea.find('input[name="quantity"]').val(1);
  previewArea.find('textarea').val('');
  previewArea.find('select').val('').selectpicker('refresh');
  previewArea.find('td.label_total_after_discount').text('0.00');
}

function pur_reorder_items(parent) {
  "use strict";
  var rows = $(parent + ' .table.has-calculations tbody tr.item');
  var i = 1;
  $.each(rows, function() {
    $(this).find('input.order').val(i);
    $(this).find('.db-row-num').text(i);
    i++;
  });
}

function pur_delete_item(row, itemid, parent) {
  "use strict";
  $(row).parents('tr').addClass('animated fadeOut', function() {
    setTimeout(function() {
      $(row).parents('tr').remove();
      pur_reorder_items(parent);
      pur_calculate_total();
    }, 50);
  });
  if (itemid && $('input[name="isedit"]').length > 0) {
    $(parent + ' #removed-items').append(hidden_input('removed_items[]', itemid));
  }
}

function pur_get_item_row_template(name, item_name, description, quantity, unit_name, unit_price, taxname, item_code, unit_id, tax_rate, discount, item_key, currency_rate, to_currency, hsn_sac) {
  "use strict";
  jQuery.ajaxSetup({ async: false });
  var d = $.post(admin_url + 'purchase/get_purchase_invoice_row_template', {
    name: name,
    item_name: item_name,
    item_description: description,
    quantity: quantity,
    unit_name: unit_name,
    unit_price: unit_price,
    taxname: taxname,
    item_code: item_code,
    unit_id: unit_id,
    tax_rate: tax_rate,
    discount: discount,
    item_key: item_key,
    currency_rate: currency_rate,
    to_currency: to_currency,
    hsn_sac: hsn_sac || ''
  });
  jQuery.ajaxSetup({ async: true });
  return d;
}
</script>
