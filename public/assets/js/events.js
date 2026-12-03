/**
 * Clean Pathways — Events list + RSVP modal (Module 2)
 */
document.addEventListener('DOMContentLoaded', async () => {
  const list = document.getElementById('eventsApiList');
  const modal = document.getElementById('eventRsvpModal');
  const form = document.getElementById('eventRsvpForm');
  const titleEl = document.getElementById('rsvpEventTitle');
  const eventIdInput = document.getElementById('rsvpEventId');
  const closeBtn = document.getElementById('closeEventRsvpModal');
  const cancelBtn = document.getElementById('cancelEventRsvpBtn');
  const submitBtn = document.getElementById('submitEventRsvpBtn');

  function notifySuccess(msg) {
    (window.notify?.success || window.toastr?.success || console.log)(msg);
  }

  function notifyError(msg) {
    (window.notify?.error || window.toastr?.error || console.error)(msg);
  }

  function closeRsvpModal() {
    if (!modal) return;
    modal.classList.remove('active');
    modal.setAttribute('aria-hidden', 'true');
  }

  function openRsvpModal(eventId, title) {
    if (!modal || !form) {
      notifyError('RSVP form is unavailable right now.');
      return;
    }

    form.reset();
    if (eventIdInput) eventIdInput.value = eventId;
    if (titleEl) titleEl.textContent = title || 'Upcoming event';
    modal.classList.add('active');
    modal.setAttribute('aria-hidden', 'false');
    document.getElementById('rsvpFullName')?.focus();
  }

  closeBtn?.addEventListener('click', closeRsvpModal);
  cancelBtn?.addEventListener('click', closeRsvpModal);
  modal?.addEventListener('click', (e) => {
    if (e.target === modal) closeRsvpModal();
  });

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();

    const eventId = eventIdInput?.value;
    const fullName = document.getElementById('rsvpFullName')?.value?.trim();
    const email = document.getElementById('rsvpEmail')?.value?.trim();
    const phone = document.getElementById('rsvpPhone')?.value?.trim() || '';
    const notes = document.getElementById('rsvpNotes')?.value?.trim() || '';

    if (!eventId) {
      notifyError('Missing event. Please try again.');
      return;
    }
    if (!fullName) {
      notifyError('Please enter your full name.');
      return;
    }
    if (!email) {
      notifyError('Please enter your email address.');
      return;
    }

    const originalText = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Submitting…';
    }

    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
      const res = await fetch(`/api/v1/public/events/${eventId}/rsvp`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
        },
        body: JSON.stringify({
          full_name: fullName,
          email,
          phone,
          notes,
        }),
      });

      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        const firstError = json.errors
          ? Object.values(json.errors)[0][0]
          : (json.message || 'RSVP failed.');
        notifyError(firstError);
        return;
      }

      closeRsvpModal();
      notifySuccess(json.message || 'RSVP recorded. Thank you!');
    } catch (_) {
      notifyError('Unable to submit RSVP right now.');
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    }
  });

  if (!list) return;

  list.innerHTML = '<p style="color: var(--text-muted);">Loading upcoming events…</p>';

  try {
    const res = await fetch('/api/v1/public/events');
    const json = await res.json();
    if (!res.ok || !json.success) throw new Error('Unable to load events');

    const events = json.data || [];
    if (!events.length) {
      list.innerHTML = '<p style="color: var(--text-muted);">No upcoming events posted yet. Check back soon.</p>';
      return;
    }

    list.innerHTML = events.map((event) => {
      const mandatory = event.isMandatoryForStudents
        ? ' • Mandatory for Students'
        : '';
      const meta = [event.timeRange, event.location].filter(Boolean).join(' • ');
      const action = event.externalUrl
        ? `<a href="${event.externalUrl}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-blue">Details ↗</a>`
        : `<button type="button" class="btn btn-sm btn-outline-blue" data-rsvp="${event.id}" data-title="${escapeAttr(event.title)}">RSVP</button>`;

      return `
        <div class="event-card">
          <div class="event-date-badge">
            <div class="event-month">${event.month}</div>
            <div class="event-day">${event.day}</div>
          </div>
          <div>
            <span class="event-partner-source">${escapeHtml(event.partnerSource)}</span>
            <h3 style="margin: 6px 0; font-size: 1.25rem;">${escapeHtml(event.title)}</h3>
            <p style="font-size: 0.9375rem; color: var(--text-body); margin-bottom: 8px;">
              ${escapeHtml(event.description)}
            </p>
            <div style="font-size: 0.8125rem; color: var(--text-muted);">
              ${meta ? `⏰ ${escapeHtml(meta)}` : ''}${mandatory}
            </div>
          </div>
          <div>${action}</div>
        </div>
      `;
    }).join('');

    list.querySelectorAll('[data-rsvp]').forEach((btn) => {
      btn.addEventListener('click', () => {
        openRsvpModal(btn.getAttribute('data-rsvp'), btn.getAttribute('data-title'));
      });
    });
  } catch (err) {
    list.innerHTML = `<p style="color: #b91c1c;">${escapeHtml(err.message || 'Failed to load events.')}</p>`;
    notifyError(err.message || 'Failed to load events.');
  }
});

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function escapeAttr(value) {
  return escapeHtml(value).replace(/'/g, '&#39;');
}
