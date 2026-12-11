document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.getElementById('admin-nav-toggle');
  var sidebar = document.getElementById('admin-sidebar');
  var backdrop = document.getElementById('admin-sidebar-backdrop');
  if (!toggle || !sidebar) return;

  function isMobileNav() {
    return window.matchMedia('(max-width: 900px)').matches;
  }

  function closeNav() {
    document.body.classList.remove('admin-nav-open');
    toggle.setAttribute('aria-expanded', 'false');
    if (backdrop) {
      backdrop.hidden = true;
      backdrop.setAttribute('aria-hidden', 'true');
    }
  }

  function openNav() {
    document.body.classList.add('admin-nav-open');
    toggle.setAttribute('aria-expanded', 'true');
    if (backdrop) {
      backdrop.hidden = false;
      backdrop.setAttribute('aria-hidden', 'false');
    }
  }

  toggle.addEventListener('click', function () {
    if (document.body.classList.contains('admin-nav-open')) {
      closeNav();
    } else {
      openNav();
    }
  });

  if (backdrop) {
    backdrop.addEventListener('click', closeNav);
  }

  sidebar.querySelectorAll('.admin-nav a').forEach(function (link) {
    link.addEventListener('click', function () {
      if (isMobileNav()) closeNav();
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeNav();
  });

  window.addEventListener('resize', function () {
    if (!isMobileNav()) closeNav();
  });
});