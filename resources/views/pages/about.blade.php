@extends('layouts.master')

@section('title', 'About Us — Clean Pathways | Faith-Based Men\'s Recovery in Kaysville, UT')
@section('description', 'Learn about Clean Pathways, our faith-centered discipleship residential model, our leadership, and our commitment to Christian residential discipleship.')
@section('active', 'about')

@section('content')
<main>
    <!-- Hero / Header Section with Background Image -->
    <section class="section section-hero hero-bg-about">
      <div class="container">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
          <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 16px;">
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              About Our Mission & Calling
            </span>
            <span class="hero-glass-pill">
              ⭐ Est. 2019 • Davis County, UT
            </span>
          </div>
          <h1 style="color: #fff; margin-top: 14px; margin-bottom: 20px;">
            Rebuilding Men with Accountability, Community, and Purpose
          </h1>
          <p class="hero-lead" style="margin: 0 auto 28px;">
            Clean Pathways, established in 2019, is a non-denominational Christian discipleship program offering residential structure to men seeking total freedom from addiction and life-controlling circumstances.
          </p>
          <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#director-message" class="btn btn-accent">Meet Our Leadership ↓</a>
            <a href="{{ route('apply') }}" class="btn btn-outline-accent" style="color: #fff; border-color: #fff;">Start Application →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Director's Message & Core Story -->
    <section class="section" id="director-message">
      <div class="container">
        <div style="display: grid; grid-template-columns: 1.1fr 1fr; gap: 48px; align-items: center;">
          <div>
            <span class="section-badge">Leadership & Vision</span>
            <h2 style="margin-top: 10px; margin-bottom: 20px;">A Message from the Executive Director</h2>
            <p>
              "Clean Pathways was founded with one clear, unwavering vision: <em>to provide people with hope and freedom from life-controlling issues through discipleship with Jesus Christ.</em>"
            </p>
            <p>
              We currently offer residence to men who desire to live in an environment that is not only drug-free, but offers life-skills building courses centered around biblical principles. Our earnest hope is that they become Christ-centered disciples capable of overcoming life's hardest battles.
            </p>
            <p>
              Allowing our students to work and participate in society during their studies gives them an immediate opportunity to apply what they learn in the classroom to the real world. By participating in community service projects, they build genuine self-value while tearing down the self-driven mentality that so often fuels addiction.
            </p>

            <div style="margin-top: 28px; padding-left: 20px; border-left: 4px solid var(--color-accent);">
              <h4 style="color: var(--color-primary); margin-bottom: 4px;">Executive Director & Founder</h4>
              <p style="color: var(--text-muted); font-size: 0.9375rem; margin: 0;">Director, Clean Pathways • Kaysville, Utah</p>
            </div>
          </div>

          <div class="card" style="background: var(--color-primary); color: #fff; border: none; padding: 40px;">
            <h3 style="color: #fff; margin-bottom: 16px;">Our 3 Foundational Pillars</h3>
            
            <div style="margin-bottom: 24px;">
              <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <span style="color: var(--color-accent); font-weight: 700; font-size: 1.25rem;">01.</span>
                <h4 style="color: #fff; margin: 0;">Faith & Discipleship</h4>
              </div>
              <p style="color: #cbd5e1; font-size: 0.9375rem; line-height: 1.6;">
                Daily scripture study, mentorship, and prayer to heal the heart, mind, and spirit from root trauma.
              </p>
            </div>

            <div style="margin-bottom: 24px;">
              <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <span style="color: var(--color-accent); font-weight: 700; font-size: 1.25rem;">02.</span>
                <h4 style="color: #fff; margin: 0;">Real-World Employment</h4>
              </div>
              <p style="color: #cbd5e1; font-size: 0.9375rem; line-height: 1.6;">
                Students obtain gainful employment during their residency, learning financial budgeting, accountability, and dependable work habits.
              </p>
            </div>

            <div>
              <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <span style="color: var(--color-accent); font-weight: 700; font-size: 1.25rem;">03.</span>
                <h4 style="color: #fff; margin: 0;">Community Service</h4>
              </div>
              <p style="color: #cbd5e1; font-size: 0.9375rem; line-height: 1.6;">
                Giving back to Davis County and surrounding cities through service projects, transforming men from consumers into community contributors.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Long-term Vision & Non-Profit Transparency -->
    <section class="section" style="background: #f8fafc; border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
      <div class="container">
        <div class="section-title-wrap">
          <span class="section-badge">Looking Ahead</span>
          <h2 class="section-title">Expanding the Vision: Women's Recovery Home</h2>
          <p class="section-subtitle">
            Clean Pathways is growing. While our current facility serves men, our long-term vision is to expand our residential model to support women in Utah struggling with addiction.
          </p>
        </div>

        <div class="grid-3">
          <div class="card">
            <h3>501(c)(3) Prudent Stewardship</h3>
            <p>
              Clean Pathways maintains Utah State Exemption and Solicitation permits. All financial records and donor gifts are managed through strict non-profit accounting standards with complete transparency.
            </p>
          </div>
          <div class="card">
            <h3>Safe & Drug-Free Residency</h3>
            <p>
              Our residence enforces strict sobriety testing, curfew monitoring, and safety rules, ensuring every brother in the house has a secure sanctuary to heal without negative influences.
            </p>
          </div>
          <div class="card">
            <h3>Long-Term Reintegration</h3>
            <p>
              Graduates leave with stable employment, emergency savings, resolved legal obligations, restored family bonds, and an ongoing brotherhood support network.
            </p>
          </div>
        </div>

        <!-- Growing Our Capacity & Board Recruitment Section (Executive Director Update) -->
        <div style="margin-top: 56px; border-top: 1px solid var(--border-color); padding-top: 48px;">
          <div class="grid-2" style="gap: 28px; align-items: stretch;">
            
            <!-- Employment & Growing Capacity Module -->
            <div class="card" id="employmentCapacityCard" style="background: #ffffff; border: 1.5px solid var(--border-color); display: flex; flex-direction: column; justify-content: space-between;">
              <div>
                <span class="section-badge" style="font-size: 0.75rem; margin-bottom: 8px;">Organizational Growth</span>
                <h3 id="employmentSectionTitle" style="color: var(--color-primary); margin-bottom: 12px;">Growing Our Capacity</h3>
                <p id="employmentSectionText" style="font-size: 0.9375rem; color: var(--text-body); line-height: 1.6;">
                  Clean Pathways is continuing to grow. As our programs and community impact expand, future employment opportunities may become available. We welcome passion for Christ-centered recovery and community discipleship.
                </p>
              </div>
              <div id="employmentActionContainer" style="margin-top: 20px;">
                <a href="{{ route('apply') }}?intent=employee" id="employmentActionButton" class="btn btn-outline-blue" style="font-weight: 600;">
                  Express Future Interest / Submit Resume →
                </a>
              </div>
            </div>

            <!-- Board Member Recruitment Module (Controlled by Director Backend Toggle) -->
            <div class="card" id="boardRecruitmentPublicCard" style="background: #f8fafc; border: 1.5px solid #cbd5e1; display: flex; flex-direction: column; justify-content: space-between;">
              <div>
                <span class="section-badge" style="background: #e0e7ff; color: #4338ca; border-color: #c7d2fe; font-size: 0.75rem; margin-bottom: 8px;">Governance Leadership</span>
                <h3 style="color: var(--color-primary); margin-bottom: 12px;">Board of Directors Governance</h3>
                <p style="font-size: 0.9375rem; color: var(--text-body); line-height: 1.6;">
                  Clean Pathways is guided by an active Board of Directors dedicated to spiritual integrity, fiduciary oversight, and mission sustainability. We welcome leaders with experience in non-profit finance, healthcare, legal, and ministry governance.
                </p>
              </div>
              <div id="boardRecruitmentActionContainer" style="margin-top: 20px;">
                <!-- Appears when recruitment is OPEN, disappears when CLOSED -->
                <a href="{{ route('apply') }}?intent=board" id="boardRecruitBtn" class="btn btn-accent" style="font-weight: 700;">
                  Join Our Board – Apply Now →
                </a>
              </div>
            </div>

          </div>
        </div>

        <div style="text-align: center; margin-top: 48px;">
          <a href="{{ route('apply38c5') }}?intent=student" class="btn btn-lg btn-blue">Apply for Admission Today</a>
          <a href="{{ route('donate') }}" class="btn btn-lg btn-outline-blue" style="margin-left: 12px;">Partner with Us Financially</a>
        </div>
      </div>
    </section>
  </main>

  <!-- Emergency Decision Modal -->
<!-- Footer -->
@endsection
