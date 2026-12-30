document.addEventListener('DOMContentLoaded', () => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  function extractErrorMessage(status, json, fallback) {
    if (status === 419) {
      return 'Your session expired. Please refresh the page and try again.';
    }
    if (status === 429) {
      return 'Too many requests. Please wait a minute and try again.';
    }
    if (json && json.errors) {
      const firstKey = Object.keys(json.errors)[0];
      if (firstKey && Array.isArray(json.errors[firstKey]) && json.errors[firstKey].length > 0) {
        return json.errors[firstKey][0];
      }
    }
    if (json && json.message) {
      return json.message;
    }
    return fallback;
  }

  async function postForm(form) {
    const response = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });
    const json = await response.json().catch(() => null);
    return { ok: response.ok, status: response.status, json };
  }

  // Contact Inquiry Form
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    const contactMessages = contactForm.querySelector('.ajax-response');

    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalText = submitBtn?.dataset.originalText || submitBtn?.textContent || 'Send Message';
      if (submitBtn) {
        submitBtn.dataset.originalText = originalText;
        submitBtn.disabled = true;
        submitBtn.textContent = submitBtn.dataset.loadingText || 'Sending...';
      }

      contactForm.querySelectorAll('.field-error.js-error').forEach((el) => el.remove());
      if (contactMessages) {
        contactMessages.classList.remove('success', 'error');
        contactMessages.textContent = '';
      }

      try {
        const result = await postForm(contactForm);

        if (result.ok) {
          if (contactMessages) {
            contactMessages.classList.remove('error');
            contactMessages.classList.add('success');
            contactMessages.textContent = (result.json && result.json.message) || 'Thank you! Your message has been sent.';
          }
          contactForm.reset();
          if (window.jQuery && window.jQuery.fn && window.jQuery.fn.niceSelect) {
            window.jQuery(contactForm).find('select').niceSelect('update');
          }
        } else {
          if (result.json && result.json.errors) {
            Object.keys(result.json.errors).forEach((field) => {
              const input = contactForm.querySelector(`[name="${field}"]`);
              const wrapper = input?.closest('.cn-contactform-input');
              if (wrapper && Array.isArray(result.json.errors[field]) && result.json.errors[field].length > 0) {
                const span = document.createElement('span');
                span.className = 'field-error js-error';
                span.textContent = result.json.errors[field][0];
                wrapper.appendChild(span);
              }
            });
          }
          if (contactMessages) {
            contactMessages.classList.remove('success');
            contactMessages.classList.add('error');
            contactMessages.textContent = extractErrorMessage(
              result.status,
              result.json,
              'Oops! Something went wrong. Please check your details and try again.',
            );
          }
        }
      } catch (_err) {
        if (contactMessages) {
          contactMessages.classList.remove('success');
          contactMessages.classList.add('error');
          contactMessages.textContent = 'Network error. Please check your connection and try again.';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      }
    });
  }

  // Newsletter Subscription Forms (Home & Inner Footers)
  document.querySelectorAll('.js-newsletter-form').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const feedback = form.querySelector('.newsletter-feedback');
      const submitBtn = form.querySelector('button[type="submit"]');

      if (submitBtn) {
        submitBtn.disabled = true;
      }
      if (feedback) {
        feedback.classList.remove('success', 'error');
        feedback.textContent = 'Subscribing...';
      }

      try {
        const result = await postForm(form);

        if (result.ok) {
          if (feedback) {
            feedback.classList.remove('error');
            feedback.classList.add('success');
            feedback.textContent = (result.json && result.json.message) || 'Subscribed! Thank you.';
          }
          if (!(result.json && result.json.already_subscribed)) {
            const emailInput = form.querySelector('input[name="email"]');
            if (emailInput) {
              emailInput.value = '';
            }
          }
        } else if (feedback) {
          feedback.classList.remove('success');
          feedback.classList.add('error');
          feedback.textContent = extractErrorMessage(
            result.status,
            result.json,
            'Please enter a valid email address and try again.',
          );
        }
      } catch (_err) {
        if (feedback) {
          feedback.classList.remove('success');
          feedback.classList.add('error');
          feedback.textContent = 'Network error. Please try again.';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
        }
      }
    });
  });
});
