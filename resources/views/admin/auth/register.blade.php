@extends('admin.layouts.auth')

@section('title', 'Admin Sign Up — Clean Pathways')

@section('content')
  <div class="admin-auth-card">
    <a href="{{ route('admin.login') }}" class="admin-auth-brand">
      <img src="{{ asset('assets/images/CP_logo.png') }}" alt="Clean Pathways" onerror="this.style.display='none'">
      <div>
        <strong>Clean Pathways</strong>
        <span>Admin Panel</span>
      </div>
    </a>

    <span class="section-badge">New Admin</span>
    <h1 style="font-size:1.75rem;margin:10px 0 8px;color:var(--color-primary);">Create admin account</h1>
    <p style="color:var(--text-muted);margin-bottom:24px;">
      Admin accounts are separate from portal users.
    </p>

    @if ($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 14px;border-radius:8px;margin-bottom:16px;">
        {{ $errors->first() }}
      </div>
    @endif

    <form id="adminRegisterForm" method="POST" action="{{ route('admin.register.store') }}" data-admin-ajax data-loading-text="Creating…" data-success-redirect="{{ route('admin.dashboard') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="name">Full name</label>
        <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input id="password" type="password" name="password" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-accent" style="width:100%;">Create admin account</button>
    </form>

    <p style="margin-top:18px;font-size:0.875rem;color:var(--text-muted);">
      Already have an account?
      <a href="{{ route('admin.login') }}" style="color:var(--color-primary);font-weight:600;">Sign in</a>
    </p>
  </div>
@endsection
