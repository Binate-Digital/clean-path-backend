@extends('layouts.master')

@section('title', 'Choose New Password — Clean Pathways Portal')
@section('active', 'portal')

@section('content')
<main>
  <section class="section" style="padding-top: 60px; padding-bottom: 80px;">
    <div class="container" style="max-width: 480px;">
      <div class="card" style="padding: 32px;">
        <h1 style="font-size: 1.5rem; color: var(--color-primary); margin-bottom: 16px;">Set a new password</h1>

        @if ($errors->any())
          <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 16px;">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" id="resetPasswordForm">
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
          <button type="submit" class="btn btn-accent" style="width: 100%;">Update password</button>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script>
document.getElementById('resetPasswordForm')?.addEventListener('submit', async (e) => {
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
    if (!res.ok) {
      window.notify?.error(data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Unable to reset password.'));
      return;
    }
    window.notify?.success(data.message || 'Password updated.');
    window.location.href = data.redirect || '/login';
  } catch (_) {
    window.notify?.error('Network error. Please try again.');
  }
});
</script>
@endpush
