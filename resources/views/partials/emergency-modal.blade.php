<!-- Emergency Decision Modal (Requirement 3A) -->
  <div class="modal-overlay" id="emergencyCrisisModal">
    <div class="crisis-modal-card">
      <button class="modal-close-btn close-modal-btn" aria-label="Close modal">✕</button>
      <div class="crisis-modal-icon">🚨</div>
      <h2 style="color: var(--color-primary); margin-bottom: 8px;">Do You Need Help Now?</h2>
      <p style="color: var(--text-muted); font-size: 1rem;">
        Your life is valuable, and you are not alone. Please choose the option that best describes your current situation:
      </p>

      <div class="crisis-modal-actions">
        <div class="crisis-action-box box-yes" id="crisisAnswerYes">
          <span style="font-size: 1.75rem; margin-bottom: 8px;">⚠️</span>
          <strong style="color: #b91c1c; font-size: 1.1rem; margin-bottom: 4px;">YES</strong>
          <span style="font-size: 0.8125rem; color: #7f1d1d;">I am in an urgent crisis, relapse danger, or feel overwhelmed.</span>
        </div>

        <div class="crisis-action-box box-no" id="crisisAnswerNo">
          <span style="font-size: 1.75rem; margin-bottom: 8px;">📋</span>
          <strong style="color: #15803d; font-size: 1.1rem; margin-bottom: 4px;">NO</strong>
          <span style="font-size: 0.8125rem; color: #166534;">I am safe and looking to apply for the Clean Pathways program.</span>
        </div>
      </div>

      <!-- Expandable Crisis Lines (if user clicks YES) -->
      <div class="crisis-lines-list" id="crisisLinesList">
        <h4 style="color: #dc2626; margin-bottom: 12px; font-size: 1rem;">Immediate 24/7 Crisis Helplines:</h4>
        
        <div class="crisis-line-item">
          <div>
            <strong>988 Suicide & Crisis Lifeline</strong>
            <div style="font-size: 0.75rem; color: var(--text-muted);">Free, confidential 24/7 call or text support</div>
          </div>
          <a href="tel:988" class="btn btn-sm btn-accent">Call 988</a>
        </div>

        <div class="crisis-line-item">
          <div>
            <strong>Utah CrisisLine (HMHI)</strong>
            <div style="font-size: 0.75rem; color: var(--text-muted);">Statewide specialized mental health dispatch</div>
          </div>
          <a href="tel:18002738255" class="btn btn-sm btn-blue">1-800-273-8255</a>
        </div>

        <div class="crisis-line-item">
          <div>
            <strong>Crisis Text Line</strong>
            <div style="font-size: 0.75rem; color: var(--text-muted);">Text HOME to 741741 to connect with a crisis counselor</div>
          </div>
          <a href="sms:741741?body=HOME" class="btn btn-sm btn-outline-blue">Text 741741</a>
        </div>
      </div>
    </div>
  </div>

  <!-- SAFETY FEATURE: Quick Escape Floating Button (Requirement 10) -->

<button class="quick-escape-badge" title="Instant Quick Exit (redirects to Google and replaces history)">
  ⚡ Quick Escape
  <span class="quick-escape-tooltip">Leaves site immediately for your safety</span>
</button>
