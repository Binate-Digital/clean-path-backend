<div class="modal-overlay" id="eventRsvpModal" aria-hidden="true">
  <div class="crisis-modal-card" style="max-width: 520px; text-align: left;">
    <button type="button" class="modal-close-btn" id="closeEventRsvpModal" aria-label="Close RSVP modal">✕</button>
    <span class="section-badge">Event RSVP</span>
    <h2 style="font-size: 1.35rem; color: var(--color-primary); margin: 8px 0 6px;">Reserve Your Spot</h2>
    <p id="rsvpEventTitle" style="font-size: 0.9375rem; color: var(--text-muted); margin-bottom: 18px;"></p>

    <form id="eventRsvpForm" novalidate>
      <input type="hidden" id="rsvpEventId" name="event_id" value="">

      <div style="margin-bottom: 14px;">
        <label for="rsvpFullName" style="display: block; font-weight: 600; margin-bottom: 6px;">Full name *</label>
        <input type="text" id="rsvpFullName" name="full_name" class="form-control" required maxlength="255" placeholder="Your full name">
      </div>

      <div style="margin-bottom: 14px;">
        <label for="rsvpEmail" style="display: block; font-weight: 600; margin-bottom: 6px;">Email *</label>
        <input type="email" id="rsvpEmail" name="email" class="form-control" required maxlength="255" placeholder="you@example.com">
      </div>

      <div style="margin-bottom: 14px;">
        <label for="rsvpPhone" style="display: block; font-weight: 600; margin-bottom: 6px;">Phone</label>
        <input type="tel" id="rsvpPhone" name="phone" class="form-control" maxlength="50" placeholder="Optional">
      </div>

      <div style="margin-bottom: 18px;">
        <label for="rsvpNotes" style="display: block; font-weight: 600; margin-bottom: 6px;">Notes</label>
        <textarea id="rsvpNotes" name="notes" class="form-control" rows="3" maxlength="500" placeholder="Optional message"></textarea>
      </div>

      <div style="display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
        <button type="button" class="btn btn-sm btn-outline-blue" id="cancelEventRsvpBtn">Cancel</button>
        <button type="submit" class="btn btn-sm btn-accent" id="submitEventRsvpBtn">Submit RSVP</button>
      </div>
    </form>
  </div>
</div>
