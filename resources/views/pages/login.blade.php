@extends('layouts.master')

@section('title', 'Portal Sign In — Clean Pathways')
@section('description', 'Sign in to the Clean Pathways staff and student portal.')
@section('active', 'portal')

@section('content')
<main>
  <section class="section" style="padding-top: 60px; padding-bottom: 80px;">
    <div class="container" style="max-width: 480px;">
      <div class="card" style="padding: 32px;">
        <span class="section-badge">Secure Portal Access</span>
        <h1 style="font-size: 1.75rem; margin: 10px 0 8px; color: var(--color-primary);">Sign in</h1>
        <p style="color: var(--text-muted); margin-bottom: 24px;">
          Use your Clean Pathways portal email or username.
        </p>

        @if (session('status'))
          <div style="background: #f0fdf4; border: 1px solid #86efac; color: #166534; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px;">
            {{ session('status') }}
          </div>
        @endif

        @if ($errors->any())
          <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px;">
            {{ $errors->first() }}
          </div>
        @endif

        <form id="portalLoginForm" method="POST" action="{{ route('login.store') }}">
          @csrf
          <div class="form-group">
            <label class="form-label" for="loginEmail">Email or username</label>
            <input id="loginEmail" type="text" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="director@cleanpathways.com">
          </div>

          <div class="form-group">
            <label class="form-label" for="loginPassword">Password</label>
            <input id="loginPassword" type="password" name="password" class="form-control" required>
          </div>

          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; gap: 12px; flex-wrap: wrap;">
            <label style="display: flex; gap: 8px; align-items: center; font-size: 0.875rem;">
              <input type="checkbox" name="remember" value="1"> Remember me
            </label>
            <a href="{{ route('password.request') }}" style="font-size: 0.875rem; color: var(--color-primary); font-weight: 600;">Forgot password?</a>
          </div>

          <button type="submit" class="btn btn-accent" style="width: 100%;">Sign in to Portal</button>
        </form>

        <div style="margin-top: 20px; font-size: 0.8125rem; color: var(--text-muted); line-height: 1.55;">
          <strong>Demo logins</strong> (password for all: <code>ChangeMeNow!123</code>)
          <ul style="margin: 8px 0 0; padding-left: 18px;">
            <li>director@cleanpathways.com</li>
            <li>staff@cleanpathways.com</li>
            <li>board@cleanpathways.com</li>
            <li>mentor@cleanpathways.com</li>
            <li>student@cleanpathways.com</li>
          </ul>
          <p style="margin: 8px 0 0;">Public self-signup is not enabled — accounts are seeded/admin-created only.</p>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script>
document.getElementById('portalLoginForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const btn = form.querySelector('button[type="submit"]');
  const original = btn?.innerHTML;
  if (btn) { btn.disabled = true; btn.innerHTML = 'Signing in…'; }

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
      const msg = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Sign-in failed.');
      window.notify?.error(msg);
      if (btn) { btn.disabled = false; btn.innerHTML = original; }
      return;
    }
    const successMsg = data.message || 'Signed in successfully.';
    window.notify?.flash('success', successMsg);
    window.notify?.success(successMsg);
    setTimeout(() => {
      window.location.href = data.redirect || '/portal';
    }, 650);
  } catch (_) {
    window.notify?.error('Network error. Please try again.');
    if (btn) { btn.disabled = false; btn.innerHTML = original; }
  }
});
</script>
@endpush
