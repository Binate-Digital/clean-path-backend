/**
 * Clean Pathways — Interactive Portal & Dashboard Demonstration
 * Incorporates Requirements 4, 5, 6 and Executive Director's Document 1 & Document 2 updates:
 * - Role Switcher: Student vs Director / Case Manager vs Clinical Partner View
 * - GSNL (Group Studies New Living in Christ) 5 Studies Curriculum Explorer & Staff Editor
 * - Discipleship Achievement Badges & Newsfeed Sharing
 * - Official Verifiable Digital Certificate of Completion
 * - Employment Tracking with Quick Job Links (Indeed, LinkedIn, Utah DWS)
 * - Financial Budget Calculator with Dynamic Lines & Excel (CSV) Download
 * - Spiritual Journaling & Director Harm Indicator Monitored Query Manager
 * - Community Partner 2-Way Compliance & Document Portal
 * - Live Visual Radar/Map Geofence, Frequented Destinations, and Phase-based Tracking Tapering
 */

document.addEventListener('DOMContentLoaded', () => {
  initRoleSwitcher();
  initSidebarTabs();
  initCurriculumStudiesNavigator();
  initCurriculumEditorModal();
  initBadgesSystem();
  initCertificateModal();
  initBudgetCalculator();
  initExcelBudgetExport();
  initJournalingMode();
  initDirectorHarmKeywordManager();
  initCurfewSimulator();
  initPartnerPortal();
  initLocationAndPhaseTapering();
  initDocumentUploadModal();
  initDocumentPreviewModal();
  initLogApplicationModal();
  initCourseworkBulkManager();
  initUserPermissionsManager();
  initFamilySupportManager();
  initSecurityComplianceHub();
  initAdminToggles();
  initBoardPortal();
  initOrgFinanceHub();
  initPortalCoreApiWiring();
});

/* --------------------------------------------------------------------------
   Module 4 — Portal Core API helpers (curriculum / docs / budget / board)
   -------------------------------------------------------------------------- */
function portalCsrf() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

async function portalApi(url, options = {}) {
  const headers = {
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN': portalCsrf(),
    ...(options.headers || {}),
  };
  const res = await fetch(url, {
    credentials: 'same-origin',
    ...options,
    headers,
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    const msg = data.message || (data.errors ? Object.values(data.errors)[0][0] : `Request failed (${res.status})`);
    throw new Error(msg);
  }
  return data;
}

function initPortalCoreApiWiring() {
  if (!window.CP_PORTAL_USER) return;
  loadPortalDocumentsFromApi();
  loadPortalBudgetFromApi();
  loadCurriculumProgressFromApi();
  loadBoardResolutionFromApi();
  loadMentorConsentStatusFromApi();
  loadVendorsFromApi();
  loadPurchaseProposalsFromApi();
  loadMfaStatusChip();
  loadHarmKeywordsFromApi();
  loadFamilySupportFromApi();
  loadEmploymentFromApi();
  loadSafetyPhaseFromApi();
  loadGeofenceDestinationsFromApi();
  loadPartnerDocumentsFromApi();
  loadBadgesFromApi();
  loadOpsStatusChip();
}

async function loadOpsStatusChip() {
  if (window.CP_PORTAL_USER?.role !== 'director') return;
  try {
    const json = await portalApi('/api/v1/admin/ops-status');
    const data = json.data;
    if (!data) return;

    let chip = document.getElementById('opsStatusChip');
    if (!chip) {
      const host = document.querySelector('.portal-topbar')
        || document.querySelector('.portal-header')
        || document.getElementById('auditLogTableBody')?.closest('.card')
        || document.querySelector('.portal-content-body');
      if (!host) return;
      chip = document.createElement('button');
      chip.type = 'button';
      chip.id = 'opsStatusChip';
      chip.style.cssText = 'margin:8px;font-size:0.75rem;padding:4px 10px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;cursor:pointer;';
      host.prepend(chip);
      chip.addEventListener('click', () => {
        const lines = (data.checklist || []).map((c) => `${c.ready ? '✓' : '•'} ${c.label}: ${c.detail}`).join('\n');
        window.notify?.info(`Ops readiness ${data.score}% (${data.readyCount}/${data.total})\n\n${lines}`);
      });
    }

    const color = data.score >= 80 ? '#166534' : (data.score >= 50 ? '#a16207' : '#b91c1c');
    chip.style.color = color;
    chip.style.borderColor = color;
    chip.textContent = `Ops ${data.score}% ready`;
  } catch (_) {
    // optional
  }
}

async function loadPortalDocumentsFromApi() {
  const tbody = document.getElementById('studentDocumentsTbody');
  const countBadge = document.getElementById('uploadedDocCount');
  if (!tbody) return;

  try {
    const json = await portalApi('/api/v1/portal/documents');
    const docs = json.data || [];
    if (!docs.length) return;

    tbody.innerHTML = docs.map((doc) => `
      <tr style="border-bottom: 1px solid #f1f5f9;">
        <td style="padding: 12px 16px; font-weight: 600;">
          <span style="margin-right: 8px;">📑</span> ${escapePortalHtml(doc.title)}
          <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">${escapePortalHtml(doc.originalFilename || '')}</div>
        </td>
        <td style="padding: 12px 16px;"><span class="doc-pill-category">${escapePortalHtml(doc.category)}</span></td>
        <td style="padding: 12px 16px; color: var(--text-muted);">${doc.createdAt ? new Date(doc.createdAt).toLocaleDateString() : '—'}</td>
        <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">${escapePortalHtml(doc.status)}</span></td>
        <td style="padding: 12px 16px; text-align: right;">
          <a class="btn btn-sm btn-outline-blue" href="${doc.downloadUrl}" target="_blank" rel="noopener">Download</a>
        </td>
      </tr>
    `).join('');
    if (countBadge) countBadge.textContent = `${docs.length} Documents On File`;
  } catch (_) {
    // Keep demo rows if API unavailable.
  }
}

async function loadPortalBudgetFromApi() {
  try {
    const json = await portalApi('/api/v1/portal/budget');
    const data = json.data;
    if (!data) return;

    const map = {
      budgetIncome: data.income,
      budgetFee: data.programFee,
      budgetCar: data.car,
      budgetInsurance: data.insurance,
      budgetChildSupport: data.childSupport,
      budgetDebt: data.debt,
      budgetMisc: data.misc,
    };
    Object.entries(map).forEach(([id, value]) => {
      const el = document.getElementById(id);
      if (el && value != null) el.value = value;
    });
    calculateBudget();
  } catch (_) {
    // Demo defaults remain.
  }
}

async function savePortalBudgetToApi() {
  if (!window.CP_PORTAL_USER) return;
  try {
    await portalApi('/api/v1/portal/budget', {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        income: parseFloat(document.getElementById('budgetIncome')?.value) || 0,
        program_fee: parseFloat(document.getElementById('budgetFee')?.value) || 0,
        car: parseFloat(document.getElementById('budgetCar')?.value) || 0,
        insurance: parseFloat(document.getElementById('budgetInsurance')?.value) || 0,
        child_support: parseFloat(document.getElementById('budgetChildSupport')?.value) || 0,
        debt: parseFloat(document.getElementById('budgetDebt')?.value) || 0,
        misc: parseFloat(document.getElementById('budgetMisc')?.value) || 0,
        custom_lines: (typeof customBudgetLines !== 'undefined' ? customBudgetLines : []).map((item) => ({
          label: item.name,
          amount: parseFloat(document.getElementById(item.id)?.value) || 0,
        })),
      }),
    });
    showPortalToast('💾 Budget saved to portal ledger.');
  } catch (err) {
    window.notify?.error(err.message || 'Unable to save budget.');
  }
}

async function loadCurriculumProgressFromApi() {
  try {
    const json = await portalApi('/api/v1/portal/curriculum/progress');
    window.CP_CURRICULUM_PROGRESS = json.data?.progress || [];
    const completed = window.CP_CURRICULUM_PROGRESS.filter((p) => p.status === 'completed').length;
    if (completed > 0) {
      showPortalToast(`📘 Loaded ${completed} completed curriculum lesson(s) from server.`);
    }
  } catch (_) {
    window.CP_CURRICULUM_PROGRESS = [];
  }
}

function escapePortalHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function applyBoardResolutionUi(data) {
  const userVoteStatus = document.getElementById('userVoteStatus');
  const boardVotePendingBadge = document.getElementById('boardVotePendingBadge');
  const boardTallyText = document.getElementById('boardTallyText');
  const boardTallyBar = document.getElementById('boardTallyBar');
  if (!data) return;

  window.CP_ACTIVE_RESOLUTION = data;
  const tally = data.tally || { yes: 0, no: 0, abstain: 0, total: 0 };

  if (data.myVote && userVoteStatus) {
    const labels = {
      yes: '<span style="color: #166534; font-weight: 700;">✓ You Voted: YES (In Favor)</span>',
      no: '<span style="color: #dc2626; font-weight: 700;">✕ You Voted: NO (Dissent)</span>',
      abstain: '<span style="color: #4b5563; font-weight: 700;">⚪ You Voted: ABSTAIN</span>',
    };
    userVoteStatus.innerHTML = labels[data.myVote] || '';
  }

  if (boardVotePendingBadge) {
    boardVotePendingBadge.textContent = data.myVote
      ? `Ballot Recorded (${data.code})`
      : `Open for Voting (${data.code})`;
    boardVotePendingBadge.style.background = data.myVote ? '#dcfce7' : '#e0e7ff';
    boardVotePendingBadge.style.color = data.myVote ? '#166534' : '#4338ca';
  }

  if (boardTallyText) {
    boardTallyText.textContent = `${data.code}: ${tally.total} vote(s) — ${tally.yes} Yes, ${tally.no} No, ${tally.abstain} Abstain`;
  }
  if (boardTallyBar) {
    const pct = Math.min(100, tally.total * 20);
    boardTallyBar.style.width = `${pct}%`;
  }
}

async function loadBoardResolutionFromApi() {
  const role = window.CP_PORTAL_USER?.role;
  if (!['board', 'director', 'staff'].includes(role)) return;
  try {
    const json = await portalApi('/api/v1/portal/board/resolutions/active');
    if (json.data) applyBoardResolutionUi(json.data);
  } catch (_) {
    // keep demo UI
  }
}

async function castBoardVote(vote) {
  if (!window.CP_PORTAL_USER) return false;
  try {
    let resolution = window.CP_ACTIVE_RESOLUTION;
    if (!resolution?.id) {
      const active = await portalApi('/api/v1/portal/board/resolutions/active');
      resolution = active.data;
    }
    if (!resolution?.id) {
      window.notify?.warning('No open board resolution is available.');
      return true;
    }
    const json = await portalApi(`/api/v1/portal/board/resolutions/${resolution.id}/vote`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ vote }),
    });
    applyBoardResolutionUi(json.data);
    showPortalToast(`🏛️ Ballot recorded: ${vote.toUpperCase()} on ${json.data.code}`);
    return true;
  } catch (err) {
    window.notify?.error(err.message || 'Unable to record vote.');
    return true;
  }
}

async function loadMentorConsentStatusFromApi() {
  const role = window.CP_PORTAL_USER?.role;
  if (role !== 'mentor' && role !== 'staff' && role !== 'director') return;

  try {
    const json = await portalApi('/api/v1/portal/mentor/consent-status');
    const data = json.data;
    if (!data) return;

    let banner = document.getElementById('mentorConsentStatusBanner');
    if (!banner) {
      const host = document.querySelector('.portal-content-body') || document.querySelector('.portal-container');
      if (!host) return;
      banner = document.createElement('div');
      banner.id = 'mentorConsentStatusBanner';
      banner.style.cssText = 'margin: 12px 16px 0; padding: 12px 14px; border-radius: 10px; border: 1px solid #c7d2fe; background: #eef2ff; font-size: 0.875rem; color: #312e81;';
      host.prepend(banner);
    }

    const granted = data.students?.filter((s) => s.granted) || [];
    const denied = data.students?.filter((s) => !s.granted) || [];
    banner.innerHTML = `<strong>Mutual consent (curriculum):</strong> ${granted.length} granted / ${denied.length} not granted.
      <div style="margin-top:6px;font-size:0.8125rem;">${granted.map((s) => escapePortalHtml(s.studentName)).join(', ') || 'None yet'}</div>`;
  } catch (_) {
    // optional UI
  }
}

function vendorRowHtml(v) {
  return `
    <tr style="border-bottom: 1px solid var(--border-color);" data-vendor-id="${v.id}">
      <td style="padding: 10px 14px;">
        <div style="font-weight: 700; color: var(--color-primary);">${escapePortalHtml(v.name)}</div>
        <div style="font-size: 0.72rem; color: var(--text-muted);">${escapePortalHtml(v.ein || 'EIN: On File')}</div>
      </td>
      <td style="padding: 10px 14px;"><span class="badge" style="background: #e0f2fe; color: #0369a1; font-size: 0.72rem;">${escapePortalHtml(v.category || 'General')}</span></td>
      <td style="padding: 10px 14px; font-size: 0.78rem;">${escapePortalHtml(v.paymentTerms || 'Net 30')}</td>
      <td style="padding: 10px 14px; font-weight: 700; color: var(--color-primary);">${escapePortalHtml(v.monthlySpendLabel || '—')}</td>
      <td style="padding: 10px 14px;"><span class="status-badge-live badge-compliant" style="font-size: 0.7rem;">✓ ${escapePortalHtml(v.status || 'active')}</span></td>
      <td style="padding: 10px 14px; text-align: right;">
        <button type="button" class="btn btn-sm btn-outline-blue" style="font-size: 0.7rem; padding: 2px 6px;">Agreement</button>
      </td>
    </tr>`;
}

