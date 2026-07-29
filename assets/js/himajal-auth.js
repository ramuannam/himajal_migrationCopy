(function () {
  'use strict';

  document.addEventListener('click', function (event) {
    var toggle = event.target.closest('.password-toggle');
    if (!toggle) {
      return;
    }

    var field = toggle.closest('.auth-field');
    var password = field ? field.querySelector('input') : null;
    if (!password) {
      return;
    }

    var shouldShow = password.type === 'password';
    password.type = shouldShow ? 'text' : 'password';
    toggle.setAttribute('aria-label', shouldShow ? 'Hide password' : 'Show password');
    toggle.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');

    var icon = toggle.querySelector('i');
    if (icon) {
      icon.classList.toggle('fa-eye', !shouldShow);
      icon.classList.toggle('fa-eye-slash', shouldShow);
    }

    password.focus();
  });
}());
