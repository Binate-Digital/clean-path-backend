@extends('layouts.master')

@section('title', 'Contact Clean Pathways — Kaysville, UT | Confidential Inquiry')
@section('description', 'Reach Clean Pathways residential recovery program securely. Confidential messaging, phone support, and location details in Kaysville, Utah.')
@section('active', 'contact')

@section('content')
<main>
    <!-- Hero / Header Section with Background Image -->
    <section class="section section-hero hero-bg-contact">
      <div class="container">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
          <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 16px;">
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              Confidential Communication
            </span>
            <span class="hero-glass-pill">
              🛡️ Anti-Spam Protected
            </span>
          </div>
          <h1 style="color: #fff; margin-top: 14px; margin-bottom: 16px;">
            Get in Touch with Our Team
          </h1>
          <p class="hero-lead" style="margin: 0 auto 28px;">
            We respect your privacy. Our communication channels are safeguarded with anti-spam protections so your confidential inquiries reach the Executive Director and Ministry Leadership directly without bot interference.
          </p>
          <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#contactFormSection" class="btn btn-accent">Send a Direct Message ↓</a>
            <button class="btn btn-outline-accent trigger-emergency-modal" style="color: #fff; border-color: #fff;">Need Emergency Help?</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact & Map Section (Requirement 11) -->
    <section class="section" id="contactFormSection" style="padding-top: 40px;">
      <div class="container">
        <div class="contact-grid">
          
          <!-- Contact Form with Anti-Spam (Requirement 11) -->
          <div class="card" style="box-shadow: var(--shadow-lg);">
            <div class="anti-spam-badge">
              🛡️ Encrypted & Anti-Scam Protected Form
            </div>
            <h2 style="font-size: 1.5rem; margin-bottom: 8px;">Send a Direct Message</h2>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 24px;">
              Feel free to ask questions regarding admissions, family support, or community partnerships.
            </p>

            <form id="contactSecureForm" method="POST" action="{{ route('contact.store') }}">
              @csrf
              <!-- Anti-Spam Honeypot field (hidden from humans, catches automated bots) -->
              <div style="display: none !important;">
                <label for="honeypot_field">Leave this empty</label>
                <input type="text" id="honeypot_field" name="website_url_trap" tabindex="-1" autocomplete="off">
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Your Name *</label>
                  <input type="text" class="form-control" required name="name" placeholder="First & Last Name">
                </div>
                <div class="form-group">
                  <label class="form-label">Phone Number *</label>
                  <input type="tel" class="form-control" required name="phone" placeholder="(801) 555-0123">
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" class="form-control" required name="email" placeholder="name@example.com">
              </div>

              <div class="form-group">
                <label class="form-label">Inquiry Subject *</label>
                <select name="subject" class="form-control" required>
                  <option value="">Select subject...</option>
                  <option value="admissions">Program Admissions & Bed Availability</option>
                  <option value="family">Family Consultation & Support</option>
                  <option value="volunteer">Volunteer & Mentoring Opportunities</option>
                  <option value="donation">Donations & 501(c)(3) Receipts</option>
                  <option value="director">Direct Message for Executive Director</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label">Your Message *</label>
                <textarea class="form-control" required name="message" placeholder="How can we assist you today?"></textarea>
              </div>

              <!-- Privacy Checkbox -->
              <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 0.8125rem; color: var(--text-muted); cursor: pointer;">
                  <input type="checkbox" name="privacy_consent" value="1" required checked style="margin-top: 2px;">
                  <span>I agree to receive confidential correspondence regarding my inquiry and accept the terms of the <a href="{{ route('privacy') }}" target="_blank" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Privacy Policy</a> and <a href="{{ route('terms') }}" target="_blank" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Terms of Use</a>.</span>
                </label>
              </div>

              <button type="submit" class="btn btn-lg btn-blue" style="width: 100%;">
                Send Secure Message 🔒
              </button>
            </form>

            <div id="contactSuccessMsg" style="display: none; background: #ecfdf5; border: 1px solid #10b981; border-radius: var(--radius-md); padding: 16px; margin-top: 20px; text-align: center; color: #065f46; font-weight: 600;">
              ✓ Thank you! Your message has been routed securely to the Executive Director and Admissions Office. We will reply shortly.
            </div>
          </div>

          <!-- Electronic Communication & Department Directory -->
          <div>
            <div class="contact-card-info">
              <h3 style="color: var(--color-primary); margin-bottom: 12px;">Electronic Communications</h3>
              <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 24px; line-height: 1.5;">
                We are currently accepting all admissions, leadership, and administrative correspondence exclusively via email. Please reach out to the appropriate department directly below:
              </p>
              
              <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 24px;">
                <div style="background: #ffffff; border: 1px solid rgba(20, 30, 130, 0.12); border-radius: var(--radius-md); padding: 14px 16px; box-shadow: var(--shadow-sm);">
                  <div style="font-weight: 700; color: var(--color-primary); font-size: 0.875rem; margin-bottom: 4px;"><span style="color: #82D200; display: inline-flex; vertical-align: middle; margin-right: 6px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#82D200" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg></span> General Administration & Inquiries:</div>
                  <a href="mailto:admin@cleanpathways.com" style="color: var(--color-primary); font-weight: 600; font-size: 0.95rem;">admin@cleanpathways.com</a>
                  <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 2px;">Organizational matters, partnerships & general correspondence.</div>
                </div>

                <div style="background: #ffffff; border: 1px solid rgba(20, 30, 130, 0.12); border-radius: var(--radius-md); padding: 14px 16px; box-shadow: var(--shadow-sm);">
                  <div style="font-weight: 700; color: var(--color-primary); font-size: 0.875rem; margin-bottom: 4px;"><span style="color: #82D200; display: inline-flex; vertical-align: middle; margin-right: 6px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#82D200" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg></span> Student Admissions & Applications:</div>
                  <a href="mailto:admissions@cleanpathways.com" style="color: var(--color-primary); font-weight: 600; font-size: 0.95rem;">admissions@cleanpathways.com</a>
                  <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 2px;">Intake eligibility, enrollment status & resident questions.</div>
                </div>

                <div style="background: #ffffff; border: 1px solid rgba(20, 30, 130, 0.12); border-radius: var(--radius-md); padding: 14px 16px; box-shadow: var(--shadow-sm);">
                  <div style="font-weight: 700; color: var(--color-primary); font-size: 0.875rem; margin-bottom: 4px;"><span style="color: #82D200; display: inline-flex; vertical-align: middle; margin-right: 6px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#82D200" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg></span> Executive Leadership & Board:</div>
                  <a href="mailto:president@cleanpathways.com" style="color: var(--color-primary); font-weight: 600; font-size: 0.95rem;">president@cleanpathways.com</a>
                  <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 2px;">Direct correspondence for the Executive Director and Board.</div>
                </div>
              </div>

              <div style="padding: 16px; background: #fff; border-radius: var(--radius-md); border-left: 4px solid var(--color-accent); margin-bottom: 20px;">
                <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 0.9375rem; margin-bottom: 4px;">Confidential Online Intake:</div>
                <div style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.5;">
                  All incoming resident inquiries are reviewed promptly by our admissions team. To apply, please visit our <a href="{{ route('apply') }}" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">online intake form</a>.
                </div>
              </div>

              <div style="background: #f8fafc; border-radius: var(--radius-md); padding: 16px; border: 1px solid var(--border-color);">
                <div style="font-weight: 700; color: #dc2626; font-size: 0.875rem; margin-bottom: 4px;">24/7 Immediate Crisis Support:</div>
                <div style="font-size: 0.8125rem; color: var(--text-body); line-height: 1.5;">
                  If you or someone you know is in immediate life-safety danger, please contact national crisis resources:<br>
                  • <strong>988 Suicide & Crisis Lifeline:</strong> Call or text <strong>988</strong><br>
                  • <strong>Utah CrisisLine (HMHI):</strong> Call <strong>1-800-273-8255</strong>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
  </main>

  <!-- Emergency Decision Modal -->
<!-- Footer -->
@endsection
