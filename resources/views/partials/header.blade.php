<!-- Top Scroll Reading Progress Bar -->
  <div class="scroll-progress-bar"></div>

  <!-- Top Crisis & Quick Helpline Bar -->
  <div class="crisis-top-bar">
    <div class="container crisis-top-inner">
      <div class="crisis-top-left">
        <span class="badge-alert">24/7 Crisis Support</span>
        <span>In Immediate Danger or Crisis? Call or Text <strong>988</strong></span>
      </div>
      <div class="crisis-top-right">
        <span>Utah CrisisLine: <strong>1-800-273-8255</strong></span>
        <a href="mailto:admin@cleanpathways.com" style="color: #cbd5e1;"><span style="color: #82D200; display: inline-flex; vertical-align: middle; margin-right: 4px;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#82D200" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg></span> admin@cleanpathways.com</a>
        <a href="#" class="quick-escape-btn" style="color: #f87171; font-weight: 700;">⚡ Quick Exit (ESC)</a>
      </div>
    </div>
  </div>

  <!-- Main Sticky Header & Navigation -->
  <header class="site-header">
    <div class="container navbar">
      <a href="{{ route('home') }}" class="brand-logo" title="Clean Pathways">
        <img src="{{ asset('assets/images/CP_logo.png') }}" alt="Clean Pathways Logo" width="160" height="48" decoding="async" fetchpriority="high">
      </a>

      <!-- Desktop & Mobile Menu -->
      <ul class="nav-menu">
        <li class="nav-item"><a href="{{ route('home') }}" class="nav-link {{ ($active ?? '') === 'home' ? 'active' : '' }}">Home</a></li>
        <li class="nav-item"><a href="{{ route('about') }}" class="nav-link {{ ($active ?? '') === 'about' ? 'active' : '' }}">About</a></li>
        <li class="nav-item"><a href="{{ route('apply') }}" class="nav-link {{ ($active ?? '') === 'apply' ? 'active' : '' }}">Apply</a></li>
        <li class="nav-item"><a href="{{ route('resources') }}" class="nav-link {{ ($active ?? '') === 'resources' ? 'active' : '' }}">Resources</a></li>
        <li class="nav-item"><a href="{{ route('events') }}" class="nav-link {{ ($active ?? '') === 'events' ? 'active' : '' }}">Events</a></li>
        <li class="nav-item"><a href="{{ route('testimonials') }}" class="nav-link {{ ($active ?? '') === 'testimonials' ? 'active' : '' }}">Stories</a></li>
        <li class="nav-item">
          @auth
            <a href="{{ route('portal') }}" class="nav-link {{ in_array(($active ?? ''), ['portal-preview', 'portal'], true) ? 'active' : '' }}" style="color: #6366f1;">Portal</a>
          @else
            <a href="{{ route('login') }}" class="nav-link {{ ($active ?? '') === 'portal' ? 'active' : '' }}" style="color: #6366f1;">Portal Login</a>
          @endauth
        </li>
        <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link {{ ($active ?? '') === 'contact' ? 'active' : '' }}">Contact</a></li>
      </ul>

      <!-- Action Buttons -->
      <div class="nav-actions">
        <button class="btn btn-emergency trigger-emergency-modal" title="Click if you need help now">
          🚨 Need Help?
        </button>
        <a href="{{ route('donate') }}" class="btn btn-accent">Donate Now</a>
        <button class="mobile-toggle" aria-label="Toggle navigation menu">☰</button>
      </div>
    </div>
  </header>