function proposalCardHtml(p) {
  const amount = Number(p.amount || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const statusLabel = p.status === 'approved' ? '✓ Approved' : (p.status === 'rejected' ? '✕ Rejected' : '✓ Pending Review');
  return `
    <div style="background:#f0fdf4;border:1px solid #a7f3d0;border-radius:var(--radius-sm);padding:10px 12px;margin-bottom:10px;" data-proposal-id="${p.id}">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <div>
          <strong style="color:#065f46;">${escapePortalHtml(p.title)}</strong>
          <div style="font-size:0.72rem;color:var(--text-muted);">Vendor: ${escapePortalHtml(p.vendorName || '—')} (${escapePortalHtml(p.fundingSource || 'Operating')})</div>
        </div>
        <strong style="color:#047857;font-size:0.95rem;">$${amount}</strong>
      </div>
      <div style="font-size:0.72rem;color:var(--text-muted);margin-top:4px;font-style:italic;">"${escapePortalHtml(p.justification || '')}"</div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
        <span style="font-size:0.72rem;color:#047857;font-weight:600;">Status: ${escapePortalHtml(p.status)} (${escapePortalHtml(p.urgency || 'standard')})</span>
        <span class="status-badge-live badge-compliant" style="font-size:0.7rem;">${statusLabel}</span>
      </div>
    </div>`;
}

async function loadVendorsFromApi() {
  const role = window.CP_PORTAL_USER?.role;
  if (!['director', 'staff', 'board'].includes(role)) return;
  const tbody = document.getElementById('vendorDirectoryTbody');
  if (!tbody) return;
  try {
    const json = await portalApi('/api/v1/portal/vendors');
    const rows = json.data || [];
    if (!rows.length) return;
    tbody.innerHTML = rows.map(vendorRowHtml).join('');
  } catch (_) {
    // keep demo rows
  }
}

async function loadPurchaseProposalsFromApi() {
  const role = window.CP_PORTAL_USER?.role;
  if (!['director', 'staff', 'board'].includes(role)) return;
  const host = document.getElementById('purchaseProposalsContainer');
  if (!host) return;
  try {
    const json = await portalApi('/api/v1/portal/purchase-proposals');
    const rows = json.data || [];
    if (!rows.length) return;
    host.innerHTML = rows.map(proposalCardHtml).join('');
  } catch (_) {
    // keep demo cards
  }
}

async function loadMfaStatusChip() {
  try {
    const json = await portalApi('/api/v1/auth/mfa');
    const data = json.data;
    let chip = document.getElementById('mfaStatusChip');
    if (!chip) {
      const host = document.querySelector('.portal-topbar') || document.querySelector('.portal-header') || document.querySelector('.portal-content-body');
      if (!host) return;
      chip = document.createElement('button');
      chip.type = 'button';
      chip.id = 'mfaStatusChip';
      chip.style.cssText = 'margin-left:8px;font-size:0.75rem;padding:4px 10px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;cursor:pointer;';
      host.appendChild(chip);
      chip.addEventListener('click', enrollMfaFromChip);
    }
    chip.textContent = data.enabled ? '🔐 MFA On' : '🔓 Enable MFA';
    chip.dataset.enabled = data.enabled ? '1' : '0';
  } catch (_) {
    // optional
  }
}

function employmentRowHtml(a) {
  const status = a.status || 'Applied (Pending)';
  let statusBadgeClass = 'badge-alert-soft';
  if (status.includes('Offer') || status.includes('Accepted')) statusBadgeClass = 'badge-compliant';
  return `
    <tr style="border-bottom: 1px solid var(--border-color);" data-employment-id="${a.id}">
      <td style="padding: 12px 16px; font-weight: 600;">${escapePortalHtml(a.employer)}</td>
      <td style="padding: 12px 16px;">${escapePortalHtml(a.roleTitle || '')}</td>
      <td style="padding: 12px 16px;">${escapePortalHtml(a.appliedOn || '')}</td>
      <td style="padding: 12px 16px;"><span class="status-badge-live ${statusBadgeClass}">${escapePortalHtml(status)}</span></td>
      <td style="padding: 12px 16px; color: var(--text-muted);">${escapePortalHtml(a.contactNotes || '')}</td>
    </tr>`;
}

function familyCardHtml(c) {
  const role = c.roleLabel || 'Family Support';
  let roleIcon = '👨‍👩‍👦';
  if (role.includes('Mother') || role.includes('Sister')) roleIcon = '👩';
  else if (role.includes('Father') || role.includes('Brother')) roleIcon = '👨';
  else if (role.includes('Mentor') || role.includes('Sponsor')) roleIcon = '🤝';
  else if (role.includes('Counselor')) roleIcon = '🏥';
  else if (role.includes('Probation')) roleIcon = '⚖️';

  return `
    <div class="card" style="background:#ffffff;border:1px solid var(--border-color);padding:20px;box-shadow:var(--shadow-sm);" data-family-id="${c.id}">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
        <div>
          <div style="display:flex;align-items:center;gap:8px;">
            <span style="font-size:1.4rem;">${roleIcon}</span>
            <div>
              <h4 style="margin:0;font-size:1.15rem;color:var(--color-primary);">${escapePortalHtml(c.fullName)}</h4>
              <span style="font-size:0.8125rem;color:var(--text-muted);">${escapePortalHtml(role)} • Approved Support</span>
            </div>
          </div>
        </div>
      </div>
      <div style="font-size:0.875rem;color:var(--text-muted);margin-bottom:8px;">📞 ${escapePortalHtml(c.phone || '—')}</div>
      <div style="font-size:0.8125rem;color:var(--text-muted);">${escapePortalHtml(c.scheduleNotes || '')}</div>
      <div style="font-size:0.8125rem;color:var(--text-muted);margin-top:8px;">“${escapePortalHtml(c.notes || '')}”</div>
    </div>`;
}

async function loadEmploymentFromApi() {
  const tbody = document.getElementById('employmentTbody');
  if (!tbody) return;
  try {
    const json = await portalApi('/api/v1/portal/employment');
    const rows = json.data || [];
    if (!rows.length) return;
    tbody.innerHTML = rows.map(employmentRowHtml).join('');
    const badge = document.getElementById('appsCountBadge');
    if (badge) badge.textContent = `${rows.length} Applications Logged`;
  } catch (_) {
    // keep demo rows
  }
}

async function loadFamilySupportFromApi() {
  const container = document.getElementById('familySupportCardsContainer');
  if (!container) return;
  try {
    const json = await portalApi('/api/v1/portal/family-support');
    const rows = json.data || [];
    if (!rows.length) return;
    container.innerHTML = rows.map(familyCardHtml).join('');
    const counter = document.getElementById('countFamilyMembers');
    if (counter) counter.textContent = String(rows.length);
  } catch (_) {
    // keep demo cards
  }
}

function geofenceItemHtml(d) {
  return `
    <div class="frequented-loc-item" data-destination-id="${d.id}">
      <div>
        <div style="font-weight: 700; font-size: 0.875rem;">📍 ${escapePortalHtml(d.name)}</div>
        <div style="font-size: 0.75rem; color: var(--text-muted);">${escapePortalHtml(d.category || 'General')} • ${escapePortalHtml(d.scheduleNotes || 'Approved Schedule')}</div>
      </div>
      <span class="status-badge-live badge-compliant">Authorized</span>
    </div>`;
}

function applyPhaseUi(phase, label, curfew) {
  const phaseBadge = document.getElementById('phaseStatusBadge');
  const curfewStatusBox = document.getElementById('curfewStatusDisplay');
  document.querySelectorAll('.phase-card').forEach((c) => {
    c.classList.toggle('active', String(c.getAttribute('data-phase')) === String(phase));
  });
  if (phaseBadge) phaseBadge.textContent = label || `Phase ${phase}`;
  if (curfewStatusBox && curfew) {
    const map = {
      '20:30': '🟢 GPS Active • Curfew: 8:30 PM (Continuous Tracking)',
      '22:00': '🟢 GPS Active • Curfew: 10:00 PM (Standard Geofence)',
      '23:30': '🟢 GPS Tapered • Curfew: 11:30 PM (Check-In Only)',
    };
    curfewStatusBox.innerHTML = map[curfew] || `🟢 GPS Active • Curfew: ${escapePortalHtml(curfew)}`;
  }
}

async function loadSafetyPhaseFromApi() {
  try {
    const json = await portalApi('/api/v1/portal/safety/phase');
    if (json.data) applyPhaseUi(json.data.safetyPhase, json.data.phaseLabel, json.data.curfewTime);
  } catch (_) {
    // demo defaults
  }
}

async function loadGeofenceDestinationsFromApi() {
  const list = document.getElementById('frequentedLocationsList');
  if (!list) return;
  try {
    const json = await portalApi('/api/v1/portal/safety/destinations');
    const rows = json.data || [];
    if (!rows.length) return;
    list.innerHTML = rows.map(geofenceItemHtml).join('');
  } catch (_) {
    // keep demo list
  }
}

function partnerDocRowHtml(d) {
  return `
    <tr style="border-bottom: 1px solid #f1f5f9;" data-partner-doc-id="${d.id}">
      <td style="padding: 12px 16px; font-weight: 600;">📋 ${escapePortalHtml(d.title)}.pdf</td>
      <td style="padding: 12px 16px;">${escapePortalHtml(d.partnerLabel || 'Partner')}</td>
      <td style="padding: 12px 16px; color: var(--text-muted);">${escapePortalHtml(d.createdAtLabel || 'Today')}</td>
      <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">${escapePortalHtml(d.status || 'transmitted')}</span></td>
      <td style="padding: 12px 16px; text-align: right;">
        <button type="button" class="btn btn-sm btn-outline-blue">Preview</button>
      </td>
    </tr>`;
}

async function loadPartnerDocumentsFromApi() {
  const role = window.CP_PORTAL_USER?.role;
  if (!['partner', 'director', 'staff'].includes(role)) return;
  const tbody = document.getElementById('partnerDocsTbody');
  if (!tbody) return;
  try {
    const json = await portalApi('/api/v1/portal/partner-documents');
    const rows = json.data || [];
    if (!rows.length) return;
    tbody.innerHTML = rows.map(partnerDocRowHtml).join('');
  } catch (_) {
    // keep demo
  }
}

async function loadBadgesFromApi() {
  try {
    const json = await portalApi('/api/v1/portal/badges');
    const rows = json.data || [];
    rows.forEach((b) => {
      const btn = document.querySelector(`.badge-share-btn[data-badge-key="${b.badgeKey}"], .badge-share-btn[data-badge-name="${CSS.escape?.(b.badgeName) || b.badgeName}"]`);
      if (!btn) return;
      if (b.sharedToFeed) {
        btn.classList.add('shared');
        btn.textContent = '✓ Shared on Feed';
      }
    });
  } catch (_) {
    // optional
  }
}

async function enrollMfaFromChip() {
  const chip = document.getElementById('mfaStatusChip');
  if (!chip) return;
  if (chip.dataset.enabled === '1') {
    if (!window.confirm('Disable MFA for this account?')) return;
    try {
      await portalApi('/api/v1/auth/mfa/disable', { method: 'POST' });
      showPortalToast('MFA disabled.');
      loadMfaStatusChip();
    } catch (err) {
      window.notify?.error(err.message || 'Unable to disable MFA.');
    }
    return;
  }

  try {
    const method = window.prompt('MFA method: totp (authenticator) or sms', 'totp') || 'totp';
    const enable = await portalApi('/api/v1/auth/mfa/enable', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ method: String(method).toLowerCase() === 'sms' ? 'sms' : 'totp' }),
    });

    let promptMsg = 'Enter the 6-digit MFA code.';
    if (enable.data?.method === 'totp') {
      promptMsg = `Authenticator setup\nSecret: ${enable.data.secret}\nURI: ${enable.data.otpauthUrl}`;
      if (enable.data.devCode) promptMsg += `\nDev code: ${enable.data.devCode}`;
      promptMsg += '\n\nEnter current 6-digit code:';
    } else if (enable.data?.devCode) {
      promptMsg = `SMS code (dev): ${enable.data.devCode}\nEnter code:`;
    }

    const code = window.prompt(promptMsg);
    if (!code) return;
    await portalApi('/api/v1/auth/mfa/verify', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ code: String(code).trim() }),
    });
    showPortalToast('🔐 MFA enabled.');
    loadMfaStatusChip();
  } catch (err) {
    window.notify?.error(err.message || 'MFA enrollment failed.');
  }
}

/* --------------------------------------------------------------------------
   1. Role Switcher (Student vs Director vs Mentor vs Probation vs Clinical Partner)
   -------------------------------------------------------------------------- */
function initRoleSwitcher() {
  const roleBtns = document.querySelectorAll('.portal-role-btn');
  const roleBadge = document.getElementById('portalUserRoleBadge');
  const directorPrivilegedElements = document.querySelectorAll('.director-only');
  const partnerPrivilegedElements = document.querySelectorAll('.partner-only');
  const boardPrivilegedElements = document.querySelectorAll('.board-only');

  roleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      roleBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const role = btn.getAttribute('data-portal-role');

      if (role === 'director') {
        if (roleBadge) roleBadge.textContent = "Director / Case Manager View (Executive Director — Full Admin)";
        directorPrivilegedElements.forEach(el => el.style.display = 'block');
        partnerPrivilegedElements.forEach(el => el.style.display = 'none');
        boardPrivilegedElements.forEach(el => el.style.display = 'block');
        showPortalToast("Switched to Director Console (Full Administrative & Executive Privileges)");
      } else if (role === 'board') {
        if (roleBadge) roleBadge.textContent = "Board of Directors View (Pastor Robert Vance — Board Chair)";
        directorPrivilegedElements.forEach(el => el.style.display = 'none');
        partnerPrivilegedElements.forEach(el => el.style.display = 'none');
        boardPrivilegedElements.forEach(el => el.style.display = 'block');
        const boardTabBtn = document.querySelector('.portal-menu-item[data-tab="tabBoardPortal"]');
        if (boardTabBtn) boardTabBtn.click();
        showPortalToast("🏛️ Board View Active: Governance, Resolutions, Fiduciary Oversight & Document Archive");
      } else if (role === 'mentor') {
        if (roleBadge) roleBadge.textContent = "Mentor / Volunteer View (David Reynolds — Consented Scope Only)";
        directorPrivilegedElements.forEach(el => el.style.display = 'none');
        partnerPrivilegedElements.forEach(el => el.style.display = 'none');
        boardPrivilegedElements.forEach(el => el.style.display = 'none');
        showPortalToast("🔒 Mentor View Active: Data access strictly limited to student & case manager consented records.");
      } else if (role === 'probation') {
        if (roleBadge) roleBadge.textContent = "Probation Dept View (Officer Miller — Davis County Court Liaison)";
        directorPrivilegedElements.forEach(el => el.style.display = 'none');
        partnerPrivilegedElements.forEach(el => el.style.display = 'none');
        boardPrivilegedElements.forEach(el => el.style.display = 'none');
        showPortalToast("⚖️ Probation Dept View: Authorized for compliance certificates, curfew logs & drug screens.");
      } else if (role === 'partner') {
        if (roleBadge) roleBadge.textContent = "Clinical Partner View (Davis Behavioral Health / Hospital Liaison)";
        directorPrivilegedElements.forEach(el => el.style.display = 'none');
        partnerPrivilegedElements.forEach(el => el.style.display = 'block');
        boardPrivilegedElements.forEach(el => el.style.display = 'none');
        
        // Auto-switch to Partner tab in sidebar
        const partnerTabBtn = document.querySelector('.portal-menu-item[data-tab="tabPartnerPortal"]');
        if (partnerTabBtn) partnerTabBtn.click();
        showPortalToast("Switched to Clinical Partner Two-Way Compliance & Document View");
      } else {
        if (roleBadge) roleBadge.textContent = "Student Resident View (John D. — Phase 2)";
        directorPrivilegedElements.forEach(el => el.style.display = 'none');
        partnerPrivilegedElements.forEach(el => el.style.display = 'none');
        boardPrivilegedElements.forEach(el => el.style.display = 'none');
        showPortalToast("Switched to Resident Student View");
      }
    });
  });
}

/* --------------------------------------------------------------------------
   2. Sidebar Navigation Tabs
   -------------------------------------------------------------------------- */
function initSidebarTabs() {
  const menuItems = document.querySelectorAll('.portal-menu-item');
  const sections = document.querySelectorAll('.portal-tab-section');

  menuItems.forEach(item => {
    item.addEventListener('click', () => {
      menuItems.forEach(m => m.classList.remove('active'));
      item.classList.add('active');

      const target = item.getAttribute('data-tab');
      sections.forEach(sec => {
        sec.style.display = (sec.id === target) ? 'block' : 'none';
      });
    });
  });
}

/* --------------------------------------------------------------------------
   3. GSNL Curriculum & 5 Studies Navigator (Document 2)
   -------------------------------------------------------------------------- */
