document.addEventListener('DOMContentLoaded', function () {
  var header = document.getElementById('db-header');
  if (header) {
    window.addEventListener('scroll', function () {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    });
  }

  // Mobile Menu Toggle
  var mobileBtn = document.getElementById('db-mobile-toggle');
  var mobileMenu = document.getElementById('db-mobile-menu');
  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener('click', function () {
      var expanded = mobileMenu.classList.toggle('is-open');
      mobileBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });
  }

  // Mobile Accordion Groups
  document.querySelectorAll('.db-mobile-trigger').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.closest('.db-mobile-group').classList.toggle('is-open');
    });
  });

  // Desktop click toggle for dropdowns (accessibility)
  document.querySelectorAll('.db-nav-item.has-dropdown > .db-nav-link').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      if (window.innerWidth > 1140) {
        e.preventDefault();
        var item = trigger.closest('.db-nav-item');
        var wasOpen = item.classList.contains('is-open');
        document.querySelectorAll('.db-nav-item.is-open').forEach(function (el) {
          el.classList.remove('is-open');
        });
        if (!wasOpen) item.classList.add('is-open');
      }
    });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.db-nav-item.has-dropdown')) {
      document.querySelectorAll('.db-nav-item.is-open').forEach(function (el) {
        el.classList.remove('is-open');
      });
    }
  });

  // Solution Category Tabs on Homepage
  var solTabs = document.querySelectorAll('[data-solution-tab]');
  var solCards = document.querySelectorAll('[data-solution-category]');
  if (solTabs.length && solCards.length) {
    solTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var target = tab.getAttribute('data-solution-tab');
        solTabs.forEach(function (t) { t.classList.remove('is-active'); });
        tab.classList.add('is-active');
        solCards.forEach(function (card) {
          var cat = card.getAttribute('data-solution-category');
          card.style.display = (target === 'all' || cat === target) ? '' : 'none';
        });
      });
    });
  }

  // myBillBook-Style Monthly / Yearly Pricing Switch (delegated)
  document.addEventListener('click', function (e) {
    var billingBtn = e.target.closest('[data-billing-toggle]');
    if (billingBtn) {
      var mode = billingBtn.getAttribute('data-billing-toggle');
      var wrap = billingBtn.closest('.db-mbb-pricing-wrap') || document.body;

      if (wrap && wrap.setAttribute) {
        wrap.setAttribute('data-billing-mode', mode);
      }
      wrap.querySelectorAll('[data-billing-toggle]').forEach(function (b) {
        var active = b.getAttribute('data-billing-toggle') === mode;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', active ? 'true' : 'false');
      });

      wrap.querySelectorAll('[data-price-view]').forEach(function (el) {
        el.classList.toggle('is-hidden', el.getAttribute('data-price-view') !== mode);
      });
      return;
    }

    var catBtn = e.target.closest('[data-cat-target]');
    if (catBtn) {
      var cat = catBtn.getAttribute('data-cat-target');
      var expanded = catBtn.getAttribute('aria-expanded') !== 'false';
      var nextState = !expanded;
      catBtn.setAttribute('aria-expanded', nextState ? 'true' : 'false');
      document.querySelectorAll('.db-feat-row[data-cat-group="' + cat + '"]').forEach(function (row) {
        row.classList.toggle('is-collapsed', !nextState);
      });
    }
  });

  var expandAllBtn = document.getElementById('db-compare-expand-all');
  if (expandAllBtn) {
    expandAllBtn.addEventListener('click', function () {
      var expandNext = expandAllBtn.getAttribute('data-state') === 'collapsed';
      expandAllBtn.setAttribute('data-state', expandNext ? 'expanded' : 'collapsed');
      expandAllBtn.textContent = expandNext ? 'Collapse All' : 'Expand All';
      document.querySelectorAll('[data-cat-target]').forEach(function (btn) {
        btn.setAttribute('aria-expanded', expandNext ? 'true' : 'false');
      });
      document.querySelectorAll('.db-feat-row').forEach(function (row) {
        row.classList.toggle('is-collapsed', !expandNext);
      });
    });
  }

  var diffOnlyToggle = document.getElementById('db-compare-diff-only');
  if (diffOnlyToggle) {
    diffOnlyToggle.addEventListener('change', function () {
      var onlyDiff = diffOnlyToggle.checked;
      document.querySelectorAll('.db-feat-row').forEach(function (row) {
        var isSame = row.getAttribute('data-row-same') === '1';
        row.classList.toggle('is-filtered-out', onlyDiff && isSame);
      });
    });
  }

  // Dynamic Pricing Interval Filter (legacy fallback)
  var pricingTabs = document.querySelectorAll('[data-pricing-filter]');
  var pricingCards = document.querySelectorAll('[data-pricing-group]');
  if (pricingTabs.length && pricingCards.length) {
    pricingTabs.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var group = btn.getAttribute('data-pricing-filter');
        pricingTabs.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        pricingCards.forEach(function (card) {
          var cardGroup = card.getAttribute('data-pricing-group');
          card.style.display = (group === 'all' || cardGroup === group) ? '' : 'none';
        });
      });
    });
  }

  // FAQ Accordion
  document.querySelectorAll('.db-faq-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.db-faq-item');
      var isOpen = item.classList.contains('is-open');
      item.parentElement.querySelectorAll('.db-faq-item').forEach(function (el) {
        el.classList.remove('is-open');
      });
      if (!isOpen) item.classList.add('is-open');
    });
  });

  // ==================== BOOK FREE DEMO MODAL & CALENDAR ====================
  var demoModal = document.getElementById('dbDemoModal');
  var closeDemoBtn = document.getElementById('db-close-demo-modal');

  function openDemoModal() {
    if (!demoModal) return;
    demoModal.classList.add('is-open');
    demoModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function closeDemoModal() {
    if (!demoModal) return;
    demoModal.classList.remove('is-open');
    demoModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-open-demo-modal="1"]').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      if (demoModal) {
        e.preventDefault();
        openDemoModal();
      }
    });
  });
  if (closeDemoBtn) {
    closeDemoBtn.addEventListener('click', closeDemoModal);
  }
  if (demoModal) {
    demoModal.addEventListener('click', function (e) {
      if (e.target === demoModal) closeDemoModal();
    });
  }

  document.querySelectorAll('.db-demo-widget').forEach(function (widget) {
    var slotsUrl  = widget.getAttribute('data-slots-url');
    var submitUrl = widget.getAttribute('data-submit-url');
    var todayIst  = widget.getAttribute('data-today-ist');
    var blocked   = [];
    var allowedWd = [1, 2, 3, 4, 5, 6];
    try { blocked = JSON.parse(widget.getAttribute('data-blocked-dates') || '[]'); } catch (e) {}
    try { allowedWd = JSON.parse(widget.getAttribute('data-allowed-weekdays') || '[1,2,3,4,5,6]'); } catch (e) {}

    var formPane    = widget.querySelector('.db-demo-form-pane');
    var confirmPane = widget.querySelector('.db-demo-confirm-pane');
    var form        = widget.querySelector('.db-demo-form');
    var alertBox    = widget.querySelector('.db-demo-alert');
    var dateInput   = widget.querySelector('.db-demo-date-input');
    var slotInput   = widget.querySelector('.db-demo-slot-input');
    var tzSelect    = widget.querySelector('.db-demo-tz-select');
    var monthLabel  = widget.querySelector('.db-cal-month-label');
    var daysGrid    = widget.querySelector('.db-demo-cal-days');
    var slotsGrid   = widget.querySelector('.db-demo-slots-grid');
    var dateTextEl  = widget.querySelector('.db-demo-selected-date-text');
    var submitBtn   = widget.querySelector('.db-demo-submit-btn');

    var todayParts = todayIst.split('-').map(Number);
    var viewYear   = todayParts[0];
    var viewMonth  = todayParts[1] - 1;
    var selectedDate = '';

    function pad(n) { return n < 10 ? '0' + n : String(n); }
    function toYmd(y, m, d) { return y + '-' + pad(m + 1) + '-' + pad(d); }
    function isDateSelectable(ymd) {
      if (ymd < todayIst) return false;
      if (blocked.indexOf(ymd) !== -1) return false;
      var parts = ymd.split('-').map(Number);
      var dt = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2]));
      var wd = dt.getUTCDay() === 0 ? 7 : dt.getUTCDay();
      return allowedWd.indexOf(wd) !== -1;
    }

    function showError(msg) {
      if (!alertBox) return;
      alertBox.className = 'db-demo-alert is-error';
      alertBox.textContent = msg;
      alertBox.style.display = 'block';
    }
    function clearError() {
      if (!alertBox) return;
      alertBox.style.display = 'none';
    }

    function loadSlotsFor(ymd) {
      if (!slotsGrid || !slotsUrl) return;
      slotInput.value = '';
      dateInput.value = ymd;
      if (dateTextEl) dateTextEl.textContent = ymd;
      slotsGrid.innerHTML = '<div style="grid-column:1/-1;color:#64748B;font-size:0.85rem;">Loading available slots...</div>';

      var tz = tzSelect ? tzSelect.value : 'Asia/Kolkata';
      fetch(slotsUrl + '?date=' + encodeURIComponent(ymd) + '&timezone=' + encodeURIComponent(tz))
        .then(function (r) { return r.json(); })
        .then(function (res) {
          slotsGrid.innerHTML = '';
          if (!res.date_valid) {
            slotsGrid.innerHTML = '<div style="grid-column:1/-1;color:#B91C1C;font-size:0.85rem;">' + (res.date_message || 'Date unavailable') + '</div>';
            return;
          }
          var slots = res.slots || [];
          if (!slots.length) {
            slotsGrid.innerHTML = '<div style="grid-column:1/-1;color:#64748B;font-size:0.85rem;">No slots configured for this date.</div>';
            return;
          }
          var firstPicked = false;
          slots.forEach(function (s) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'db-slot-btn';
            btn.textContent = s.display_label + (!s.available ? ' (' + s.status_text + ')' : '');
            btn.disabled = !s.available;
            if (s.available && !firstPicked) {
              firstPicked = true;
              btn.classList.add('is-selected');
              slotInput.value = String(s.id);
            }
            btn.addEventListener('click', function () {
              slotsGrid.querySelectorAll('.db-slot-btn').forEach(function (b) { b.classList.remove('is-selected'); });
              btn.classList.add('is-selected');
              slotInput.value = String(s.id);
            });
            slotsGrid.appendChild(btn);
          });
        })
        .catch(function () {
          slotsGrid.innerHTML = '<div style="grid-column:1/-1;color:#B91C1C;font-size:0.85rem;">Failed to load slots. Please retry.</div>';
        });
    }

    function renderCalendar() {
      if (!daysGrid || !monthLabel) return;
      var months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
      monthLabel.textContent = months[viewMonth] + ' ' + viewYear;
      daysGrid.innerHTML = '';

      var firstDay = new Date(Date.UTC(viewYear, viewMonth, 1));
      var startOffset = (firstDay.getUTCDay() + 6) % 7; // Mon=0..Sun=6
      var daysInMonth = new Date(Date.UTC(viewYear, viewMonth + 1, 0)).getUTCDate();

      for (var i = 0; i < startOffset; i++) {
        var blank = document.createElement('span');
        blank.className = 'db-cal-day is-blank';
        daysGrid.appendChild(blank);
      }

      for (var d = 1; d <= daysInMonth; d++) {
        (function (dayNum) {
          var ymd = toYmd(viewYear, viewMonth, dayNum);
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'db-cal-day';
          btn.textContent = String(dayNum);
          var selectable = isDateSelectable(ymd);
          btn.disabled = !selectable;
          if (ymd === todayIst) btn.classList.add('is-today');
          if (ymd === selectedDate) btn.classList.add('is-selected');

          btn.addEventListener('click', function () {
            selectedDate = ymd;
            renderCalendar();
            loadSlotsFor(ymd);
          });
          daysGrid.appendChild(btn);
        })(d);
      }
    }

    // Pick first available date starting from today
    for (var offset = 0; offset < 30; offset++) {
      var probe = new Date(Date.UTC(todayParts[0], todayParts[1] - 1, todayParts[2] + offset));
      var probeYmd = toYmd(probe.getUTCFullYear(), probe.getUTCMonth(), probe.getUTCDate());
      if (isDateSelectable(probeYmd)) {
        selectedDate = probeYmd;
        viewYear = probe.getUTCFullYear();
        viewMonth = probe.getUTCMonth();
        break;
      }
    }

    renderCalendar();
    if (selectedDate) {
      loadSlotsFor(selectedDate);
    }

    widget.querySelectorAll('[data-cal-nav]').forEach(function (navBtn) {
      navBtn.addEventListener('click', function () {
        var delta = parseInt(navBtn.getAttribute('data-cal-nav'), 10);
        viewMonth += delta;
        if (viewMonth < 0) { viewMonth = 11; viewYear--; }
        if (viewMonth > 11) { viewMonth = 0; viewYear++; }
        renderCalendar();
      });
    });

    if (tzSelect) {
      tzSelect.addEventListener('change', function () {
        if (selectedDate) loadSlotsFor(selectedDate);
      });
    }

    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearError();

        if (!dateInput.value) {
          showError('Please select a demo date from the calendar.');
          return;
        }
        if (!slotInput.value) {
          showError('Please select an available time slot.');
          return;
        }
        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'Booking Your Demo...';
        }

        fetch(submitUrl, {
          method: 'POST',
          body: new FormData(form)
        })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (!res || !res.success) {
              showError((res && res.message) || 'Could not schedule demo.');
              if (selectedDate) loadSlotsFor(selectedDate);
              return;
            }
            var b = res.booking || {};
            if (confirmPane && formPane) {
              ['demo_date', 'slot_label', 'booking_code', 'status'].forEach(function (field) {
                var el = confirmPane.querySelector('[data-confirm-field="' + field + '"]');
                if (el) el.textContent = b[field] || '';
              });
              var manageLink = confirmPane.querySelector('.db-demo-manage-link');
              if (manageLink && b.manage_url) manageLink.setAttribute('href', b.manage_url);
              formPane.style.display = 'none';
              confirmPane.style.display = 'block';
            }
          })
          .catch(function () {
            showError('Network error while booking demo. Please try again.');
          })
          .finally(function () {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.innerHTML = '<i class="fa-regular fa-calendar-check"></i> Confirm Free Demo Booking';
            }
          });
      });
    }

    var doneBtn = widget.querySelector('.db-demo-book-another');
    if (doneBtn) {
      doneBtn.addEventListener('click', function () {
        if (confirmPane && formPane) {
          confirmPane.style.display = 'none';
          formPane.style.display = 'block';
          form.reset();
          if (selectedDate) loadSlotsFor(selectedDate);
        }
        closeDemoModal();
      });
    }
  });

  // Newsletter Subscription Form (AJAX with graceful fallback)
  var nlForm = document.getElementById('db-newsletter-form');
  if (nlForm) {
    nlForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = nlForm.querySelector('button[type="submit"]');
      var feedback = document.getElementById('db-newsletter-feedback');
      var origLabel = btn ? btn.textContent : 'Subscribe';
      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Subscribing...';
      }
      if (feedback) {
        feedback.style.display = 'none';
        feedback.className = 'db-newsletter-feedback';
      }
      fetch(nlForm.getAttribute('action'), {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: new FormData(nlForm)
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (feedback) {
            feedback.textContent = (res && res.message) || 'Subscription updated.';
            feedback.className = 'db-newsletter-feedback ' + (res && res.success ? 'is-success' : 'is-error');
            feedback.style.display = 'block';
          }
          if (res && res.success && !res.already) {
            nlForm.reset();
          }
        })
        .catch(function () {
          if (feedback) {
            feedback.textContent = 'Could not connect right now. Please try again.';
            feedback.className = 'db-newsletter-feedback is-error';
            feedback.style.display = 'block';
          }
        })
        .finally(function () {
          if (btn) {
            btn.disabled = false;
            btn.textContent = origLabel;
          }
        });
    });
  }

  // HisabKitab-Style Industry Sector Filter & Live Search on /solutions and /industries
  var hkTabs = document.querySelectorAll('[data-hk-sector]');
  var hkBlocks = document.querySelectorAll('[data-hk-sector-block]');
  var hkSearch = document.getElementById('db-hk-industry-search');
  var hkEmpty = document.getElementById('db-hk-no-results');

  if (hkTabs.length && hkBlocks.length) {
    var activeSector = 'all';

    var applyIndustryFilters = function () {
      var q = hkSearch ? hkSearch.value.trim().toLowerCase() : '';
      var totalVisible = 0;

      hkBlocks.forEach(function (block) {
        var blockSector = block.getAttribute('data-hk-sector-block');
        var sectorMatches = (activeSector === 'all' || blockSector === activeSector);
        var cards = block.querySelectorAll('.db-hk-ind-card');
        var visibleInBlock = 0;

        cards.forEach(function (card) {
          var title = card.getAttribute('data-hk-industry-title') || '';
          var match = sectorMatches && (q === '' || title.indexOf(q) !== -1);
          card.style.display = match ? '' : 'none';
          if (match) {
            visibleInBlock++;
            totalVisible++;
          }
        });

        block.style.display = visibleInBlock > 0 ? '' : 'none';
      });

      if (hkEmpty) {
        hkEmpty.style.display = totalVisible === 0 ? 'block' : 'none';
      }
    };

    hkTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activeSector = tab.getAttribute('data-hk-sector') || 'all';
        hkTabs.forEach(function (t) { t.classList.remove('is-active'); });
        tab.classList.add('is-active');
        applyIndustryFilters();
      });
    });

    if (hkSearch) {
      hkSearch.addEventListener('input', applyIndustryFilters);
    }

    var params = new URLSearchParams(window.location.search);
    var initSector = params.get('sector');
    if (initSector) {
      hkTabs.forEach(function (tab) {
        if (tab.getAttribute('data-hk-sector') === initSector) {
          tab.click();
        }
      });
    }
  }
});
