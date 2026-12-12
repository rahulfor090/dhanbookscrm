(function () {
  function esc(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function showLimitModal(payload) {
    if (!payload) return;
    var modalEl = document.getElementById('dbSubscriptionLimitModal');
    if (!modalEl || typeof jQuery === 'undefined') {
      if (payload.message) alert(payload.message);
      return;
    }

    var titleEl   = document.getElementById('dbLimitModalTitle');
    var tagEl     = document.getElementById('dbLimitModalPlanTag');
    var msgEl     = document.getElementById('dbLimitModalMessage');
    var upgMsgEl  = document.getElementById('dbLimitModalUpgradeMessage');
    var planEl    = document.getElementById('dbLimitStatPlan');
    var allowedEl = document.getElementById('dbLimitStatAllowed');
    var usedEl    = document.getElementById('dbLimitStatUsed');
    var remEl     = document.getElementById('dbLimitStatRemaining');
    var cardsEl   = document.getElementById('dbLimitUpgradeCards');
    var upgBtn    = document.getElementById('dbLimitUpgradePrimaryBtn');
    var viewBtn   = document.getElementById('dbLimitViewPackagesBtn');

    if (titleEl) titleEl.textContent = payload.title || 'Plan Limit Reached!';
    if (tagEl) tagEl.textContent = (payload.current_package_name ? payload.current_package_name + ' Plan' : 'Subscription') + ' Restriction';
    if (msgEl) msgEl.textContent = payload.message || '';
    if (upgMsgEl) upgMsgEl.textContent = payload.upgrade_message || '';
    if (planEl) planEl.textContent = payload.current_package_name || '-';
    if (allowedEl) allowedEl.textContent = (payload.allowed_limit === -1) ? 'Unlimited' : String(payload.allowed_limit);
    if (usedEl) usedEl.textContent = String(payload.current_usage != null ? payload.current_usage : '-');
    if (remEl) remEl.textContent = (payload.remaining === -1) ? 'Unlimited' : String(payload.remaining != null ? payload.remaining : 0);

    if (upgBtn && payload.upgrade_url) upgBtn.setAttribute('href', payload.upgrade_url);
    if (viewBtn && payload.packages_url) viewBtn.setAttribute('href', payload.packages_url);

    if (cardsEl) {
      var opts = Array.isArray(payload.upgrade_options) ? payload.upgrade_options : [];
      if (opts.length === 0) {
        cardsEl.innerHTML = '<div class="col-md-12"><div class="alert alert-info" style="margin-bottom:0;">Please contact support or visit the Subscription page to customize your plan.</div></div>';
      } else {
        var colClass = opts.length === 1 ? 'col-md-12' : 'col-md-6';
        cardsEl.innerHTML = opts.map(function (opt) {
          var badges = '';
          if (opt.highlights && opt.highlights.length) {
            badges = '<ul style="list-style:none;padding:0;margin:8px 0 12px;font-size:12.5px;color:#334155;">' +
              opt.highlights.map(function (h) {
                return '<li style="margin-bottom:4px;"><i class="fa-solid fa-circle-check text-success"></i> ' + esc(h) + '</li>';
              }).join('') + '</ul>';
          }
          return '<div class="' + colClass + ' tw-mb-3">' +
            '<div style="background:#fff;border:1.5px solid ' + esc(opt.accent || '#4F46E5') + ';border-radius:12px;padding:16px;height:100%;">' +
              '<div style="display:flex;justify-content:space-between;align-items:center;">' +
                '<strong style="font-size:16px;color:' + esc(opt.accent || '#4F46E5') + ';">' + esc(opt.name) + '</strong>' +
                '<span style="font-weight:700;color:#0F172A;">' + esc(opt.price_label || '') + '</span>' +
              '</div>' +
              (opt.tagline ? '<div style="font-size:12px;color:#64748B;margin-top:2px;">' + esc(opt.tagline) + '</div>' : '') +
              badges +
              '<a href="' + esc(opt.upgrade_url || payload.upgrade_url || '#') + '" class="btn btn-primary btn-sm btn-block" style="background:' + esc(opt.accent || '#4F46E5') + ';border-color:' + esc(opt.accent || '#4F46E5') + ';font-weight:700;">' +
                'Upgrade to ' + esc(opt.name) +
              '</a>' +
            '</div>' +
          '</div>';
        }).join('');
      }
    }

    jQuery(modalEl).modal('show');
  }

  window.dhanbooksShowLimitModal = showLimitModal;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.db-trigger-limit-popup');
    if (btn) {
      e.preventDefault();
      var raw = btn.getAttribute('data-limit-payload');
      if (raw) {
        try {
          showLimitModal(JSON.parse(raw));
        } catch (err) {}
      }
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    if (window.DHANBOOKS_INITIAL_LIMIT_POPUP) {
      showLimitModal(window.DHANBOOKS_INITIAL_LIMIT_POPUP);
    }

    if (typeof jQuery !== 'undefined') {
      jQuery(document).ajaxError(function (_evt, jqXHR) {
        if (!jqXHR) return;
        var data = null;
        try {
          data = jqXHR.responseJSON || (jqXHR.responseText ? JSON.parse(jqXHR.responseText) : null);
        } catch (e) {
          data = null;
        }
        if (jqXHR.status === 401 && data && data.logged_out && data.redirect) {
          window.location.href = data.redirect;
          return;
        }
        if (jqXHR.status === 403 && data && data.limit_exceeded) {
          showLimitModal(data);
        }
      });
    }

    // Real-time single-session heartbeat check
    if (window.DHANBOOKS_SESSION_CHECK_URL) {
      var checkIntervalMs = 12000;
      setInterval(function () {
        if (document.hidden) return;
        fetch(window.DHANBOOKS_SESSION_CHECK_URL, {
          method: 'GET',
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json' }
        })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (res && res.logged_out && res.redirect) {
              window.location.href = res.redirect;
            }
          })
          .catch(function () {});
      }, checkIntervalMs);
    }
  });
})();
