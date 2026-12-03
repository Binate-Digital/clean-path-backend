@extends('layouts.master')

@section('title', 'Application Portal — Clean Pathways | Student, Volunteer & Staff Application')
@section('description', 'Apply to Clean Pathways residential recovery program for men, sign up as a volunteer mentor, or apply for staff positions in Davis County, UT.')
@section('active', 'apply')

@section('content')
<main>
    <!-- Hero / Header Section with Background Image -->
    <section class="section section-hero hero-bg-apply">
      <div class="container">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
          <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 16px;">
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              Application & Intake Portal
            </span>
            <span class="hero-glass-pill">
              🔒 100% Confidential
            </span>
          </div>
          <h1 style="color: #fff; margin-top: 14px; margin-bottom: 16px;">
            Begin Your Clean Pathways Journey
          </h1>
          <p class="hero-lead" style="margin: 0 auto 28px;">
            Taking the first step takes immense courage. Please select your application type below to initiate your confidential intake, mentorship placement, and housing onboarding.
          </p>
          <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#applicationFormContainer" class="btn btn-accent">Complete Form Below ↓</a>
            <button class="btn btn-outline-accent trigger-emergency-modal" style="color: #fff; border-color: #fff;">Immediate Crisis Support</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Application Form Container -->
    <section class="section" id="applicationFormContainer" style="padding-top: 40px;">
      <div class="container">
        <div class="app-filter-wrapper">
          
          <!-- Step 1: User Type / Role Selector (Requirement 3B) -->
          <div style="text-align: center; margin-bottom: 24px;">
            <span style="font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; color: var(--color-primary); letter-spacing: 0.05em;">Step 1 of 2</span>
            <h3 style="margin-top: 4px;">Choose Your Application Category</h3>
          </div>

          <div class="role-selector-grid">
            <div class="role-card active" data-role="student">
              <div class="role-icon">👤</div>
              <div class="role-title">Student Applicant</div>
              <div class="role-desc">Men seeking residence, recovery & biblical discipleship.</div>
            </div>

            <div class="role-card" data-role="volunteer">
              <div class="role-icon">🤝</div>
              <div class="role-title">Volunteer / Mentor</div>
              <div class="role-desc">Offer classes, tutoring, life skills, or service hours.</div>
            </div>

            <div class="role-card" data-role="employee">
              <div class="role-icon">💼</div>
              <div class="role-title" id="roleTitleEmployee">Prospective Staff</div>
              <div class="role-desc" id="roleDescEmployee">Apply for case management or facility positions.</div>
            </div>

            <!-- Board Member Role Card (Controlled by Director Recruitment Toggle) -->
            <div class="role-card" data-role="board" id="roleCardBoard" style="border: 2px solid #4f46e5;">
              <div class="role-icon">🏛️</div>
              <div class="role-title">Board of Directors</div>
              <div class="role-desc">Apply for non-profit governance leadership & oversight.</div>
            </div>
          </div>

          <!-- Success Alert Box (Hidden by default) -->
          <div id="applicationSuccessAlert" style="display: none; background: #ecfdf5; border: 2px solid #10b981; border-radius: var(--radius-md); padding: 24px; margin-bottom: 30px; text-align: center;">
            <div style="font-size: 2.5rem; margin-bottom: 8px;">✅</div>
            <h3 style="color: #065f46; margin-bottom: 6px;">Application Submitted Successfully!</h3>
            <p style="color: #047857; font-size: 0.9375rem; margin-bottom: 12px;">
              Thank you for reaching out to Clean Pathways. Your profile intake has been logged securely in our system. Our Admissions Office and Case Management team will review your submission and contact you within 24–48 hours.
            </p>
            <a href="{{ route('home') }}" class="btn btn-sm btn-accent">Return to Home</a>
          </div>

          <!-- Dynamic Form (Step 2) -->
          <form id="cleanPathwaysAppForm" method="POST" action="{{ route('apply.store') }}">
            @csrf
            <input type="hidden" id="selectedRoleInput" name="role" value="student">

            <div style="border-top: 1px solid var(--border-color); padding-top: 28px; margin-bottom: 24px;">
              <h3 id="dynamicFormHeading" style="font-size: 1.35rem; color: var(--color-primary); margin-bottom: 16px;">
                Men's Residential Discipleship Application
              </h3>
              <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 24px;">
                All information provided is treated with strict confidentiality in accordance with HIPAA standards.
              </p>
            </div>

            <!-- Common Personal Information -->
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Full Legal Name *</label>
                <input type="text" class="form-control" required name="full_name" placeholder="First and Last Name">
              </div>
              <div class="form-group">
                <label class="form-label">Date of Birth *</label>
                <input type="date" name="date_of_birth" class="form-control" required>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Phone Number *</label>
                <input type="tel" class="form-control" required name="phone" placeholder="(801) 555-0199">
              </div>
              <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" class="form-control" required name="email" placeholder="your.email@example.com">
              </div>
            </div>

            <!-- Student-Specific Fields -->
            <div id="studentSpecificFields">
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Current Living / Housing Situation *</label>
                  <select name="housing_situation" class="form-control" required>
                    <option value="">Select current situation...</option>
                    <option value="homeless">Currently unhoused / shelter</option>
                    <option value="facility">Transitioning from previous recovery facility</option>
                    <option value="jail">Incarcerated / Pending release</option>
                    <option value="family">Living with family / unstable</option>
                    <option value="other">Other living arrangement</option>
                  </select>
                </div>
                <div class="form-group">
                  <label class="form-label">Sobriety Status / Days Clean *</label>
                  <input type="text" class="form-control" name="sobriety_status" placeholder="e.g. 7 days sober, seeking Christian discipleship">
                </div>
              </div>

              <!-- Education / High School Diploma (Requirement 4C) -->
              <div class="form-group">
                <label class="form-label">Do you have a High School Diploma or GED? *</label>
                <div style="display: flex; gap: 24px; margin-top: 8px;">
                  <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="radio" name="hasGed" value="yes" checked> Yes, I have a diploma or GED
                  </label>
                  <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="radio" name="hasGed" value="no"> No (Need Adult Ed assistance)
                  </label>
                </div>
              </div>

              <!-- Employment Status (Requirement 4E) -->
              <div class="form-group">
                <label class="form-label">Current Employment Status *</label>
                <select name="employment_status" class="form-control">
                  <option value="unemployed">Currently seeking employment</option>
                  <option value="part-time">Part-time employed</option>
                  <option value="full-time">Full-time employed</option>
                  <option value="disability">Disability / Non-working</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label">Briefly explain why you desire to join Clean Pathways *</label>
                <textarea class="form-control" required name="motivation" placeholder="What life controlling circumstances are you seeking freedom from? What are your goals?"></textarea>
              </div>
            </div>

            <!-- Volunteer-Specific Fields -->
            <div id="volunteerSpecificFields" style="display: none;">
              <div class="form-group">
                <label class="form-label">What kind of volunteering are you interested in providing? *</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 8px;">
                  <label style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="volunteer_types[]" value="educate"> Educate & Subject of Interest
                  </label>
                  <label style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="volunteer_types[]" value="classes"> Facilitating Classes / Bible Study
                  </label>
                  <label style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="volunteer_types[]" value="mentoring"> One-on-One Mentoring
                  </label>
                  <label style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="volunteer_types[]" value="service"> Community Service Projects
                  </label>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Availability & Schedule *</label>
                <input type="text" class="form-control" name="availability" placeholder="e.g. Weekday evenings, Saturday mornings">
              </div>

              <div class="form-group">
                <label class="form-label">Tell us about your background & heart for service</label>
                <textarea class="form-control" name="volunteer_background" placeholder="Any specific skills, professional experience, or previous recovery mentoring?"></textarea>
              </div>
            </div>

            <!-- Employee-Specific Fields -->
            <div id="employeeSpecificFields" style="display: none;">
              <div class="form-group">
                <label class="form-label">Position of Interest *</label>
                <input type="text" class="form-control" name="position_interest" placeholder="e.g. Case Manager, Resident Peer Coordinator, Driver">
              </div>

              <div class="form-group">
                <label class="form-label">Relevant Experience & Certifications</label>
                <textarea class="form-control" name="experience" placeholder="Include relevant peer support certifications, CPR, behavioral health experience, etc."></textarea>
              </div>
            </div>

            <!-- Board-Specific Fields (Executive Director Update) -->
            <div id="boardSpecificFields" style="display: none;">
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Professional Background & Title *</label>
                  <input type="text" class="form-control" name="professional_background" placeholder="e.g. Attorney, CPA, Pastor, Healthcare Executive">
                </div>
                <div class="form-group">
                  <label class="form-label">Areas of Expertise *</label>
                  <select name="expertise" class="form-control">
                    <option value="finance">Non-Profit Finance & Accounting</option>
                    <option value="legal">Legal & Risk Management</option>
                    <option value="ministry">Pastoral & Faith Discipleship</option>
                    <option value="fundraising">Fundraising & Grant Development</option>
                    <option value="healthcare">Community Healthcare & Wellness</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Prior Non-Profit / Board Governance Experience</label>
                <textarea class="form-control" name="board_experience" placeholder="Briefly describe any current or prior board service, community leadership, or committee roles."></textarea>
              </div>

              <div class="form-group">
                <label class="form-label">Statement of Interest & Calling to Clean Pathways *</label>
                <textarea class="form-control" name="board_motivation" placeholder="Why do you desire to serve on the Clean Pathways Board of Directors?"></textarea>
              </div>
            </div>

            <!-- Curfew & Rules Acknowledgement -->
            <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; margin-bottom: 24px; display: flex; flex-direction: column; gap: 12px;">
              <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 0.875rem; color: var(--text-body);">
                <input type="checkbox" name="privacy_consent" value="1" required style="margin-top: 4px;">
                <span>I certify that all information submitted is true and accurate. I understand that Clean Pathways is a drug-free, faith-based discipleship program requiring accountability, curfew compliance, and community participation.</span>
              </label>
              <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 0.875rem; color: var(--text-body);">
                <input type="checkbox" name="truthfulness_consent" value="1" required style="margin-top: 4px;">
                <span>I acknowledge and agree that Clean Pathways is a voluntary, faith-based religious discipleship ministry building capacity to become a professional ministry. My participation is 100% voluntary and spiritual in nature, and does not constitute clinical medical treatment or drug rehabilitation. I provide explicit consent for Clean Pathways to securely store and process my submitted details under confidential 256-bit encryption in accordance with the <a href="{{ route('privacy') }}" target="_blank" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Privacy Policy</a> and <a href="{{ route('terms') }}" target="_blank" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Terms of Use</a>.</span>
              </label>
            </div>

            <!-- Submit Button & PDF Fallback -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
              <button type="submit" class="btn btn-lg btn-blue">
                Submit Secure Application 🔒
              </button>
              
              <!-- PDF Application Backup as per Anthony's note -->
              <a href="#" onclick="window.notify?.info('Download Clean Pathways Application PDF (Sample Form). In live production, this points to your official PDF document.'); return false;" style="font-size: 0.875rem; color: var(--text-muted); text-decoration: underline;">
                📄 Prefer Paper? Download PDF Application
              </a>
            </div>
          </form>

        </div>
      </div>
    </section>
  </main>

  <!-- Emergency Decision Modal -->
<!-- Footer -->
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/application.js') }}"></script>
@endpush
