@extends('layouts.master')

@section('title', 'Clean Pathways — Men’s Housing & Faith-Based Discipleship | Davis County, UT')
@section('description', 'Clean Pathways is a 501(c)(3) faith-centered residential recovery and discipleship program for men in Davis County, Utah. Rebuilding lives through purpose and freedom.')
@section('active', 'home')

@section('content')
<main>
    <!-- Ultra-Modern Hero Section with Background Image -->
    <section class="section section-hero hero-bg-home">
      <div class="container">
        <div class="hero-split-grid">
          <div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px;">
              <span class="hero-glass-pill">
                <span class="beacon-dot"></span> 501(c)(3) Faith-Based Discipleship
              </span>
              <span class="hero-glass-pill">
                📍 Kaysville, Utah • Davis County
              </span>
              <span class="hero-glass-pill">
                ⭐ Est. 2019
              </span>
            </div>

            <h1 style="color: #fff; margin-top: 10px; margin-bottom: 20px;">
              A Structured, Faith-Centered Path for Men Rebuilding Their Lives
            </h1>
            <p class="hero-lead">
              Providing men with true freedom and hope from life-controlling circumstances through discipleship with Jesus Christ, community accountability, life-skills education, and real-world employment.
            </p>

            <!-- Decision CTA Action Buttons -->
            <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-top: 32px;">
              <button class="btn btn-lg btn-accent trigger-emergency-modal">
                Do You Need Help Now?
              </button>
              <a href="{{ route('apply38c5') }}?intent=student" class="btn btn-lg btn-outline-accent" style="color: #fff; border-color: #fff;">
                Apply for Residence →
              </a>
              <a href="{{ route('donate') }}" class="btn btn-lg btn-blue" style="border: 2px solid rgba(255,255,255,0.25);">
                Support Our Mission
              </a>
            </div>
          </div>

          <div class="hero-media-wrapper">
            <div class="hero-glass-card">
              <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px;">
                <span style="font-size: 1.6rem;">🏔️</span>
                <div>
                  <h3 style="color: #fff; font-size: 1.15rem; margin: 0;">Clean Pathways Residential</h3>
                  <span style="font-size: 0.8125rem; color: var(--color-accent); font-weight: 600;">Kaysville, Utah Discipleship</span>
                </div>
              </div>
              <p style="font-size: 0.875rem; color: #e2e8f0; line-height: 1.6; margin-bottom: 20px;">
                Dedicated to walking beside men seeking complete freedom from life-controlling challenges through Christ-centered discipleship and real-world work integration.
              </p>
              <div style="border-top: 1px solid rgba(255,255,255,0.15); padding-top: 16px; display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                  <span style="color: #cbd5e1;">Recovery Structure:</span>
                  <strong style="color: var(--color-accent);">100% Drug-Free</strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                  <span style="color: #cbd5e1;">Direct Admission:</span>
                  <strong style="color: #fff;">(801) 648-0306</strong>
                </div>
              </div>
              <div style="margin-top: 20px;">
                <a href="{{ route('apply') }}" class="btn btn-sm btn-accent" style="width: 100%; text-align: center; display: block;">
                  Start Intake Application
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive Impact Counter Ribbon -->
    <div class="stats-ribbon">
      <div class="container">
        <div class="stats-grid">
          <div class="stat-item">
            <h3 class="counter-val" data-target="71" data-suffix="">71</h3>
            <p>Legacy Students Mentored</p>
          </div>
          <div class="stat-item">
            <h3 class="counter-val" data-target="100" data-suffix="%">100%</h3>
            <p>Drug-Free Accountability</p>
          </div>
          <div class="stat-item">
            <h3 class="counter-val" data-target="2019" data-prefix="EST. ">EST. 2019</h3>
            <p>Faith Discipleship Ministry</p>
          </div>
          <div class="stat-item">
            <h3 class="counter-val" data-target="24" data-suffix="/7">24/7</h3>
            <p>Crisis Triage & Support</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Scripture of the Day & Emergency Prompt Banner -->
    <section class="section" style="padding: 40px 0 50px; background: #fff; border-bottom: 1px solid var(--border-color);">
      <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1.4fr; gap: 36px; align-items: center;">
          
          <!-- Welcoming Prompt Card (Requirement 3A) -->
          <div class="card" style="background: var(--color-primary-subtle); border-color: rgba(20,30,130,0.15);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
              <span style="font-size: 2rem;">🤝</span>
              <div>
                <h3 style="font-size: 1.35rem; color: var(--color-primary);">Are You Looking for a Fresh Start?</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">We are here to walk with you every step of the journey.</p>
              </div>
            </div>
            <p style="font-size: 0.9375rem; color: var(--text-body);">
              Whether you are seeking recovery housing for yourself, volunteering to mentor, or referring a loved one, Clean Pathways provides a supportive and drug-free environment.
            </p>
            <div style="display: flex; gap: 10px; margin-top: 16px;">
              <button class="btn btn-sm btn-blue trigger-emergency-modal">I Need Urgent Help</button>
              <a href="{{ route('apply') }}" class="btn btn-sm btn-outline-blue">Start Application</a>
            </div>
          </div>

          <!-- YouVersion Scripture of the Day (Requirement 3C) -->
          <div class="scripture-widget">
            <div class="scripture-header">
              <span class="scripture-badge">Daily Encouragement</span>
              <a href="https://www.youversion.com/" target="_blank" rel="noopener noreferrer" style="font-size: 0.8125rem; color: var(--text-muted); font-weight: 600;">
                Powered by YouVersion Bible App ↗
              </a>
            </div>
            <p class="scripture-verse" id="dailyScriptureVerse">
              “Therefore, if anyone is in Christ, the new creation has come: The old has gone, the new is here!”
            </p>
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
              <span class="scripture-ref" id="dailyScriptureRef">2 Corinthians 5:17</span>
              <div style="display: flex; gap: 8px;">
                <button type="button" id="btnCopyScripture" class="btn btn-sm btn-outline-blue" title="Copy verse to clipboard">
                  📋 Copy Verse
                </button>
                <a href="https://www.bible.com/" id="dailyScriptureLink" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-blue">
                  Read on YouVersion ↗
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Program Pillars Overview -->
    <section class="section">
      <div class="container">
        <div class="section-title-wrap">
          <span class="section-badge">How We Serve</span>
          <h2 class="section-title">The Clean Pathways Holistic Discipleship Model</h2>
          <p class="section-subtitle">
            Established in 2019, Clean Pathways offers more than just a roof. We cultivate lasting transformation by integrating biblical discipleship with real-world life skills.
          </p>
        </div>

        <div class="grid-3">
          <div class="card">
            <div style="width: 54px; height: 54px; background: var(--color-accent-subtle); color: var(--color-accent-hover); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 20px;">
              🏡
            </div>
            <h3>Structured Recovery Housing</h3>
            <p>
              A safe, drug-and-alcohol-free residential environment for men who desire accountability, structure, and brotherhood while stepping out of life-controlling addictions.
            </p>
            <a href="{{ route('about') }}" style="font-weight: 600; color: var(--color-primary); display: inline-flex; align-items: center; gap: 4px;">Learn About Housing →</a>
          </div>

          <div class="card">
            <div style="width: 54px; height: 54px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 20px;">
              📖
            </div>
            <h3>Biblical Discipleship & Life Skills</h3>
            <p>
              Daily coursework centered on biblical principles, character building, anger management, trauma recovery, and personal financial responsibility.
            </p>
            <a href="{{ route('about') }}" style="font-weight: 600; color: var(--color-primary); display: inline-flex; align-items: center; gap: 4px;">View Curriculum →</a>
          </div>

          <div class="card">
            <div style="width: 54px; height: 54px; background: #fef3c7; color: #d97706; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 20px;">
              💼
            </div>
            <h3>Work & Society Reintegration</h3>
            <p>
              Students work and participate in community service projects during their studies, applying what they learn in class to real-world employment and restoring their self-worth.
            </p>
            <a href="{{ route('apply38c5') }}?intent=student" style="font-weight: 600; color: var(--color-primary); display: inline-flex; align-items: center; gap: 4px;">Program Admissions →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Quick Application Gateway (Requirement 3B) -->
    <section class="section" style="background: #f1f5f9; border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
      <div class="container">
        <div class="section-title-wrap">
          <span class="section-badge">Get Connected</span>
          <h2 class="section-title">Where Do You Want to Start?</h2>
          <p class="section-subtitle">
            Select your path below to start your Clean Pathways application or registration.
          </p>
        </div>

        <div class="role-selector-grid" style="max-width: 900px; margin: 0 auto;">
          <a href="{{ route('apply38c5') }}?intent=student" class="role-card" style="text-decoration: none;">
            <div class="role-icon">👤</div>
            <div class="role-title">Student Applicant</div>
            <div class="role-desc">Men seeking residential discipleship & addiction recovery in Davis County.</div>
            <span class="btn btn-sm btn-outline-blue" style="margin-top: 16px;">Apply for Housing</span>
          </a>

          <a href="{{ route('applya02c') }}?intent=volunteer" class="role-card" style="text-decoration: none;">
            <div class="role-icon">🤝</div>
            <div class="role-title">Volunteer & Mentor</div>
            <div class="role-desc">Educate, facilitate recovery classes, provide mentoring, or community service.</div>
            <span class="btn btn-sm btn-outline-blue" style="margin-top: 16px;">Join as Volunteer</span>
          </a>

          <a href="{{ route('apply6d03') }}?intent=employee" class="role-card" style="text-decoration: none;">
            <div class="role-icon">💼</div>
            <div class="role-title">Prospective Staff</div>
            <div class="role-desc">Join our team of case managers, peer coordinators, and program directors.</div>
            <span class="btn btn-sm btn-outline-blue" style="margin-top: 16px;">Employment Application</span>
          </a>
        </div>
      </div>
    </section>

    <!-- Frequently Asked Questions Accordion -->
    <section class="section" style="background: #ffffff; border-top: 1px solid var(--border-color);">
      <div class="container">
        <div class="section-title-wrap">
          <span class="section-badge">Answers to Common Questions</span>
          <h2 class="section-title">Frequently Asked Questions</h2>
          <p class="section-subtitle">
            Learn more about the Clean Pathways residential program, structure, and admissions process.
          </p>
        </div>

        <div class="faq-accordion">
          <div class="faq-item open">
            <div class="faq-question">
              <span>What makes Clean Pathways different from standard sober living?</span>
              <span class="faq-icon">+</span>
            </div>
            <div class="faq-answer">
              Clean Pathways is a faith-centered residential discipleship program founded on biblical principles. Unlike standard sober homes that only provide a bed, we provide daily coursework, personal mentorship with Director the Executive Director, employment coaching, financial budgeting, and active community service to heal the whole man.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-question">
              <span>Are residents allowed to maintain outside employment?</span>
              <span class="faq-icon">+</span>
            </div>
            <div class="faq-answer">
              Yes, absolutely! We encourage and support residents in securing gainful employment. Applying classroom lessons in real-world workplaces instills accountability, pays program fees, satisfies family/child support obligations, and builds personal savings for independent living post-graduation.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-question">
              <span>What are the safety, curfew, and drug testing policies?</span>
              <span class="faq-icon">+</span>
            </div>
            <div class="faq-answer">
              We maintain a 100% drug and alcohol-free environment. All residents undergo random drug screenings and adhere to an evening curfew (typically 10:00 PM). Accountability is enforced to ensure the safety and sanctity of every man living in the house.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-question">
              <span>Are donations to Clean Pathways tax-deductible?</span>
              <span class="faq-icon">+</span>
            </div>
            <div class="faq-answer">
              Yes. Clean Pathways is an officially recognized 501(c)(3) non-profit organization operating under Utah State Exemption and Solicitation permits. All financial gifts are tax-deductible to the full extent of the law, and donor receipts are generated automatically.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Call to Support (Donations & 501c3) -->
    <section class="section" style="background: linear-gradient(135deg, #141E82 0%, #0a0f47 100%); color: #fff;">
      <div class="container">
        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 48px; align-items: center;">
          <div>
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              Tax-Deductible 501(c)(3) Giving
            </span>
            <h2 style="color: #fff; margin-top: 14px; margin-bottom: 20px;">
              Invest in a Transformed Life Today
            </h2>
            <p style="color: #cbd5e1; font-size: 1.125rem; line-height: 1.7; margin-bottom: 24px;">
              Every dollar generously donated goes directly to support student curriculum, housing, and life skills. Your tax-deductible contribution gives men the opportunity to break cycles of despair and restore their families.
            </p>
            <div style="display: flex; gap: 16px; flex-wrap: wrap;">
              <a href="{{ route('donate') }}" class="btn btn-lg btn-accent">Make a Secure Donation</a>
              <a href="{{ route('testimonials') }}" class="btn btn-lg btn-outline-accent" style="color: #fff; border-color: #fff;">
                Read Success Stories →
              </a>
            </div>
          </div>

          <div class="card" style="background: #fff; color: var(--text-dark);">
            <h3 style="color: var(--color-primary); margin-bottom: 12px;">Quick Gift Options</h3>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 20px;">All donors receive an automated tax receipt for personal records.</p>
            
            <div class="tier-buttons-grid" id="homeQuickGiftTiers">
              <button type="button" class="tier-btn" data-amount="20">$20</button>
              <button type="button" class="tier-btn selected" data-amount="50">$50</button>
              <button type="button" class="tier-btn" data-amount="100">$100</button>
            </div>

            <a href="{{ route('donate') }}?amount=50" id="homeQuickGiftContinue" class="btn btn-blue" style="width: 100%; text-align: center;">Continue to Secure Giving 🔒</a>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const tierWrap = document.getElementById('homeQuickGiftTiers');
    const continueBtn = document.getElementById('homeQuickGiftContinue');
    if (!tierWrap || !continueBtn) return;

    const donateBase = @json(route('donate'));
    let selectedAmount = 50;

    tierWrap.querySelectorAll('.tier-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        tierWrap.querySelectorAll('.tier-btn').forEach((b) => b.classList.remove('selected'));
        btn.classList.add('selected');
        selectedAmount = parseInt(btn.getAttribute('data-amount'), 10) || 50;
        continueBtn.setAttribute('href', `${donateBase}?amount=${selectedAmount}`);
      });
    });
  });
</script>
@endpush
