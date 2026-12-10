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

  // Sidebar "Scroll for more options" indicator & smooth scroll down (tracks scrollable #side-menu)
  var scrollContainer = sideMenu || document.getElementById('menu');
  var scrollHint = document.getElementById('db-sidebar-scroll-hint');
  if (scrollContainer && scrollHint) {
    var updateScrollHint = function () {
      var hasOverflow = scrollContainer.scrollHeight - scrollContainer.clientHeight > 20;
      var nearBottom = scrollContainer.scrollTop + scrollContainer.clientHeight >= scrollContainer.scrollHeight - 20;
      scrollHint.classList.toggle('is-hidden', !hasOverflow || nearBottom);
    };

    scrollHint.addEventListener('click', function () {
      scrollContainer.scrollBy({ top: 200, behavior: 'smooth' });
    });

    scrollContainer.addEventListener('scroll', updateScrollHint);
    window.addEventListener('resize', updateScrollHint);
    setTimeout(updateScrollHint, 180);
  }
});
