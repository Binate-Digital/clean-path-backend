<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin — Clean Pathways')</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap"></noscript>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/toastr.min.css') }}">
  @stack('styles')
</head>
<body class="admin-body">
  @php
    $adminUser = auth('admin')->user();
    $navActive = trim($__env->yieldContent('nav'));
  @endphp

  <div class="admin-shell">
    <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" hidden></div>
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation">
      <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
        <img src="{{ asset('assets/images/CP_logo.png') }}" alt="Clean Pathways" width="42" height="42" decoding="async" onerror="this.style.display='none'">
        <span>
          Clean Pathways
          <small>Admin Panel</small>
        </span>
      </a>

      @include('admin.partials.sidebar-nav', ['navActive' => $navActive])
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Open navigation" aria-controls="adminSidebar" aria-expanded="false">
            <span aria-hidden="true">☰</span>
          </button>
          <h1>@yield('heading', 'Dashboard')</h1>
        </div>
        <div class="admin-topbar-user">
          <div class="admin-topbar-user-info">
            <strong>{{ $adminUser?->name }}</strong>
            <span>{{ $adminUser?->email }}</span>
          </div>
          <form method="POST" action="{{ route('admin.logout') }}" id="adminLogoutForm" data-admin-ajax data-loading-text="Signing out…" data-success-redirect="{{ route('admin.login') }}">
            @csrf
            <button type="submit" class="btn btn-accent admin-topbar-logout">Sign out</button>
          </form>
        </div>
      </header>

      <main class="admin-content">
        @if (session('status'))
          <div class="sr-only" data-admin-toast="success">{{ session('status') }}</div>
          <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 14px;border-radius:8px;margin-bottom:16px;">
            {{ session('status') }}
          </div>
        @endif
        @if ($errors->any())
          <div class="sr-only" data-admin-toast="error">{{ $errors->first() }}</div>
          <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 14px;border-radius:8px;margin-bottom:16px;">
            {{ $errors->first() }}
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script src="{{ asset('assets/vendor/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/toastr.min.js') }}"></script>
  <script src="{{ asset('assets/js/admin.js') }}"></script>
  @stack('scripts')
</body>
</html>
