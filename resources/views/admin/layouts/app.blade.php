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
  <link rel="stylesheet" href="{{ asset('assets/vendor/toastr.min.css') }}">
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
