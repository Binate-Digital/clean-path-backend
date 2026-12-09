<footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <img src="{{ asset('assets/images/CP_logo.png') }}" alt="Clean Pathways" width="140" height="42" loading="lazy" decoding="async">
          <p>
            Clean Pathways is a registered 501(c)(3) non-profit Christian discipleship and residential recovery home in Kaysville, Utah. Providing hope, dignity, and real-world freedom from life-controlling issues.
          </p>
        </div>

        <div class="footer-col">
          <h4>Navigation</h4>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About Clean Pathways</a></li>
            <li><a href="{{ route('apply') }}">Apply for Residence</a></li>
            <li><a href="{{ route('applya02c') }}?intent=volunteer">Volunteer With Us</a></li>
            <li><a href="{{ route('resources') }}">Recovery Resources</a></li>
            <li><a href="{{ route('events') }}">Community Events</a></li>
            <li><a href="{{ route('donate') }}">Donate & Support</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Community</h4>
          <ul class="footer-links">
            <li><a href="{{ route('testimonials') }}">Transformation Stories</a></li>
            <li><a href="{{ route('portal-preview') }}">Student Portal (Demo)</a></li>
            <li><a href="https://www.youversion.com/" target="_blank" rel="noopener noreferrer">YouVersion Bible App</a></li>
            <li><a href="https://dbhutah.org/" target="_blank" rel="noopener noreferrer">Davis County Resources</a></li>
            <li><a href="https://www.facebook.com/cleanpathways/" target="_blank" rel="noopener noreferrer">Facebook</a></li>
            <li><a href="https://www.instagram.com/cleanpathways/" target="_blank" rel="noopener noreferrer">Instagram</a></li>
          </ul>
        </div>

                <div class="footer-col">
          <h4>Email Inquiries</h4>
          <div class="footer-contact-item" style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
            <span class="footer-email-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#82D200" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="20" height="16" x="2" y="4" rx="2"></rect>
              <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
            </svg>
          </span>
            <a href="mailto:admin@cleanpathways.com" style="color: #cbd5e1; font-size: 0.9rem;">admin@cleanpathways.com</a>
          </div>
          <div class="footer-contact-item" style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
            <span class="footer-email-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#82D200" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="20" height="16" x="2" y="4" rx="2"></rect>
              <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
            </svg>
          </span>
            <a href="mailto:admissions@cleanpathways.com" style="color: #cbd5e1; font-size: 0.9rem;">admissions@cleanpathways.com</a>
          </div>
          <div style="margin-top: 10px;">
            <a href="{{ route('contact') }}" class="btn btn-sm btn-outline-accent">Send Confidential Message</a>
          </div>
        </div>
      </div>
      <!-- Ministry Scope & Voluntary Discipleship Disclaimer -->
      <div style="margin: 24px 0 20px; padding: 14px 18px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius-sm); font-size: 0.78rem; color: #cbd5e1; line-height: 1.55; text-align: left;">
        <strong>Ministry Scope & Voluntary Participation Disclaimer:</strong> Clean Pathways is a 501(c)(3) religious, faith-based residential discipleship ministry building organizational capacity to become a professional ministry. Clean Pathways does not provide clinical substance abuse treatment, drug rehabilitation, or medical detox services. All student resident participation is strictly voluntary and spiritual in nature. All student records, journal entries, and personal disclosures are safeguarded with confidential 256-bit data encryption.
      </div>

      <div class="footer-bottom">
        <div>
          Copyright © 2026 Clean Pathways. All Rights Reserved. 501(c)(3) Non-Profit Organization.
        </div>
        <div>
          <a href="{{ route('privacy') }}">Privacy Policy</a> | 
          <a href="{{ route('terms') }}">Terms of Use</a> | 
          <a href="#" class="quick-escape-btn">Safety Exit</a>
        </div>
      </div>
    </div>
  </footer>