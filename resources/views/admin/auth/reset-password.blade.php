@extends('admin.layouts.auth')

@section('title', 'Reset Admin Password — Clean Pathways')

@section('content')
  <div class="admin-auth-card">
    <a href="{{ route('admin.login') }}" class="admin-auth-brand">
      <img src="{{ asset('assets/images/CP_logo.png') }}" alt="Clean Pathways" onerror="this.style.display='none'">
      <div>
        <strong>Clean Pathways</strong>
        <span>Admin Panel</span>
      </div>
    </a>

    <h1 style="font-size:1.5rem;color:var(--color-primary);margin-bottom:16px;">Set a new admin password</h1>

    @if ($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:16px;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.password.update') }}" id="adminResetForm" data-admin-ajax data-loading-text="Updating…" data-success-redirect="{{ route('admin.login') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="password">New password</label>
        <input id="password" type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-accent" style="width:100%;">Update password</button>
    </form>
  </div>
@endsection

