document.addEventListener('DOMContentLoaded', function () {
  var root = document.getElementById('contact-fab');
  var trigger = document.getElementById('contact-fab-trigger');
  var panel = document.getElementById('contact-fab-panel');
  if (!root || !trigger || !panel) return;

  var iconOpen = trigger.querySelector('.contact-fab-icon--open');
  var iconClose = trigger.querySelector('.contact-fab-icon--close');
  var phoneToggle = document.getElementById('contact-fab-phone-toggle');
  var phoneMenu = document.getElementById('contact-fab-phone-menu');

  function closePhoneMenu() {
    if (!phoneToggle || !phoneMenu) return;
    phoneMenu.hidden = true;
    phoneToggle.setAttribute('aria-expanded', 'false');
    phoneToggle.classList.remove('is-active');
  }

  function closeFab() {
    root.classList.remove('is-open');
    trigger.setAttribute('aria-expanded', 'false');
    panel.hidden = true;
    if (iconOpen) iconOpen.hidden = false;
    if (iconClose) iconClose.hidden = true;
    closePhoneMenu();
  }

  function openFab() {
    root.classList.add('is-open');
    trigger.setAttribute('aria-expanded', 'true');
    panel.hidden = false;
    if (iconOpen) iconOpen.hidden = true;
    if (iconClose) iconClose.hidden = false;
  }

  trigger.addEventListener('click', function (e) {
    e.stopPropagation();
    if (root.classList.contains('is-open')) {
      closeFab();
    } else {
      openFab();
    }
  });

  if (phoneToggle && phoneMenu) {
    phoneToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = phoneToggle.getAttribute('aria-expanded') === 'true';
      if (open) {
        closePhoneMenu();
      } else {
        phoneMenu.hidden = false;
        phoneToggle.setAttribute('aria-expanded', 'true');
        phoneToggle.classList.add('is-active');
      }
    });
  }

  document.addEventListener('click', function (e) {
    if (!root.contains(e.target)) {
      closeFab();
      return;
    }
    if (phoneMenu && phoneToggle && !phoneMenu.hidden) {
      var phoneWrap = document.getElementById('contact-fab-phone');
      if (phoneWrap && !phoneWrap.contains(e.target)) {
        closePhoneMenu();
      }
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      if (phoneMenu && !phoneMenu.hidden) {
        closePhoneMenu();
        e.preventDefault();
        return;
      }
      closeFab();
    }
  });
});