/**
 * Clean Pathways — Donation thank-you + tax receipt (Module 2)
 */
(function () {
  function fillReceipt(data) {
    const nameEl = document.getElementById('receiptDonorName');
    const numberEl = document.getElementById('receiptNumber');
    const dateEl = document.getElementById('receiptDate');
    const amountEl = document.getElementById('receiptAmountDisplay');

    if (nameEl) nameEl.textContent = data.donorName || 'Valued Supporter';
    if (numberEl) numberEl.textContent = data.receiptNo || '—';
    if (dateEl) dateEl.textContent = data.date || new Date().toLocaleDateString();
    if (amountEl) {
      const amount = Number(data.amount || 0);
      amountEl.textContent = `$${amount.toFixed(2)}`;
    }
  }

  window.showReceiptModal = function showReceiptModal() {
    const modal = document.getElementById('taxReceiptModal');
    if (modal) modal.classList.add('active');
  };

  document.addEventListener('DOMContentLoaded', async () => {
    const banner = document.getElementById('postDonationBanner');
    const params = new URLSearchParams(window.location.search);
    const isSuccess = params.get('donation') === 'success';
    const receiptNo = params.get('receipt');

    let receiptData = null;

    if (receiptNo) {
      try {
        const res = await fetch(`/api/v1/public/donations/receipt/${encodeURIComponent(receiptNo)}`);
        const json = await res.json();
        if (res.ok && json.success) {
          receiptData = json.data;
          sessionStorage.setItem('cp_last_donation', JSON.stringify({
            amount: receiptData.amount,
            isRecurring: receiptData.isRecurring,
            donorName: receiptData.donorName,
            date: receiptData.date,
            receiptNo: receiptData.receiptNo,
          }));
        }
      } catch (_) {
        // Fall through to sessionStorage.
      }
    }

    if (!receiptData) {
      try {
        const raw = sessionStorage.getItem('cp_last_donation');
        if (raw) {
          const cached = JSON.parse(raw);
          receiptData = {
            donorName: cached.donorName,
            receiptNo: cached.receiptNo,
            date: cached.date,
            amount: cached.amount,
          };
        }
      } catch (_) {
        // ignore
      }
    }

    if (receiptData) {
      fillReceipt(receiptData);
    }

    if (banner && (isSuccess || receiptData)) {
      banner.style.display = 'block';
    }
  });
})();
