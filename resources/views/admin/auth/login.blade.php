@extends('admin.layouts.auth')

@section('title', 'Admin Sign In — Clean Pathways')

@section('content')
  <div class="admin-auth-card">
    <a href="{{ url('/') }}" class="admin-auth-brand">
      <img src="{{ asset('assets/images/CP_logo.png') }}" alt="Clean Pathways" onerror="this.style.display='none'">
      <div>
        <strong>Clean Pathways</strong>
        <span>Admin Panel</span>
      </div>
    </a>

    <span class="section-badge">Restricted Access</span>
    <h1 style="font-size:1.75rem;margin:10px 0 8px;color:var(--color-primary);">Admin sign in</h1>
    <p style="color:var(--text-muted);margin-bottom:24px;">
      Use your admin account credentials.
    </p>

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

    <form id="adminLoginForm" method="POST" action="{{ route('admin.login.store') }}" data-admin-ajax data-loading-text="Signing in…" data-success-redirect="{{ route('admin.dashboard') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="email">Admin email</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@cleanpathways.com">
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input id="password" type="password" name="password" class="form-control" required>
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;gap:12px;flex-wrap:wrap;">
        <label style="display:flex;gap:8px;align-items:center;font-size:0.875rem;">
          <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <a href="{{ route('admin.password.request') }}" style="font-size:0.875rem;color:var(--color-primary);font-weight:600;">Forgot password?</a>
      </div>

      <button type="submit" class="btn btn-accent" style="width:100%;">Sign in to Admin</button>
    </form>

    <p style="margin-top:18px;font-size:0.875rem;color:var(--text-muted);">
      Need an account?
      <a href="{{ route('admin.register') }}" style="color:var(--color-primary);font-weight:600;">Create admin</a>
    </p>

    <div style="margin-top:16px;font-size:0.8125rem;color:var(--text-muted);line-height:1.55;">
      <strong>Demo admin</strong>: <code>admin@cleanpathways.com</code> / <code>CleanPath123</code>
    </div>
  </div>
@endsection
