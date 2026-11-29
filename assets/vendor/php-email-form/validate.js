/**
 * St. Francis Day & Boarding Primary School — Ntinda
 * Accessible Form Validation & Submission Handler (.php-email-form)
 */
(function () {
  'use strict';

  const forms = document.querySelectorAll('.php-email-form');

  forms.forEach((form) => {
    const loadingEl = form.querySelector('.loading');
    const errorEl = form.querySelector('.error-message');
    const sentEl = form.querySelector('.sent-message');
    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');

    if (errorEl) errorEl.setAttribute('role', 'alert');
    if (sentEl) sentEl.setAttribute('role', 'status');

    // Clear error state as the user edits
    form.addEventListener('input', () => {
      if (errorEl && errorEl.classList.contains('d-block')) {
        errorEl.classList.remove('d-block');
      }
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();

      if (!form.checkValidity()) {
        form.reportValidity();
        showError('Please complete all required fields before submitting.');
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
          // Plain-text response ("OK" or error message)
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