const gsnlStudiesData = {
  1: {
    title: "How can I know I’m a Christian?",
    subtitle: "Developing a personal relationship with God • Student Manual (reading) & Guide (writing)",
    status: "STUDY 1 • IN PROGRESS",
    badgeColor: "#16a34a",
    lessons: [
      { name: "Lesson 1: Commitment of the Mind and Will", chapter: "Chapter 1: How does a person become a Christian?", status: "✓ Done", completed: true },
      { name: "Lesson 2: Commitment of the Emotions", chapter: "Chapter 1: How does a person become a Christian?", status: "✓ Done", completed: true },
      { name: "Lesson 3: The Bible and the Holy Spirit", chapter: "Chapter 2: Where can I look to find evidence?", status: "Due Fri", completed: false },
      { name: "Lesson 4: Changes in Your Life", chapter: "Chapter 2: Where can I look to find evidence?", status: "Next Wk", completed: false },
      { name: "Lesson 5: Personal Relationship (Part 1)", chapter: "Chapter 3: My personal relationship with Jesus Christ", status: "Upcoming", completed: false },
      { name: "Lesson 6: Personal Relationship (Part 2)", chapter: "Chapter 3: My personal relationship with Jesus Christ", status: "Upcoming", completed: false },
      { name: "Lesson 7: Causes of Doubts", chapter: "Chapter 4: What can I do with doubts?", status: "Upcoming", completed: false },
      { name: "Lesson 8: Getting Rid of Doubts (Part 1)", chapter: "Chapter 4: What can I do with doubts?", status: "Upcoming", completed: false },
      { name: "Lesson 9: Getting Rid of Doubts (Part 2)", chapter: "Chapter 4: What can I do with doubts?", status: "Upcoming", completed: false },
      { name: "Lesson 10: Comprehensive Test", chapter: "Course Final Assessment", status: "Pending", completed: false, isTest: true }
    ],
    verses: [
      "📝 Quiz 1: 8 facts on pages 5&6 (Lesson 2)",
      "📜 Quiz 2: Romans 8:16 (Lesson 3)",
      "📜 Quiz 3: John 1:12 (Lesson 4)",
      "📜 Quiz 4: James 1:5-6 (Lesson 7)"
    ]
  },
  2: {
    title: "A Quick Look at the Bible",
    subtitle: "Introducing the Word of God • Old Testament, New Testament, and Divisions",
    status: "STUDY 2 • QUEUED",
    badgeColor: "#2563eb",
    lessons: [
      { name: "Lesson 1: Basic Facts About the Bible", chapter: "Chapter 1: The Living Word", status: "Upcoming", completed: false },
      { name: "Lesson 2: How the Bible Was Written", chapter: "Chapter 2: Inspiration & Manuscripts", status: "Upcoming", completed: false },
      { name: "Lesson 3: How Can I Know the Bible is Accurate?", chapter: "Chapter 3: Historical Evidence", status: "Upcoming", completed: false },
      { name: "Lesson 4: A Quick Look at the Old Testament", chapter: "Chapter 4: Law, History, Poetry, Prophets", status: "Upcoming", completed: false },
      { name: "Lesson 5: A Quick Look at the New Testament", chapter: "Chapter 5: Gospels, Epistles, Prophecy", status: "Upcoming", completed: false },
      { name: "Lesson 6: Know Your Bible Pages 1, 4-7", chapter: "Assignment Reading", status: "Upcoming", completed: false },
      { name: "Lesson 7: Comprehensive NT Divisions Test", chapter: "Course Final Assessment", status: "Pending", completed: false, isTest: true }
    ],
    verses: [
      "📝 Quiz: Gospels and Church History",
      "📝 Quiz: Gospels through Letters by Paul",
      "📝 Quiz: All New Testament Books & Divisions",
      "📖 Projects: Books of Moses, Poetry, Prophets"
    ]
  },
  3: {
    title: "Attitudes",
    subtitle: "Evaluating and developing attitudes • Overcoming criticism and bitterness",
    status: "STUDY 3 • QUEUED",
    badgeColor: "#d97706",
    lessons: [
      { name: "Lesson 1: Attitudes in the Life of the New Christian", chapter: "Chapter 1: The Heart & Mind", status: "Upcoming", completed: false },
      { name: "Lesson 2: The Process of Building New Attitudes", chapter: "Chapter 2: Renewal & Discernment", status: "Upcoming", completed: false },
      { name: "Lesson 3: The Right Attitude When Corrected or Criticized", chapter: "Chapter 3: Humility & Teachability", status: "Upcoming", completed: false },
      { name: "Lesson 4: The Right Attitude When Correcting Someone Else", chapter: "Chapter 4: Grace & Accountability", status: "Upcoming", completed: false },
      { name: "Lesson 5: Attitude Transformation Test", chapter: "Course Final Assessment", status: "Pending", completed: false, isTest: true }
    ],
    verses: [
      "📜 Memory Verse 1: Proverbs 10:17 (New Living Translation)",
      "📜 Memory Verse 2: Galatians 6:1 (Restoring in a spirit of gentleness)",
      "📝 Quiz 3: Biblical attitude when corrected (Student Manual page 20)"
    ]
  },
  4: {
    title: "Temptation",
    subtitle: "Preparing and responding to temptations • Understanding failure and handling it God's way",
    status: "STUDY 4 • QUEUED",
    badgeColor: "#7c3aed",
    lessons: [
      { name: "Lesson 1: Temptation in the Life of the New Christian", chapter: "Chapter 1: Recognizing Triggers", status: "Upcoming", completed: false },
      { name: "Lesson 2: The Process of Overcoming Temptation", chapter: "Chapter 2: Spiritual Armor", status: "Upcoming", completed: false },
      { name: "Lesson 3: How to Prepare for Temptation", chapter: "Chapter 3: Boundaries & Accountability", status: "Upcoming", completed: false },
      { name: "Lesson 4: Understanding Failure and Handling It God’s Way", chapter: "Chapter 4: Repentance vs Shame", status: "Upcoming", completed: false },
      { name: "Lesson 5: Temptation Resilience Final Test", chapter: "Course Final Assessment", status: "Pending", completed: false, isTest: true }
    ],
    verses: [
      "📜 Memory Verse 1: 1 Corinthians 10:13 (A way out)",
      "📜 Memory Verse 2: James 4:7-8 (Submit to God, resist the devil)",
      "📝 Quiz 3: Biblical Pattern for Overcoming Temptations"
    ]
  },
  5: {
    title: "Successful Christian Living",
    subtitle: "Becoming a success in the eyes of God • Living with integrity, brotherhood, and service",
    status: "STUDY 5 • CAPSTONE",
    badgeColor: "#059669",
    lessons: [
      { name: "Lesson 1: What is True Success?", chapter: "Chapter 1: God’s Definition vs Society", status: "Upcoming", completed: false },
      { name: "Lesson 2: Financial Integrity & Stewardship", chapter: "Chapter 2: Work & Budgeting", status: "Upcoming", completed: false },
      { name: "Lesson 3: Brotherhood & Continuous Accountability", chapter: "Chapter 3: Community Ties", status: "Upcoming", completed: false },
      { name: "Lesson 4: Giving Back to Society", chapter: "Chapter 4: Servant Leadership", status: "Upcoming", completed: false },
      { name: "Lesson 5: GSNL Capstone Discipleship Test", chapter: "Graduate Assessment", status: "Pending", completed: false, isTest: true }
    ],
    verses: [
      "📜 Memory Verse: Matthew 6:33 (Seek first His Kingdom)",
      "📜 Memory Verse: Colossians 3:23-24 (Working with all your heart)",
      "🎓 Capstone Requirement: Independent Living Transition Plan"
    ]
  }
};

let currentSelectedStudyId = 1;

function initCurriculumStudiesNavigator() {
  const tabs = document.querySelectorAll('.study-tab-pill');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const studyId = parseInt(tab.getAttribute('data-study'));
      renderStudyDetails(studyId);
    });
  });
}

function renderStudyDetails(studyId) {
  currentSelectedStudyId = studyId;
  const study = gsnlStudiesData[studyId];
  if (!study) return;

  const titleEl = document.getElementById('currentStudyTitle');
  const subtitleEl = document.getElementById('currentStudySubtitle');
  const badgeEl = document.getElementById('currentStudyBadge');
  const lessonsGrid = document.getElementById('currentStudyLessonsGrid');
  const versesContainer = document.getElementById('currentStudyVerses');

  if (titleEl) titleEl.textContent = study.title;
  if (subtitleEl) subtitleEl.textContent = study.subtitle;
  if (badgeEl) {
    badgeEl.textContent = study.status;
    badgeEl.style.color = study.badgeColor;
  }

  if (lessonsGrid) {
    lessonsGrid.innerHTML = study.lessons.map(lesson => {
      const isCompleted = lesson.completed;
      const cardClass = isCompleted ? "lesson-item-card completed" : "lesson-item-card";
      const statusColor = isCompleted ? "#16a34a" : (lesson.status.includes('Due') ? "#2563eb" : "#64748b");
      const borderStyle = lesson.isTest ? 'border: 1.5px dashed #3b82f6;' : '';

      return `
        <div class="${cardClass}" style="${borderStyle}">
          <div>
            <div style="font-weight: 700; font-size: 0.875rem;">${lesson.name}</div>
            <div style="font-size: 0.75rem; color: var(--text-muted);">${lesson.chapter}</div>
          </div>
          <span style="color: ${statusColor}; font-weight: 700; font-size: 0.8125rem;">${lesson.status}</span>
        </div>
      `;
    }).join('');
  }

  if (versesContainer) {
    versesContainer.innerHTML = study.verses.map(v => `<div class="quiz-verse-pill">${v}</div>`).join('');
  }
}

/* --------------------------------------------------------------------------
   4. Staff Curriculum Editor Modal (Document 1 & 2)
   -------------------------------------------------------------------------- */
function initCurriculumEditorModal() {
  const openBtn = document.getElementById('btnOpenCurriculumEditor');
  const modal = document.getElementById('curriculumEditModal');
  const closeBtn = document.getElementById('btnCloseCurriculumEditModal');
  const cancelBtn = document.getElementById('btnCancelCurriculumEdit');
  const form = document.getElementById('curriculumEditForm');
  const studySelect = document.getElementById('editStudySelect');
  const courseNameInput = document.getElementById('editCourseNameInput');
  const courseDescInput = document.getElementById('editCourseDescInput');
  const versesInput = document.getElementById('editCourseVersesInput');

  if (!openBtn || !modal) return;

  function openModal() {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    if (studySelect) {
      studySelect.value = currentSelectedStudyId;
      syncFormWithStudy(currentSelectedStudyId);
    }
  }

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }

  function syncFormWithStudy(id) {
    const study = gsnlStudiesData[id];
    if (study) {
      if (courseNameInput) courseNameInput.value = study.title;
      if (courseDescInput) courseDescInput.value = study.subtitle;
      if (versesInput) versesInput.value = study.verses.join('; ');
    }
  }

  if (studySelect) {
    studySelect.addEventListener('change', () => {
      syncFormWithStudy(parseInt(studySelect.value));
    });
  }

  openBtn.addEventListener('click', openModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const studyId = parseInt(studySelect.value);
      const newName = courseNameInput.value.trim();
      const newDesc = courseDescInput.value.trim();

      if (gsnlStudiesData[studyId]) {
        gsnlStudiesData[studyId].title = newName;
        gsnlStudiesData[studyId].subtitle = newDesc;
        renderStudyDetails(studyId);
      }

      closeModal();
      showPortalToast(`✓ Course details for Study ${studyId} updated successfully by Director Lopez!`);
    });
  }
}

/* --------------------------------------------------------------------------
   5. Achievement Badges Sharing (Document 2)
   -------------------------------------------------------------------------- */
function initBadgesSystem() {
  const shareButtons = document.querySelectorAll('.badge-share-btn');
  shareButtons.forEach((btn) => {
    btn.addEventListener('click', async () => {
      const badgeName = btn.getAttribute('data-badge-name') || 'Achievement Badge';
      const badgeKey = btn.getAttribute('data-badge-key') || badgeName;
      const isShared = btn.classList.contains('shared');
      const nextShared = !isShared;

      if (window.CP_PORTAL_USER) {
        try {
          await portalApi('/api/v1/portal/badges/share', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              badge_key: badgeKey,
              badge_name: badgeName,
              shared: nextShared,
            }),
          });
        } catch (err) {
          window.notify?.error(err.message || 'Unable to update badge share.');
          return;
        }
      }

      if (nextShared) {
        btn.classList.add('shared');
        btn.textContent = '✓ Shared on Feed';
        showPortalToast(`🎉 Milestone Badge "${badgeName}" shared to Clean Pathways Resident Newsfeed!`);
      } else {
        btn.classList.remove('shared');
        btn.textContent = 'Share to Feed';
        showPortalToast(`Removed "${badgeName}" from newsfeed.`);
      }
    });
  });
}

/* --------------------------------------------------------------------------
   6. Digital Certificate of Completion Modal (Document 2)
   -------------------------------------------------------------------------- */
function initCertificateModal() {
  const openBtn = document.getElementById('btnOpenCertificateModal');
  const modal = document.getElementById('certificateModal');
  const closeBtn = document.getElementById('btnCloseCertificateModal');
  const printBtn = document.getElementById('btnPrintCert');
  const downloadBtn = document.getElementById('btnDownloadCertPdf');
  const sendAuthoritiesBtn = document.getElementById('btnSendCertAuthorities');

  if (!openBtn || !modal) return;

  function openModal() {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }

  openBtn.addEventListener('click', openModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  if (printBtn) {
    printBtn.addEventListener('click', () => {
      window.print();
    });
  }

  if (downloadBtn) {
    downloadBtn.addEventListener('click', async () => {
      if (window.CP_PORTAL_USER) {
        try {
          let json = await portalApi('/api/v1/portal/certificates');
          if (!json.data) {
            json = await portalApi('/api/v1/portal/certificates', { method: 'POST' });
          }
          if (json.data?.downloadUrl) {
            window.open(json.data.downloadUrl, '_blank', 'noopener');
            showPortalToast(`📥 Certificate ${json.data.certificateNo} ready.`);
            return;
          }
        } catch (err) {
          window.notify?.error(err.message || 'Unable to download certificate.');
          return;
        }
      }
      showPortalToast('📥 Certificate downloaded as verified PDF (CP-GSNL-84920.pdf)');
    });
  }

  if (sendAuthoritiesBtn) {
    sendAuthoritiesBtn.addEventListener('click', async () => {
      if (window.CP_PORTAL_USER) {
        try {
          await portalApi('/api/v1/portal/certificates', { method: 'POST' });
          window.notify?.info('Official certificate issued and logged for probation/case records.');
          showPortalToast('✓ Official verification copy routed to supervising authorities.');
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to transmit certificate.');
          return;
        }
      }
      window.notify?.info('Official Certificate transmitted to Davis County Probation & Case Records with cryptographic timestamp.');
      showPortalToast('✓ Official verification copy routed to supervising authorities.');
    });
  }
}

/* --------------------------------------------------------------------------
   7. Financial Planning & Budget Calculator with Dynamic Lines (Document 1)
   -------------------------------------------------------------------------- */
let customBudgetLines = [];

function initBudgetCalculator() {
  const inputs = document.querySelectorAll('.budget-calc-input');
  let saveTimer = null;
  inputs.forEach(input => {
    input.addEventListener('input', () => {
      calculateBudget();
      if (!window.CP_PORTAL_USER) return;
      clearTimeout(saveTimer);
      saveTimer = setTimeout(savePortalBudgetToApi, 900);
    });
  });

  calculateBudget();
}

function calculateBudget() {
  const totalIncomeDisplay = document.getElementById('calcTotalIncome');
  const totalExpenseDisplay = document.getElementById('calcTotalExpenses');
  const netSavingsDisplay = document.getElementById('calcNetSavings');

  if (!totalIncomeDisplay) return;

  const monthlyIncome = parseFloat(document.getElementById('budgetIncome')?.value) || 0;
  
  // Base Expenses
  const programFee = parseFloat(document.getElementById('budgetFee')?.value) || 0;
  const carPayment = parseFloat(document.getElementById('budgetCar')?.value) || 0;
  const insurance = parseFloat(document.getElementById('budgetInsurance')?.value) || 0;
  const childSupport = parseFloat(document.getElementById('budgetChildSupport')?.value) || 0;
  const creditCard = parseFloat(document.getElementById('budgetDebt')?.value) || 0;
  const personalNeeds = parseFloat(document.getElementById('budgetMisc')?.value) || 0;

  // Custom dynamically added expenses
  let customTotal = 0;
  customBudgetLines.forEach(item => {
    const el = document.getElementById(item.id);
    if (el) customTotal += parseFloat(el.value) || 0;
  });

  const totalExpenses = programFee + carPayment + insurance + childSupport + creditCard + personalNeeds + customTotal;
  const netSavings = monthlyIncome - totalExpenses;

  totalIncomeDisplay.textContent = `$${monthlyIncome.toFixed(2)}`;
  totalExpenseDisplay.textContent = `$${totalExpenses.toFixed(2)}`;
  netSavingsDisplay.textContent = `$${netSavings.toFixed(2)}`;

  if (netSavings < 0) {
    netSavingsDisplay.style.color = '#dc2626';
  } else {
    netSavingsDisplay.style.color = '#16a34a';
  }
}

/* --------------------------------------------------------------------------
   8. Download Budget to Excel (CSV) (Document 1)
   -------------------------------------------------------------------------- */
function initExcelBudgetExport() {
  const addLineBtn = document.getElementById('btnAddCustomBudgetLine');
  const container = document.getElementById('customBudgetLinesContainer');
  const exportBtn = document.getElementById('btnExportBudgetCsv');
  const downloadSpreadsheetBtn = document.getElementById('btnDownloadSpreadsheet');

  // Add Dynamic Line
  if (addLineBtn && container) {
    addLineBtn.addEventListener('click', () => {
      const lineName = prompt("Enter Custom Budget Line Description (e.g. Restitution, Medical, Dental, Tool Expense):", "Court Restitution");
      if (!lineName || !lineName.trim()) return;

      const lineId = "customLine_" + Date.now();
      customBudgetLines.push({ id: lineId, name: lineName.trim() });

      const row = document.createElement('div');
      row.className = "budget-dynamic-line";
      row.id = "row_" + lineId;
      row.innerHTML = `
        <div style="flex: 1;">
          <label class="form-label" style="font-size: 0.8125rem;">${lineName.trim()} ($)</label>
          <input type="number" id="${lineId}" class="form-control budget-calc-input" value="100">
        </div>
        <button type="button" class="btn-remove-line" title="Remove Line" style="margin-top: 24px;">✕</button>
      `;

      container.appendChild(row);

      // Event listener for removal
      row.querySelector('.btn-remove-line').addEventListener('click', () => {
        row.remove();
        customBudgetLines = customBudgetLines.filter(item => item.id !== lineId);
        calculateBudget();
      });

      // Event listener for calculation
      row.querySelector('input').addEventListener('input', calculateBudget);
      calculateBudget();
      showPortalToast(`✓ Added custom budget line "${lineName.trim()}".`);
    });
  }

  // Export to Excel / CSV
  function exportBudgetCsv() {
    const monthlyIncome = parseFloat(document.getElementById('budgetIncome')?.value) || 0;
    const programFee = parseFloat(document.getElementById('budgetFee')?.value) || 0;
    const carPayment = parseFloat(document.getElementById('budgetCar')?.value) || 0;
    const insurance = parseFloat(document.getElementById('budgetInsurance')?.value) || 0;
    const childSupport = parseFloat(document.getElementById('budgetChildSupport')?.value) || 0;
    const creditCard = parseFloat(document.getElementById('budgetDebt')?.value) || 0;
    const personalNeeds = parseFloat(document.getElementById('budgetMisc')?.value) || 0;

    let totalExpenses = programFee + carPayment + insurance + childSupport + creditCard + personalNeeds;
    
    let csvRows = [
      ["Clean Pathways Resident Financial Budget Report"],
      ["Generated", new Date().toLocaleDateString()],
      ["Resident", "John David"],
      [""],
      ["Category", "Description", "Monthly Amount (USD)"],
      ["Income", "Estimated Monthly Net Pay", monthlyIncome.toFixed(2)],
      ["Expense", "Clean Pathways Program Fee", programFee.toFixed(2)],
      ["Expense", "Car Payment & Fuel", carPayment.toFixed(2)],
      ["Expense", "Auto & Health Insurance", insurance.toFixed(2)],
      ["Expense", "Child Support / Garnishments", childSupport.toFixed(2)],
      ["Expense", "Credit Cards / Restitution", creditCard.toFixed(2)],
      ["Expense", "Personal Needs & Misc", personalNeeds.toFixed(2)]
    ];

    customBudgetLines.forEach(item => {
      const val = parseFloat(document.getElementById(item.id)?.value) || 0;
      totalExpenses += val;
      csvRows.push(["Custom Expense", item.name, val.toFixed(2)]);
    });

    const netSavings = monthlyIncome - totalExpenses;
    csvRows.push([""]);
    csvRows.push(["SUMMARY", "Total Monthly Income", monthlyIncome.toFixed(2)]);
    csvRows.push(["SUMMARY", "Total Monthly Expenses", totalExpenses.toFixed(2)]);
    csvRows.push(["SUMMARY", "Net Projected Monthly Savings", netSavings.toFixed(2)]);

    const csvContent = "data:text/csv;charset=utf-8," + csvRows.map(e => e.map(item => `"${item}"`).join(",")).join("\n");
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `Clean_Pathways_Budget_Report_${new Date().toISOString().split('T')[0]}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    showPortalToast("📊 Budget spreadsheet successfully downloaded for banking & case records!");
  }

  if (exportBtn) exportBtn.addEventListener('click', exportBudgetCsv);
  if (downloadSpreadsheetBtn) downloadSpreadsheetBtn.addEventListener('click', exportBudgetCsv);

  // Custodial Escrow & P2P ACH Handlers (Executive Director Update)
  const btnExportCustodial = document.getElementById('btnExportCustodialLedger');
  const btnInitiateAch = document.getElementById('btnInitiateAchModal');

  if (btnExportCustodial) {
    btnExportCustodial.addEventListener('click', () => {
      const custodialRows = [
        ["Clean Pathways Custodial Escrow & Income Management Audit Statement"],
        ["Generated", new Date().toLocaleDateString()],
        ["Participant Resident", "John David (Phase 2)"],
        ["Custodial Account", "8492-0199-JOHN-D (First Utah Bank FBO Clean Pathways)"],
        ["Authorized Signers", "Executive Director (Director), Sarah Jenkins (Case Manager)"],
        [""],
        ["Transaction Date", "Type", "Description", "Disbursement / Inflow (USD)", "Escrow Balance"],
        ["2026-10-15", "Payroll Inflow", "Wasatch Logistics Direct Deposit", "1100.00", "1100.00"],
        ["2026-10-16", "Disbursement", "Program Residency & Living Fee", "-450.00", "650.00"],
        ["2026-10-16", "Disbursement", "Court Restitution (Davis County 2nd District)", "-150.00", "500.00"],
        ["2026-10-16", "P2P Transfer", "Chime Card Living Allowance (****4892)", "-120.00", "380.00"],
        ["2026-11-01", "Payroll Inflow", "Wasatch Logistics Direct Deposit", "1100.00", "1480.00"],
        ["2026-11-02", "Disbursement", "Program Residency & Living Fee", "-450.00", "1030.00"],
        ["2026-11-02", "Disbursement", "Court Restitution (Davis County 2nd District)", "-150.00", "880.00"],
        ["2026-11-02", "P2P Transfer", "Chime Card Living Allowance (****4892)", "-125.00", "755.00"],
        [""],
        ["CUSTODIAL SUMMARY", "Total Wages Received", "$2,200.00"],
        ["CUSTODIAL SUMMARY", "Total Court Restitution Paid", "$300.00"],
        ["CUSTODIAL SUMMARY", "Total Living Allowances Loaded to Chime", "$245.00"],
        ["CUSTODIAL SUMMARY", "Insured Exit Savings Reserve", "$2,560.00"]
      ];

      const csvContent = "data:text/csv;charset=utf-8," + custodialRows.map(e => e.map(item => `"${item}"`).join(",")).join("\n");
      const encodedUri = encodeURI(csvContent);
      const link = document.createElement("a");
      link.setAttribute("href", encodedUri);
      link.setAttribute("download", `Clean_Pathways_Custodial_Statement_JohnDavid_${new Date().toISOString().split('T')[0]}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);

      showPortalToast("📥 Custodial Escrow audit statement downloaded for court & halfway house compliance!");
    });
  }

  if (btnInitiateAch) {
    btnInitiateAch.addEventListener('click', async () => {
      const transferType = prompt('Select P2P ACH Transfer Destination:\n1. Load Allowance to Chime Debit Card ($125)\n2. Transmit Restitution to Davis County Court ($150)\n3. Allocate to Supervised Exit Savings Reserve ($200)\n\nEnter choice (1, 2, or 3):', '1');
      if (!transferType) return;

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/transfers', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ preset: String(transferType) }),
          });
          showPortalToast(`✓ ${json.data?.label || 'Transfer'} recorded on custodial ledger.`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to record transfer.');
          return;
        }
      }

      if (transferType === '1') {
        showPortalToast("✓ P2P ACH Transfer: $125.00 successfully loaded to John David's Chime Card (****4892)!");
      } else if (transferType === '2') {
        showPortalToast('✓ Judicial ACH Wire: $150.00 restitution transmitted to Davis County Justice Court (Receipt #CR-88220)!');
      } else if (transferType === '3') {
        showPortalToast('✓ Supervised Escrow: $200.00 allocated to Post-Graduation Housing Savings Reserve!');
      } else {
        showPortalToast('✓ Transfer request recorded under Director dual-signoff.');
      }
    });
  }
}

