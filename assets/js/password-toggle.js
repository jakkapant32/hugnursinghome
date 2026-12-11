document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var wrap = btn.closest('.password-input-wrap');
      if (!wrap) return;
      var input = wrap.querySelector('input');
      if (!input) return;

      var showIcon = btn.querySelector('.password-toggle-show');
      var hideIcon = btn.querySelector('.password-toggle-hide');
      var visible = input.type === 'text';

      input.type = visible ? 'password' : 'text';
      btn.setAttribute('aria-pressed', visible ? 'false' : 'true');
      btn.setAttribute('aria-label', visible ? 'แสดงรหัสผ่าน' : 'ซ่อนรหัสผ่าน');

      if (showIcon) showIcon.hidden = !visible;
      if (hideIcon) hideIcon.hidden = visible;
    });
  });
});