/**
 * Clean Pathways — Main Global JavaScript
 * Handles:
 * - Mobile Navigation Drawer
 * - Safety Quick Escape Feature (Req 10)
 * - Emergency Decision Modal (Req 3A)
 * - YouVersion Daily Scripture Widget (Req 3C)
 */

document.addEventListener('DOMContentLoaded', () => {
  initMobileNav();
  initQuickEscape();
  initEmergencyModal();
  initScriptureWidget();
  initPublicStats().finally(() => initCounters());
  initPublicRecruitmentStatus();
  initScrollProgress();
  initFaqAccordion();
  initContactForm();
});

/* --------------------------------------------------------------------------
   1. Mobile Navigation
   -------------------------------------------------------------------------- */
function initMobileNav() {
  const toggleBtn = document.querySelector('.mobile-toggle');
  const navMenu = document.querySelector('.nav-menu');

  if (toggleBtn && navMenu) {
    toggleBtn.addEventListener('click', () => {
      const isActive = navMenu.classList.toggle('active');
      toggleBtn.setAttribute('aria-expanded', isActive);
      toggleBtn.innerHTML = isActive ? '✕' : '☰';
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!navMenu.contains(e.target) && !toggleBtn.contains(e.target) && navMenu.classList.contains('active')) {
        navMenu.classList.remove('active');
        toggleBtn.innerHTML = '☰';
        toggleBtn.setAttribute('aria-expanded', 'false');
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && navMenu.classList.contains('active')) {
        navMenu.classList.remove('active');
        toggleBtn.innerHTML = '☰';
        toggleBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }
}

/* --------------------------------------------------------------------------
   2. SAFETY FEATURE: Quick Escape / Quick Exit (Requirement 10)
   Instantly redirects to Google and replaces browser history so back button cannot return.
   -------------------------------------------------------------------------- */
function initQuickEscape() {
  const escapeBadges = document.querySelectorAll('.quick-escape-btn, .quick-escape-badge');

  escapeBadges.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      executeQuickEscape();
    });
  });

  // Emergency Hotkey: Press ESC twice rapidly to exit
  let lastEscTime = 0;
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const currentTime = new Date().getTime();
      if (currentTime - lastEscTime < 500) {
        executeQuickEscape();
      }
      lastEscTime = currentTime;
    }
  });
}

function executeQuickEscape() {
  // Replace current location in history with Google so Back button does not show recovery history
  window.location.replace('https://www.google.com/');
}

/* --------------------------------------------------------------------------
   3. Emergency Decision Prompt ("Do you need help now?") (Requirement 3A)
   -------------------------------------------------------------------------- */
function initEmergencyModal() {
  const modal = document.getElementById('emergencyCrisisModal');
  const triggerBtns = document.querySelectorAll('.trigger-emergency-modal');
  const closeBtns = document.querySelectorAll('.close-modal-btn');
  const yesBtn = document.getElementById('crisisAnswerYes');
  const noBtn = document.getElementById('crisisAnswerNo');
  const crisisLinesList = document.getElementById('crisisLinesList');

  if (!modal) return;

  triggerBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
      if (crisisLinesList) crisisLinesList.classList.remove('show');
    });
  });

  closeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      closeEmergencyModal();
    });
  });

  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeEmergencyModal();
    }
  });

  if (yesBtn) {
    yesBtn.addEventListener('click', () => {
      if (crisisLinesList) {
        crisisLinesList.classList.add('show');
      }
    });
  }

  if (noBtn) {
    noBtn.addEventListener('click', () => {
      window.location.href = 'apply38c5.html?intent=student';
    });
  }
}

function closeEmergencyModal() {
  const modal = document.getElementById('emergencyCrisisModal');
  if (modal) {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }
}

/* --------------------------------------------------------------------------
   4. YouVersion Scripture of the Day (Requirement 3C)
   Rotating daily inspirational biblical scriptures on hope, renewal, and freedom.
   -------------------------------------------------------------------------- */