/* --------------------------------------------------------------------------
   9. Director Harm Indicator Keyword Filters Manager (Document 1)
   -------------------------------------------------------------------------- */
let activeHarmKeywords = ['hopeless', 'give up', 'relapse', 'hurt myself', 'end it', 'escape', 'can\'t go on', 'overwhelmed'];

function renderHarmKeywordBadges() {
  const badgeList = document.getElementById('harmKeywordsBadgeList');
  if (!badgeList) return;
  badgeList.innerHTML = activeHarmKeywords.map((kw, idx) => `
    <span class="harm-keyword-tag">
      <span>⚠️ ${escapePortalHtml(kw)}</span>
      <button type="button" data-idx="${idx}" data-term="${escapePortalHtml(kw)}" title="Remove Keyword">&times;</button>
    </span>
  `).join('');

  badgeList.querySelectorAll('button').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const term = btn.getAttribute('data-term');
      const idx = parseInt(btn.getAttribute('data-idx'), 10);
      if (window.CP_PORTAL_USER) {
        try {
          await portalApi(`/api/v1/portal/journal/harm-keywords/${encodeURIComponent(term)}`, { method: 'DELETE' });
        } catch (err) {
          window.notify?.error(err.message || 'Unable to remove keyword.');
          return;
        }
      }
      activeHarmKeywords.splice(idx, 1);
      renderHarmKeywordBadges();
      showPortalToast(`Removed monitored indicator term "${term}".`);
    });
  });
}

async function loadHarmKeywordsFromApi() {
  try {
    const json = await portalApi('/api/v1/portal/journal/harm-keywords');
    if (Array.isArray(json.data) && json.data.length) {
      activeHarmKeywords = json.data;
      renderHarmKeywordBadges();
    }
  } catch (_) {
    // keep defaults
  }
}

function initDirectorHarmKeywordManager() {
  const addBtn = document.getElementById('btnAddHarmKeyword');
  const input = document.getElementById('newHarmKeywordInput');

  if (addBtn && input) {
    addBtn.addEventListener('click', async () => {
      const term = input.value.trim().toLowerCase();
      if (!term || activeHarmKeywords.includes(term)) return;

      if (window.CP_PORTAL_USER) {
        try {
          await portalApi('/api/v1/portal/journal/harm-keywords', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ term }),
          });
        } catch (err) {
          window.notify?.error(err.message || 'Unable to add keyword.');
          return;
        }
      }

      activeHarmKeywords.push(term);
      input.value = '';
      renderHarmKeywordBadges();
      showPortalToast(`✓ Added "${term}" to Director safety alert monitoring system.`);
    });
  }

  renderHarmKeywordBadges();
}

function initJournalingMode() {
  const modeRadios = document.querySelectorAll('input[name="journalMode"]');
  const directedPromptBox = document.getElementById('directedPromptBox');
  const journalInput = document.getElementById('journalTextarea');
  const harmWarningBadge = document.getElementById('harmFlagWarning');

  if (!journalInput) return;

  modeRadios.forEach(radio => {
    radio.addEventListener('change', () => {
      if (radio.value === 'directed') {
        directedPromptBox.style.display = 'block';
      } else {
        directedPromptBox.style.display = 'none';
      }
    });
  });

  journalInput.addEventListener('input', () => {
    const text = journalInput.value.toLowerCase();
    const hasConcern = activeHarmKeywords.some(keyword => text.includes(keyword));

    if (hasConcern && harmWarningBadge) {
      harmWarningBadge.style.display = 'inline-flex';
    } else if (harmWarningBadge) {
      harmWarningBadge.style.display = 'none';
    }
  });

  const saveBtn = document.getElementById('btnSaveJournalReflection');
  if (saveBtn) {
    saveBtn.addEventListener('click', async () => {
      const body = journalInput.value.trim();
      if (!body) {
        window.notify?.warning('Write a reflection before saving.');
        return;
      }
      const mode = document.querySelector('input[name="journalMode"]:checked')?.value || 'free';

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/journal/entries', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ body, mode, course_key: 'gsnl-study-1', prayer_minutes: 3 }),
          });
          if (json.data?.harmFlagged && harmWarningBadge) {
            harmWarningBadge.style.display = 'inline-flex';
          }
          journalInput.value = '';
          showPortalToast(json.message || 'Reflection saved.');
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to save journal.');
          return;
        }
      }

      window.notify?.info('Reflection saved and prayer timer logged (3:00 min)!');
    });
  }

  // Course Journal Digest Summarizer (Executive Director Update)
  const btnRunDigest = document.getElementById('btnRunDigestSummarizer');
  const digestCourseSelect = document.getElementById('digestCourseSelect');
  const digestTimestampDisplay = document.getElementById('digestTimestampDisplay');

  if (btnRunDigest) {
    btnRunDigest.addEventListener('click', async () => {
      const selectedCourse = digestCourseSelect?.options[digestCourseSelect.selectedIndex]?.text.split('(')[0].trim() || 'Current Class';
      const courseKey = digestCourseSelect?.value || 'gsnl-study-1';
      btnRunDigest.disabled = true;
      btnRunDigest.innerHTML = '⏳ Synthesizing Entries & PDFs...';

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/journal/digests', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ course_key: courseKey, course_label: selectedCourse }),
          });
          if (digestTimestampDisplay) {
            const timeStr = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            digestTimestampDisplay.innerHTML = `🔄 Digest Status: <strong style="color: #16a34a;">Synced Just Now @ ${timeStr}</strong> (${json.data?.entryCount || 0} Summaries Ready)`;
          }
          showPortalToast(`✓ Privacy-safe digest compiled for ${selectedCourse}.`);
          window.notify?.info(json.data?.summary || 'Digest ready.');
        } catch (err) {
          window.notify?.error(err.message || 'Unable to generate digest.');
        } finally {
          btnRunDigest.disabled = false;
          btnRunDigest.innerHTML = '⚡ Run Automated Class Digest';
        }
        return;
      }

      setTimeout(() => {
        btnRunDigest.disabled = false;
        btnRunDigest.innerHTML = '⚡ Run Automated Class Digest';
        if (digestTimestampDisplay) {
          const timeStr = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
          digestTimestampDisplay.innerHTML = `🔄 Digest Status: <strong style="color: #16a34a;">Synced Just Now @ ${timeStr}</strong> (3 Summaries Ready)`;
        }
        showPortalToast(`✓ Privacy-safe summary digest compiled for ${selectedCourse}!`);
      }, 900);
    });
  }

  if (digestCourseSelect) {
    digestCourseSelect.addEventListener('change', () => {
      showPortalToast(`Filtered course digest: ${digestCourseSelect.options[digestCourseSelect.selectedIndex].text.split('(')[0].trim()}`);
    });
  }
}

/* --------------------------------------------------------------------------
   10. Community Partner 2-Way Compliance Portal (Document 1)
   -------------------------------------------------------------------------- */
function initPartnerPortal() {
  const uploadBtn = document.getElementById('btnPartnerUploadSubmit');
  const docTitleInput = document.getElementById('partnerDocTitle');
  const partnerSelect = document.getElementById('partnerSelectBox');
  const tbody = document.getElementById('partnerDocsTbody');

  if (!uploadBtn) return;

  uploadBtn.addEventListener('click', async () => {
    const title = docTitleInput.value.trim() || 'Clinical Monthly Assessment';
    const partnerName = partnerSelect?.options[partnerSelect.selectedIndex]?.text.split('(')[0].trim() || 'Partner';

    if (window.CP_PORTAL_USER) {
      try {
        const json = await portalApi('/api/v1/portal/partner-documents', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ title, partner_label: partnerName }),
        });
        if (tbody && json.data) {
          tbody.insertAdjacentHTML('afterbegin', partnerDocRowHtml(json.data));
        }
        docTitleInput.value = '';
        showPortalToast(`✓ Document "${title}" transmitted to Director.`);
        return;
      } catch (err) {
        window.notify?.error(err.message || 'Unable to transmit partner document.');
        return;
      }
    }

    if (tbody) {
      tbody.insertAdjacentHTML('afterbegin', partnerDocRowHtml({
        id: Date.now(),
        title,
        partnerLabel: partnerName,
        createdAtLabel: 'Today',
        status: 'Transmitted to Director',
      }));
      docTitleInput.value = '';
      showPortalToast(`✓ Document "${title}" transmitted to Clean Pathways Director.`);
    }
  });
}

/* --------------------------------------------------------------------------
   11. Location Map, Frequented Destinations & Phase Tapering (Document 1)
   -------------------------------------------------------------------------- */
function initLocationAndPhaseTapering() {
  const phaseCards = document.querySelectorAll('.phase-card');
  const phaseBadge = document.getElementById('phaseStatusBadge');
  const curfewStatusBox = document.getElementById('curfewStatusDisplay');
  const openAddLocBtn = document.getElementById('btnOpenAddLocationModal');
  const locModal = document.getElementById('frequentedLocationModal');
  const closeLocBtn = document.getElementById('btnCloseAddLocationModal');
  const cancelLocBtn = document.getElementById('btnCancelAddLocation');
  const locForm = document.getElementById('addLocationForm');
  const locList = document.getElementById('frequentedLocationsList');

  // Phase Selection & Curfew Tapering
  phaseCards.forEach((card) => {
    card.addEventListener('click', async () => {
      const phase = card.getAttribute('data-phase');
      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/safety/phase', {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ safety_phase: parseInt(phase, 10) }),
          });
          applyPhaseUi(json.data.safetyPhase, json.data.phaseLabel, json.data.curfewTime);
          showPortalToast(`Updated to ${json.data.phaseLabel}`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to update phase.');
          return;
        }
      }

      phaseCards.forEach((c) => c.classList.remove('active'));
      card.classList.add('active');
      if (phase === '1') {
        if (phaseBadge) phaseBadge.textContent = 'Phase 1: Intake & High Supervision';
        if (curfewStatusBox) curfewStatusBox.innerHTML = `🟢 GPS Active • Curfew: 8:30 PM (Continuous Tracking)`;
        showPortalToast('Updated to Phase 1: High Accountability & Continuous Monitoring');
      } else if (phase === '2') {
        if (phaseBadge) phaseBadge.textContent = 'Phase 2: Reintegration Active';
        if (curfewStatusBox) curfewStatusBox.innerHTML = `🟢 GPS Active • Curfew: 10:00 PM (Standard Geofence)`;
        showPortalToast('Updated to Phase 2: Work & Reintegration Geofencing');
      } else if (phase === '3') {
        if (phaseBadge) phaseBadge.textContent = 'Phase 3: Senior Independence';
        if (curfewStatusBox) curfewStatusBox.innerHTML = `🟢 GPS Tapered • Curfew: 11:30 PM (Check-In Only)`;
        showPortalToast('Updated to Phase 3: Tapered Monitoring & Expanded Independence');
      }
    });
  });

  // Frequented Locations Modal
  if (openAddLocBtn && locModal) {
    function openModal() {
      locModal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      locModal.classList.remove('active');
      document.body.style.overflow = '';
      if (locForm) locForm.reset();
    }

    openAddLocBtn.addEventListener('click', openModal);
    if (closeLocBtn) closeLocBtn.addEventListener('click', closeModal);
    if (cancelLocBtn) cancelLocBtn.addEventListener('click', closeModal);

    locModal.addEventListener('click', (e) => {
      if (e.target === locModal) closeModal();
    });

    if (locForm) {
      locForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = document.getElementById('newLocNameInput')?.value || 'Destination';
        const cat = document.getElementById('newLocCategorySelect')?.value || 'General';
        const sched = document.getElementById('newLocScheduleInput')?.value || 'Approved Schedule';

        if (window.CP_PORTAL_USER) {
          try {
            const json = await portalApi('/api/v1/portal/safety/destinations', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ name, category: cat, schedule_notes: sched }),
            });
            if (locList && json.data) {
              locList.insertAdjacentHTML('afterbegin', geofenceItemHtml(json.data));
            }
            closeModal();
            showPortalToast(`✓ Authorized destination "${name}" added to geofence list.`);
            return;
          } catch (err) {
            window.notify?.error(err.message || 'Unable to save destination.');
            return;
          }
        }

        if (locList) {
          locList.insertAdjacentHTML('afterbegin', geofenceItemHtml({
            id: Date.now(), name, category: cat, scheduleNotes: sched,
          }));
        }

        closeModal();
        showPortalToast(`✓ Authorized destination "${name}" added to student geofence list!`);
      });
    }
  }
}

