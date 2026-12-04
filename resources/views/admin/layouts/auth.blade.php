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
  @if (session('status'))
    <div class="sr-only" data-admin-toast="success">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="sr-only" data-admin-toast="error">{{ $errors->first() }}</div>
  @endif

  <div class="admin-auth-wrap">
    @yield('content')
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    toastr.options = {
      closeButton: true,
      progressBar: true,
      positionClass: 'toast-top-right',
      timeOut: 5500,
      extendedTimeOut: 2000,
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
  </script>
  <script src="{{ asset('assets/js/admin.js') }}"></script>
  @stack('scripts')
</body>
</html>
