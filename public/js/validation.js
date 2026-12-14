// Client-side validation for every <form data-validate>. The server re-checks everything (app/core/Validator.php).
(function () {
  'use strict';

  function message(field, form) {
    const v = field.value.trim();
    const label = (form.querySelector('label[for="' + field.id + '"]') || {}).childNodes;
    const name = label && label[0] ? label[0].textContent.trim() : field.name;

    if (field.type === 'radio') {
      return form.querySelector('input[name="' + field.name + '"]:checked') ? '' : 'Please choose a rating.';
    }
    if (field.required && v === '') return name + ' is required.';
    if (field.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter a valid email address.';
    if (field.minLength > 0 && v.length < field.minLength) return name + ' must be at least ' + field.minLength + ' characters.';
    if (field.maxLength > 0 && v.length > field.maxLength) return name + ' must be at most ' + field.maxLength + ' characters.';
    if (field.dataset.rule === 'password' && !(/[A-Za-z]/.test(v) && /\d/.test(v))) return 'Password needs a letter and a number.';
    if (field.dataset.rule === 'course-code' && !/^[A-Za-z]{2,5}\s?\d{3}$/.test(v)) return 'Code must look like SENG 362.';
    if (field.dataset.match) {
      const other = form.querySelector('#' + field.dataset.match);
      if (other && other.value !== field.value) return 'Passwords do not match.';
    }
    return '';
  }

  function show(field, form) {
    const msg = message(field, form);
    const out = form.querySelector('.field-error[data-for="' + field.name + '"]');
    if (out) out.textContent = msg;
    if (field.type !== 'radio') {
      field.classList.toggle('invalid', !!msg);
      field.setAttribute('aria-invalid', msg ? 'true' : 'false');
    }
    return !msg;
  }

  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    const fields = Array.from(form.querySelectorAll('input:not([type=hidden]):not([type=checkbox]), select, textarea'));
    fields.forEach(function (f) {
      f.addEventListener(f.type === 'radio' ? 'change' : 'blur', function () { show(f, form); });
    });
    form.addEventListener('submit', function (ev) {
      const seen = {};
      let ok = true;
      fields.forEach(function (f) {
        if (f.type === 'radio') { if (seen[f.name]) return; seen[f.name] = true; }
        if (!show(f, form)) ok = false;
      });
      if (!ok) {
        ev.preventDefault();
        const first = form.querySelector('.invalid');
        if (first) first.focus();
      }
    });
  });

  // Live character counter for textareas
  document.querySelectorAll('[data-counter]').forEach(function (out) {
    const ta = document.getElementById(out.dataset.counter);
    const update = function () { out.textContent = ta.value.length + ' / ' + ta.maxLength; };
    ta.addEventListener('input', update);
    update();
  });

  // Confirmation before destructive actions
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (!window.confirm(form.dataset.confirm)) ev.preventDefault();
    });
  });
})();
