<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Clean Pathways')</title>
  <meta name="description" content="@yield('description', 'Clean Pathways is a 501(c)(3) faith-centered residential recovery and discipleship program for men in Davis County, Utah.')">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
  <link rel="manifest" href="{{ asset('site.webmanifest') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap"></noscript>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" media="print" onload="this.media='all'">
  @stack('styles')
</head>
<body>
  @php
    $active = trim($__env->yieldContent('active'));
  @endphp
  @include('partials.header', ['active' => $active])

  @yield('content')

  @include('partials.emergency-modal')
  @include('partials.event-rsvp-modal')
  @include('partials.footer')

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
    };

    // Persist toasts across redirects (e.g. login → portal).
    window.notify.flash = function flashNotify(type, message) {
      try {
        sessionStorage.setItem('cp_flash_toast', JSON.stringify({ type: type || 'success', message: message || '' }));
      } catch (_) {}
    };

    (function showFlashedToast() {
      try {
        const raw = sessionStorage.getItem('cp_flash_toast');
        if (!raw) return;
        sessionStorage.removeItem('cp_flash_toast');
        const payload = JSON.parse(raw);
        const type = payload.type || 'success';
        const message = payload.message || '';
        if (!message) return;
        if (typeof toastr[type] === 'function') {
          toastr[type](message);
        } else {
          toastr.success(message);
        }
      } catch (_) {}
    })();
  </script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>
