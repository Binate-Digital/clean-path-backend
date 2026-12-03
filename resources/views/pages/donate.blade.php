@extends('layouts.master')

@section('title', 'Donate & Support — Clean Pathways | 501(c)(3) Tax-Deductible Giving')
@section('description', 'Support men overcoming addiction in Davis County, Utah. Your 501(c)(3) tax-deductible donation provides housing, discipleship, and hope.')
@section('active', 'donate')

@section('content')
<main>
    <!-- Hero / Header Section with Background Image -->
    <section class="section section-hero hero-bg-donate">
      <div class="container">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
          <div style="display: inline-flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 16px;">
            <span class="section-badge" style="background: rgba(130,210,0,0.2); color: #82D200; border-color: #82D200;">
              501(c)(3) Non-Profit Ministry
            </span>
            <span class="hero-glass-pill">
              📜 100% Tax-Deductible
            </span>
          </div>
          <h1 style="color: #fff; margin-top: 14px; margin-bottom: 16px;">
            Partner in Restoring Broken Lives
          </h1>
          <p class="hero-lead" style="margin: 0 auto 28px;">
            Clean Pathways is prudent with every dollar received. All funds generously donated are used directly to house, disciple, and educate men rebuilding their lives in Davis County.
          </p>
          <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#donateFormSection" class="btn btn-accent">Give Online Now ↓</a>
            <a href="{{ route('testimonials') }}" class="btn btn-outline-accent" style="color: #fff; border-color: #fff;">See Restored Lives →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Donation Form Section (Requirement 3D) -->
    <section class="section" id="donateFormSection" style="padding-top: 40px;">
      <div class="container">
        <div class="donation-card-box">
          
          <div style="text-align: center; margin-bottom: 24px;">
            <h2>Choose Your Gift Amount</h2>
            <p style="color: var(--text-muted); font-size: 0.9375rem;">
              Tax-exempt receipts are generated automatically upon gift processing.
            </p>
            <p style="color: var(--text-muted); font-size: 0.8125rem; max-width: 640px; margin: 10px auto 0; line-height: 1.5;">
              <strong>Donate Now works via PayPal.</strong> Money and PayPal email alerts go to the
              Clean Pathways PayPal Business account that owns hosted button
              <code>{{ config('services.paypal.hosted_button_id') }}</code>
              (configure recipients in PayPal). The site also logs the gift and emails
              <code>{{ config('services.cleanpathways.emails.treasurer') }}</code> as an internal notice.
            </p>
          </div>

          <!-- Recurring vs One-Time Switch -->
          <div class="recurring-toggle-wrap">
            <div class="toggle-option" data-type="one-time">One-Time Gift</div>
            <div class="toggle-option active" data-type="monthly">Monthly Sustainer</div>
          </div>

          <!-- Donation Tiers Buttons Grid (Requirement 3D: $5, $10, $20, $50, $100, custom) -->
          <div class="tier-buttons-grid">
            <button type="button" class="tier-btn" data-value="5">$5</button>
            <button type="button" class="tier-btn" data-value="10">$10</button>
            <button type="button" class="tier-btn" data-value="20">$20</button>
            <button type="button" class="tier-btn selected" data-value="50">$50</button>
            <button type="button" class="tier-btn" data-value="100">$100</button>
            <button type="button" class="tier-btn" data-value="custom">Custom</button>
          </div>

          <!-- Custom Amount Input Field (Hidden until 'Custom' chosen) -->
          <div class="form-group" style="margin-bottom: 24px;">
            <input type="number" id="customAmountInput" class="form-control" placeholder="Enter custom amount in USD (min $5)" min="5" step="1" style="display: none; font-size: 1.125rem; font-weight: 700; text-align: center;">
          </div>

          <!-- Donor Details Form -->
          <form id="cleanPathwaysDonationForm" method="POST" action="{{ route('donate.store') }}">
            @csrf
            <input type="hidden" name="amount" id="donationAmountInput" value="50">
            <input type="hidden" name="is_recurring" id="donationRecurringInput" value="0">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Full Name (for Tax Receipt) *</label>
                <input type="text" id="donorFullName" name="full_name" class="form-control" required placeholder="John Doe">
              </div>
              <div class="form-group">
                <label class="form-label">Email Address (for Receipt Delivery) *</label>
                <input type="email" class="form-control" required name="email" placeholder="john@example.com">
              </div>
            </div>

            <!-- Payment Method Simulator (PayPal / Credit Card) -->
            <div class="form-group">
              <label class="form-label">Select Secure Payment Gateway *</label>
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 8px;">
                <label id="labelGatewayPaypal" class="payment-gateway-card active" style="border: 2px solid var(--color-primary); border-radius: var(--radius-md); padding: 14px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer; background: var(--color-primary-subtle); transition: all var(--transition-fast);">
                  <input type="radio" name="payment_gateway" value="paypal" checked>
                  <strong>🅿️ PayPal & Venmo</strong>
                </label>
                <label id="labelGatewayCard" class="payment-gateway-card" style="border: 2px solid var(--border-color); border-radius: var(--radius-md); padding: 14px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer; background: #fff; transition: all var(--transition-fast);">
                  <input type="radio" name="payment_gateway" value="card">
                  <strong>💳 Credit / Debit Card</strong>
                </label>
              </div>

              <!-- Credit / Debit Card Details Section (Requirement 3D) -->
              <div id="creditCardDetailsSection" style="display: none; background: #f8fafc; border: 1.5px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; margin-top: 14px; box-shadow: var(--shadow-sm);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                  <div style="font-weight: 700; color: var(--color-primary); font-size: 0.9375rem; display: flex; align-items: center; gap: 8px;">
                    <span>🔒</span> 256-Bit SSL Encrypted Card Details
                  </div>
                  <div style="display: flex; gap: 6px; font-size: 1.35rem;">
                    <span title="Visa">💳</span>
                    <span title="Mastercard">🟧</span>
                    <span title="American Express">🟦</span>
                    <span title="Discover">🟨</span>
                  </div>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                  <label class="form-label" style="font-size: 0.8125rem; font-weight: 600;">Card Number *</label>
                  <div style="position: relative;">
                    <input type="text" id="cardNumberInput" class="form-control" placeholder="4000 1234 5678 9010" maxlength="19" autocomplete="cc-number">
                    <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 1.15rem; color: #94a3b8;" id="cardBrandIcon">💳</span>
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1.3fr 0.7fr; gap: 14px; margin-bottom: 14px;">
                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem; font-weight: 600;">Name on Card *</label>
                    <input type="text" id="cardHolderInput" class="form-control" placeholder="e.g., John Doe" autocomplete="cc-name">
                  </div>
                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem; font-weight: 600;">Billing ZIP Code *</label>
                    <input type="text" id="cardZipInput" class="form-control" placeholder="84037" maxlength="10" autocomplete="postal-code">
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 4px;">
                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem; font-weight: 600;">Expiration Date *</label>
                    <input type="text" id="cardExpiryInput" class="form-control" placeholder="MM / YY" maxlength="7" autocomplete="cc-exp">
                  </div>
                  <div class="form-group">
                    <label class="form-label" style="font-size: 0.8125rem; font-weight: 600;">Security Code (CVV / CVC) *</label>
                    <div style="position: relative;">
                      <input type="password" id="cardCvvInput" class="form-control" placeholder="123" maxlength="4" autocomplete="cc-csc">
                      <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 0.9rem; color: #64748b;" title="3 or 4 digits on back of card">🛡️</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- PayPal / Venmo Container -->
              <div id="paypalDetailsSection" style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: var(--radius-lg); padding: 20px; margin-top: 14px;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 14px;">
                  <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 2rem;">🅿️</span>
                    <div>
                      <strong style="color: #1e40af; font-size: 1rem;">Fast & Secure Giving via PayPal & Venmo</strong>
                      <div style="font-size: 0.8125rem; color: #3b82f6;">Tax-deductible 501(c)(3) donation processed through Clean Pathways' official verified PayPal.</div>
                    </div>
                  </div>
                  <span style="background: #2563eb; color: #fff; padding: 6px 14px; border-radius: var(--radius-full); font-size: 0.8125rem; font-weight: 700;">Verified 501(c)(3)</span>
                </div>

                <!-- Client hosted PayPal button (Donate SDK) -->
                <div style="background: #ffffff; border: 1px solid #dbeafe; border-radius: var(--radius-md); padding: 16px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 10px;">
                  <div id="paypal-donate-button-container"></div>
                  <button type="button" id="btnPaypalDirectLink" class="btn btn-blue" style="min-width: 220px;">
                    🅿️ Continue on PayPal
                  </button>
                  <div id="paypalMonthlyHint" style="display: none; font-size: 0.78rem; color: #1d4ed8; max-width: 420px;"></div>
                  <div style="font-size: 0.78rem; color: var(--text-muted);">
                    Uses Clean Pathways' official PayPal hosted button.
                  </div>
                </div>
              </div>
            </div>

            <!-- Donation Summary Callout -->
            <div style="background: var(--color-primary-subtle); border-radius: var(--radius-md); padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
              <div>
                <span style="font-size: 0.8125rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Donation Total:</span>
                <div id="summaryDonationAmount" style="font-size: 1.75rem; font-family: var(--font-heading); font-weight: 800; color: var(--color-primary);">
                  $50.00
                </div>
              </div>
              <div id="summaryDonationFrequency" style="font-weight: 700; color: var(--color-accent-hover); font-size: 0.9375rem;">
                Monthly Recurring Donation
              </div>
            </div>

            <!-- Data Privacy & PCI-DSS Encryption Notice -->
            <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 20px; font-size: 0.8125rem; color: var(--text-muted); display: flex; align-items: center; gap: 10px;">
              <span style="font-size: 1.25rem;">🔒</span>
              <div>
                <strong>256-Bit SSL Encrypted & PCI-DSS Compliant.</strong> Donor information is confidential, encrypted at rest, and never sold or shared. Governed by our <a href="{{ route('privacy') }}" target="_blank" style="color: var(--color-primary); font-weight: 600; text-decoration: underline;">Privacy Policy</a>.
              </div>
            </div>

            <!-- Submit Button (Directs to Testimonials as requested) -->
            <button type="submit" class="btn btn-lg btn-accent" style="width: 100%;">
              Complete Secure 501(c)(3) Donation 🔒
            </button>
          </form>

          <div
            id="paypalConfig"
            hidden
            data-hosted-button-id="{{ config('services.paypal.hosted_button_id') }}"
            data-item-name="{{ config('services.paypal.item_name') }}"
          ></div>

          <!-- 501(c)(3) Tax Deduction Notice (Requirement 3D) -->
          <div class="tax-deductible-badge">
            <span style="font-size: 1.5rem;">📜</span>
            <div>
              <strong>Official 501(c)(3) Non-Profit Exemption</strong><br>
              Clean Pathways operates under Utah State Exemption and Solicitation permits. All donations are tax-deductible to the fullest extent permitted by federal law. Tax receipts are issued instantly and tracked in your donor profile.
            </div>
          </div>

        </div>
      </div>
    </section>
  </main>

  <!-- Emergency Decision Modal -->
<!-- Footer -->
@endsection

@push('scripts')
  <script src="https://www.paypalobjects.com/donate/sdk/donate-sdk.js" charset="UTF-8"></script>
  <script src="{{ asset('assets/js/donation.js') }}"></script>
@endpush
