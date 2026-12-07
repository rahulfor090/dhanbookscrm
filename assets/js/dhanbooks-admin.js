document.addEventListener('DOMContentLoaded', function () {
  // Smooth card entrance and active setup menu highlight
  var setupLinks = document.querySelectorAll('#setup-menu a');
  var currentHref = window.location.href;
  setupLinks.forEach(function (link) {
    if (link.href && link.href !== '#' && currentHref.indexOf(link.href) === 0) {
      var li = link.closest('li');
      if (li) li.classList.add('active');
    }
  });
});
