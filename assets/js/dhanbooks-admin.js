document.addEventListener('DOMContentLoaded', function () {
  // Smooth active setup menu highlight
  var setupLinks = document.querySelectorAll('#setup-menu a');
  var currentHref = window.location.href;
  setupLinks.forEach(function (link) {
    if (link.href && link.href !== '#' && currentHref.indexOf(link.href) === 0) {
      var li = link.closest('li');
      if (li) li.classList.add('active');
    }
  });

  // Fallback active state for nested CRM URLs (e.g. /admin/invoices/invoice -> Sales/POS)
  var sideMenu = document.getElementById('side-menu');
  if (sideMenu && !sideMenu.querySelector('li.active')) {
    var bestMatch = null;
    var bestLen = 0;
    sideMenu.querySelectorAll('a[href]').forEach(function (a) {
      var href = a.getAttribute('href') || '';
      if (!href || href === '#' || href.indexOf('javascript:') === 0) return;
      if (currentHref.indexOf(href) === 0 && href.length > bestLen) {
        bestMatch = a;
        bestLen = href.length;
      }
    });
    if (bestMatch) {
      var parentLi = bestMatch.closest('li');
      if (parentLi) parentLi.classList.add('active');
      var subList = bestMatch.closest('ul.nav-second-level');
      if (subList) {
        subList.classList.add('in');
        subList.setAttribute('aria-expanded', 'true');
        var topLi = subList.closest('li');
        if (topLi) {
          topLi.classList.add('active');
          var topAnchor = topLi.querySelector(':scope > a');
          if (topAnchor) topAnchor.setAttribute('aria-expanded', 'true');
        }
      }
    }
  }

  // Neutralize main.js inline min-height on fixed sidebar/setup drawer and manage scroll hint
  var menuEl = document.getElementById('menu');
  var setupWrapperEl = document.getElementById('setup-menu-wrapper');
  var scrollContainer = sideMenu || menuEl;
  var scrollHint = document.getElementById('db-sidebar-scroll-hint');

  var syncSidebarScrollLayout = function () {
    if (menuEl && menuEl.classList.contains('db-mbb-sidebar')) {
      menuEl.style.minHeight = '';
    }
    if (setupWrapperEl) {
      setupWrapperEl.style.minHeight = '';
    }
    if (scrollContainer && scrollHint) {
      var hasOverflow = scrollContainer.scrollHeight - scrollContainer.clientHeight > 18;
      var nearBottom = scrollContainer.scrollTop + scrollContainer.clientHeight >= scrollContainer.scrollHeight - 18;
      scrollHint.classList.toggle('is-hidden', !hasOverflow || nearBottom);
    }
  };

  if (scrollHint && scrollContainer) {
    scrollHint.addEventListener('click', function () {
      scrollContainer.scrollBy({ top: 200, behavior: 'smooth' });
    });
    scrollContainer.addEventListener('scroll', syncSidebarScrollLayout);
  }

  window.addEventListener('resize', syncSidebarScrollLayout);
  window.addEventListener('load', syncSidebarScrollLayout);
  setTimeout(syncSidebarScrollLayout, 180);
  setTimeout(syncSidebarScrollLayout, 600);

  // Invoice Customer Quick-Create (+): Preserve Invoice Draft & Auto-Select New Customer
  var DRAFT_KEY = 'dhanbooks_invoice_draft_v1';
  var invoiceForm = document.getElementById('invoice-form');
  var addCustomerBtn = document.getElementById('db-add-customer-btn');

  var collectInvoiceDraft = function (formEl) {
    var urlObj = new URL(window.location.href);
    urlObj.searchParams.delete('customer_id');

    var fields = {};
    var scalarNames = [
      'number', 'date', 'duedate', 'currency', 'sale_agent',
      'recurring', 'repeat_every_custom', 'repeat_type_custom', 'cycles',
      'discount_type', 'discount_percent', 'discount_total', 'adjustment',
      'adminnote', 'clientnote', 'terms', 'invoice_template', 'tags',
      'billing_street', 'billing_city', 'billing_state', 'billing_zip', 'billing_country',
      'shipping_street', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country'
    ];

    scalarNames.forEach(function (name) {
      var el = name === 'discount_percent'
        ? formEl.querySelector('#discount-total input[name="discount_percent"]')
        : formEl.querySelector('[name="' + name + '"]');
      if (el) {
        fields[name] = el.value;
      }
    });

    var payModesEl = formEl.querySelector('[name="allowed_payment_modes[]"]');
    if (payModesEl) {
      fields['allowed_payment_modes[]'] = Array.prototype.slice.call(payModesEl.selectedOptions).map(function (o) {
        return o.value;
      });
    }

    var qtyRadio = formEl.querySelector('input[name="show_quantity_as"]:checked');
    if (qtyRadio) {
      fields.show_quantity_as = qtyRadio.value;
    }

    ['include_shipping', 'show_shipping_on_invoice'].forEach(function (chkName) {
      var chk = formEl.querySelector('input[type="checkbox"][name="' + chkName + '"]');
      if (chk) {
        fields[chkName] = chk.checked;
      }
    });

    var items = [];
    formEl.querySelectorAll('table.invoice-items-table tbody tr.item').forEach(function (row) {
      var desc = row.querySelector('textarea[name*="[description]"]');
      var longDesc = row.querySelector('textarea[name*="[long_description]"]');
      var qty = row.querySelector('input[name*="[qty]"]');
      var unit = row.querySelector('input[name*="[unit]"]');
      var rate = row.querySelector('input[name*="[rate]"]');
      var taxSel = row.querySelector('select[name*="[taxname]"]');
      var optChk = row.querySelector('input.optional-item-checkbox');
      var optSelChk = row.querySelector('input.optional-choose-item-checkbox');

      var taxes = taxSel
        ? Array.prototype.slice.call(taxSel.selectedOptions).map(function (o) { return o.value; })
        : [];

      items.push({
        description: desc ? desc.value : '',
        long_description: longDesc ? longDesc.value : '',
        qty: qty ? qty.value : '1',
        unit: unit ? unit.value : '',
        rate: rate ? rate.value : '0',
        taxname: taxes,
        is_optional: optChk ? optChk.checked : false,
        is_selected: optSelChk ? optSelChk.checked : false
      });
    });

    var mainRow = formEl.querySelector('table.invoice-items-table tbody tr.main');
    var previewRow = null;
    if (mainRow) {
      var pDesc = mainRow.querySelector('textarea[name="description"]');
      var pLong = mainRow.querySelector('textarea[name="long_description"]');
      var pQty = mainRow.querySelector('input[name="quantity"]');
      var pUnit = mainRow.querySelector('input[name="unit"]');
      var pRate = mainRow.querySelector('input[name="rate"]');
      var pTax = mainRow.querySelector('select.main-tax');
      if ((pDesc && pDesc.value.trim() !== '') || (pRate && pRate.value.trim() !== '')) {
        previewRow = {
          description: pDesc ? pDesc.value : '',
          long_description: pLong ? pLong.value : '',
          quantity: pQty ? pQty.value : '1',
          unit: pUnit ? pUnit.value : '',
          rate: pRate ? pRate.value : '',
          taxname: pTax ? Array.prototype.slice.call(pTax.selectedOptions).map(function (o) { return o.value; }) : []
        };
      }
    }

    return {
      savedAt: Date.now(),
      pathname: urlObj.pathname,
      returnUrl: urlObj.toString(),
      fields: fields,
      items: items,
      previewRow: previewRow
    };
  };

  if (invoiceForm && addCustomerBtn) {
    addCustomerBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var $ = window.jQuery;
      if ($ && $('#db_billbook_party_modal').length) {
        $('#db_billbook_party_modal').modal('show');
        return;
      }
      var draft = collectInvoiceDraft(invoiceForm);
      try {
        sessionStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
      } catch (err) {
        // Proceed even if storage quota is disabled
      }
      var createBase = addCustomerBtn.getAttribute('data-client-create-url') || addCustomerBtn.getAttribute('href');
      var sep = createBase.indexOf('?') === -1 ? '?' : '&';
      window.location.href = createBase + sep + 'return_to_invoice=' + encodeURIComponent(draft.returnUrl);
    });
  }

  // Restore saved invoice draft when returning from customer creation
  if (invoiceForm) {
    var rawDraft = null;
    try {
      rawDraft = sessionStorage.getItem(DRAFT_KEY);
    } catch (err) {
      rawDraft = null;
    }

    if (rawDraft) {
      try {
        var parsedDraft = JSON.parse(rawDraft);
        var ageMs = Date.now() - (parsedDraft.savedAt || 0);
        if (parsedDraft && parsedDraft.pathname === window.location.pathname && ageMs < 30 * 60 * 1000) {
          sessionStorage.removeItem(DRAFT_KEY);

          setTimeout(function () {
            var $ = window.jQuery;
            var flds = parsedDraft.fields || {};

            var returningWithNewClient = window.location.search.indexOf('customer_id=') !== -1;

            Object.keys(flds).forEach(function (name) {
              if (returningWithNewClient && /^(billing|shipping)_/.test(name)) {
                return;
              }
              var el = invoiceForm.querySelector('[name="' + name + '"]');
              if (!el) return;

              if (el.type === 'checkbox') {
                el.checked = Boolean(flds[name]);
                if ($) $(el).trigger('change');
              } else if (name === 'show_quantity_as') {
                var targetRadio = invoiceForm.querySelector('input[name="show_quantity_as"][value="' + flds[name] + '"]');
                if (targetRadio) {
                  targetRadio.checked = true;
                  if ($) $(targetRadio).trigger('change');
                }
              } else if (Array.isArray(flds[name])) {
                if ($ && $(el).hasClass('selectpicker')) {
                  $(el).selectpicker('val', flds[name]);
                } else {
                  Array.prototype.slice.call(el.options).forEach(function (opt) {
                    opt.selected = flds[name].indexOf(opt.value) !== -1;
                  });
                }
              } else {
                el.value = flds[name];
                if ($ && $(el).hasClass('selectpicker')) {
                  $(el).selectpicker('val', flds[name]);
                }
                if (name === 'invoice_template') {
                  el.dispatchEvent(new Event('change', { bubbles: true }));
                }
              }
            });

            if (flds.tags && $ && typeof $.fn.tagit === 'function') {
              try {
                $('#tags').tagit('removeAll');
                String(flds.tags).split(',').forEach(function (tagVal) {
                  if (tagVal.trim() !== '') $('#tags').tagit('createTag', tagVal.trim());
                });
              } catch (e) {}
            }

            if (parsedDraft.items && parsedDraft.items.length && typeof window.add_item_to_table === 'function') {
              var existingRowsCount = invoiceForm.querySelectorAll('table.invoice-items-table tbody tr.item').length;
              for (var idx = existingRowsCount; idx < parsedDraft.items.length; idx++) {
                window.add_item_to_table(parsedDraft.items[idx]);
              }
            }

            if (parsedDraft.previewRow) {
              var mRow = invoiceForm.querySelector('table.invoice-items-table tbody tr.main');
              if (mRow) {
                var md = mRow.querySelector('textarea[name="description"]');
                var ml = mRow.querySelector('textarea[name="long_description"]');
                var mq = mRow.querySelector('input[name="quantity"]');
                var mu = mRow.querySelector('input[name="unit"]');
                var mr = mRow.querySelector('input[name="rate"]');
                if (md) md.value = parsedDraft.previewRow.description || '';
                if (ml) ml.value = parsedDraft.previewRow.long_description || '';
                if (mq) mq.value = parsedDraft.previewRow.quantity || '1';
                if (mu) mu.value = parsedDraft.previewRow.unit || '';
                if (mr) mr.value = parsedDraft.previewRow.rate || '';
                if ($ && parsedDraft.previewRow.taxname) {
                  $(mRow).find('select.main-tax').selectpicker('val', parsedDraft.previewRow.taxname);
                }
              }
            }

            if (typeof window.init_currency === 'function') {
              window.init_currency();
            }
            if (typeof window.calculate_total === 'function') {
              setTimeout(window.calculate_total, 250);
            }

            // Ensure Bill To / Ship To loads for newly created customer even in edit mode
            if ($ && window.location.search.indexOf('customer_id=') !== -1) {
              $('.f_client_id #clientid').trigger('change');
            }
          }, 160);
        }
      } catch (e) {
        sessionStorage.removeItem(DRAFT_KEY);
      }
    }
  }

  // =========================================================================
  // BILLBOOK POPUP TABS, CREATE PARTY MODAL, BARCODE SCANNER & INVOICE ITEMS
  // =========================================================================
  var $ = window.jQuery;
  if (!$) return;

  var GST_STATES = {
    '01': 'Jammu and Kashmir', '02': 'Himachal Pradesh', '03': 'Punjab', '04': 'Chandigarh',
    '05': 'Uttarakhand', '06': 'Haryana', '07': 'Delhi', '08': 'Rajasthan',
    '09': 'Uttar Pradesh', '10': 'Bihar', '11': 'Sikkim', '12': 'Arunachal Pradesh',
    '13': 'Nagaland', '14': 'Manipur', '15': 'Mizoram', '16': 'Tripura',
    '17': 'Meghalaya', '18': 'Assam', '19': 'West Bengal', '20': 'Jharkhand',
    '21': 'Odisha', '22': 'Chhattisgarh', '23': 'Madhya Pradesh', '24': 'Gujarat',
    '26': 'Dadra and Nagar Haveli and Daman and Diu', '27': 'Maharashtra',
    '29': 'Karnataka', '30': 'Goa', '31': 'Lakshadweep', '32': 'Kerala',
    '33': 'Tamil Nadu', '34': 'Puducherry', '35': 'Andaman and Nicobar Islands',
    '36': 'Telangana', '37': 'Andhra Pradesh', '38': 'Ladakh'
  };

  // Shared sidebar tab switching for BillBook Party & Item modals
  $(document).on('click', '.db-bb-tab', function () {
    var $btn = $(this);
    var paneId = $btn.data('bb-pane');
    var $modal = $btn.closest('.db-bb-modal');
    $modal.find('.db-bb-tab').removeClass('is-active');
    $btn.addClass('is-active');
    $modal.find('.db-bb-pane').removeClass('is-active');
    $modal.find('.db-bb-pane[data-bb-pane-id="' + paneId + '"]').addClass('is-active');
  });

  // Create New Party Modal & Standalone Inline Page logic
  var $partyModal = $('#db_billbook_party_modal');
  var $partyInline = $('#db_billbook_party_inline_card');
  var $partyContainer = $partyModal.length ? $partyModal : $partyInline;
  var $partyForm = $('#db_billbook_party_form');
  var partySaveAndNew = false;

  // Open BillBook Create New Party popup when clicking "+ New Customer" on /admin/clients
  $(document).on('click', '#db-new-customer-btn', function (e) {
    if ($partyModal.length) {
      e.preventDefault();
      $partyModal.modal('show');
    }
  });

  function resetBillBookPartyModal() {
    if (!$partyForm.length) return;
    $partyForm[0].reset();
    var defType = $partyContainer.attr('data-default-party-type') || 'customer';
    $partyForm.find('input[name="party_type"][value="' + defType + '"]').prop('checked', true);
    $partyForm.find('#bb_party_opening_balance').val('0');
    $partyForm.find('#bb_credit_period').val('30');
    $partyForm.find('#bb_credit_limit').val('0');
    $partyForm.find('#bb_same_as_billing').prop('checked', true);
    $('#bb_shipping_fields_wrap').addClass('hide');
    $('#db_party_error_box').addClass('hide').text('');
    $partyContainer.find('select.selectpicker').not('#bb_billing_country, #bb_shipping_country').selectpicker('val', '').selectpicker('refresh');
    $partyContainer.find('[data-bb-pane="party-basic"]').trigger('click');
  }

  if ($partyModal.length) {
    $partyModal.on('show.bs.modal', function () {
      resetBillBookPartyModal();
    });

    $partyModal.on('shown.bs.modal', function () {
      $('#bb_party_company').trigger('focus');
    });
  } else if ($partyInline.length) {
    setTimeout(function () {
      $('#bb_party_company').trigger('focus');
    }, 80);
  }

  $(document).on('change', '#bb_same_as_billing', function () {
    $('#bb_shipping_fields_wrap').toggleClass('hide', $(this).is(':checked'));
  });

  // Auto-fill PAN & State when 15-char Indian GSTIN is entered
  $(document).on('input', '#bb_party_gstin', function () {
    var val = ($(this).val() || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
    if (val !== $(this).val()) $(this).val(val);
    if (val.length >= 2 && GST_STATES[val.substring(0, 2)]) {
      var $stateInput = $('#bb_billing_state');
      if (!$stateInput.val()) {
        $stateInput.val(GST_STATES[val.substring(0, 2)]);
      }
    }
    if (val.length >= 12 && !$('#bb_party_pan').val()) {
      $('#bb_party_pan').val(val.substring(2, 12));
    }
  });

  $(document).on('click', '#db_party_save_and_new_btn', function () {
    partySaveAndNew = true;
    $partyForm.trigger('submit');
  });

  $partyForm.on('submit', function (e) {
    e.preventDefault();
    var company = $.trim($('#bb_party_company').val());
    if (!company) {
      $('#db_party_error_box').removeClass('hide').text('Customer / Party Name is required.');
      $partyContainer.find('[data-bb-pane="party-basic"]').trigger('click');
      $('#bb_party_company').trigger('focus');
      partySaveAndNew = false;
      return;
    }

    $('#db_party_error_box').addClass('hide').text('');
    var $saveBtn = $('#db_party_save_btn');
    var $saveNewBtn = $('#db_party_save_and_new_btn');
    $saveBtn.prop('disabled', true).text('Saving...');
    $saveNewBtn.prop('disabled', true);

    $.post($partyForm.attr('action'), $partyForm.serialize())
      .done(function (res) {
        if (typeof res === 'string') {
          try { res = JSON.parse(res); } catch (ex) { res = {}; }
        }
        if (res && res.success && (res.client || res.vendor)) {
          var createdParty = res.client || res.vendor;
          var $clientSelect = $('#clientid');
          if (res.client && $clientSelect.length) {
            if ($clientSelect.find('option[value="' + res.client.id + '"]').length === 0) {
              $clientSelect.append(new Option(res.client.name, res.client.id, true, true));
            }
            $clientSelect.selectpicker('refresh');
            $clientSelect.selectpicker('val', String(res.client.id));
            $clientSelect.trigger('change');
          }
          var $vendorSelect = $('select#vendor');
          if (res.vendor && $vendorSelect.length) {
            var vLabel = res.vendor.label || res.vendor.name;
            if ($vendorSelect.find('option[value="' + res.vendor.id + '"]').length === 0) {
              $vendorSelect.append(new Option(vLabel, res.vendor.id, true, true));
            }
            $vendorSelect.selectpicker('refresh');
            $vendorSelect.selectpicker('val', String(res.vendor.id));
            $vendorSelect.trigger('change');
          }
          if ($('.table-clients').length && $.fn.DataTable && $.fn.DataTable.isDataTable('.table-clients')) {
            $('.table-clients').DataTable().ajax.reload(null, false);
          }
          if (typeof alert_float === 'function') {
            alert_float('success', res.message || 'Party added successfully.');
          }
          if (partySaveAndNew) {
            partySaveAndNew = false;
            resetBillBookPartyModal();
            $('#bb_party_company').trigger('focus');
          } else if ($partyInline.length && res.client) {
            var params = new URLSearchParams(window.location.search);
            var retUrl = params.get('return_to_invoice');
            if (retUrl && retUrl.indexOf(admin_url + 'invoices/invoice') === 0) {
              var sep = retUrl.indexOf('?') === -1 ? '?' : '&';
              window.location.href = retUrl + sep + 'customer_id=' + encodeURIComponent(res.client.id);
            } else {
              window.location.href = admin_url + 'clients/client/' + encodeURIComponent(res.client.id);
            }
          } else if ($partyModal.length) {
            $partyModal.modal('hide');
          }
        } else {
          partySaveAndNew = false;
          $('#db_party_error_box').removeClass('hide').text((res && res.message) || 'Failed to save party.');
        }
      })
      .fail(function (xhr) {
        partySaveAndNew = false;
        var msg = 'Could not save party.';
        if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
          msg = xhr.responseJSON.message;
        } else if (xhr && xhr.responseText) {
          try {
            var parsed = JSON.parse(xhr.responseText);
            if (parsed.message) msg = parsed.message;
          } catch (ex) {}
        }
        $('#db_party_error_box').removeClass('hide').text(msg);
      })
      .always(function () {
        $saveBtn.prop('disabled', false).text('Save');
        $saveNewBtn.prop('disabled', false);
      });
  });

  // =========================================================================
  // BILLBOOK INVOICE ITEMS TABLE OVERRIDES & CALCULATIONS
  // =========================================================================
  if (!$('.db-bb-items-table').length || $('#pur_invoice-form').length) {
    return;
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function computeEffectiveUnitRate(item) {
    var rate = parseFloat(item.rate || 0) || 0;
    if (String(item.tax_inclusive) === '1') {
      var totalTaxPct = 0;
      if (item.taxrate) totalTaxPct += parseFloat(item.taxrate) || 0;
      if (item.taxrate_2) totalTaxPct += parseFloat(item.taxrate_2) || 0;
      if (totalTaxPct > 0) {
        rate = rate / (1 + totalTaxPct / 100);
      }
    }
    var prec = (typeof app !== 'undefined' && app.options && app.options.decimal_places) ? parseInt(app.options.decimal_places, 10) : 2;
    return parseFloat(rate.toFixed(isNaN(prec) ? 2 : prec));
  }

  function updateMainPreviewRowTotals() {
    var $m = $('tr.main');
    if (!$m.length) return;
    var qty = parseFloat($m.find('input[name="quantity"]').val()) || 0;
    var rate = parseFloat($m.find('input[name="rate"]').val()) || 0;
    var discPct = parseFloat($m.find('input[name="preview_discount_percent"], input[name="discount_percent"]').val()) || 0;
    if (discPct < 0) discPct = 0;
    if (discPct > 100) discPct = 100;
    var gross = qty * rate;
    var discAmt = (gross * discPct) / 100;
    var net = Math.max(0, gross - discAmt);

    var taxSum = 0;
    var taxVals = $m.find('select.main-tax').selectpicker('val') || [];
    $.each(taxVals, function (_, tVal) {
      var tr = parseFloat($m.find('select.main-tax option[value="' + tVal + '"]').data('taxrate')) || 0;
      taxSum += (net * tr) / 100;
    });

    $m.find('input[name="preview_discount_amount"], input[name="discount_amount"]').val(discAmt.toFixed(2));
    $m.find('.db-disc-amt-label').html(typeof format_money === 'function' ? format_money(discAmt, true) : discAmt.toFixed(2));
    $m.find('.db-main-preview-amt').html(typeof format_money === 'function' ? format_money(net + taxSum, true) : (net + taxSum).toFixed(2));
  }

  $(document).on('input change', 'tr.main input[name="quantity"], tr.main input[name="rate"], tr.main input[name="preview_discount_percent"], tr.main input[name="discount_percent"], tr.main select.main-tax', updateMainPreviewRowTotals);

  var _origAddItemToPreview = window.add_item_to_preview;
  window.add_item_to_preview = function (id) {
    requestGetJSON('invoice_items/get_item_by_id/' + id).done(function (response) {
      if (typeof window.clear_item_preview_values === 'function') {
        window.clear_item_preview_values();
      }
      $('.main textarea[name="description"]').val(response.description || '');
      $('.main input[name="preview_hsn_sac"], .main input[name="hsn_sac"]').val(response.hsn_sac || '');
      $('.main input[name="long_description"]').val((response.long_description || '').replace(/(<|&lt;)br\s*\/*(>|&gt;)/g, ' '));
      if (typeof window._set_item_preview_custom_fields_array === 'function' && response.custom_fields) {
        window._set_item_preview_custom_fields_array(response.custom_fields);
      }

      $('.main input[name="quantity"]').val(1);
      $('.main input[name="preview_discount_percent"], .main input[name="discount_percent"]').val(response.discount_percent || 0);
      $('.main input[name="preview_discount_amount"], .main input[name="discount_amount"]').val(response.discount_amount || 0);

      var taxSelectedArray = [];
      if (response.taxname && response.taxrate) {
        taxSelectedArray.push(response.taxname + '|' + response.taxrate);
      }
      if (response.taxname_2 && response.taxrate_2) {
        taxSelectedArray.push(response.taxname_2 + '|' + response.taxrate_2);
      }
      $('.main select.tax').selectpicker('val', taxSelectedArray);
      $('.main input[name="unit"]').val(response.unit || 'PCS');

      var $currency = $('body').find('.accounting-template select[name="currency"]');
      var baseCurrency = $currency.attr('data-base');
      var selectedCurrency = $currency.find('option:selected').val();
      var rawRate = response.rate;
      if (baseCurrency != selectedCurrency) {
        var curRate = response['rate_currency_' + selectedCurrency];
        if (curRate && parseFloat(curRate) !== 0) {
          rawRate = curRate;
        }
      }
      var itemCopy = $.extend({}, response, { rate: rawRate });
      $('.main input[name="rate"]').val(computeEffectiveUnitRate(itemCopy));
      updateMainPreviewRowTotals();

      $(document).trigger({
        type: 'item-added-to-preview',
        item: response,
        item_type: 'item'
      });
    });
  };

  window.get_item_preview_values = function () {
    var $m = $('.main');
    var discPct = parseFloat($m.find('input[name="preview_discount_percent"], input[name="discount_percent"]').val()) || 0;
    var discAmt = parseFloat($m.find('input[name="preview_discount_amount"], input[name="discount_amount"]').val()) || 0;
    return {
      description: $m.find('textarea[name="description"]').val() || '',
      hsn_sac: $m.find('input[name="preview_hsn_sac"], input[name="hsn_sac"]').val() || '',
      long_description: $m.find('input[name="long_description"]').val() || '',
      qty: $m.find('input[name="quantity"]').val() || 1,
      rate: $m.find('input[name="rate"]').val() || 0,
      discount_percent: discPct,
      discount_amount: discAmt,
      taxname: $m.find('select.tax').selectpicker('val') || [],
      unit: $m.find('input[name="unit"]').val() || ''
    };
  };

  window.clear_item_preview_values = function () {
    var $m = $('.main');
    $m.find('textarea').val('');
    $m.find('input[name="preview_hsn_sac"], input[name="hsn_sac"]').val('');
    $m.find('input[name="long_description"]').val('');
    $m.find('td.custom_field input[type="checkbox"]').prop('checked', false);
    $m.find('td.custom_field input:not(:checkbox):not(:hidden)').val('');
    $m.find('td.custom_field select').selectpicker('val', '');
    $m.find('input[name="quantity"]').val(1);
    $m.find('input[name="rate"]').val('');
    $m.find('input[name="unit"]').val('');
    $m.find('input[name="preview_discount_percent"], input[name="discount_percent"]').val('0');
    $m.find('input[name="preview_discount_amount"], input[name="discount_amount"]').val('0');
    $m.find('.db-disc-amt-label').text('0');
    $m.find('.db-main-preview-amt').text('0.00');
    $m.find('select.tax').selectpicker('val', '');
  };

  window.reorder_items = function () {
    var rows = $('.table.has-calculations tbody tr.item');
    var i = 1;
    $.each(rows, function () {
      $(this).find('input.order').val(i);
      $(this).find('.db-row-num').text(i);
      i++;
    });
  };

  window.add_item_to_table = function (data, itemid, merge_invoice, bill_expense, allowBlank) {
    data = typeof data === 'undefined' || data === 'undefined' ? window.get_item_preview_values() : data;
    if (!allowBlank && data.description === '' && (data.hsn_sac || '') === '' && data.rate === '') {
      return;
    }

    var item_key = window.lastAddedItemKey
      ? (window.lastAddedItemKey += 1)
      : $('body').find('tbody .item').length + 1;
    window.lastAddedItemKey = item_key;

    if (isNaN(parseFloat(data.qty))) data.qty = 1;
    if (data.rate === '' || isNaN(parseFloat(data.rate))) data.rate = 0;

    var discPct = parseFloat(data.discount_percent || 0) || 0;
    var discAmt = parseFloat(data.discount_amount || 0) || 0;
    var gross = parseFloat(data.rate) * parseFloat(data.qty);
    if (discPct > 0) {
      discAmt = (gross * discPct) / 100;
    }
    var net = Math.max(0, gross - discAmt);

    var tax_name = 'newitems[' + item_key + '][taxname][]';
    $('body').append('<div class="dt-loader"></div>');

    return get_taxes_dropdown_template(tax_name, data.taxname || []).done(function (tax_dropdown) {
      var rowNum = $('.db-bb-items-table tbody tr.item').length + 1;
      var table_row = '<tr class="sortable item" data-merge-invoice="' + escapeHtml(merge_invoice) + '" data-bill-expense="' + escapeHtml(bill_expense) + '">';
      table_row += '<td class="dragger text-center"><span class="db-row-num">' + rowNum + '</span>';
      table_row += '<input type="hidden" class="order" name="newitems[' + item_key + '][order]"></td>';

      table_row += '<td class="bold description"><textarea name="newitems[' + item_key + '][description]" class="form-control" rows="2" placeholder="Item name">' + escapeHtml(data.description) + '</textarea></td>';

      table_row += '<td class="hsn-col"><input type="text" name="newitems[' + item_key + '][hsn_sac]" class="form-control db-hsn-input" placeholder="HSN/SAC" value="' + escapeHtml(data.hsn_sac || '') + '">';
      table_row += '<input type="hidden" name="newitems[' + item_key + '][long_description]" value="' + escapeHtml(data.long_description || '') + '"></td>';

      var custom_fields = $('tr.main td.custom_field');
      if (custom_fields.length > 0) {
        $.each(custom_fields, function () {
          var cf = $(this).clone();
          var cf_field = $(this).find('[data-fieldid]');
          var cf_name = 'newitems[' + item_key + '][custom_fields][items][' + cf_field.attr('data-fieldid') + ']';
          cf.find('[data-fieldid]').attr('name', cf_name);
          table_row += '<td class="custom_field">' + cf.html() + '</td>';
        });
      }

      table_row += '<td><input type="number" min="0" step="0.01" onblur="calculate_total();" onchange="calculate_total();" oninput="calculate_total();" data-quantity name="newitems[' + item_key + '][qty]" value="' + escapeHtml(data.qty) + '" class="form-control">';
      table_row += '<input type="text" placeholder="Unit" name="newitems[' + item_key + '][unit]" class="form-control input-transparent text-right" value="' + escapeHtml(data.unit || '') + '"></td>';

      table_row += '<td class="rate"><input type="number" step="0.01" onblur="calculate_total();" onchange="calculate_total();" oninput="calculate_total();" name="newitems[' + item_key + '][rate]" value="' + escapeHtml(data.rate) + '" class="form-control"></td>';

      table_row += '<td class="discount-col"><div class="db-line-disc-box">';
      table_row += '<div class="input-group input-group-sm"><input type="number" step="0.01" min="0" max="100" name="newitems[' + item_key + '][discount_percent]" value="' + discPct + '" class="form-control db-item-disc-pct" onblur="calculate_total();" onchange="calculate_total();" oninput="calculate_total();"><span class="input-group-addon">%</span></div>';
      table_row += '<input type="hidden" name="newitems[' + item_key + '][discount_amount]" class="db-item-disc-amt" value="' + discAmt.toFixed(2) + '">';
      table_row += '<small class="db-disc-amt-label text-muted">' + (typeof format_money === 'function' ? format_money(discAmt, true) : discAmt.toFixed(2)) + '</small>';
      table_row += '</div></td>';

      table_row += '<td class="taxrate">' + tax_dropdown + '</td>';
      table_row += '<td class="amount" align="right">' + (typeof format_money === 'function' ? format_money(net, true) : net.toFixed(2)) + '</td>';
      table_row += '<td align="center"><a href="#" class="btn btn-danger btn-xs" onclick="delete_item(this,' + (itemid || 0) + '); return false;"><i class="fa fa-trash"></i></a></td>';
      table_row += '</tr>';

      var $newTr = $(table_row);
      $('table.items tbody').append($newTr);

      if (typeof init_selectpicker === 'function') init_selectpicker();
      if (typeof init_datepicker === 'function') init_datepicker();
      window.clear_item_preview_values();
      window.reorder_items();
      setTimeout(function () {
        window.calculate_total();
      }, 20);

      $('body').find('#items-warning').remove();
      $('body').find('.dt-loader').remove();
      $('#item_select').selectpicker('val', '');

      if (allowBlank) {
        $newTr.find('textarea[name*="[description]"]').trigger('focus');
      }
    });
  };

  window.calculate_total = function () {
    if ($('body').hasClass('no-calculate-total')) return false;

    var taxes = {},
      subtotal = 0,
      total = 0,
      totalItemDiscounts = 0,
      totalAllTaxes = 0,
      total_discount_calculated = 0,
      rows = $('.table.has-calculations tbody tr.item'),
      discount_area = $('#discount_area'),
      adjustment = $('input[name="adjustment"]').val(),
      discount_percent = $('#discount-total input[name="discount_percent"]').val(),
      discount_fixed = $('input[name="discount_total"]').val(),
      discount_total_type = $('.discount-total-type.selected'),
      discount_type = $('select[name="discount_type"]').val();

    $('.tax-area').remove();

    $.each(rows, function () {
      var $row = $(this);
      var quantity = parseFloat($row.find('[data-quantity]').val());
      if (isNaN(quantity)) {
        quantity = 1;
        $row.find('[data-quantity]').val(1);
      }

      var isOptional = $row.find('.optional-item-checkbox').prop('checked');
      var isChosen = $row.find('.optional-choose-item-checkbox').prop('checked');

      var rate = parseFloat($row.find('td.rate input').val()) || 0;
      var gross = rate * quantity;

      var discPct = parseFloat($row.find('.db-item-disc-pct').val());
      if (isNaN(discPct) || discPct < 0) discPct = 0;
      if (discPct > 100) {
        discPct = 100;
        $row.find('.db-item-disc-pct').val(100);
      }
      var lineDiscAmt = parseFloat(((gross * discPct) / 100).toFixed(2));
      $row.find('.db-item-disc-amt').val(lineDiscAmt.toFixed(2));
      $row.find('.db-disc-amt-label').html(format_money(lineDiscAmt, true));

      var netLine = Math.max(0, parseFloat((gross - lineDiscAmt).toFixed(2)));
      var lineTaxSum = 0;
      var item_taxes = $row.find('select.tax').selectpicker('val');

      if (!(isOptional && !isChosen)) {
        subtotal += netLine;
        totalItemDiscounts += lineDiscAmt;
      }

      if (item_taxes) {
        $.each(item_taxes, function (_, taxname) {
          var taxrate = parseFloat($row.find('select.tax [value="' + taxname + '"]').data('taxrate')) || 0;
          var calcTax = (netLine / 100) * taxrate;
          lineTaxSum += calcTax;
          if (!(isOptional && !isChosen) && taxrate != 0) {
            if (!taxes.hasOwnProperty(taxname)) {
              var _tax_name = taxname.split('|');
              var tax_row = '<tr class="tax-area"><td>' + _tax_name[0] + ' (' + taxrate + '%)</td><td id="tax_id_' + slugify(taxname) + '"></td></tr>';
              $(discount_area).after(tax_row);
              taxes[taxname] = calcTax;
            } else {
              taxes[taxname] += calcTax;
            }
          }
        });
      }

      $row.find('td.amount').html(format_money(netLine + lineTaxSum, true));
    });

    if (discount_percent !== '' && discount_percent != 0 && discount_type == 'before_tax' && discount_total_type.hasClass('discount-type-percent')) {
      total_discount_calculated = (subtotal * discount_percent) / 100;
    } else if (discount_fixed !== '' && discount_fixed != 0 && discount_type == 'before_tax' && discount_total_type.hasClass('discount-type-fixed')) {
      total_discount_calculated = parseFloat(discount_fixed) || 0;
    }

    $.each(taxes, function (taxname, total_tax) {
      if (discount_percent !== '' && discount_percent != 0 && discount_type == 'before_tax' && discount_total_type.hasClass('discount-type-percent')) {
        total_tax = total_tax - (total_tax * discount_percent) / 100;
      } else if (discount_fixed !== '' && discount_fixed != 0 && discount_type == 'before_tax' && discount_total_type.hasClass('discount-type-fixed') && subtotal > 0) {
        var t = (discount_fixed / subtotal) * 100;
        total_tax = total_tax - (total_tax * t) / 100;
      }
      totalAllTaxes += total_tax;
      total += total_tax;
      $('#tax_id_' + slugify(taxname)).html(format_money(total_tax));
    });

    total = total + subtotal;

    if (discount_percent !== '' && discount_percent != 0 && discount_type == 'after_tax' && discount_total_type.hasClass('discount-type-percent')) {
      total_discount_calculated = (total * discount_percent) / 100;
    } else if (discount_fixed !== '' && discount_fixed != 0 && discount_type == 'after_tax' && discount_total_type.hasClass('discount-type-fixed')) {
      total_discount_calculated = parseFloat(discount_fixed) || 0;
    }

    total = total - total_discount_calculated;
    adjustment = parseFloat(adjustment);
    if (!isNaN(adjustment)) {
      total = total + adjustment;
    }

    var prec = (typeof app !== 'undefined' && app.options && app.options.decimal_places) ? app.options.decimal_places : 2;
    $('input[name="discount_total"]').val(accounting.toFixed(total_discount_calculated, prec));
    $('.discount-total').html('-' + format_money(total_discount_calculated));
    $('.adjustment').html(format_money(isNaN(adjustment) ? 0 : adjustment));
    $('.subtotal').html(
      format_money(subtotal) +
      hidden_input('subtotal', accounting.toFixed(subtotal, prec))
    );
    $('.total').html(
      format_money(total) +
      hidden_input('total', accounting.toFixed(total, prec))
    );

    // Update BillBook inline subtotal strip
    $('#db-bb-total-discount').html(format_money(totalItemDiscounts + total_discount_calculated, true));
    $('#db-bb-total-tax').html(format_money(totalAllTaxes, true));
    $('#db-bb-total-amount').html(format_money(total, true));

    $(document).trigger('sales-total-calculated');
  };

  window.dbAddCreatedItemToInvoice = function (item) {
    if (!item) return;
    var taxSelected = [];
    if (item.taxname && item.taxrate) {
      taxSelected.push(item.taxname + '|' + item.taxrate);
    }
    if (item.taxname_2 && item.taxrate_2) {
      taxSelected.push(item.taxname_2 + '|' + item.taxrate_2);
    }
    var payload = {
      description: item.description || '',
      hsn_sac: item.hsn_sac || '',
      long_description: (item.long_description || '').replace(/(<|&lt;)br\s*\/*(>|&gt;)/g, ' '),
      qty: 1,
      rate: computeEffectiveUnitRate(item),
      discount_percent: parseFloat(item.discount_percent || 0) || 0,
      discount_amount: parseFloat(item.discount_amount || 0) || 0,
      taxname: taxSelected,
      unit: item.unit || 'PCS'
    };
    var isEdit = $('input[name="isedit"]').length > 0 ? true : undefined;
    window.add_item_to_table(payload, item.itemid || item.id || 0, isEdit);
  };

  // + Add Item button & Shift + M shortcut
  $(document).on('click', '#db-billbook-add-item-btn', function () {
    var preview = window.get_item_preview_values();
    var isEdit = $('input[name="isedit"]').length > 0 ? true : undefined;
    if (preview.description !== '' || parseFloat(preview.rate || 0) > 0) {
      window.add_item_to_table(preview, undefined, isEdit);
    } else {
      window.add_item_to_table({
        description: '',
        hsn_sac: '',
        long_description: '',
        qty: 1,
        rate: 0,
        discount_percent: 0,
        discount_amount: 0,
        taxname: [],
        unit: 'PCS'
      }, 0, isEdit, undefined, true);
    }
  });

  $(document).on('keydown', function (e) {
    if (e.shiftKey && !e.ctrlKey && !e.altKey && !e.metaKey && (e.key === 'M' || e.key === 'm')) {
      var activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
      if (activeTag !== 'input' && activeTag !== 'textarea' && !$('.modal.in').length) {
        e.preventDefault();
        $('#db-billbook-add-item-btn').trigger('click');
      }
    }
  });

  // Scan Barcode modal & lookup
  var $barcodeModal = $('#db_barcode_scan_modal');
  $barcodeModal.on('shown.bs.modal', function () {
    $('#db_barcode_error').addClass('hide').text('');
    $('#db_barcode_input').val('').trigger('focus');
  });

  function performBarcodeLookup() {
    var code = $.trim($('#db_barcode_input').val());
    if (!code) {
      $('#db_barcode_error').removeClass('hide').text('Please scan or enter a barcode, HSN/SAC, or item name.');
      return;
    }
    var $btn = $('#db_barcode_lookup_btn');
    $btn.prop('disabled', true).text('Searching...');
    $('#db_barcode_error').addClass('hide').text('');

    $.getJSON(admin_url + 'invoices/find_item_by_barcode', { code: code })
      .done(function (res) {
        if (res && res.found && res.item) {
          window.dbAddCreatedItemToInvoice(res.item);
          $barcodeModal.modal('hide');
          if (typeof alert_float === 'function') {
            alert_float('success', 'Added item: ' + res.item.description);
          }
        } else {
          $('#db_barcode_error').removeClass('hide').text((res && res.message) || 'Item not found.');
        }
      })
      .fail(function () {
        $('#db_barcode_error').removeClass('hide').text('Error looking up barcode.');
      })
      .always(function () {
        $btn.prop('disabled', false).text('Add Item');
      });
  }

  $(document).on('click', '#db_barcode_lookup_btn', performBarcodeLookup);
  $(document).on('keydown', '#db_barcode_input', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      performBarcodeLookup();
    }
  });

  // Auto-commit filled tr.main preview item before Save if user forgot to click check/+ Add Item
  var dbAutoCommittingMain = false;
  document.addEventListener('click', function (e) {
    if (dbAutoCommittingMain) return;
    var submitTrigger = e.target && e.target.closest ? e.target.closest('.transaction-submit') : null;
    if (!submitTrigger) return;
    var $form = $(submitTrigger).closest('#invoice-form');
    if (!$form.length) return;

    var preview = window.get_item_preview_values();
    var hasPreviewDesc = $.trim(preview.description || '') !== '';
    var hasPreviewRate = $.trim(String(preview.rate || '')) !== '' && parseFloat(preview.rate) > 0;
    if (!hasPreviewDesc && !hasPreviewRate) return;

    e.preventDefault();
    e.stopPropagation();
    if (typeof e.stopImmediatePropagation === 'function') {
      e.stopImmediatePropagation();
    }

    var isEdit = $('input[name="isedit"]').length > 0 ? true : undefined;
    var req = window.add_item_to_table(preview, undefined, isEdit);
    var resumeSubmit = function () {
      setTimeout(function () {
        dbAutoCommittingMain = true;
        try {
          submitTrigger.click();
        } finally {
          setTimeout(function () { dbAutoCommittingMain = false; }, 100);
        }
      }, 60);
    };

    if (req && typeof req.done === 'function') {
      req.done(resumeSubmit).fail(resumeSubmit);
    } else {
      resumeSubmit();
    }
  }, true);

  // Recalculate totals once BillBook overrides are installed
  setTimeout(function () {
    if (typeof window.calculate_total === 'function') {
      window.calculate_total();
    }
  }, 150);
});
