@extends('layouts.master')

@section('title', 'Reset Password — Clean Pathways Portal')
@section('active', 'portal')

@section('content')
<main>
  <section class="section" style="padding-top: 60px; padding-bottom: 80px;">
    <div class="container" style="max-width: 480px;">
      <div class="card" style="padding: 32px;">
        <h1 style="font-size: 1.5rem; color: var(--color-primary); margin-bottom: 8px;">Forgot password</h1>
        <p style="color: var(--text-muted); margin-bottom: 20px;">We'll email a reset link (with <code>MAIL_MAILER=log</code> it appears in <code>storage/logs/laravel.log</code>).</p>

        @if (session('status'))
          <div style="background: #f0fdf4; border: 1px solid #86efac; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 16px;">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
          <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 16px;">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" id="forgotPasswordForm">
          @csrf
          <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
          </div>
          <button type="submit" class="btn btn-accent" style="width: 100%;">Email reset link</button>
        </form>

        <p style="margin-top: 16px;"><a href="{{ route('login') }}" style="color: var(--color-primary); font-weight: 600;">← Back to sign in</a></p>
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script>
document.getElementById('forgotPasswordForm')?.addEventListener('submit', async (e) => {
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
      window.notify?.error(data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Unable to send reset link.'));
      return;
    }
    window.notify?.success(data.message || 'Reset link sent.');
  } catch (_) {
    window.notify?.error('Network error. Please try again.');
  }
});
</script>
@endpush
