<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin — Clean Pathways')</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  @stack('styles')
</head>
<body class="admin-body">
  @php
    $adminUser = auth('admin')->user();
    $navActive = trim($__env->yieldContent('nav'));
  @endphp

  <div class="admin-shell">
    <aside class="admin-sidebar">
      <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
        <img src="{{ asset('assets/images/CP_logo.png') }}" alt="Clean Pathways" onerror="this.style.display='none'">
        <span>
          Clean Pathways
          <small>Admin Panel</small>
        </span>
      </a>

      @include('admin.partials.sidebar-nav', ['navActive' => $navActive])
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <h1>@yield('heading', 'Dashboard')</h1>
        <div class="admin-topbar-user">
          <div class="admin-topbar-user-info">
            <strong>{{ $adminUser?->name }}</strong>
            <span>{{ $adminUser?->email }}</span>
          </div>
          <form method="POST" action="{{ route('admin.logout') }}" id="adminLogoutForm">
            @csrf
            <button type="submit" class="btn btn-accent admin-topbar-logout">Sign out</button>
          </form>
        </div>
      </header>

      <main class="admin-content">
        @if (session('status'))
          <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 14px;border-radius:8px;margin-bottom:16px;">
            {{ session('status') }}
          </div>
        @endif
        @if ($errors->any())
          <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 14px;border-radius:8px;margin-bottom:16px;">
            {{ $errors->first() }}
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    toastr.options = {
      closeButton: true,
      progressBar: true,
      positionClass: 'toast-top-right',
      timeOut: 4500,
      extendedTimeOut: 1500,
      newestOnTop: true,
      preventDuplicates: true,
    };
    window.notify = {
      success: (msg) => toastr.success(msg),
      error: (msg) => toastr.error(msg),
      info: (msg) => toastr.info(msg),
      warning: (msg) => toastr.warning(msg),
      flash: function (type, message) {
        try {
          sessionStorage.setItem('cp_admin_flash_toast', JSON.stringify({ type: type || 'success', message: message || '' }));
        } catch (_) {}
      },
    };
    (function () {
      try {
        const raw = sessionStorage.getItem('cp_admin_flash_toast');
        if (!raw) return;
        sessionStorage.removeItem('cp_admin_flash_toast');
        const payload = JSON.parse(raw);
        const type = payload.type || 'success';
        const message = payload.message || '';
        if (!message) return;
        if (typeof toastr[type] === 'function') toastr[type](message);
        else toastr.success(message);
      } catch (_) {}
    })();

    document.getElementById('adminLogoutForm')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const form = e.target;
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(form),
          credentials: 'same-origin',
        });
        const data = await res.json().catch(() => ({}));
        window.notify?.flash('success', data.message || 'Signed out of admin panel.');
        window.location.href = data.redirect || '{{ route('admin.login') }}';
      } catch (_) {
        form.submit();
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
