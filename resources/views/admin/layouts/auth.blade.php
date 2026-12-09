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
  @if (session('status'))
    <div class="sr-only" data-admin-toast="success">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="sr-only" data-admin-toast="error">{{ $errors->first() }}</div>
  @endif

  <div class="admin-auth-wrap">
    @yield('content')
  </div>

  <script src="{{ asset('assets/vendor/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/toastr.min.js') }}"></script>
  <script src="{{ asset('assets/js/admin.js') }}"></script>
  @stack('scripts')
</body>
</html>