/* --------------------------------------------------------------------------
   12. Curfew & Geolocation Alert Simulator (Requirement 4A)
   -------------------------------------------------------------------------- */
function initCurfewSimulator() {
  const triggerCurfewAlertBtn = document.getElementById('btnSimulateCurfewBreach');
  const curfewStatusBox = document.getElementById('curfewStatusDisplay');

  if (!triggerCurfewAlertBtn || !curfewStatusBox) return;

  triggerCurfewAlertBtn.addEventListener('click', async () => {
    if (window.CP_PORTAL_USER) {
      try {
        const json = await portalApi('/api/v1/portal/alerts/dispatch', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ alert_type: 'curfew_breach', severity: 'urgent' }),
        });
        curfewStatusBox.className = 'status-badge-live badge-alert-urgent';
        curfewStatusBox.innerHTML = `⚠️ ALERT: Student Out Past Curfew — SMS ${escapePortalHtml(json.data?.deliveryStatus || 'logged')} (${escapePortalHtml(json.data?.smsDriver || 'log')})`;
        showPortalToast(`🚨 Curfew alert #${json.data?.id || ''} dispatched.`);
        return;
      } catch (err) {
        window.notify?.error(err.message || 'Unable to dispatch curfew alert.');
        return;
      }
    }

    curfewStatusBox.className = 'status-badge-live badge-alert-urgent';
    curfewStatusBox.innerHTML = `⚠️ ALERT: Student Out Past Curfew — Case Manager & Director Notified via SMS`;
    showPortalToast("🚨 Simulated Curfew Violation: Urgent dispatch logged in Director safety console.");
  });
}

/* --------------------------------------------------------------------------
   13. Document Upload Modal & Management (Requirement 4D)
   -------------------------------------------------------------------------- */
function initDocumentUploadModal() {
  const openBtn = document.getElementById('btnOpenUploadModal');
  const modal = document.getElementById('documentUploadModal');
  const closeBtn = document.getElementById('btnCloseUploadModal');
  const cancelBtn = document.getElementById('btnCancelUpload');
  const form = document.getElementById('uploadDocForm');
  const dropzone = document.getElementById('docDropzone');
  const fileInput = document.getElementById('portalFileInput');
  const browseBtn = document.getElementById('btnBrowseFile');
  const dropzonePrompt = document.getElementById('dropzonePrompt');
  const selectedFileInfo = document.getElementById('selectedFileInfo');
  const selectedFileName = document.getElementById('selectedFileName');
  const selectedFileSize = document.getElementById('selectedFileSize');
  const removeFileBtn = document.getElementById('btnRemoveSelectedFile');
  const progressContainer = document.getElementById('uploadProgressBarContainer');
  const progressBar = document.getElementById('uploadProgressBar');
  const progressPercent = document.getElementById('uploadProgressPercent');
  const tbody = document.getElementById('studentDocumentsTbody');
  const countBadge = document.getElementById('uploadedDocCount');

  if (!openBtn || !modal) return;

  function openModal() {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
    resetForm();
  }

  function resetForm() {
    if (form) form.reset();
    if (fileInput) fileInput.value = '';
    if (selectedFileInfo) selectedFileInfo.style.display = 'none';
    if (dropzonePrompt) dropzonePrompt.style.display = 'block';
    if (progressContainer) progressContainer.style.display = 'none';
    if (progressBar) progressBar.style.width = '0%';
  }

  openBtn.addEventListener('click', openModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  if (browseBtn && fileInput) {
    browseBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      fileInput.click();
    });
  }

  if (dropzone && fileInput) {
    dropzone.addEventListener('click', () => {
      fileInput.click();
    });

    ['dragenter', 'dragover'].forEach(event => {
      dropzone.addEventListener(event, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.add('dragover');
      });
    });

    ['dragleave', 'drop'].forEach(event => {
      dropzone.addEventListener(event, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.remove('dragover');
      });
    });

    dropzone.addEventListener('drop', (e) => {
      if (e.dataTransfer.files && e.dataTransfer.files[0]) {
        handleFileSelect(e.dataTransfer.files[0]);
      }
    });

    fileInput.addEventListener('change', () => {
      if (fileInput.files && fileInput.files[0]) {
        handleFileSelect(fileInput.files[0]);
      }
    });
  }

  function handleFileSelect(file) {
    if (selectedFileName) selectedFileName.textContent = file.name;
    if (selectedFileSize) {
      const sizeKb = (file.size / 1024).toFixed(1);
      selectedFileSize.textContent = sizeKb > 1024 ? `${(sizeKb / 1024).toFixed(2)} MB` : `${sizeKb} KB`;
    }
    if (dropzonePrompt) dropzonePrompt.style.display = 'none';
    if (selectedFileInfo) selectedFileInfo.style.display = 'flex';
  }

  if (removeFileBtn) {
    removeFileBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      if (fileInput) fileInput.value = '';
      if (selectedFileInfo) selectedFileInfo.style.display = 'none';
      if (dropzonePrompt) dropzonePrompt.style.display = 'block';
    });
  }

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const title = document.getElementById('docTitleInput')?.value || "Coursework Assignment";
      const category = document.getElementById('docCategorySelect')?.value || "Homework";
      const file = fileInput?.files?.[0];

      if (window.CP_PORTAL_USER) {
        if (!file) {
          window.notify?.error('Please choose a file to upload.');
          return;
        }
        if (progressContainer) progressContainer.style.display = 'block';
        if (progressBar) progressBar.style.width = '40%';
        if (progressPercent) progressPercent.textContent = '40%';

        try {
          const body = new FormData();
          body.append('title', title);
          body.append('category', category);
          body.append('file', file);
          await portalApi('/api/v1/portal/documents', { method: 'POST', body });
          if (progressBar) progressBar.style.width = '100%';
          if (progressPercent) progressPercent.textContent = '100%';
          await loadPortalDocumentsFromApi();
          closeModal();
          showPortalToast(`✓ Document "${title}" uploaded to secure portal storage.`);
        } catch (err) {
          window.notify?.error(err.message || 'Upload failed.');
          if (progressContainer) progressContainer.style.display = 'none';
        }
        return;
      }

      const fileName = selectedFileName?.textContent && selectedFileInfo.style.display !== 'none'
        ? selectedFileName.textContent
        : `${title.toLowerCase().replace(/[^a-z0-9]+/g, '_')}.pdf`;

      if (progressContainer) progressContainer.style.display = 'block';

      let progress = 0;
      const interval = setInterval(() => {
        progress += 20;
        if (progressBar) progressBar.style.width = `${progress}%`;
        if (progressPercent) progressPercent.textContent = `${progress}%`;

        if (progress >= 100) {
          clearInterval(interval);
          setTimeout(() => {
            if (tbody) {
              const tr = document.createElement('tr');
              tr.style.borderBottom = '1px solid #f1f5f9';
              tr.style.backgroundColor = '#f0fdf4';
              tr.innerHTML = `
                <td style="padding: 12px 16px; font-weight: 600;">
                  <span style="margin-right: 8px;">📑</span> ${fileName}
                  <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">Just now • Verified Upload</div>
                </td>
                <td style="padding: 12px 16px;"><span class="doc-pill-category">${category}</span></td>
                <td style="padding: 12px 16px; color: var(--text-muted);">Today</td>
                <td style="padding: 12px 16px;"><span class="status-badge-live badge-compliant">Pending Review</span></td>
                <td style="padding: 12px 16px; text-align: right;">
                  <button type="button" class="btn btn-sm btn-outline-blue view-doc-btn" data-doc-title="${title}" data-doc-file="${fileName}" data-doc-cat="${category}" data-doc-date="Today" data-doc-status="Pending Mentor Review">Preview</button>
                </td>
              `;
              tbody.insertBefore(tr, tbody.firstChild);

              setTimeout(() => {
                tr.style.transition = 'background-color 1s ease';
                tr.style.backgroundColor = 'transparent';
              }, 1200);

              const currentRows = tbody.querySelectorAll('tr').length;
              if (countBadge) countBadge.textContent = `${currentRows} Documents On File`;
            }

            closeModal();
            showPortalToast(`✓ Document "${fileName}" successfully uploaded and encrypted!`);
          }, 300);
        }
      }, 100);
    });
  }
}

/* --------------------------------------------------------------------------
   14. Document Preview Modal (Viewer)
   -------------------------------------------------------------------------- */
function initDocumentPreviewModal() {
  const modal = document.getElementById('documentPreviewModal');
  const closeBtn = document.getElementById('btnClosePreviewModal');
  const closeViewerBtn = document.getElementById('btnClosePreviewBtn');
  const downloadBtn = document.getElementById('btnDownloadMockDoc');

  if (!modal) return;

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (closeViewerBtn) closeViewerBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.view-doc-btn');
    if (!btn) return;

    const title = btn.getAttribute('data-doc-title') || "Coursework Document";
    const file = btn.getAttribute('data-doc-file') || "document.pdf";
    const category = btn.getAttribute('data-doc-cat') || "General";
    const date = btn.getAttribute('data-doc-date') || "Recent";
    const status = btn.getAttribute('data-doc-status') || "✓ Verified On File";

    const titleEl = document.getElementById('previewDocTitle');
    const mainTitleEl = document.getElementById('previewDocMainTitle');
    const metaEl = document.getElementById('previewDocMeta');
    const statusEl = document.getElementById('previewDocStatus');

    if (titleEl) titleEl.textContent = title;
    if (mainTitleEl) mainTitleEl.textContent = title;
    if (metaEl) metaEl.textContent = `File: ${file} • Category: ${category} • Date: ${date}`;
    if (statusEl) statusEl.textContent = status;

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  if (downloadBtn) {
    downloadBtn.addEventListener('click', () => {
      showPortalToast("📥 Download started for verified document file.");
    });
  }
}

/* --------------------------------------------------------------------------
   15. Log New Employment Application Modal (Requirement 4E)
   -------------------------------------------------------------------------- */
function initLogApplicationModal() {
  const openBtn = document.getElementById('btnOpenLogAppModal');
  const modal = document.getElementById('logApplicationModal');
  const closeBtn = document.getElementById('btnCloseLogAppModal');
  const cancelBtn = document.getElementById('btnCancelLogApp');
  const form = document.getElementById('logApplicationForm');
  const tbody = document.getElementById('employmentTbody');
  const appCountBadge = document.getElementById('appsCountBadge');

  if (!openBtn || !modal) return;

  function openModal() {
    const dateInput = document.getElementById('appDateInput');
    if (dateInput && !dateInput.value) {
      dateInput.value = new Date().toISOString().split('T')[0];
    }
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
    if (form) form.reset();
  }

  openBtn.addEventListener('click', openModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const employer = document.getElementById('appEmployerInput')?.value || 'Employer';
      const role = document.getElementById('appRoleInput')?.value || 'Position';
      const date = document.getElementById('appDateInput')?.value || new Date().toISOString().split('T')[0];
      const status = document.getElementById('appStatusSelect')?.value || 'Applied (Pending)';
      const contact = document.getElementById('appContactInput')?.value || 'Application submitted online';

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/employment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              employer,
              role_title: role,
              applied_on: date,
              status,
              contact_notes: contact,
            }),
          });
          if (tbody && json.data) {
            tbody.insertAdjacentHTML('afterbegin', employmentRowHtml(json.data));
            if (appCountBadge) appCountBadge.textContent = `${tbody.querySelectorAll('tr').length} Applications Logged`;
          }
          closeModal();
          showPortalToast(`✓ Application for "${employer}" logged.`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to log application.');
          return;
        }
      }

      if (tbody) {
        tbody.insertAdjacentHTML('afterbegin', employmentRowHtml({
          id: Date.now(), employer, roleTitle: role, appliedOn: date, status, contactNotes: contact,
        }));
        if (appCountBadge) appCountBadge.textContent = `${tbody.querySelectorAll('tr').length} Applications Logged`;
      }

      closeModal();
      showPortalToast(`✓ Application for "${employer}" successfully added to employment log!`);
    });
  }
}

/* --------------------------------------------------------------------------
   16. Coursework Updates & Multi-Student Bulk Enrollment Manager (Executive Director Update)
   -------------------------------------------------------------------------- */
