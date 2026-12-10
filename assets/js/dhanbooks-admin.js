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
      var el = formEl.querySelector('[name="' + name + '"]');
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
});
