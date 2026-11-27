@extends('layouts.master')

@section('title', 'Terms of Use & Resident Code of Conduct — Clean Pathways | Kaysville, UT')
@section('description', 'Terms of Use for Clean Pathways web platform, resident portal, volunteer program, and residential discipleship recovery center in Kaysville, Utah.')
@section('active', 'terms')

@section('content')
<!-- Page Header Hero -->
  <section class="page-hero" style="background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-primary) 100%); color: var(--color-white); padding: 56px 0 44px; text-align: center;">
    <div class="container">
      <div style="display: inline-block; background: rgba(130, 210, 0, 0.18); color: var(--color-accent); font-weight: 700; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 1px; padding: 6px 14px; border-radius: var(--radius-full); margin-bottom: 14px;">
        ⚖️ Agreement & Platform Terms
      </div>
      <h1 style="color: var(--color-white); font-size: 2.5rem; margin-bottom: 12px;">Terms of Use & Residency Guidelines</h1>
      <p style="color: #cbd5e1; max-width: 720px; margin: 0 auto; font-size: 1.0625rem;">
        Conditions of platform access, user account responsibilities, and discipleship residency requirements for Clean Pathways.
      </p>
      <div style="margin-top: 16px; font-size: 0.8125rem; color: #94a3b8;">
        Last Updated: October 2026 • Clean Pathways 501(c)(3) Organization
      </div>
    </div>
  </section>

  <!-- Main Terms Content -->
  <main class="page-wrapper" style="padding: 60px 0;">
    <div class="container" style="max-width: 900px;">
      
      <!-- Summary Card -->
      <div style="background: var(--color-primary-subtle); border-left: 4px solid var(--color-primary); border-radius: var(--radius-md); padding: 24px; margin-bottom: 40px;">
        <h3 style="color: var(--color-primary); margin-top: 0; margin-bottom: 8px; font-size: 1.25rem;">Platform Agreement Summary</h3>
        <p style="color: var(--text-body); margin: 0; font-size: 0.9375rem; line-height: 1.6;">
          By accessing the Clean Pathways website, portal applications, or submitting an intake application, you agree to comply with and be bound by these Terms of Use and our <a href="{{ route('privacy') }}" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Privacy Policy</a>. Clean Pathways operates as a voluntary, faith-based discipleship recovery residence in Davis County, Utah.
        </p>
      </div>

      <!-- Terms Sections -->
      <article style="color: var(--text-body); line-height: 1.7; font-size: 1rem;">
        
        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          1. Program Nature & Medical Disclaimer
        </h2>
        <p>
          Clean Pathways is a Christ-centered residential discipleship ministry and structured sober-living community. The materials, courses, and guidance provided on this website and resident portal are educational and spiritual in nature and do <strong>not</strong> substitute for licensed professional medical treatment, psychiatric diagnosis, or emergency hospital detoxification services.
        </p>
        <p>
          If you or someone you know is experiencing acute drug withdrawal, physical distress, or a psychiatric crisis, please dial <strong>911</strong> or call/text the <strong>988 Suicide & Crisis Lifeline</strong> immediately.
        </p>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          2. Resident Code of Conduct & Accountability
        </h2>
        <p>Applicants accepted into the Clean Pathways residence must adhere to established program covenant guidelines, including:</p>
        <ul style="padding-left: 20px; margin-bottom: 20px;">
          <li><strong>Zero Tolerance Substance Policy:</strong> Complete abstinence from alcohol, non-prescribed narcotics, and illicit substances. All residents submit to random urinalysis (UA) testing.</li>
          <li><strong>Curfew & Accountability:</strong> Compliance with established phase-based curfews and authorized destination reporting.</li>
          <li><strong>Discipleship Engagement:</strong> Active, diligent participation in Teen Challenge USA curriculum modules (GSNL studies), community service, and brotherhood meetings.</li>
          <li><strong>Mutual Respect:</strong> Violence, intimidation, theft, or disruptive behavior will result in immediate discharge from the residence and portal access termination.</li>
        </ul>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          3. Portal Account Security & Acceptable Use
        </h2>
        <p>
          Registered users (students, staff, mentors, and partner liaisons) are responsible for maintaining the confidentiality of their portal credentials:
        </p>
        <ul style="padding-left: 20px; margin-bottom: 20px;">
          <li>Do not share user passwords, temporary tokens, or two-factor codes with unauthorized individuals.</li>
          <li>Users must immediately report any suspected unauthorized access to the Executive Director (admin@cleanpathways.com).</li>
          <li>Any attempt to reverse engineer, bypass security access filters, or conduct vulnerability scans on the portal will result in immediate legal action and referral to law enforcement.</li>
        </ul>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          4. Intellectual Property & Curriculum Materials
        </h2>
        <p>
          All curriculum lesson guides, workbook materials, logos, and custom recovery tools displayed on the Clean Pathways portal are the property of Clean Pathways or utilized under license from Teen Challenge USA. These materials are provided solely for personal educational recovery use and may not be redistributed, sold, or broadcast without express written authorization.
        </p>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          5. Termination of Access
        </h2>
        <p>
          Clean Pathways reserves the right to suspend or terminate portal access, application reviews, or residency privileges at any time, with or without notice, in the event of covenant violations, policy breaches, safety concerns, or staff offboarding.
        </p>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          6. Governing Law & Jurisdiction
        </h2>
        <p>
          These Terms of Use shall be governed by and construed in accordance with the laws of the State of Utah, without regard to conflict of law principles. Any legal actions or proceedings arising from these terms shall be brought exclusively in the courts of Davis County, Utah.
        </p>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          7. Questions & Contact Information
        </h2>
        <div style="background: var(--color-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; margin-top: 16px;">
          <strong>Clean Pathways Recovery Ministry</strong><br>
          Attn: Executive Director, Clean Pathways<br>
          General Inquiries: <a href="mailto:admin@cleanpathways.com" style="color: var(--color-primary); text-decoration: underline;">admin@cleanpathways.com</a><br>
          Admissions: <a href="mailto:admissions@cleanpathways.com" style="color: var(--color-primary); text-decoration: underline;">admissions@cleanpathways.com</a>
        </div>

      </article>

      <div style="margin-top: 48px; text-align: center;">
        <a href="{{ route('privacy') }}" class="btn btn-outline-blue">← View Privacy Policy</a>
        <a href="{{ route('apply') }}" class="btn btn-accent" style="margin-left: 12px;">Go to Application Form →</a>
      </div>

    </div>
  </main>

  <!-- Emergency Decision Modal -->
<!-- Footer -->
@endsection
