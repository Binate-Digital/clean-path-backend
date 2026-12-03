@extends('layouts.master')

@section('title', 'Stories of Transformation — Clean Pathways | Testimonials & Hope')
@section('description', 'Read personal stories of restoration, freedom from addiction, and renewed families from graduates of the Clean Pathways program in Davis County, UT.')
@section('active', 'testimonials')

@section('content')
<main>
    <!-- Hero / Header Section with Background Image -->
    <section class="section section-hero hero-bg-testimonials">
      <div class="container">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
          <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 16px;">
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              Changed Lives • Restored Families
            </span>
            <span class="hero-glass-pill">
              ⭐ 150+ Men Restored
            </span>
          </div>
          <h1 style="color: #fff; margin-top: 14px; margin-bottom: 16px;">
            Stories of Hope & Transformation
          </h1>
          <p class="hero-lead" style="margin: 0 auto 28px;">
            Every man who walks through our doors has an inherent, God-given value. Hear firsthand how faith, structure, and brotherhood transformed their lives from despair into purpose.
          </p>
          <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#storiesGridSection" class="btn btn-accent">Read Student Stories ↓</a>
            <a href="{{ route('apply') }}" class="btn btn-outline-accent" style="color: #fff; border-color: #fff;">Apply for Residence</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Post-Donation Thank You Banner (Requirement 3D: Redirect to testimonials after donation) -->
    <div class="container" id="postDonationBanner" style="display: none; margin-top: 30px;">
      <div class="card" style="background: #f0fdf4; border: 2px solid #82D200; padding: 28px; text-align: center;">
        <span style="font-size: 2.5rem;">🎉</span>
        <h2 style="color: var(--color-primary); margin-top: 8px; margin-bottom: 6px;">Thank You for Your Generous 501(c)(3) Support!</h2>
        <p style="color: #166534; font-size: 1.05rem; max-width: 700px; margin: 0 auto 16px;">
          Your tax-deductible gift directly funds the housing, biblical studies, and employment coaching for the men whose stories appear below.
        </p>
        <div style="display: flex; justify-content: center; gap: 12px;">
          <button class="btn btn-sm btn-accent" onclick="showReceiptModal()">📄 View Official Tax Receipt</button>
        </div>
      </div>
    </div>

    <!-- Testimonials Grid -->
    <section class="section" id="storiesGridSection">
      <div class="container">
        <div class="grid-3">
          
          <!-- Story 1 -->
          <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="color: #eab308; font-size: 1.25rem; margin-bottom: 12px;">★★★★★</div>
              <p style="font-style: italic; font-size: 1.05rem; color: var(--color-primary-dark); line-height: 1.6; margin-bottom: 20px;">
                “Before Clean Pathways, I had spent ten years trapped in addiction, burning every bridge with my children and family. Anthony and the brothers in this house gave me structure, accountability, and showed me God's grace. Today I have 18 months sober, a steady career, and my kids are back in my life.”
              </p>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; border-top: 1px solid var(--border-color); padding-top: 16px;">
              <div style="width: 44px; height: 44px; background: var(--color-primary-subtle); color: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                MD
              </div>
              <div>
                <h4 style="font-size: 1rem; margin: 0;">Michael D.</h4>
                <span style="font-size: 0.8125rem; color: var(--text-muted);">Program Graduate • Davis County</span>
              </div>
            </div>
          </div>

          <!-- Story 2 -->
          <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="color: #eab308; font-size: 1.25rem; margin-bottom: 12px;">★★★★★</div>
              <p style="font-style: italic; font-size: 1.05rem; color: var(--color-primary-dark); line-height: 1.6; margin-bottom: 20px;">
                “Clean Pathways didn't just give me a bed — they taught me how to live. Learning budgeting, working a real job during the week, and doing community service on Saturdays replaced my selfishness with purpose. The curfew and accountability kept me grounded when temptations hit.”
              </p>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; border-top: 1px solid var(--border-color); padding-top: 16px;">
              <div style="width: 44px; height: 44px; background: var(--color-accent-subtle); color: var(--color-primary-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                JR
              </div>
              <div>
                <h4 style="font-size: 1rem; margin: 0;">Jason R.</h4>
                <span style="font-size: 0.8125rem; color: var(--text-muted);">Resident & Peer Mentor</span>
              </div>
            </div>
          </div>

          <!-- Story 3 -->
          <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="color: #eab308; font-size: 1.25rem; margin-bottom: 12px;">★★★★★</div>
              <p style="font-style: italic; font-size: 1.05rem; color: var(--color-primary-dark); line-height: 1.6; margin-bottom: 20px;">
                “As a mother who watched her son spiral for five years, finding Clean Pathways was an answer to prayer. The spiritual foundation, the employment guidance, and the constant check-ins from case managers helped him rebuild his self-esteem. He has his smile and integrity back.”
              </p>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; border-top: 1px solid var(--border-color); padding-top: 16px;">
              <div style="width: 44px; height: 44px; background: #fee2e2; color: #b91c1c; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                SL
              </div>
              <div>
                <h4 style="font-size: 1rem; margin: 0;">Sarah L.</h4>
                <span style="font-size: 0.8125rem; color: var(--text-muted);">Family Member & Supporter</span>
              </div>
            </div>
          </div>

        </div>

        <!-- Call to Action Banner -->
        <div class="card" style="margin-top: 50px; background: linear-gradient(135deg, #141E82 0%, #0a0f47 100%); color: #fff; text-align: center; padding: 48px 30px;">
          <h2 style="color: #fff; margin-bottom: 14px;">Are You Ready to Write Your Own Story of Freedom?</h2>
          <p style="color: #cbd5e1; max-width: 680px; margin: 0 auto 24px; font-size: 1.1rem;">
            Whether you need a safe environment to rebuild your life or want to volunteer your time, there is a place for you at Clean Pathways.
          </p>
          <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('apply38c5') }}?intent=student" class="btn btn-lg btn-accent">Apply for Residence Now</a>
            <a href="{{ route('contact') }}" class="btn btn-lg btn-outline-accent" style="color: #fff; border-color: #fff;">Share your experience</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Automated Tax Receipt Modal (Requirement 3D) -->
  <div class="modal-overlay" id="taxReceiptModal">
    <div class="crisis-modal-card" style="max-width: 600px; text-align: left;">
      <button class="modal-close-btn" onclick="document.getElementById('taxReceiptModal').classList.remove('active')">✕</button>
      <div style="border-bottom: 2px solid var(--color-primary); padding-bottom: 16px; margin-bottom: 20px;">
        <span class="section-badge">Official 501(c)(3) Receipt</span>
        <h2 style="font-size: 1.4rem; color: var(--color-primary);">Clean Pathways Tax Deduction Receipt</h2>
        <p style="font-size: 0.8125rem; color: var(--text-muted); margin: 0;">Retain this receipt for your personal tax records.</p>
      </div>

      <div style="font-size: 0.9375rem; line-height: 1.8; color: var(--text-body);">
        <p><strong>Organization:</strong> Clean Pathways Inc. (501c3 Non-Profit)</p>
        <p><strong>Jurisdiction:</strong> State of Utah (Davis County)</p>
        <p><strong>Donor Name:</strong> <span id="receiptDonorName">Valued Supporter</span></p>
        <p><strong>Receipt ID:</strong> <span id="receiptNumber">CP-849201</span></p>
        <p><strong>Date:</strong> <span id="receiptDate">September 23, 2026</span></p>
        <p><strong>Gift Amount:</strong> <strong id="receiptAmountDisplay" style="color: var(--color-primary); font-size: 1.25rem;">$50.00</strong></p>
        <p style="font-size: 0.8125rem; color: var(--text-muted); margin-top: 12px;">
          * No goods or services were provided in exchange for this contribution other than intangible religious benefits. Clean Pathways is exempt under section 501(c)(3) of the Internal Revenue Code.
        </p>
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: flex-end;">
        <button class="btn btn-sm btn-outline-blue" onclick="window.print()">🖨️ Print Receipt</button>
        <button class="btn btn-sm btn-blue" onclick="document.getElementById('taxReceiptModal').classList.remove('active')">Close</button>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
  <script src="{{ asset('assets/js/donation-receipt.js') }}"></script>
@endpush
