/**
 * St. Francis Day & Boarding Primary School — Ntinda
 * Client-Side Form Validation, Input Sanitization & Submission Handler (.php-email-form)
 */
(function () {
  'use strict';

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  const PHONE_RE = /^[\d\s+\-()]{7,20}$/;
  const NAME_RE = /^[\p{L}\s'.-]{2,120}$/u;

  function sanitizePlainText(value, maxLen = 4000, preserveNewlines = false) {
    let clean = String(value ?? '')
      .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]/g, '')
      .replace(/<[^>]*>/g, '');
    if (preserveNewlines) {
      clean = clean.replace(/\r\n/g, '\n').replace(/[ \t]{2,}/g, ' ').trim();
    } else {
      clean = clean.replace(/\s+/g, ' ').trim();
    }
    return clean.slice(0, maxLen);
  }

  function sanitizeEmail(value) {
    return sanitizePlainText(value, 180, false).toLowerCase();
  }

  function setFieldError(field, message) {
    field.classList.add('is-invalid');
    field.setAttribute('aria-invalid', 'true');
    const host = field.closest('.form-group, .mb-3') || field.parentElement;
    if (!host) return;
    let errEl = host.querySelector('.sf-field-error');
    if (!errEl) {
      errEl = document.createElement('div');
      errEl.className = 'sf-field-error invalid-feedback d-block';
      errEl.setAttribute('role', 'alert');
      host.appendChild(errEl);
    }
    errEl.textContent = message;
  }

  function clearFieldError(field) {
    field.classList.remove('is-invalid');
    field.removeAttribute('aria-invalid');
    const host = field.closest('.form-group, .mb-3') || field.parentElement;
    host?.querySelector('.sf-field-error')?.remove();
  }

  function validateAndSanitizeField(field) {
    clearFieldError(field);
    if (field.disabled || field.type === 'hidden' || field.type === 'submit' || field.type === 'button') return true;

    const isTextarea = field.tagName === 'TEXTAREA';
    const isSelect = field.tagName === 'SELECT';
    const name = (field.name || '').toLowerCase();
    const type = (field.type || '').toLowerCase();

    if (!isSelect) {
      if (type === 'email' || name === 'email') {
        field.value = sanitizeEmail(field.value);
      } else {
        const limit = isTextarea ? 4000 : (name === 'phone' ? 30 : 200);
        field.value = sanitizePlainText(field.value, limit, isTextarea);
      }
    }

    const val = field.value.trim();

    if (field.required && !val) {
      setFieldError(field, 'This field is required.');
      return false;
    }

    if (!val) return true;

    if (type === 'email' || name === 'email') {
      if (!EMAIL_RE.test(val)) {
        setFieldError(field, 'Please enter a valid email address.');
        return false;
      }
    } else if (type === 'tel' || name === 'phone') {
      if (!PHONE_RE.test(val)) {
        setFieldError(field, 'Please enter a valid phone number (e.g. +256 752 619 656).');
        return false;
      }
    } else if (name === 'name') {
      if (/\d/.test(val) || !NAME_RE.test(val)) {
        setFieldError(field, 'Name should only contain letters (no numbers).');
        return false;
      }
    } else if (name === 'subject' && !isSelect && val.length < 3) {
      setFieldError(field, 'Please enter a brief subject (at least 3 characters).');
      return false;
    } else if (isTextarea && val.length < 10) {
      setFieldError(field, 'Please provide a message of at least 10 characters.');
      return false;
    }

    return true;
  }

  const forms = document.querySelectorAll('.php-email-form');

  forms.forEach((form) => {
    form.setAttribute('novalidate', '');
    const loadingEl = form.querySelector('.loading');
    const errorEl = form.querySelector('.error-message');
    const sentEl = form.querySelector('.sent-message');
    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');

    if (errorEl) errorEl.setAttribute('role', 'alert');
    if (sentEl) sentEl.setAttribute('role', 'status');

    const controls = form.querySelectorAll('input, select, textarea');
    controls.forEach((ctrl) => {
      ctrl.addEventListener('input', () => {
        if ((ctrl.name || '').toLowerCase() === 'name' && /\d/.test(ctrl.value)) {
          ctrl.value = ctrl.value.replace(/\d+/g, '');
          setFieldError(ctrl, 'Name cannot contain numbers.');
          return;
        }
        clearFieldError(ctrl);
        if (errorEl) errorEl.classList.remove('d-block');
      });
      ctrl.addEventListener('blur', () => {
        if (ctrl.value.trim() !== '') validateAndSanitizeField(ctrl);
      });
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();

      let firstInvalid = null;
      controls.forEach((ctrl) => {
        if (!validateAndSanitizeField(ctrl) && !firstInvalid) {
          firstInvalid = ctrl;
        }
      });

      if (firstInvalid) {
        firstInvalid.focus();
        showError('Please review the highlighted fields before submitting.');
        return;
      }

      const action = form.getAttribute('action');
      if (!action) {
        showError('This form is temporarily unavailable. Please call +256 752 619 656.');
        return;
      }

      setLoading(true);
      const formData = new FormData(form);

      try {
        const response = await fetch(action, {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const rawText = (await response.text()).trim();
        let json = null;
        try {
          json = JSON.parse(rawText);
        } catch {
          // Plain-text response
        }

        const isSuccess = response.ok && (rawText === 'OK' || (json && json.success === true));

        if (isSuccess) {
          setLoading(false);
          if (sentEl) {
            if (json && json.message) sentEl.textContent = json.message;
            sentEl.classList.add('d-block');
          }
          form.reset();
        } else {
          const serverMsg = (json && json.message)
            ? json.message
            : (rawText && rawText.length < 220 && !rawText.startsWith('<')
                ? rawText
                : 'We could not deliver your submission right now. Please try again or call +256 752 619 656.');
          showError(serverMsg);
        }
      } catch {
        showError('Unable to reach the school server. Please check your connection or call +256 752 619 656.');
      }
    });

    function setLoading(isLoading) {
      if (loadingEl) loadingEl.classList.toggle('d-block', isLoading);
      if (isLoading) {
        if (errorEl) errorEl.classList.remove('d-block');
        if (sentEl) sentEl.classList.remove('d-block');
      }
      if (submitBtn) {
        submitBtn.disabled = isLoading;
        submitBtn.setAttribute('aria-busy', String(isLoading));
        if (submitBtn.tagName === 'BUTTON') {
          if (isLoading) {
            submitBtn.dataset.originalLabel = submitBtn.textContent.trim();
            submitBtn.textContent = 'Sending…';
          } else if (submitBtn.dataset.originalLabel) {
            submitBtn.textContent = submitBtn.dataset.originalLabel;
          }
        }
      }
    }

    function showError(message) {
      setLoading(false);
      if (errorEl) {
        errorEl.textContent = message;
        errorEl.classList.add('d-block');
        errorEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    }
  });
})();