const scriptureBank = [
  {
    verse: "Therefore, if anyone is in Christ, the new creation has come: The old has gone, the new is here!",
    ref: "2 Corinthians 5:17 (NIV)",
    link: "https://www.bible.com/bible/111/2CO.5.17.NIV"
  },
  {
    verse: "For I know the plans I have for you,” declares the Lord, “plans to prosper you and not to harm you, plans to give you hope and a future.",
    ref: "Jeremiah 29:11 (NIV)",
    link: "https://www.bible.com/bible/111/JER.29.11.NIV"
  },
  {
    verse: "I can do all this through him who gives me strength.",
    ref: "Philippians 4:13 (NIV)",
    link: "https://www.bible.com/bible/111/PHP.4.13.NIV"
  },
  {
    verse: "Come to me, all you who are weary and burdened, and I will give you rest.",
    ref: "Matthew 11:28 (NIV)",
    link: "https://www.bible.com/bible/111/MAT.11.28.NIV"
  },
  {
    verse: "He reached down from on high and took hold of me; he drew me out of deep waters.",
    ref: "Psalm 18:16 (NIV)",
    link: "https://www.bible.com/bible/111/PSA.18.16.NIV"
  }
];

function initScriptureWidget() {
  const textElem = document.getElementById('dailyScriptureVerse');
  const refElem = document.getElementById('dailyScriptureRef');
  const linkElem = document.getElementById('dailyScriptureLink');

  if (!textElem || !refElem) return;

  // Compute a deterministic day-of-year index so it updates once every 24 hours
  const now = new Date();
  const start = new Date(now.getFullYear(), 0, 0);
  const diff = now - start;
  const oneDay = 1000 * 60 * 60 * 24;
  const dayOfYear = Math.floor(diff / oneDay);
  const item = scriptureBank[dayOfYear % scriptureBank.length];

  textElem.textContent = `“${item.verse}”`;
  refElem.textContent = item.ref;
  if (linkElem) {
    linkElem.href = item.link;
  }

  // Setup copy scripture button
  const copyBtn = document.getElementById('btnCopyScripture');
  if (copyBtn) {
    copyBtn.addEventListener('click', () => {
      const fullText = `"${item.verse}" — ${item.ref}`;
      navigator.clipboard.writeText(fullText).then(() => {
        const originalText = copyBtn.innerHTML;
        copyBtn.innerHTML = '✓ Copied!';
        copyBtn.style.color = '#16a34a';
        setTimeout(() => {
          copyBtn.innerHTML = originalText;
          copyBtn.style.color = '';
        }, 2000);
      });
    });
  }
}

/* --------------------------------------------------------------------------
   5. Top Scroll Reading Progress Indicator
   -------------------------------------------------------------------------- */
function initScrollProgress() {
  const progressBar = document.querySelector('.scroll-progress-bar');
  if (!progressBar) return;

  window.addEventListener('scroll', () => {
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrollPercent = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    progressBar.style.width = `${scrollPercent}%`;
  }, { passive: true });
}

/* --------------------------------------------------------------------------
   6. Interactive FAQ Accordion
   -------------------------------------------------------------------------- */
function initFaqAccordion() {
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    if (question) {
      question.addEventListener('click', () => {
        const wasOpen = item.classList.contains('open');
        // Close others
        faqItems.forEach(i => i.classList.remove('open'));
        if (!wasOpen) {
          item.classList.add('open');
        }
      });
    }
  });
}

/* --------------------------------------------------------------------------
   7. Animated Stats Counters
   -------------------------------------------------------------------------- */