function initCourseworkBulkManager() {
  const masterCheck = document.getElementById('masterStudentCheck');
  const studentChecks = document.querySelectorAll('.student-row-check');
  const selectedCountBadge = document.getElementById('selectedCountBadge');
  const bulkCourseSelect = document.getElementById('bulkCourseSelect');
  const bulkDueDateInput = document.getElementById('bulkDueDateInput');
  const btnExecuteBulkAssign = document.getElementById('btnExecuteBulkAssign');
  const quickDateBtns = document.querySelectorAll('.quick-date-btn');
  const btnSelectAll = document.getElementById('btnSelectAllStudents');
  const btnDeselectAll = document.getElementById('btnClearSelectedStudents');
  const singleAssignBtns = document.querySelectorAll('.single-assign-btn');
  const refreshBtn = document.getElementById('btnRefreshRoster');

  // Add Course Modal Elements
  const openAddCourseBtn = document.getElementById('btnOpenAddCourseModal');
  const addCourseModal = document.getElementById('addCourseModuleModal');
  const closeAddCourseBtn = document.getElementById('btnCloseAddCourseModal');
  const cancelAddCourseBtn = document.getElementById('btnCancelAddCourse');
  const addCourseForm = document.getElementById('addCourseModuleForm');

  // Set default due date: 7 days from today
  if (bulkDueDateInput && !bulkDueDateInput.value) {
    const nextWeek = new Date();
    nextWeek.setDate(nextWeek.getDate() + 7);
    bulkDueDateInput.value = nextWeek.toISOString().split('T')[0];
  }

  function updateSelectedCount() {
    const checked = document.querySelectorAll('.student-row-check:checked');
    const totalCount = studentChecks.length;
    if (selectedCountBadge) {
      selectedCountBadge.textContent = `${checked.length} Students Selected`;
      selectedCountBadge.style.background = checked.length > 0 ? '#dcfce7' : '#e2e8f0';
      selectedCountBadge.style.color = checked.length > 0 ? '#166534' : '#334155';
    }

    // Highlight selected rows
    studentChecks.forEach(chk => {
      const row = chk.closest('tr');
      if (row) {
        if (chk.checked) {
          row.classList.add('selected-row');
        } else {
          row.classList.remove('selected-row');
        }
      }
    });

    if (masterCheck) {
      masterCheck.checked = (checked.length === totalCount && totalCount > 0);
      masterCheck.indeterminate = (checked.length > 0 && checked.length < totalCount);
    }
  }

  if (masterCheck) {
    masterCheck.addEventListener('change', () => {
      studentChecks.forEach(chk => {
        chk.checked = masterCheck.checked;
      });
      updateSelectedCount();
    });
  }

  studentChecks.forEach(chk => {
    chk.addEventListener('change', updateSelectedCount);
  });

  if (btnSelectAll) {
    btnSelectAll.addEventListener('click', () => {
      studentChecks.forEach(chk => chk.checked = true);
      updateSelectedCount();
      showPortalToast("All 5 resident students selected for batch assignment.");
    });
  }

  if (btnDeselectAll) {
    btnDeselectAll.addEventListener('click', () => {
      studentChecks.forEach(chk => chk.checked = false);
      updateSelectedCount();
    });
  }

  // Quick Due Date buttons (+1 Week, +2 Weeks, +1 Month)
  quickDateBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const days = parseInt(btn.getAttribute('data-days') || "7", 10);
      const targetDate = new Date();
      targetDate.setDate(targetDate.getDate() + days);
      if (bulkDueDateInput) {
        bulkDueDateInput.value = targetDate.toISOString().split('T')[0];
      }
      showPortalToast(`Due date updated to +${days} days (${targetDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })})`);
    });
  });

  // Execute Bulk Assignment
  if (btnExecuteBulkAssign) {
    btnExecuteBulkAssign.addEventListener('click', async () => {
      const checkedRows = Array.from(document.querySelectorAll('.student-row-check:checked'));
      if (checkedRows.length === 0) {
        showPortalToast('⚠️ Please select at least one student from the roster using the checkboxes.');
        return;
      }

      const courseTitle = bulkCourseSelect ? bulkCourseSelect.value : 'Study Module';
      const rawDate = bulkDueDateInput ? bulkDueDateInput.value : '';
      let formattedDate = 'Upcoming';
      if (rawDate) {
        const parts = rawDate.split('-');
        if (parts.length === 3) {
          const dObj = new Date(parts[0], parts[1] - 1, parts[2]);
          formattedDate = dObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }
      }

      if (window.CP_PORTAL_USER) {
        try {
          await portalApi('/api/v1/portal/coursework/bulk-assign', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              course_title: courseTitle,
              due_on: rawDate || null,
              assign_all_students: checkedRows.length >= document.querySelectorAll('.student-row-check').length,
            }),
          });
        } catch (err) {
          window.notify?.error(err.message || 'Unable to bulk-assign coursework.');
          return;
        }
      }

      checkedRows.forEach((chk) => {
        const tr = chk.closest('tr');
        if (tr) {
          const titleEl = tr.querySelector('.student-course-title');
          const dueEl = tr.querySelector('.student-due-badge');
          const barEl = tr.querySelector('.student-progress-bar');
          const pctEl = tr.querySelector('.student-progress-pct');

          if (titleEl) titleEl.textContent = courseTitle;
          if (dueEl) {
            dueEl.textContent = `Due: ${formattedDate}`;
            dueEl.className = 'student-due-badge status-badge-live badge-compliant';
          }
          if (barEl && pctEl) {
            barEl.style.width = '15%';
            pctEl.textContent = '15%';
          }

          tr.style.transition = 'background-color 0.4s ease';
          tr.style.backgroundColor = '#bbf7d0';
          setTimeout(() => {
            tr.style.backgroundColor = '#f0fdf4';
          }, 600);
        }
      });

      showPortalToast(`✓ Batch Update Success: Assigned "${courseTitle}" to ${checkedRows.length} students with due date ${formattedDate}!`);
    });
  }

  // Single Row Assign Button
  singleAssignBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const studentId = btn.getAttribute('data-student-id');
      const studentName = btn.getAttribute('data-student-name') || "Student";
      studentChecks.forEach(chk => {
        chk.checked = (chk.getAttribute('data-student-id') === studentId);
      });
      updateSelectedCount();
      if (bulkCourseSelect) bulkCourseSelect.focus();
      showPortalToast(`Selected ${studentName}. Choose course & due date above, then click Assign.`);
    });
  });

  if (refreshBtn) {
    refreshBtn.addEventListener('click', () => {
      showPortalToast("Coursework roster synced with database.");
    });
  }

  // Add New Course Modal handler
  if (openAddCourseBtn && addCourseModal) {
    openAddCourseBtn.addEventListener('click', () => {
      addCourseModal.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
    const closeCourseModal = () => {
      addCourseModal.classList.remove('active');
      document.body.style.overflow = '';
      if (addCourseForm) addCourseForm.reset();
    };
    if (closeAddCourseBtn) closeAddCourseBtn.addEventListener('click', closeCourseModal);
    if (cancelAddCourseBtn) cancelAddCourseBtn.addEventListener('click', closeCourseModal);
    addCourseModal.addEventListener('click', (e) => {
      if (e.target === addCourseModal) closeCourseModal();
    });

    if (addCourseForm) {
      addCourseForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const title = document.getElementById('newCourseTitleInput')?.value || "New Course";
        const track = document.getElementById('newCourseTrackSelect')?.value || "General";
        const lessons = document.getElementById('newCourseLessonsInput')?.value || "10";

        // Add to dropdown
        if (bulkCourseSelect) {
          const opt = document.createElement('option');
          opt.value = title;
          opt.textContent = `${title} (${track})`;
          bulkCourseSelect.insertBefore(opt, bulkCourseSelect.firstChild);
          bulkCourseSelect.value = title;
        }

        closeCourseModal();
        showPortalToast(`✓ Course module "${title}" (${lessons} lessons) added to available curriculum!`);
      });
    }
  }
}

/* --------------------------------------------------------------------------
   17. User Profiles & Permissions Administration (Executive Director Update)
   -------------------------------------------------------------------------- */
