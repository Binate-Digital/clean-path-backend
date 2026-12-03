/**
 * Clean Pathways — Donation System
 * Uses client PayPal hosted_button_id via Donate SDK.
 *
 * Allowed SDK params with hosted buttons:
 * hosted_button_id, amount, currency_code, no_recurring, item_name, ...
 *
 * PayPal rules:
 * - Prefilling `amount` forces one-time (recurring UI hidden).
 * - Monthly cannot be pre-selected; omit `amount` so Monthly tab stays available.
 */

document.addEventListener('DOMContentLoaded', () => {
  const tierBtns = document.querySelectorAll('#donateFormSection .tier-btn');
  const customInput = document.getElementById('customAmountInput');
  const recurringToggles = document.querySelectorAll('.toggle-option');
  const donationForm = document.getElementById('cleanPathwaysDonationForm');
  const summaryAmountElem = document.getElementById('summaryDonationAmount');
  const summaryFrequencyElem = document.getElementById('summaryDonationFrequency');
  const paypalDonateContainer = document.getElementById('paypal-donate-button-container');
  const paypalConfigEl = document.getElementById('paypalConfig');
  const paypalDirectBtn = document.getElementById('btnPaypalDirectLink');

  const PAYPAL_HOSTED_BUTTON_ID =
    paypalConfigEl?.dataset.hostedButtonId || '7W3J7GVEGRGTW';
  const PAYPAL_ITEM_NAME =
    paypalConfigEl?.dataset.itemName || 'Clean Pathways Donation';
  const PRESET_AMOUNTS = new Set(['5', '10', '20', '50', '100']);

  let currentAmount = 50;
  let isRecurring = document.querySelector('.toggle-option.active')?.getAttribute('data-type') === 'monthly';
  let paypalRenderTimer = null;

  function amountString() {
    return Number(currentAmount || 0).toFixed(2);
  }

  function buildDonateSdkOptions() {
    const options = {
      env: 'production',
      hosted_button_id: PAYPAL_HOSTED_BUTTON_ID,
      currency_code: 'USD',
      item_name: PAYPAL_ITEM_NAME,
      image: {
        src: 'https://www.paypalobjects.com/en_US/i/btn/btn_donateCC_LG.gif',
        title: 'PayPal - The safer, easier way to pay online!',
        alt: 'Donate with PayPal button',
      },
      onComplete: function () {
        window.location.href = '/testimonials4dc3?donation=success';
      },
    };

    if (isRecurring) {
      // Keep Monthly tab available on PayPal (do not pass amount / no_recurring).
      // Donor confirms the same amount on PayPal Monthly tab.
    } else {
      // Prefill one-time amount; hide recurring on PayPal.
      options.amount = amountString();
      options.no_recurring = '1';
    }

    return options;
  }

  function renderPaypalDonateButton() {
    if (!paypalDonateContainer || typeof PayPal === 'undefined' || !PayPal.Donation) {
      return;
    }

    paypalDonateContainer.innerHTML = '';
    PayPal.Donation.Button(buildDonateSdkOptions()).render('#paypal-donate-button-container');
  }

  function schedulePaypalRender() {
    if (!paypalDonateContainer) return;
    clearTimeout(paypalRenderTimer);
    paypalRenderTimer = setTimeout(renderPaypalDonateButton, 150);
  }

  function updateMonthlyHint() {
    const hint = document.getElementById('paypalMonthlyHint');
    if (!hint) return;
    if (isRecurring) {
      hint.style.display = 'block';
      hint.textContent = `Monthly selected: on PayPal choose the Monthly tab and enter $${amountString()} (hosted buttons cannot prefill both amount and monthly together).`;
    } else {
      hint.style.display = 'none';
    }
  }

  function selectAmount(amount) {
    const numeric = parseFloat(amount);
    if (!Number.isFinite(numeric) || numeric <= 0) return;

    currentAmount = numeric;
    const amountKey = String(Math.round(numeric));

    tierBtns.forEach((btn) => btn.classList.remove('selected'));

    if (!PRESET_AMOUNTS.has(amountKey)) {
      const customBtn = Array.from(tierBtns).find((btn) => btn.getAttribute('data-value') === 'custom');
      if (customBtn) customBtn.classList.add('selected');
      if (customInput) {
        customInput.style.display = 'block';
        customInput.value = String(Math.round(numeric));
      }
    } else {
      const match = Array.from(tierBtns).find((btn) => btn.getAttribute('data-value') === amountKey);
      if (match) match.classList.add('selected');
      if (customInput) {
        customInput.style.display = 'none';
        customInput.value = '';
      }
    }

    updateSummary();
  }

  tierBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const val = btn.getAttribute('data-value');

      if (val === 'custom') {
        tierBtns.forEach((b) => b.classList.remove('selected'));
        btn.classList.add('selected');
        if (customInput) {
          customInput.style.display = 'block';
          customInput.focus();
          currentAmount = parseFloat(customInput.value) || 0;
        }
        updateSummary();
        return;
      }

      selectAmount(val);
    });
  });

  if (customInput) {
    customInput.addEventListener('input', () => {
      currentAmount = parseFloat(customInput.value) || 0;
      updateSummary();
    });
  }

  recurringToggles.forEach((toggle) => {
    toggle.addEventListener('click', () => {
      recurringToggles.forEach((t) => t.classList.remove('active'));
      toggle.classList.add('active');
      isRecurring = toggle.getAttribute('data-type') === 'monthly';
      updateSummary();
    });
  });

  function updateSummary() {
    if (summaryAmountElem) {
      summaryAmountElem.textContent = `$${amountString()}`;
    }
    if (summaryFrequencyElem) {
      summaryFrequencyElem.textContent = isRecurring ? 'Monthly Recurring Donation' : 'One-Time Donation';
    }
    const amountInput = document.getElementById('donationAmountInput');
    const recurringInput = document.getElementById('donationRecurringInput');
    if (amountInput) amountInput.value = String(currentAmount);
    if (recurringInput) recurringInput.value = isRecurring ? '1' : '0';
    updateMonthlyHint();
    schedulePaypalRender();
  }

  const gatewayRadios = document.querySelectorAll('input[name="payment_gateway"]');
  const cardSection = document.getElementById('creditCardDetailsSection');
  const paypalSection = document.getElementById('paypalDetailsSection');
  const labelCard = document.getElementById('labelGatewayCard');
  const labelPaypal = document.getElementById('labelGatewayPaypal');
  const cardInputs = cardSection ? cardSection.querySelectorAll('input') : [];
  const submitBtn = donationForm ? donationForm.querySelector('button[type="submit"]') : null;

  function switchGateway(gateway) {
    if (gateway === 'card') {
      if (cardSection) cardSection.style.display = 'block';
      if (paypalSection) paypalSection.style.display = 'none';
      if (labelCard) {
        labelCard.style.borderColor = 'var(--color-primary)';
        labelCard.style.backgroundColor = 'var(--color-primary-subtle)';
      }
      if (labelPaypal) {
        labelPaypal.style.borderColor = 'var(--border-color)';
        labelPaypal.style.backgroundColor = '#fff';
      }
      cardInputs.forEach((input) => (input.required = true));
      if (submitBtn) submitBtn.innerHTML = 'Complete Secure 501(c)(3) Donation 🔒';
    } else {
      if (cardSection) cardSection.style.display = 'none';
      if (paypalSection) paypalSection.style.display = 'block';
      if (labelPaypal) {
        labelPaypal.style.borderColor = 'var(--color-primary)';
        labelPaypal.style.backgroundColor = 'var(--color-primary-subtle)';
      }
      if (labelCard) {
        labelCard.style.borderColor = 'var(--border-color)';
        labelCard.style.backgroundColor = '#fff';
      }
      cardInputs.forEach((input) => (input.required = false));
      if (submitBtn) submitBtn.innerHTML = 'Proceed to PayPal Secure Checkout 🅿️';
      schedulePaypalRender();
    }
  }

  switchGateway('paypal');

  gatewayRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
      switchGateway(radio.value);
    });
  });

  const cardNumInput = document.getElementById('cardNumberInput');
  const cardBrandIcon = document.getElementById('cardBrandIcon');
  if (cardNumInput) {
    cardNumInput.addEventListener('input', (e) => {
      let val = e.target.value.replace(/\D/g, '').substring(0, 16);
      let formatted = val.match(/.{1,4}/g)?.join(' ') || val;
      e.target.value = formatted;

      if (val.startsWith('4') && cardBrandIcon) cardBrandIcon.textContent = '💳 Visa';
      else if (val.startsWith('5') && cardBrandIcon) cardBrandIcon.textContent = '🟧 Mastercard';
      else if (val.startsWith('3') && cardBrandIcon) cardBrandIcon.textContent = '🟦 Amex';
      else if (val.startsWith('6') && cardBrandIcon) cardBrandIcon.textContent = '🟨 Discover';
      else if (cardBrandIcon) cardBrandIcon.textContent = '💳';
    });
  }

  const cardExpiryInput = document.getElementById('cardExpiryInput');
  if (cardExpiryInput) {
    cardExpiryInput.addEventListener('input', (e) => {
      let val = e.target.value.replace(/\D/g, '').substring(0, 4);
      if (val.length >= 2) {
        e.target.value = val.substring(0, 2) + ' / ' + val.substring(2);
      } else {
        e.target.value = val;
      }
    });
  }

  function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  }

  function openPaypalCheckout() {
    renderPaypalDonateButton();

    // Prefer clicking the hosted Donate SDK button (uses client hosted_button_id).
    setTimeout(() => {
      const sdkBtn = paypalDonateContainer?.querySelector('img, a, button');
      if (sdkBtn) {
        sdkBtn.click();
        return;
      }

      // Fallback: hosted donate URL with the same button id + amount when one-time.
      const url = new URL('https://www.paypal.com/donate/');
      url.searchParams.set('hosted_button_id', PAYPAL_HOSTED_BUTTON_ID);
      url.searchParams.set('currency_code', 'USD');
      url.searchParams.set('item_name', PAYPAL_ITEM_NAME);
      if (!isRecurring) {
        url.searchParams.set('amount', amountString());
        url.searchParams.set('no_recurring', '1');
      }
      window.location.href = url.toString();
    }, 250);
  }

  if (paypalDirectBtn) {
    paypalDirectBtn.addEventListener('click', (e) => {
      e.preventDefault();
      if (currentAmount < 5) {
        window.notify?.error('Please enter a minimum donation of $5.00.');
        return;
      }
      openPaypalCheckout();
    });
  }

  if (donationForm) {
    donationForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      updateSummary();

      if (currentAmount < 5) {
        window.notify?.error('Please enter a minimum donation of $5.00.');
        return;
      }

      const activeGateway = document.querySelector('input[name="payment_gateway"]:checked')?.value || 'paypal';
      const btn = donationForm.querySelector('button[type="submit"]');
      const originalText = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Processing Secure 501(c)(3) Gift...';
      }

      try {
        const response = await fetch(donationForm.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken(),
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(donationForm),
        });

        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
          const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Unable to process donation.');
          window.notify?.error(firstError);
          return;
        }

        if (data.donation) {
          sessionStorage.setItem('cp_last_donation', JSON.stringify({
            amount: data.donation.amount,
            isRecurring: data.donation.is_recurring,
            donorName: data.donation.donor_name,
            date: data.donation.date,
            receiptNo: data.donation.receipt_no,
          }));
        }

        window.notify?.success(data.message || 'Donation recorded successfully.');

        if (activeGateway === 'paypal') {
          openPaypalCheckout();
          return;
        }

        window.location.href = data.redirect || '/testimonials4dc3?donation=success';
      } catch (err) {
        window.notify?.error('Network error. Please try again.');
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalText;
        }
      }
    });
  }

  const params = new URLSearchParams(window.location.search);
  const amountParam = params.get('amount');
  if (amountParam) {
    selectAmount(amountParam);
  } else {
    updateSummary();
  }
});
