(function () {
  'use strict';

  function toastHost() {
    let host = document.getElementById('admin-toast-host');
    if (!host) {
      host = document.createElement('div');
      host.id = 'admin-toast-host';
      host.className = 'admin-toast-host';
      document.body.appendChild(host);
    }
    return host;
  }

  function showFallbackToast(type, message) {
    if (!message) return;
    const el = document.createElement('div');
    el.className = 'admin-toast admin-toast-' + (type || 'info');
    el.setAttribute('role', 'alert');
    el.innerHTML =
      '<div class="admin-toast-msg"></div><button type="button" class="admin-toast-close" aria-label="Close">&times;</button>';
    el.querySelector('.admin-toast-msg').textContent = String(message);
    toastHost().appendChild(el);

    const remove = () => {
      el.classList.add('is-hiding');
      setTimeout(() => el.remove(), 220);
    };
    el.querySelector('.admin-toast-close')?.addEventListener('click', remove);
    setTimeout(remove, type === 'error' ? 6500 : 4500);
  }

  function hasToastr() {
    return typeof window.toastr === 'object' && typeof window.toastr.success === 'function';
  }

  function showToast(type, message) {
    const msg = (message || '').toString().trim();
    if (!msg) return;

    if (hasToastr()) {
      try {
        if (typeof toastr.options === 'object') {
          toastr.options.closeButton = true;
          toastr.options.progressBar = true;
          toastr.options.positionClass = 'toast-top-right';
          toastr.options.timeOut = type === 'error' ? 6500 : 4500;
          toastr.options.extendedTimeOut = 2000;
          toastr.options.newestOnTop = true;
          toastr.options.preventDuplicates = true;
        }
        if (typeof toastr[type] === 'function') {
          toastr[type](msg);
        } else {
          toastr.info(msg);
        }
        return;
      } catch (_) {
        // fall through to custom toast
      }
    }

    showFallbackToast(type, msg);
  }

  function installNotify() {
    window.notify = {
      success: (msg) => showToast('success', msg),
      error: (msg) => showToast('error', msg),
      info: (msg) => showToast('info', msg),
      warning: (msg) => showToast('warning', msg),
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

  function playFlashedToast() {
    try {
      const raw = sessionStorage.getItem('cp_admin_flash_toast');
      if (!raw) return;
      sessionStorage.removeItem('cp_admin_flash_toast');
      const payload = JSON.parse(raw);
      showToast(payload.type || 'success', payload.message || '');
    } catch (_) {}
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

  async function handleAjaxForm(form, event) {
    event.preventDefault();
    const notify = installNotify();
    const btn = form.querySelector('button[type="submit"]');
    const original = btn?.innerHTML;
    const loading = form.getAttribute('data-loading-text') || 'Please wait…';

    if (btn) {
      btn.disabled = true;
      btn.innerHTML = loading;
    }

    try {
      const method = (form.getAttribute('method') || 'POST').toUpperCase();
      const res = await fetch(form.action, {
        method: method === 'GET' ? 'POST' : method,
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

  function bindAjaxForms() {
    document.querySelectorAll('form[data-admin-ajax]').forEach((form) => {
      const method = (form.getAttribute('method') || 'GET').toUpperCase();
      if (method === 'GET') return; // never AJAX search/filter forms
      if (form.dataset.adminAjaxBound === '1') return;
      form.dataset.adminAjaxBound = '1';
      form.addEventListener('submit', (e) => handleAjaxForm(form, e));
    });
  }

  function showServerToasts() {
    const notify = installNotify();
    document.querySelectorAll('[data-admin-toast]').forEach((el) => {
      const type = el.getAttribute('data-admin-toast') || 'error';
      const message = (el.textContent || '').trim();
      if (!message) return;
      notify[type] ? notify[type](message) : notify.info(message);
    });
  }

  function initAdminSidebar() {
    const toggle = document.getElementById('adminMenuToggle');
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    if (!toggle || !sidebar) return;

    const mq = window.matchMedia('(max-width: 1100px)');

    function setOpen(open) {
      sidebar.classList.toggle('is-open', open);
      backdrop?.classList.toggle('is-open', open);
      if (backdrop) backdrop.hidden = !open;
      document.body.classList.toggle('admin-nav-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
      toggle.querySelector('span') && (toggle.querySelector('span').textContent = open ? '✕' : '☰');
    }

    function close() {
      setOpen(false);
    }

    toggle.addEventListener('click', () => {
      if (!mq.matches) return;
      setOpen(!sidebar.classList.contains('is-open'));
    });

    backdrop?.addEventListener('click', close);

    sidebar.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        if (mq.matches) close();
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sidebar.classList.contains('is-open')) close();
    });

    const onMqChange = () => {
      if (!mq.matches) close();
    };
    if (typeof mq.addEventListener === 'function') {
      mq.addEventListener('change', onMqChange);
    } else if (typeof mq.addListener === 'function') {
      mq.addListener(onMqChange);
    }
  }

  function boot() {
    installNotify();
    playFlashedToast();
    showServerToasts();
    bindAjaxForms();
    initAdminSidebar();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  window.adminForms = {
    handleAjaxForm,
    extractErrorMessage,
    installNotify,
    showToast,
    bindAjaxForms,
  };
})();
