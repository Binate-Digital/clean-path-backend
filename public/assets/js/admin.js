(function () {
  function ensureNotify() {
    if (window.notify && typeof window.notify.error === 'function') {
      return window.notify;
    }

    window.notify = {
      success: (msg) => (window.toastr ? toastr.success(msg) : alert(msg)),
      error: (msg) => (window.toastr ? toastr.error(msg) : alert(msg)),
      info: (msg) => (window.toastr ? toastr.info(msg) : alert(msg)),
      warning: (msg) => (window.toastr ? toastr.warning(msg) : alert(msg)),
      flash: function (type, message) {
        try {
          sessionStorage.setItem(
            'cp_admin_flash_toast',
            JSON.stringify({ type: type || 'success', message: message || '' })
          );
        } catch (_) {}
      },
    };

    return window.notify;
  }

  function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
  }

  function extractErrorMessage(res, data) {
    if (data?.errors) {
      const first = Object.values(data.errors)[0];
      if (Array.isArray(first) && first[0]) return first[0];
      if (typeof first === 'string') return first;
    }
    if (data?.message) return data.message;
    if (res.status === 419) return 'Session expired. Refresh the page and try again.';
    if (res.status === 429) return 'Too many attempts. Please wait and try again.';
    if (res.status === 403) return 'You are not allowed to do that.';
    if (res.status >= 500) return 'Server error. If this is staging, run migrations and AdminSeeder.';
    if (res.status === 404) return 'Endpoint not found. Clear route cache on staging (/clear-cache).';
    return 'Request failed. Please try again.';
  }

  async function parseBody(res) {
    const contentType = res.headers.get('content-type') || '';
    if (contentType.includes('application/json')) {
      try {
        return await res.json();
      } catch (_) {
        return {};
      }
    }

    const text = await res.text().catch(() => '');
    return text ? { message: text.slice(0, 180) } : {};
  }

  /**
   * AJAX form helper — always surfaces toastr errors.
   * data-admin-ajax on <form>
   * optional: data-success-redirect, data-loading-text
   */
  async function handleAjaxForm(form, event) {
    event.preventDefault();
    const notify = ensureNotify();
    const btn = form.querySelector('button[type="submit"]');
    const original = btn?.innerHTML;
    const loading = form.getAttribute('data-loading-text') || 'Please wait…';

    if (btn) {
      btn.disabled = true;
      btn.innerHTML = loading;
    }

    try {
      const res = await fetch(form.action, {
        method: (form.getAttribute('method') || 'POST').toUpperCase(),
        headers: {
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrfToken(),
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: new FormData(form),
        credentials: 'same-origin',
      });

      const data = await parseBody(res);

      if (!res.ok) {
        notify.error(extractErrorMessage(res, data));
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = original;
        }
        return;
      }

      const successMsg = data.message || 'Saved successfully.';
      const redirect = data.redirect || form.getAttribute('data-success-redirect');

      if (redirect) {
        notify.flash('success', successMsg);
        window.location.href = redirect;
        return;
      }

      notify.success(successMsg);
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = original;
      }
    } catch (_) {
      notify.error('Network error. Please try again.');
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = original;
      }
    }
  }

  function bootAdminForms() {
    const notify = ensureNotify();

    // Show server-rendered validation / status as toasts.
    document.querySelectorAll('[data-admin-toast]').forEach((el) => {
      const type = el.getAttribute('data-admin-toast') || 'error';
      const message = (el.textContent || '').trim();
      if (!message) return;
      if (typeof notify[type] === 'function') notify[type](message);
    });

    document.querySelectorAll('form[data-admin-ajax]').forEach((form) => {
      if (form.dataset.adminAjaxBound === '1') return;
      form.dataset.adminAjaxBound = '1';
      form.addEventListener('submit', (e) => handleAjaxForm(form, e));
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootAdminForms);
  } else {
    bootAdminForms();
  }

  window.adminForms = { handleAjaxForm, extractErrorMessage, ensureNotify, bootAdminForms };
})();

