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

  var userMenu = document.getElementById('admin-user-menu');
  var userTrigger = document.getElementById('admin-user-trigger');
  var userPanel = document.getElementById('admin-user-panel');

  function closeUserMenu() {
    if (!userMenu || !userTrigger || !userPanel) return;
    userMenu.classList.remove('is-open');
    userTrigger.setAttribute('aria-expanded', 'false');
    userPanel.hidden = true;
  }

  function openUserMenu() {
    if (!userMenu || !userTrigger || !userPanel) return;
    userMenu.classList.add('is-open');
    userTrigger.setAttribute('aria-expanded', 'true');
    userPanel.hidden = false;
  }

  if (userTrigger && userPanel && userMenu) {
    userTrigger.addEventListener('click', function (e) {
      e.stopPropagation();
      if (userMenu.classList.contains('is-open')) {
        closeUserMenu();
      } else {
        openUserMenu();
      }
    });

    document.addEventListener('click', function (e) {
      if (!userMenu.contains(e.target)) {
        closeUserMenu();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeUserMenu();
      }
    });
  }
});