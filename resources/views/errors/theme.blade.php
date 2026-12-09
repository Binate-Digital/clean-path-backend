@extends('layouts.master')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/errors.css') }}">
@endpush

@section('content')
<main>
  <section class="section cp-error-section @yield('section_class')">
    <div class="container cp-error-container">
      <div class="card cp-error-panel" role="alert">
        <span class="section-badge">@yield('badge', 'Notice')</span>
        <div class="cp-error-code @yield('code_class')">@yield('code')</div>

        @hasSection('extra')
          @yield('extra')
        @endif

        <h1>@yield('heading')</h1>
        <p class="cp-error-lead">@yield('message')</p>

        @hasSection('hint')
          <p class="cp-error-hint">@yield('hint')</p>
        @endif

        <div class="cp-error-actions">
          @yield('actions')
        </div>

        <div class="cp-error-crisis">
          <span class="badge-alert">24/7</span>
          In crisis? Call or text <strong>988</strong>
          · Utah CrisisLine <strong>1-800-273-8255</strong>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection
