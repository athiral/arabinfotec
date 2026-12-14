'use strict';

(function () {
  const RECAPTCHA_SITE_KEY = '6LcCZQYuAAAAAHFKJV_GCiQ_ilGN7hGUOPWwwnQy';
  let recaptchaLoaded = false;
  let recaptchaLoadPromise = null;

  function loadRecaptcha() {
    if (recaptchaLoaded && typeof grecaptcha !== 'undefined') return Promise.resolve();
    if (recaptchaLoadPromise) return recaptchaLoadPromise;

    recaptchaLoadPromise = new Promise((resolve) => {
      if (typeof grecaptcha !== 'undefined') {
        recaptchaLoaded = true;
        return resolve();
      }
      const script = document.createElement('script');
      script.src = 'https://www.google.com/recaptcha/api.js?render=explicit';
      script.async = true;
      script.defer = true;
      script.onload = () => {
        recaptchaLoaded = true;
        if (typeof grecaptcha !== 'undefined' && grecaptcha.ready) {
          grecaptcha.ready(() => {
            document.querySelectorAll('.g-recaptcha').forEach((el) => {
              if (!el.hasChildNodes()) {
                try {
                  const wid = grecaptcha.render(el, {
                    sitekey: el.dataset.sitekey || RECAPTCHA_SITE_KEY
                  });
                  el.dataset.widgetId = String(wid);
                } catch (e) {}
              }
            });
            resolve();
          });
        } else {
          resolve();
        }
      };
      script.onerror = () => resolve();
      document.head.appendChild(script);
    });

    return recaptchaLoadPromise;
  }

  ['scroll', 'mousemove', 'touchstart', 'keydown'].forEach((evt) => {
    window.addEventListener(evt, () => loadRecaptcha(), { once: true, passive: true });
  });

  document.addEventListener('focusin', (e) => {
    if (e.target && e.target.closest('[data-ait-service-form]')) {
      loadRecaptcha();
    }
  }, { passive: true });

  function parseSafeJson(raw) {
    if (!raw || typeof raw !== 'string') return null;
    try { return JSON.parse(raw); } catch (e) {}
    const first = raw.indexOf('{');
    const last = raw.lastIndexOf('}');
    if (first !== -1 && last > first) {
      try { return JSON.parse(raw.slice(first, last + 1)); } catch (e) {}
    }
    return null;
  }

  function setFieldError(field, msg) {
    if (!field) return;
    field.classList.add('is-invalid');
    field.style.borderColor = '#dc2626';
    const parent = field.parentElement || field.closest('div');
    if (!parent) return;
    let err = parent.querySelector('.ait-field-error');
    if (!err) {
      err = document.createElement('div');
      err.className = 'invalid-feedback d-block ait-field-error';
      err.style.display = 'block';
      err.style.color = '#dc2626';
      err.style.fontSize = '12.5px';
      err.style.fontWeight = '600';
      err.style.marginTop = '5px';
      parent.appendChild(err);
    }
    err.textContent = msg;
  }

  function clearFieldError(field) {
    if (!field) return;
    field.classList.remove('is-invalid');
    field.style.borderColor = '';
    const parent = field.parentElement || field.closest('div');
    if (!parent) return;
    const err = parent.querySelector('.ait-field-error');
    if (err) err.remove();
  }

  document.querySelectorAll('form[data-ait-service-form]').forEach((form) => {
    const loadedInput = form.querySelector('[name="form_loaded_at"]');
    if (loadedInput) loadedInput.value = Date.now().toString();

    const urlParams = new URLSearchParams(window.location.search);
    const adSrc = form.querySelector('[name="ad_source"]');
    if (adSrc) adSrc.value = urlParams.get('utm_source') || urlParams.get('ad_source') || '';
    const srcTag = form.querySelector('[name="sourcetag"]');
    if (srcTag) srcTag.value = urlParams.get('sourcetag') || '';
    const utmCamp = form.querySelector('[name="utm_campaign"]');
    if (utmCamp) utmCamp.value = urlParams.get('utm_campaign') || '';

    form.querySelectorAll('input, select, textarea').forEach((el) => {
      const evtName = el.tagName === 'SELECT' ? 'change' : 'input';
      el.addEventListener(evtName, () => clearFieldError(el));
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const statusEl = form.querySelector('.ait-form-status');
      const submitBtn = form.querySelector('button[type="submit"]');
      const captchaErrEl = form.querySelector('.ait-captcha-error');

      if (captchaErrEl) captchaErrEl.textContent = '';
      if (statusEl) {
        statusEl.textContent = '';
        statusEl.className = 'ait-form-status mt-2 small fw-semibold';
      }

      form.querySelectorAll('.is-invalid').forEach((el) => clearFieldError(el));

      let isValid = true;
      let firstInvalid = null;

      // 1. Name
      const nameInput = form.querySelector('[name="name"]');
      if (nameInput && !nameInput.value.trim()) {
        setFieldError(nameInput, 'Please enter your full name.');
        isValid = false;
        if (!firstInvalid) firstInvalid = nameInput;
      }

      // 2. Email
      const emailInput = form.querySelector('[name="email"]');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (emailInput) {
        const val = emailInput.value.trim();
        if (!val) {
          setFieldError(emailInput, 'Please enter your email address.');
          isValid = false;
          if (!firstInvalid) firstInvalid = emailInput;
        } else if (!emailRegex.test(val)) {
          setFieldError(emailInput, 'Please enter a valid email address.');
          isValid = false;
          if (!firstInvalid) firstInvalid = emailInput;
        }
      }

      // 3. Phone
      const phoneInput = form.querySelector('[name="phone"]');
      const phoneRegex = /^\+?[0-9\s\-()]{7,20}$/;
      if (phoneInput) {
        const val = phoneInput.value.trim();
        if (!val) {
          setFieldError(phoneInput, 'Please enter your phone number.');
          isValid = false;
          if (!firstInvalid) firstInvalid = phoneInput;
        } else if (!phoneRegex.test(val)) {
          setFieldError(phoneInput, 'Please enter a valid phone number.');
          isValid = false;
          if (!firstInvalid) firstInvalid = phoneInput;
        }
      }

      // 4. Service select (if user-selectable)
      const serviceSelect = form.querySelector('select[name="service"]');
      if (serviceSelect && !serviceSelect.value.trim()) {
        setFieldError(serviceSelect, 'Please select a service.');
        isValid = false;
        if (!firstInvalid) firstInvalid = serviceSelect;
      }

      // 5. Message (if required)
      const messageInput = form.querySelector('textarea[name="message"]');
      if (messageInput && messageInput.hasAttribute('required') && !messageInput.value.trim()) {
        setFieldError(messageInput, 'Please enter your project details.');
        isValid = false;
        if (!firstInvalid) firstInvalid = messageInput;
      }

      if (!isValid) {
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      // 6. reCAPTCHA v2
      await loadRecaptcha();
      const captchaEl = form.querySelector('.g-recaptcha');
      const widgetId = captchaEl && captchaEl.dataset.widgetId !== undefined ? Number(captchaEl.dataset.widgetId) : undefined;
      let recaptchaToken = '';
      if (typeof grecaptcha !== 'undefined' && grecaptcha.getResponse) {
        try {
          recaptchaToken = widgetId !== undefined ? grecaptcha.getResponse(widgetId) : grecaptcha.getResponse();
        } catch (err) {}
      }

      if (!recaptchaToken) {
        if (captchaErrEl) {
          captchaErrEl.style.display = 'block';
          captchaErrEl.style.color = '#dc2626';
          captchaErrEl.style.marginTop = '6px';
          captchaErrEl.textContent = 'Please check the "I am not a robot" box before submitting.';
        } else if (statusEl) {
          statusEl.style.color = '#dc2626';
          statusEl.textContent = 'Please check the "I am not a robot" box before submitting.';
        }
        return;
      }

      const originalBtnHtml = submitBtn ? submitBtn.innerHTML : 'Send Enquiry';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Sending...';
      }
      if (statusEl) {
        statusEl.style.color = '#475569';
        statusEl.textContent = 'Sending your enquiry...';
      }

      try {
        const formData = new FormData(form);
        formData.set('recaptcha_token', recaptchaToken);

        const actionUrl = form.getAttribute('action') || 'send-inquiry.php';
        const response = await fetch(actionUrl, {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const rawText = await response.text();
        const data = parseSafeJson(rawText);

        if (response.ok && data && data.success) {
          if (statusEl) {
            statusEl.style.color = '#16a34a';
            statusEl.textContent = data.message || 'Thanks — redirecting...';
          }
          if (typeof grecaptcha !== 'undefined' && grecaptcha.reset) {
            try { grecaptcha.reset(); } catch (err) {}
          }
          setTimeout(() => {
            window.location.href = 'thankyou';
          }, 300);
        } else {
          const errMsg = (data && data.message) ? data.message : 'Submission failed. Please check your details and try again.';
          if (statusEl) {
            statusEl.style.color = '#dc2626';
            statusEl.textContent = errMsg;
          }
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
          }
          if (typeof grecaptcha !== 'undefined' && grecaptcha.reset) {
            try { grecaptcha.reset(); } catch (err) {}
          }
        }
      } catch (err) {
        console.error('Service form error:', err);
        if (statusEl) {
          statusEl.style.color = '#dc2626';
          statusEl.textContent = 'An unexpected error occurred. Please try again.';
        }
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnHtml;
        }
        if (typeof grecaptcha !== 'undefined' && grecaptcha.reset) {
          try { grecaptcha.reset(); } catch (err) {}
        }
      }
    });
  });
})();