function initCounters() {
  const counterElements = document.querySelectorAll('.counter-val');
  if (counterElements.length === 0) return;

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const target = parseInt(el.getAttribute('data-target'), 10) || 0;
        const prefix = el.getAttribute('data-prefix') || '';
        const suffix = el.getAttribute('data-suffix') || '';
        let start = 0;
        const duration = 1200;
        const stepTime = 20;
        const totalSteps = duration / stepTime;
        const increment = target / totalSteps;

        const timer = setInterval(() => {
          start += increment;
          if (start >= target) {
            el.textContent = `${prefix}${target}${suffix}`;
            clearInterval(timer);
          } else {
            el.textContent = `${prefix}${Math.floor(start)}${suffix}`;
          }
        }, stepTime);

        obs.unobserve(el);
      }
    });
  }, { threshold: 0.3 });

  counterElements.forEach(el => observer.observe(el));
}

function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function initContactForm() {
  const contactForm = document.getElementById('contactSecureForm');
  if (!contactForm) return;

  contactForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const submitBtn = contactForm.querySelector('button[type="submit"]');
    const originalText = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Sending Secure Message...';
    }

    try {
      const response = await fetch(contactForm.action, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: new FormData(contactForm),
      });

      const data = await response.json().catch(() => ({}));
      if (!response.ok) {
        const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Unable to send message.');
        window.notify?.error(firstError);
        return;
      }

      const successMsg = document.getElementById('contactSuccessMsg');
      if (successMsg) {
        successMsg.style.display = 'block';
        successMsg.scrollIntoView({ behavior: 'smooth' });
      }
      contactForm.reset();
      window.notify?.success(data.message || 'Your message has been sent securely.');
    } catch (err) {
      window.notify?.error('Network error. Please try again.');
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    }
  });
}

/* --------------------------------------------------------------------------
   Public Recruitment & Employment Display Controls (API: /api/v1/public/site-status)
   -------------------------------------------------------------------------- */
async function fetchSiteStatus() {
  try {
    const res = await fetch('/api/v1/public/site-status', {
      headers: { Accept: 'application/json' },
    });
    if (!res.ok) throw new Error('site-status failed');
    const payload = await res.json();
    return payload.data || {};
  } catch (err) {
    // Safe fallback if API is temporarily unavailable.
    return {
      boardRecruiting: 'open',
      hiringStatus: 'not_hiring',
    };
  }
}

async function initPublicRecruitmentStatus() {
  const status = await fetchSiteStatus();
  const isBoardRecruiting = status.boardRecruiting !== 'closed';
  const boardCard = document.getElementById('boardRecruitmentPublicCard');

  if (boardCard) {
    boardCard.style.display = isBoardRecruiting ? 'flex' : 'none';
  }

  const isActivelyHiring = status.hiringStatus === 'actively_hiring';
  const empTitle = document.getElementById('employmentSectionTitle');
  const empText = document.getElementById('employmentSectionText');
  const empBtn = document.getElementById('employmentActionButton');

  if (empTitle && empText && empBtn) {
    if (isActivelyHiring) {
      empTitle.textContent = "We're Hiring – Open Positions Available";
      empText.textContent = "Clean Pathways is currently actively hiring dedicated professionals who feel called to support men rebuilding their lives through faith-based discipleship, casework, and facility management.";
      empBtn.textContent = "View Open Positions – Apply Now →";
      empBtn.className = "btn btn-accent";
    } else {
      empTitle.textContent = "Growing Our Capacity";
      empText.textContent = "Clean Pathways is continuing to grow. As our programs and community impact expand, future employment opportunities may become available. We welcome passion for Christ-centered recovery and community discipleship.";
      empBtn.textContent = "Express Future Interest / Submit Resume →";
      empBtn.className = "btn btn-outline-blue";
    }
  }
}

async function initPublicStats() {
  const counter = document.querySelector('.counter-val[data-target="71"], .counter-val[data-stat="legacyStudents"]');
  try {
    const res = await fetch('/api/v1/public/stats', { headers: { Accept: 'application/json' } });
    if (!res.ok) return;
    const payload = await res.json();
    const legacy = payload?.data?.legacyStudents;
    if (counter && typeof legacy === 'number') {
      counter.setAttribute('data-target', String(legacy));
    }
  } catch (err) {
    // Keep static HTML fallback.
  }
}
