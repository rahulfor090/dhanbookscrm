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
      if (window.innerWidth > 1024) {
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

  // Dynamic Pricing Interval Filter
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
});