function initUserPermissionsManager() {
  const tileCards = document.querySelectorAll('.profile-tile-card');
  const userRows = document.querySelectorAll('.user-row');
  const searchInput = document.getElementById('userDirectorySearch');
  const roleDropdown = document.getElementById('userRoleFilterDropdown');

  // Approval Workflow Elements
  const alertBox = document.getElementById('studentApprovalAlertBox');
  const btnApprove = document.getElementById('btnApproveStudentChange');
  const btnReject = document.getElementById('btnRejectStudentChange');
  const approvalStatusBadge = document.getElementById('pendingApprovalStatusBadge');
  const approvalDetails = document.getElementById('pendingApprovalDetails');
  const approvalActionGroup = document.getElementById('pendingApprovalActionGroup');

  // Permissions Modal Elements
  const editPermsModal = document.getElementById('editPermissionsModal');
  const closeEditPermsBtn = document.getElementById('btnCloseEditPermsModal');
  const cancelEditPermsBtn = document.getElementById('btnCancelEditPerms');
  const btnSaveUserPerms = document.getElementById('btnSaveUserPermissions');
  const permTargetUserName = document.getElementById('permTargetUserName');
  const permTargetUserRole = document.getElementById('permTargetUserRole');
  const mentorConsentNotice = document.getElementById('mentorConsentNotice');
  const permToggleConsent = document.getElementById('permToggleConsent');
  let activeTargetRow = null;

  // Create User Modal Elements
  const openCreateUserBtn = document.getElementById('btnOpenCreateUserModal');
  const createUserModal = document.getElementById('createUserModal');
  const closeCreateUserBtn = document.getElementById('btnCloseCreateUserModal');
  const cancelCreateUserBtn = document.getElementById('btnCancelCreateUser');
  const createUserForm = document.getElementById('createUserForm');
  const usersTbody = document.getElementById('userDirectoryTbody');

  // Filtering function
  let currentRoleFilter = "all";

  function applyFilters() {
    const query = (searchInput?.value || "").toLowerCase().trim();

    userRows.forEach(row => {
      const rowRole = row.getAttribute('data-role') || "";
      const rowName = (row.getAttribute('data-name') || "").toLowerCase();
      const rowText = row.textContent.toLowerCase();

      let matchesRole = (currentRoleFilter === "all" || rowRole.toLowerCase() === currentRoleFilter.toLowerCase());
      let matchesQuery = (!query || rowName.includes(query) || rowText.includes(query));

      row.style.display = (matchesRole && matchesQuery) ? '' : 'none';
    });
  }

  // Profile Tiles click
  tileCards.forEach(tile => {
    tile.addEventListener('click', () => {
      tileCards.forEach(t => t.classList.remove('active'));
      tile.classList.add('active');
      currentRoleFilter = tile.getAttribute('data-filter-role') || "all";
      if (roleDropdown) roleDropdown.value = currentRoleFilter;
      applyFilters();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }

  if (roleDropdown) {
    roleDropdown.addEventListener('change', () => {
      currentRoleFilter = roleDropdown.value;
      tileCards.forEach(t => {
        t.classList.toggle('active', t.getAttribute('data-filter-role') === currentRoleFilter);
      });
      applyFilters();
    });
  }

  // Approval Workflow: Approve / Reject student profile change
  if (btnApprove && alertBox) {
    btnApprove.addEventListener('click', () => {
      alertBox.classList.add('approved');
      if (approvalStatusBadge) {
        approvalStatusBadge.textContent = "✓ Approved by Director";
        approvalStatusBadge.className = "status-badge-live badge-compliant";
      }
      if (approvalDetails) {
        approvalDetails.innerHTML = `
          <strong style="color: #15803d;">Profile Change Approved & Verified:</strong> John David's workplace address & phone verified by Executive Director.<br>
          <span style="color: #166534; font-size: 0.8rem;">Status: Synchronized with Davis County GPS geofence routing and case manager files.</span>
        `;
      }
      if (approvalActionGroup) {
        approvalActionGroup.innerHTML = `
          <span style="font-size: 0.8125rem; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 6px 14px; border-radius: var(--radius-full);">
            ✓ Signed Off by Executive Director
          </span>
        `;
      }
      showPortalToast("✓ Student profile update approved by Director Executive Director. Synced to database & GPS safe zones.");
    });
  }

  if (btnReject && alertBox) {
    btnReject.addEventListener('click', () => {
      alertBox.style.background = "#fef2f2";
      alertBox.style.borderColor = "#f87171";
      alertBox.style.borderLeftColor = "#dc2626";
      if (approvalStatusBadge) {
        approvalStatusBadge.textContent = "✕ Rejected / Clarification Requested";
        approvalStatusBadge.className = "status-badge-live badge-alert-soft";
      }
      if (approvalActionGroup) {
        approvalActionGroup.innerHTML = `
          <span style="font-size: 0.8125rem; font-weight: 700; color: #dc2626; background: #fee2e2; padding: 6px 14px; border-radius: var(--radius-full);">
            ✕ Returned for Case Manager Review
          </span>
        `;
      }
      showPortalToast("✕ Student profile update rejected. Returned to case manager and resident for verification.");
    });
  }

  // Manage Permissions Modal Trigger
  function attachPermButtons() {
    const managePermBtns = document.querySelectorAll('.btn-manage-perms');
    managePermBtns.forEach(btn => {
      btn.onclick = () => {
        const user = btn.getAttribute('data-user') || "User";
        const role = btn.getAttribute('data-role') || "Role";
        activeTargetRow = btn.closest('tr');

        if (permTargetUserName) permTargetUserName.textContent = user;
        if (permTargetUserRole) permTargetUserRole.textContent = role;

        // If Mentor role, show mentor consent banner and check consent rule
        if (mentorConsentNotice && permToggleConsent) {
          if (role.toLowerCase().includes('mentor')) {
            mentorConsentNotice.style.display = 'block';
            permToggleConsent.checked = true;
          } else {
            mentorConsentNotice.style.display = 'none';
            permToggleConsent.checked = false;
          }
        }

        if (editPermsModal) {
          editPermsModal.classList.add('active');
          document.body.style.overflow = 'hidden';
        }
      };
    });
  }
  attachPermButtons();

  const closeEditModal = () => {
    if (editPermsModal) editPermsModal.classList.remove('active');
    document.body.style.overflow = '';
  };
  if (closeEditPermsBtn) closeEditPermsBtn.addEventListener('click', closeEditModal);
  if (cancelEditPermsBtn) cancelEditPermsBtn.addEventListener('click', closeEditModal);
  if (editPermsModal) {
    editPermsModal.addEventListener('click', (e) => {
      if (e.target === editPermsModal) closeEditModal();
    });
  }

  if (btnSaveUserPerms) {
    btnSaveUserPerms.addEventListener('click', () => {
      const user = permTargetUserName ? permTargetUserName.textContent : "User";
      if (activeTargetRow) {
        const permCell = activeTargetRow.querySelector('.user-perms-cell');
        if (permCell) {
          let tags = '';
          if (document.getElementById('permToggleCurriculum')?.checked) tags += '<span class="tag-perm">Curriculum (GSNL)</span> ';
          if (document.getElementById('permToggleCoursework')?.checked) tags += '<span class="tag-perm">Life Skills Courses</span> ';
          if (document.getElementById('permToggleEmployment')?.checked) tags += '<span class="tag-perm">Employment Tracking</span> ';
          if (document.getElementById('permToggleBudget')?.checked) tags += '<span class="tag-perm">Budget & Direct Deposit</span> ';
          if (document.getElementById('permToggleJournal')?.checked) tags += '<span class="tag-perm">Reflection Journal</span> ';
          if (document.getElementById('permToggleGPS')?.checked) tags += '<span class="tag-perm">GPS Curfew Radar</span> ';
          if (document.getElementById('permToggleUA')?.checked) tags += '<span class="tag-perm">Random UA Screening</span> ';
          if (document.getElementById('permToggleFamily')?.checked) tags += '<span class="tag-perm">Family & Support</span> ';
          if (document.getElementById('permToggleConsent')?.checked) tags += '<span class="tag-perm mentor-tag">Consented Only</span> ';
          permCell.innerHTML = tags || '<span class="tag-perm">Basic Access</span>';
        }
      }
      closeEditModal();
      showPortalToast(`✓ Permissions matrix successfully saved and re-synced for ${user}!`);
    });
  }

  // Create User Profile Modal
  if (openCreateUserBtn && createUserModal) {
    openCreateUserBtn.addEventListener('click', () => {
      createUserModal.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
    const closeCreateModal = () => {
      createUserModal.classList.remove('active');
      document.body.style.overflow = '';
      if (createUserForm) createUserForm.reset();
    };
    if (closeCreateUserBtn) closeCreateUserBtn.addEventListener('click', closeCreateModal);
    if (cancelCreateUserBtn) cancelCreateUserBtn.addEventListener('click', closeCreateModal);
    createUserModal.addEventListener('click', (e) => {
      if (e.target === createUserModal) closeCreateModal();
    });

    if (createUserForm) {
      createUserForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('newUserNameInput')?.value || "New User";
        const handle = document.getElementById('newUserHandleInput')?.value || "user";
        const email = document.getElementById('newUserEmailInput')?.value || "user@cleanpathways.org";
        const role = document.getElementById('newUserRoleSelect')?.value || "Student";
        const org = document.getElementById('newUserOrgInput')?.value || "Clean Pathways Kaysville";

        let roleBadgeColor = "#e0e7ff";
        let roleTextColor = "#4338ca";
        if (role === "Student") { roleBadgeColor = "#dcfce7"; roleTextColor = "#166534"; }
        else if (role === "Clinician") { roleBadgeColor = "#e0f2fe"; roleTextColor = "#0369a1"; }
        else if (role === "Probation") { roleBadgeColor = "#fee2e2"; roleTextColor = "#991b1b"; }
        else if (role === "Mentor") { roleBadgeColor = "#fef3c7"; roleTextColor = "#92400e"; }

        if (usersTbody) {
          const tr = document.createElement('tr');
          tr.className = "user-row";
          tr.setAttribute('data-role', role);
          tr.setAttribute('data-name', name);
          tr.style.borderBottom = '1px solid #f1f5f9';
          tr.style.backgroundColor = '#ecfdf5';
          tr.innerHTML = `
            <td style="padding: 12px 16px;">
              <div style="font-weight: 700; color: var(--color-primary);">${name}</div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">${email} • @${handle}</div>
            </td>
            <td style="padding: 12px 16px;">
              <span style="background: ${roleBadgeColor}; color: ${roleTextColor}; font-weight: 700; font-size: 0.75rem; padding: 3px 8px; border-radius: 4px;">${role}</span>
            </td>
            <td style="padding: 12px 16px;" class="user-perms-cell">
              <span class="tag-perm">Coursework</span>
              <span class="tag-perm">GPS Radar</span>
              <span class="tag-perm">UA Drug Screen</span>
            </td>
            <td style="padding: 12px 16px;">
              <span class="status-badge-live badge-compliant" style="font-size: 0.72rem;">${org}</span>
            </td>
            <td style="padding: 12px 16px; text-align: right;">
              <button type="button" class="btn btn-sm btn-outline-blue btn-manage-perms" data-user="${name}" data-role="${role}">⚙️ Permissions</button>
            </td>
          `;
          usersTbody.insertBefore(tr, usersTbody.firstChild);
          attachPermButtons();

          setTimeout(() => {
            tr.style.transition = 'background-color 1s ease';
            tr.style.backgroundColor = 'transparent';
          }, 1200);

          // Update count badge
          const countAll = document.getElementById('countAllUsers');
          if (countAll) countAll.textContent = (parseInt(countAll.textContent, 10) + 1).toString();
        }

        closeCreateModal();
        showPortalToast(`✓ User account created for "${name}" (${role}) with assigned permissions!`);
      });
    }
  }

  // Category Permission Selection & Approval Workflow (Executive Director Update)
  const openCatReqBtn = document.getElementById('btnOpenCategoryRequestModal');
  const catReqModal = document.getElementById('categoryRequestModal');
  const closeCatReqBtn = document.getElementById('btnCloseCategoryRequestModal');
  const cancelCatReqBtn = document.getElementById('btnCancelCategoryRequest');
  const catReqForm = document.getElementById('categoryRequestForm');
  const catApprovalAlertBox = document.getElementById('categoryApprovalAlertBox');
  const catApprovalStatusBadge = document.getElementById('catApprovalStatusBadge');
  const catApprovalDetails = document.getElementById('catApprovalDetails');
  const catApprovalActionGroup = document.getElementById('catApprovalActionGroup');

  if (openCatReqBtn && catReqModal) {
    openCatReqBtn.addEventListener('click', () => {
      catReqModal.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
    const closeCatModal = () => {
      catReqModal.classList.remove('active');
      document.body.style.overflow = '';
    };
    if (closeCatReqBtn) closeCatReqBtn.addEventListener('click', closeCatModal);
    if (cancelCatReqBtn) cancelCatReqBtn.addEventListener('click', closeCatModal);
    catReqModal.addEventListener('click', (e) => {
      if (e.target === catReqModal) closeCatModal();
    });

    if (catReqForm) {
      catReqForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const resident = document.getElementById('reqTargetResidentSelect')?.value || "John David (Phase 2)";
        const submitter = document.getElementById('reqSubmitterRoleSelect')?.value || "Case Manager";
        const notes = document.getElementById('reqCatNotes')?.value || "Requested update.";
        
        let selectedCats = [];
        if (document.getElementById('reqCatCurriculum')?.checked) selectedCats.push("Curriculum (GSNL)");
        if (document.getElementById('reqCatCoursework')?.checked) selectedCats.push("Life Skills");
        if (document.getElementById('reqCatEmployment')?.checked) selectedCats.push("Employment");
        if (document.getElementById('reqCatBudget')?.checked) selectedCats.push("Budget & Direct Deposit");
        if (document.getElementById('reqCatJournal')?.checked) selectedCats.push("Reflection Journal");
        if (document.getElementById('reqCatGPS')?.checked) selectedCats.push("GPS Curfew");
        if (document.getElementById('reqCatUA')?.checked) selectedCats.push("UA Screening");
        if (document.getElementById('reqCatFamily')?.checked) selectedCats.push("Family & Support");

        if (catApprovalAlertBox) {
          catApprovalAlertBox.style.display = 'flex';
          catApprovalAlertBox.style.background = '#eff6ff';
          catApprovalAlertBox.style.borderLeftColor = '#2563eb';
          if (catApprovalStatusBadge) {
            catApprovalStatusBadge.textContent = "Awaiting Director Approval";
            catApprovalStatusBadge.className = "status-badge-live badge-alert-soft";
            catApprovalStatusBadge.style.background = "#dbeafe";
            catApprovalStatusBadge.style.color = "#1e40af";
          }
          if (catApprovalDetails) {
            catApprovalDetails.innerHTML = `
              <strong>Submitted by:</strong> ${submitter} for <strong>${resident}</strong>.<br>
              <strong>Selected Categories:</strong> ${selectedCats.map(c => `<span class="tag-perm" style="background: #bfdbfe; color: #1e3a8a;">${c}</span>`).join(' ')}<br>
              <em>Note: "${notes}" — Awaiting Director Executive Director sign-off.</em>
            `;
          }
          if (catApprovalActionGroup) {
            catApprovalActionGroup.innerHTML = `
              <button type="button" class="btn btn-sm btn-outline-blue" id="btnRejectCategoryChange" style="border-color: #dc2626; color: #dc2626;">
                ✕ Reject
              </button>
              <button type="button" class="btn btn-sm btn-accent" id="btnApproveCategoryChange">
                ✓ Authorize & Approve
              </button>
            `;
            attachCatApprovalEvents();
          }
        }

        closeCatModal();
        showPortalToast("✓ Category permissions submitted for Director Executive Director's approval!");
      });
    }
  }

  function attachCatApprovalEvents() {
    const approveBtn = document.getElementById('btnApproveCategoryChange');
    const rejectBtn = document.getElementById('btnRejectCategoryChange');

    if (approveBtn && catApprovalAlertBox) {
      approveBtn.onclick = () => {
        catApprovalAlertBox.style.background = '#f0fdf4';
        catApprovalAlertBox.style.borderLeftColor = '#16a34a';
        if (catApprovalStatusBadge) {
          catApprovalStatusBadge.textContent = "✓ Approved by Director";
          catApprovalStatusBadge.className = "status-badge-live badge-compliant";
          catApprovalStatusBadge.style.background = "#dcfce7";
          catApprovalStatusBadge.style.color = "#166534";
        }
        if (catApprovalActionGroup) {
          catApprovalActionGroup.innerHTML = `
            <span style="font-size: 0.8125rem; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 6px 14px; border-radius: var(--radius-full);">
              ✓ Signed Off by Executive Director
            </span>
          `;
        }
        showPortalToast("✓ Category selections authorized and committed by Director Executive Director!");
      };
    }

    if (rejectBtn && catApprovalAlertBox) {
      rejectBtn.onclick = () => {
        catApprovalAlertBox.style.background = '#fef2f2';
        catApprovalAlertBox.style.borderLeftColor = '#dc2626';
        if (catApprovalStatusBadge) {
          catApprovalStatusBadge.textContent = "✕ Rejected / Modified";
          catApprovalStatusBadge.className = "status-badge-live badge-alert-soft";
          catApprovalStatusBadge.style.background = "#fee2e2";
          catApprovalStatusBadge.style.color = "#dc2626";
        }
        if (catApprovalActionGroup) {
          catApprovalActionGroup.innerHTML = `
            <span style="font-size: 0.8125rem; font-weight: 700; color: #dc2626; background: #fee2e2; padding: 6px 14px; border-radius: var(--radius-full);">
              ✕ Returned to Case Manager
            </span>
          `;
        }
        showPortalToast("✕ Category selection returned to case manager for revision.");
      };
    }
  }
  attachCatApprovalEvents();
}

/* --------------------------------------------------------------------------
   16. Security, Compliance & Audit Log Hub (Executive Director Security Architecture)
   -------------------------------------------------------------------------- */
function initSecurityComplianceHub() {
  let auditLogs = [];

  const tableBody = document.getElementById('auditLogTableBody');
  const searchInput = document.getElementById('auditSearchInput');
  const filterSelect = document.getElementById('auditEventFilterSelect');
  const btnExportCsv = document.getElementById('btnExportAuditLog');
  const btnRunSync = document.getElementById('btnTriggerAppSync');
  const offboardForm = document.getElementById('offboardStaffForm');
  const purgeForm = document.getElementById('residentPurgeForm');
  const resetForm = document.getElementById('securityPasswordResetForm');

  function renderAuditLogs() {
    if (!tableBody) return;
    const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
    const filter = filterSelect ? filterSelect.value : 'all';

    const filtered = auditLogs.filter((item) => {
      const matchQuery = !query
        || item.actor.toLowerCase().includes(query)
        || item.action.toLowerCase().includes(query)
        || item.resource.toLowerCase().includes(query)
        || item.ip.toLowerCase().includes(query);
      const matchFilter = (filter === 'all') || (item.category === filter);
      return matchQuery && matchFilter;
    });

    if (filtered.length === 0) {
      tableBody.innerHTML = `
        <tr>
          <td colspan="7" style="padding: 24px; text-align: center; color: var(--text-muted);">
            No audit records found matching your search criteria.
          </td>
        </tr>`;
      return;
    }

    tableBody.innerHTML = filtered.map((item) => `
      <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
        <td style="padding: 10px 14px; color: var(--text-muted); font-size: 0.75rem;">${escapePortalHtml(item.time)}</td>
        <td style="padding: 10px 14px; font-weight: 700; color: var(--color-primary);">${escapePortalHtml(item.actor)}</td>
        <td style="padding: 10px 14px;">
          <span style="background: #eef2ff; color: #4338ca; padding: 2px 7px; border-radius: 4px; font-size: 0.72rem; font-weight: 600;">${escapePortalHtml(item.role)}</span>
        </td>
        <td style="padding: 10px 14px; color: var(--text-body);">${escapePortalHtml(item.action)}</td>
        <td style="padding: 10px 14px;"><code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem;">${escapePortalHtml(item.resource)}</code></td>
        <td style="padding: 10px 14px; color: var(--text-muted); font-size: 0.75rem;">${escapePortalHtml(item.ip)}</td>
        <td style="padding: 10px 14px; text-align: right;">
          <span style="display: inline-block; background: ${item.statusColor || '#16a34a'}18; color: ${item.statusColor || '#16a34a'}; font-weight: 700; font-size: 0.72rem; padding: 3px 8px; border-radius: 4px;">
            ${escapePortalHtml(item.status)}
          </span>
        </td>
      </tr>
    `).join('');
  }

  async function loadAuditLogsFromApi() {
    if (!window.CP_PORTAL_USER) {
      renderAuditLogs();
      return;
    }
    try {
      const params = new URLSearchParams();
      if (searchInput?.value) params.set('q', searchInput.value.trim());
      if (filterSelect?.value && filterSelect.value !== 'all') params.set('category', filterSelect.value);
      const qs = params.toString() ? `?${params}` : '';
      const json = await portalApi(`/api/v1/portal/audit-logs${qs}`);
      auditLogs = json.data || [];
      renderAuditLogs();
    } catch (_) {
      renderAuditLogs();
    }
  }

  loadAuditLogsFromApi();

  if (searchInput) searchInput.addEventListener('input', () => loadAuditLogsFromApi());
  if (filterSelect) filterSelect.addEventListener('change', () => loadAuditLogsFromApi());

  if (btnExportCsv) {
    btnExportCsv.addEventListener('click', () => {
      let csvContent = 'data:text/csv;charset=utf-8,';
      csvContent += 'Timestamp,Actor,Role,Action,Resource,IP Address,Status\n';
      auditLogs.forEach((row) => {
        csvContent += `"${row.time}","${row.actor}","${row.role}","${String(row.action).replace(/"/g, '""')}","${row.resource}","${row.ip}","${row.status}"\n`;
      });
      const encodedUri = encodeURI(csvContent);
      const link = document.createElement('a');
      link.setAttribute('href', encodedUri);
      link.setAttribute('download', `Clean_Pathways_Security_Audit_Log_${new Date().toISOString().slice(0, 10)}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      showPortalToast('📥 Security audit log exported to CSV successfully!');
    });
  }

  if (btnRunSync) {
    btnRunSync.addEventListener('click', async () => {
      btnRunSync.disabled = true;
      btnRunSync.innerHTML = `<span>⏳</span> Syncing TLS 1.3...`;
      showPortalToast('🔄 Connecting to Clean Pathways mobile app endpoint...');

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/sync/bi-directional', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({}),
          });
          const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
          const lastSyncLabel = document.getElementById('appLastSyncTimestamp');
          if (lastSyncLabel) lastSyncLabel.textContent = `Last 2-way sync: Just now (${timestamp})`;
          await loadAuditLogsFromApi();
          showPortalToast(`✓ Sync complete — ${json.data?.acceptedCheckins || 0} check-in(s).`);
        } catch (err) {
          window.notify?.error(err.message || 'Sync failed.');
        } finally {
          btnRunSync.disabled = false;
          btnRunSync.innerHTML = `<span>🔄</span> Run 2-Way App Sync`;
        }
        return;
      }

      setTimeout(() => {
        const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        const lastSyncLabel = document.getElementById('appLastSyncTimestamp');
        if (lastSyncLabel) lastSyncLabel.textContent = `Last 2-way sync: Just now (${timestamp})`;
        btnRunSync.disabled = false;
        btnRunSync.innerHTML = `<span>🔄</span> Run 2-Way App Sync`;
        showPortalToast('✓ 2-Way App Synchronization Complete!');
      }, 1400);
    });
  }

  if (offboardForm) {
    offboardForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const userSelect = document.getElementById('offboardUserSelect');
      const reasonSelect = document.getElementById('offboardReasonSelect');
      const targetUser = userSelect.value;
      const reason = reasonSelect.value;
      if (!targetUser) return;
      if (!confirm(`Are you sure you want to immediately revoke all portal access for: ${targetUser}?`)) return;

      if (window.CP_PORTAL_USER) {
        try {
          await portalApi('/api/v1/portal/privacy/revoke-access', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email_or_label: targetUser, reason }),
          });
          const opt = userSelect.querySelector(`option[value="${targetUser}"]`);
          if (opt) opt.remove();
          userSelect.value = '';
          await loadAuditLogsFromApi();
          showPortalToast(`⛔ Access terminated for "${targetUser}".`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to revoke access.');
          return;
        }
      }

      const opt = userSelect.querySelector(`option[value="${targetUser}"]`);
      if (opt) opt.remove();
      userSelect.value = '';
      showPortalToast(`⛔ Access terminated for "${targetUser}".`);
    });
  }

  // Resident Record Purge (Right to be Forgotten)
  if (purgeForm) {
    purgeForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const purgeSelect = document.getElementById('purgeResidentSelect');
      const targetRecord = purgeSelect.value;
      if (!targetRecord) return;

      if (!confirm(`Confirm "Right to be Forgotten" anonymization for: ${targetRecord}?\n\nThis permanently removes phone, address, and name while preserving anonymized graduation metrics for grant audits.`)) {
        return;
      }

      if (window.CP_PORTAL_USER) {
        try {
          await portalApi('/api/v1/portal/privacy/anonymize', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email_or_label: targetRecord }),
          });
          await loadAuditLogsFromApi();
          showPortalToast(`✓ Anonymized PII for ${targetRecord}.`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to anonymize record.');
          return;
        }
      }

      await loadAuditLogsFromApi();
      // fallback demo path continues below for non-API mode
      const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      auditLogs.unshift({
        time: `Today at ${timestamp}`,
        actor: 'Executive Director',
        role: 'Director',
        action: `Anonymized PII for discharged resident: ${targetRecord} per Right to be Forgotten`,
        resource: 'DB /residents/anonymize',
        ip: '192.168.1.12 (Internal Secure)',
        category: 'Privacy',
        status: 'PII Purged',
        statusColor: '#9333ea',
      });
      renderAuditLogs();

      const opt = purgeSelect.querySelector(`option[value="${targetRecord}"]`);
      if (opt) opt.remove();
      purgeSelect.value = '';

      showPortalToast(`✓ PII permanently purged for "${targetRecord}". Aggregated non-profit metrics preserved.`);
    });
  }

  // Password Reset Dispatcher
  if (resetForm) {
    resetForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const emailInput = document.getElementById('resetTargetEmailInput');
      const email = emailInput.value.trim();
      if (!email) return;

      const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      auditLogs.unshift({
        time: `Today at ${timestamp}`,
        actor: "Security Gateway",
        role: "System Auth",
        action: `Dispatched single-use 15-minute encrypted reset token to: ${email}`,
        resource: "AUTH /api/v1/auth/reset-token",
        ip: "192.168.1.12 (Internal Secure)",
        category: "Auth",
        status: "Token Dispatched",
        statusColor: "#0284c7"
      });
      renderAuditLogs();

      emailInput.value = '';
      showPortalToast(`✉️ One-time 15-minute reset token sent to "${email}". Salted cryptographic hash verified.`);
    });
  }
}

/* --------------------------------------------------------------------------
   19. Family & Support Network Administration (Executive Director Update)
   -------------------------------------------------------------------------- */
function initFamilySupportManager() {
  const openBtn = document.getElementById('btnOpenAddSupportModal');
  const modal = document.getElementById('addFamilySupportModal');
  const closeBtn = document.getElementById('btnCloseAddSupportModal');
  const cancelBtn = document.getElementById('btnCancelAddSupport');
  const form = document.getElementById('addFamilySupportForm');
  const container = document.getElementById('familySupportCardsContainer');
  const counter = document.getElementById('countFamilyMembers');

  if (!openBtn || !modal) return;

  openBtn.addEventListener('click', () => {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  const closeModal = () => {
    modal.classList.remove('active');
    document.body.style.overflow = '';
    if (form) form.reset();
  };

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const firstName = document.getElementById('supportFirstNameInput')?.value.trim() || 'Support';
      const lastName = document.getElementById('supportLastNameInput')?.value.trim() || 'Contact';
      const role = document.getElementById('supportRoleSelect')?.value || 'Family Support';
      const dob = document.getElementById('supportDobInput')?.value || null;
      const phone = document.getElementById('supportPhoneInput')?.value.trim() || '(801) 555-0100';
      const schedule = document.getElementById('supportScheduleInput')?.value.trim() || 'Weekend Family Passes';
      const notes = document.getElementById('supportNotesInput')?.value.trim() || 'Approved family encouragement.';
      const nextAppt = document.getElementById('supportNextApptInput')?.value || null;
      const purpose = document.getElementById('supportNextApptPurposeInput')?.value.trim() || 'Family Visitation';
      const fullName = `${firstName} ${lastName}`;

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/family-support', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              first_name: firstName,
              last_name: lastName,
              role_label: role,
              date_of_birth: dob || null,
              phone,
              schedule_notes: schedule,
              notes,
              next_appointment_at: nextAppt ? String(nextAppt).slice(0, 10) : null,
              next_appointment_purpose: purpose,
            }),
          });
          if (container && json.data) {
            container.insertAdjacentHTML('afterbegin', familyCardHtml(json.data));
            if (counter) counter.textContent = String(container.querySelectorAll('[data-family-id]').length);
          }
          closeModal();
          showPortalToast(`✓ Added ${fullName} (${role}) to support network.`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to save support contact.');
          return;
        }
      }

      if (container) {
        container.insertAdjacentHTML('afterbegin', familyCardHtml({
          id: Date.now(),
          fullName,
          roleLabel: role,
          phone,
          scheduleNotes: schedule,
          notes,
        }));
        if (counter) counter.textContent = String(container.querySelectorAll('[data-family-id]').length);
      }

      closeModal();
      showPortalToast(`✓ Added ${fullName} (${role}) to John David's Family & Support record!`);
    });
  }
}

/* --------------------------------------------------------------------------
   Toast Notification Helper
   -------------------------------------------------------------------------- */
function showPortalToast(message) {
  let toast = document.querySelector('.portal-toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.className = 'portal-toast';
    document.body.appendChild(toast);
  }
  toast.innerHTML = `<span>💬</span> <div>${message}</div>`;
  toast.classList.add('show');

  setTimeout(() => {
    toast.classList.remove('show');
  }, 4000);
}


/* --------------------------------------------------------------------------
   21. Director Executive Recruitment & Hiring Status Toggles (16 Nov Document Priorities 2 & 3)
   -------------------------------------------------------------------------- */
function initAdminToggles() {
  const toggleBoard = document.getElementById('toggleAdminBoardRecruitment');
  const boardStatusText = document.getElementById('boardRecruitStatusText');
  const toggleHiring = document.getElementById('toggleAdminHiringStatus');
  const hiringStatusText = document.getElementById('hiringStatusText');
  const canManageSiteSettings = !!(window.CP_PORTAL_USER && window.CP_PORTAL_USER.canManageSiteSettings);

  if (!canManageSiteSettings) {
    [toggleBoard, toggleHiring].forEach((el) => {
      if (el) {
        el.disabled = true;
        el.title = 'Only a signed-in Executive Director can change this setting.';
      }
    });
  }

  async function loadSiteStatusIntoToggles() {
    try {
      const res = await fetch('/api/v1/public/site-status', { headers: { Accept: 'application/json' } });
      if (!res.ok) return { boardRecruiting: 'open', hiringStatus: 'not_hiring' };
      const payload = await res.json();
      return payload.data || { boardRecruiting: 'open', hiringStatus: 'not_hiring' };
    } catch (err) {
      return { boardRecruiting: 'open', hiringStatus: 'not_hiring' };
    }
  }

  async function saveSiteSettings(partial) {
    const res = await fetch('/api/v1/admin/site-settings', {
      method: 'PATCH',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        'X-Requested-With': 'XMLHttpRequest',
      },
      credentials: 'same-origin',
      body: JSON.stringify(partial),
    });
    if (!res.ok) {
      const data = await res.json().catch(() => ({}));
      if (res.status === 401) {
        throw new Error('Please sign in again to update site settings.');
      }
      if (res.status === 403) {
        throw new Error(data.message || 'Only the Executive Director can update site settings.');
      }
      throw new Error(data.message || 'Unable to save site settings.');
    }
    return res.json();
  }

  loadSiteStatusIntoToggles().then((status) => {
    if (toggleBoard) {
      toggleBoard.checked = (status.boardRecruiting || 'open') === 'open';
      if (boardStatusText) {
        boardStatusText.innerHTML = toggleBoard.checked
          ? 'Currently: <strong style="color: #16a34a;">OPEN</strong> (Public "Join Our Board – Apply Now" button visible)'
          : 'Currently: <strong style="color: #dc2626;">CLOSED</strong> (Public button hidden, recruitment closed)';
      }

      toggleBoard.addEventListener('change', async () => {
        const isRecruiting = toggleBoard.checked;
        try {
          await saveSiteSettings({ board_recruiting: isRecruiting ? 'open' : 'closed' });
          if (boardStatusText) {
            boardStatusText.innerHTML = isRecruiting
              ? 'Currently: <strong style="color: #16a34a;">OPEN</strong> (Public "Join Our Board – Apply Now" button visible)'
              : 'Currently: <strong style="color: #dc2626;">CLOSED</strong> (Public button hidden, recruitment closed)';
          }
          showPortalToast(isRecruiting
            ? '🏛️ Board Member Recruitment is now OPEN. Public cards & application live on website.'
            : '🔒 Board Member Recruitment is now CLOSED. Public recruitment buttons hidden.');
        } catch (err) {
          toggleBoard.checked = !isRecruiting;
          showPortalToast(err.message || 'Failed to update board recruitment setting.');
        }
      });
    }

    if (toggleHiring) {
      toggleHiring.checked = (status.hiringStatus || 'not_hiring') === 'actively_hiring';
      if (hiringStatusText) {
        hiringStatusText.innerHTML = toggleHiring.checked
          ? 'Currently: <strong style="color: #16a34a;">ACTIVELY HIRING</strong> (Public banner: "We\'re Hiring – View Open Positions")'
          : 'Currently: <strong>GROWING OUR CAPACITY</strong> (Future expressions of interest)';
      }

      toggleHiring.addEventListener('change', async () => {
        const isHiring = toggleHiring.checked;
        try {
          await saveSiteSettings({ hiring_status: isHiring ? 'actively_hiring' : 'not_hiring' });
          if (hiringStatusText) {
            hiringStatusText.innerHTML = isHiring
              ? 'Currently: <strong style="color: #16a34a;">ACTIVELY HIRING</strong> (Public banner: "We\'re Hiring – View Open Positions")'
              : 'Currently: <strong>GROWING OUR CAPACITY</strong> (Future expressions of interest)';
          }
          showPortalToast(isHiring
            ? '💼 Hiring status set to ACTIVELY HIRING. Public "We\'re Hiring" badge active.'
            : '🌱 Hiring status set to GROWING OUR CAPACITY (Accepting future inquiries).');
        } catch (err) {
          toggleHiring.checked = !isHiring;
          showPortalToast(err.message || 'Failed to update hiring status.');
        }
      });
    }
  });
}

/* --------------------------------------------------------------------------
   22. Board of Directors Governance Portal (16 Nov Document Priority 1)
   -------------------------------------------------------------------------- */
function initBoardPortal() {
  const btnVoteYes = document.getElementById('btnVoteYes');
  const btnVoteNo = document.getElementById('btnVoteNo');
  const btnVoteAbstain = document.getElementById('btnVoteAbstain');
  const userVoteStatus = document.getElementById('userVoteStatus');
  const boardVotePendingBadge = document.getElementById('boardVotePendingBadge');
  const boardTallyText = document.getElementById('boardTallyText');
  const boardTallyBar = document.getElementById('boardTallyBar');

  const btnPacket = document.getElementById('btnDownloadBoardPacket');
  const btnZoom = document.getElementById('btnJoinRemoteMeeting');
  const btnApproveVan = document.getElementById('btnApproveVanExpenditure');
  const vanStatusBadge = document.getElementById('vanProposalStatusBadge');
  const vanActionGroup = document.getElementById('vanProposalActionGroup');

  if (btnVoteYes && userVoteStatus) {
    btnVoteYes.addEventListener('click', async () => {
      if (await castBoardVote('yes')) return;
      userVoteStatus.innerHTML = '<span style="color: #166534; font-weight: 700;">✓ You Voted: YES (In Favor)</span>';
      showPortalToast('🏛️ Ballot Recorded: YES on Resolution 2026-08');
    });
  }

  if (btnVoteNo && userVoteStatus) {
    btnVoteNo.addEventListener('click', async () => {
      if (await castBoardVote('no')) return;
      userVoteStatus.innerHTML = '<span style="color: #dc2626; font-weight: 700;">✕ You Voted: NO (Dissent)</span>';
      showPortalToast('🏛️ Ballot Recorded: NO on Resolution 2026-08');
    });
  }

  if (btnVoteAbstain && userVoteStatus) {
    btnVoteAbstain.addEventListener('click', async () => {
      if (await castBoardVote('abstain')) return;
      userVoteStatus.innerHTML = '<span style="color: #4b5563; font-weight: 700;">⚪ You Voted: ABSTAIN</span>';
      showPortalToast('🏛️ Ballot Recorded: ABSTAIN on Resolution 2026-08');
    });
  }

  if (btnPacket) {
    btnPacket.addEventListener('click', () => {
      window.notify?.info('Downloading Clean Pathways Q4 Official Board Packet (PDF):\n• Executive Director Report (Executive Director)\n• U.S. Bank Fiduciary Balance Sheets\n• Resolution 2026-08 (Facility Lease & Expansion)\n• Passenger Van Overhaul Bid & Specifications');
      showPortalToast('📥 Q4 Board Packet downloaded successfully.');
    });
  }

  if (btnZoom) {
    btnZoom.addEventListener('click', async () => {
      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/board/meetings/upcoming');
          const meeting = json.data;
          if (!meeting) {
            window.notify?.warning('No upcoming board meeting is scheduled.');
            return;
          }

          if (meeting.joinUrl) {
            window.notify?.success(`Opening ${meeting.videoProvider || 'video'} session: ${meeting.title}`);
            window.open(meeting.joinUrl, '_blank', 'noopener');
            showPortalToast('🎥 Joining board meeting…');
            return;
          }

          if (meeting.agoraChannel) {
            const appLine = meeting.agoraAppId
              ? `App ID: ${meeting.agoraAppId}`
              : `App ID hint: ${meeting.agoraAppIdHint || 'SET_AGORA_APP_ID'}`;
            window.notify?.info(
              `Agora ${meeting.agoraReady ? 'ready' : 'stub'} for "${meeting.title}".\nChannel: ${meeting.agoraChannel}\n${appLine}\n${meeting.note || ''}`
            );
            showPortalToast(meeting.agoraReady
              ? '📡 Agora configured — token endpoint available.'
              : '📡 Agora channel reserved (set AGORA_APP_ID for live SDK).');
            return;
          }

          window.notify?.warning('Meeting found but no join URL / Agora channel is configured.');
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to load board meeting.');
          return;
        }
      }

      window.notify?.info('Connecting to Clean Pathways Board Video Bridge (Zoom ID: 849-209-1100).\nSession Host: Pastor Robert Vance (Board Chair)\nAttendees: Executive Director Executive Director, Treasurer Linda Myers, CPA.');
      showPortalToast('🎥 Joining remote Board of Directors session...');
    });
  }

  if (btnApproveVan) {
    btnApproveVan.addEventListener('click', () => {
      if (vanStatusBadge) {
        vanStatusBadge.style.background = '#dcfce7';
        vanStatusBadge.style.color = '#166534';
        vanStatusBadge.textContent = '✓ Approved by Board of Directors';
      }
      if (vanActionGroup) {
        vanActionGroup.innerHTML = '<div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-sm); padding: 8px 14px; color: #166534; font-weight: 600; font-size: 0.8125rem;">✓ Authorized by Pastor Robert Vance, Board Chair (Dec 03, 2026) — Routed to U.S. Bank Operating Account for ACH Disbursement to Les Schwab ($2,450.00).</div>';
      }
      showPortalToast('✓ Board authorized $2,450.00 expenditure for Passenger Van Service.');
    });
  }
}

/* --------------------------------------------------------------------------
   23. Organizational & Financial Administration Hub (16 Nov Document Priority 4)
   -------------------------------------------------------------------------- */
function initOrgFinanceHub() {
  // Vendor Modal
  const btnOpenVendor = document.getElementById('btnOpenNewVendorModal');
  const vendorModal = document.getElementById('newVendorModal');
  const btnCloseVendor = document.getElementById('btnCloseNewVendorModal');
  const btnCancelVendor = document.getElementById('btnCancelNewVendor');
  const vendorForm = document.getElementById('newVendorForm');
  const vendorTbody = document.getElementById('vendorDirectoryTbody');

  // Purchase Proposal Modal
  const btnOpenProposal = document.getElementById('btnOpenPurchaseProposalModal');
  const proposalModal = document.getElementById('purchaseProposalModal');
  const btnCloseProposal = document.getElementById('btnClosePurchaseProposalModal');
  const btnCancelProposal = document.getElementById('btnCancelPurchaseProposal');
  const proposalForm = document.getElementById('purchaseProposalForm');
  const proposalsContainer = document.getElementById('purchaseProposalsContainer');

  // Vendor Modal Triggers
  if (btnOpenVendor && vendorModal) {
    btnOpenVendor.addEventListener('click', () => {
      vendorModal.classList.add('active');
    });
  }
  const closeVendorModal = () => vendorModal && vendorModal.classList.remove('active');
  if (btnCloseVendor) btnCloseVendor.addEventListener('click', closeVendorModal);
  if (btnCancelVendor) btnCancelVendor.addEventListener('click', closeVendorModal);

  if (vendorForm) {
    vendorForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = document.getElementById('vendorNameInput')?.value.trim() || 'New Vendor';
      const category = document.getElementById('vendorCategorySelect')?.value || 'Facility Operations';
      const ein = document.getElementById('vendorEinInput')?.value.trim() || 'EIN: On File';
      const terms = document.getElementById('vendorTermsSelect')?.value || 'Net 30 ACH';
      const spend = document.getElementById('vendorSpendInput')?.value.trim() || '$500.00 / mo';

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/vendors', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              name,
              category,
              ein,
              payment_terms: terms,
              monthly_spend_label: spend,
            }),
          });
          if (vendorTbody && json.data) {
            vendorTbody.insertAdjacentHTML('afterbegin', vendorRowHtml(json.data));
          }
          closeVendorModal();
          vendorForm.reset();
          showPortalToast(`✓ Added ${name} to vendors directory.`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to save vendor.');
          return;
        }
      }

      if (vendorTbody) {
        vendorTbody.insertAdjacentHTML('afterbegin', vendorRowHtml({
          id: Date.now(), name, category, ein, paymentTerms: terms, monthlySpendLabel: spend, status: 'active',
        }));
      }

      closeVendorModal();
      vendorForm.reset();
      showPortalToast(`✓ Added ${name} to Authorized Payees & Vendors Directory.`);
    });
  }

  // Purchase Proposal Modal Triggers
  if (btnOpenProposal && proposalModal) {
    btnOpenProposal.addEventListener('click', () => {
      proposalModal.classList.add('active');
    });
  }
  const closeProposalModal = () => proposalModal && proposalModal.classList.remove('active');
  if (btnCloseProposal) btnCloseProposal.addEventListener('click', closeProposalModal);
  if (btnCancelProposal) btnCancelProposal.addEventListener('click', closeProposalModal);

  if (proposalForm) {
    proposalForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const title = document.getElementById('proposalTitleInput')?.value.trim() || 'New Purchase Proposal';
      const rawAmount = parseFloat(document.getElementById('proposalAmountInput')?.value || '0');
      const formattedAmount = isNaN(rawAmount) ? '0.00' : rawAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      const fund = document.getElementById('proposalFundingSourceSelect')?.value || 'U.S. Bank Operating Checking';
      const vendor = document.getElementById('proposalVendorInput')?.value.trim() || 'Specified Vendor';
      const urgency = document.getElementById('proposalUrgencySelect')?.value || 'Standard';
      const justification = document.getElementById('proposalJustificationInput')?.value.trim() || 'Board review requested.';

      if (window.CP_PORTAL_USER) {
        try {
          const json = await portalApi('/api/v1/portal/purchase-proposals', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              title,
              amount: isNaN(rawAmount) ? 0 : rawAmount,
              funding_source: fund,
              vendor_name: vendor,
              urgency: String(urgency).toLowerCase(),
              justification,
            }),
          });
          if (proposalsContainer && json.data) {
            proposalsContainer.insertAdjacentHTML('afterbegin', proposalCardHtml(json.data));
          }
          closeProposalModal();
          proposalForm.reset();
          showPortalToast(`✓ Purchase proposal "$${formattedAmount} - ${title}" saved.`);
          return;
        } catch (err) {
          window.notify?.error(err.message || 'Unable to submit proposal.');
          return;
        }
      }

      if (proposalsContainer) {
        proposalsContainer.insertAdjacentHTML('afterbegin', proposalCardHtml({
          id: Date.now(),
          title,
          amount: rawAmount,
          fundingSource: fund,
          vendorName: vendor,
          urgency,
          justification,
          status: 'pending',
        }));
      }

      closeProposalModal();
      proposalForm.reset();
      showPortalToast(`✓ Purchase proposal "$${formattedAmount} - ${title}" submitted for Board review!`);
    });
  }
}
