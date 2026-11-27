@extends('layouts.master')

@section('title', 'Privacy Policy & Data Protection — Clean Pathways | Kaysville, UT')
@section('description', 'Clean Pathways comprehensive Privacy Policy detailing how sensitive resident data, intake disclosures, drug screening records, and donor transactions are encrypted and safeguarded.')
@section('active', 'privacy')

@section('content')
<!-- Page Header Hero -->
  <section class="page-hero" style="background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-primary) 100%); color: var(--color-white); padding: 56px 0 44px; text-align: center;">
    <div class="container">
      <div style="display: inline-block; background: rgba(130, 210, 0, 0.18); color: var(--color-accent); font-weight: 700; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 1px; padding: 6px 14px; border-radius: var(--radius-full); margin-bottom: 14px;">
        🛡️ Confidentiality & Compliance Standards
      </div>
      <h1 style="color: var(--color-white); font-size: 2.5rem; margin-bottom: 12px;">Privacy Policy & Data Protection</h1>
      <p style="color: #cbd5e1; max-width: 720px; margin: 0 auto; font-size: 1.0625rem;">
        How Clean Pathways protects, manages, and secures private recovery data across our website, database, and app integrations.
      </p>
      <div style="margin-top: 16px; font-size: 0.8125rem; color: #94a3b8;">
        Last Updated: October 2026 • Effective for Clean Pathways 501(c)(3) & Resident Portal
      </div>
    </div>
  </section>

  <!-- Main Policy Content -->
  <main class="page-wrapper" style="padding: 60px 0;">
    <div class="container" style="max-width: 900px;">
      
      <!-- Quick Summary Card -->
      <div style="background: var(--color-primary-subtle); border-left: 4px solid var(--color-primary); border-radius: var(--radius-md); padding: 24px; margin-bottom: 40px;">
        <h3 style="color: var(--color-primary); margin-top: 0; margin-bottom: 8px; font-size: 1.25rem;">Our Core Privacy Commitment</h3>
        <p style="color: var(--text-body); margin: 0; font-size: 0.9375rem; line-height: 1.6;">
          Clean Pathways is dedicated to providing a safe, Christ-centered, and confidential recovery sanctuary. We collect only necessary personal and health information to administer residential discipleship, monitor safety, and coordinate care. We never sell, rent, or monetize private data, and all digital records are safeguarded with AES-256 bit encryption at rest and TLS 1.3 encryption in transit.
        </p>
      </div>

      <!-- Policy Sections -->
      <article style="color: var(--text-body); line-height: 1.7; font-size: 1rem;">
        
        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          1. Information We Collect
        </h2>
        <p>Depending on your interaction with Clean Pathways, we may collect the following categories of information:</p>
        <ul style="padding-left: 20px; margin-bottom: 20px;">
          <li><strong>Resident Applicants:</strong> Full name, contact numbers, date of birth, emergency contact, housing situation, sobriety/clean-time disclosures, probation contact info, and personal recovery goals.</li>
          <li><strong>Active Residents:</strong> Discipleship curriculum progress (GSNL modules), daily accountability check-ins, urinalysis (UA) compliance logs, approved destination geofence confirmations, and financial budgeting records.</li>
          <li><strong>Mentors & Volunteers:</strong> Contact details, subject interest areas, background check confirmations, and mutually authorized student meeting notes.</li>
          <li><strong>Donors:</strong> Name, billing address, contact information, and contribution history. Credit card numbers are tokenized directly through PCI-DSS Level 1 compliant processors and never stored on our servers.</li>
        </ul>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          2. Data Storage, Encryption & Security Architecture
        </h2>
        <p>Clean Pathways employs enterprise-grade infrastructure to guard sensitive resident and clinical information:</p>
        <ul style="padding-left: 20px; margin-bottom: 20px;">
          <li><strong>Encrypted at Rest:</strong> All database records, intake forms, and user submissions are stored with AES-256 bit encryption at rest within secure US-based cloud data centers (AWS / Supabase VPC).</li>
          <li><strong>Encrypted in Transit:</strong> 100% of website and app communication is forced over HTTPS using TLS 1.3 encryption protocols to prevent eavesdropping or packet interception.</li>
          <li><strong>Password Protection:</strong> Passwords are never stored in cleartext; they are cryptographically salted and hashed using modern algorithms (bcrypt/Argon2).</li>
          <li><strong>Automated Backups & Disaster Recovery:</strong> The database is backed up daily with encrypted snapshots stored in geographically isolated storage, enabling rapid disaster recovery with zero permanent data loss.</li>
        </ul>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          3. Granular Role-Based Access Controls (RBAC)
        </h2>
        <p>Access to personal data is strictly segmented based on verified administrative necessity:</p>
        <ul style="padding-left: 20px; margin-bottom: 20px;">
          <li><strong>Executive Director / Case Management:</strong> Full oversight, curfew safety controls, curriculum administration, and resident profile authorizations.</li>
          <li><strong>Volunteers & Mentors:</strong> Strictly restricted by mutual consent; mentors can only view study modules and reflections that both the student and case manager have explicitly authorized.</li>
          <li><strong>Probation & Court Partners:</strong> Restricted exclusively to official compliance summaries, attendance records, and UA drug screening verification.</li>
          <li><strong>Audit Trail:</strong> All administrative modifications, role privilege updates, and record accesses are recorded in an immutable, timestamped security audit log.</li>
        </ul>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          4. Consent & Data Sharing Disclosures
        </h2>
        <p>
          We do not disclose resident or donor personal information to third parties, except in the following limited circumstances:
        </p>
        <ul style="padding-left: 20px; margin-bottom: 20px;">
          <li>With the explicit written consent of the resident (e.g. sharing compliance letters with Davis County Probation or Court officers).</li>
          <li>To prevent an imminent life-threatening emergency, self-harm, or child/elder abuse as mandated by applicable Utah state and federal reporting laws.</li>
          <li>With secure clinical service partners (e.g. licensed detox or behavioral healthcare clinicians) for coordinated therapeutic support.</li>
        </ul>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          5. Data Retention & Deletion Requests ("Right to be Forgotten")
        </h2>
        <p>
          Resident records are retained for the duration of the resident's active enrollment and for seven (7) years post-completion in accordance with non-profit grant and healthcare audit guidelines.
        </p>
        <p>
          Individuals may submit a formal request to inspect, correct, or request deletion/anonymization of their personal records. When an authorized deletion request is approved by the Director, personal identifying information (PII) is permanently purged while preserving aggregated non-identifying metrics required for non-profit state reporting.
        </p>

        <h2 style="color: var(--color-primary); font-size: 1.5rem; margin-top: 36px; margin-bottom: 12px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
          6. Contacting our Privacy Officer
        </h2>
        <p>
          For any questions, compliance requests, or data privacy inquiries regarding Clean Pathways, please contact our administrative office:
        </p>
        <div style="background: var(--color-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; margin-top: 16px;">
          <strong>Clean Pathways Recovery Ministry</strong><br>
          Attn: Executive Director, Clean Pathways<br>
          General Inquiries: <a href="mailto:admin@cleanpathways.com" style="color: var(--color-primary); text-decoration: underline;">admin@cleanpathways.com</a><br>
          Admissions: <a href="mailto:admissions@cleanpathways.com" style="color: var(--color-primary); text-decoration: underline;">admissions@cleanpathways.com</a>
        </div>

      </article>

      <div style="margin-top: 48px; text-align: center;">
        <a href="{{ route('home') }}" class="btn btn-outline-blue">← Return to Home</a>
        <a href="{{ route('terms') }}" class="btn btn-accent" style="margin-left: 12px;">View Terms of Use →</a>
      </div>

    </div>
  </main>

  <!-- Emergency Decision Modal -->
<!-- Footer -->
@endsection
