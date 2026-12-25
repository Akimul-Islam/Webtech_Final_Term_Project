/**
 * Admin Panel script (js/admin-dashboard.js)
 * 1. Live commission calculation preview as the Admin types a percentage.
 * 2. Clicking a dispute row navigates to that dispute's detail & saved chat view.
 * 3. Document preview helper for submissions without a direct uploaded file URL.
 */
const commissionInput = document.getElementById('commissionRateInput');
const previewText = document.getElementById('commissionPreviewText');

function calculateCommissionPreview() {
  if (!commissionInput || !previewText) return;
  const rate = parseFloat(commissionInput.value) || 0;
  const exampleBooking = 2000;

  const platformFee = (exampleBooking * rate) / 100;
  const netEarnings = exampleBooking - platformFee;

  previewText.textContent =
    'Example ৳2,000 Booking → Platform Fee: ৳' +
    platformFee +
    ' | Host/Guide Net Earnings: ৳' +
    netEarnings;
}

if (commissionInput) {
  commissionInput.addEventListener('input', calculateCommissionPreview);
}

const disputeRows = document.querySelectorAll('#disputesTableBody tr.row-clickable');
for (let i = 0; i < disputeRows.length; i++) {
  disputeRows[i].addEventListener('click', function (event) {
    // Do not hijack clicks on the Delete button form inside the row
    if (event.target.closest('form') || event.target.closest('button')) {
      return;
    }
    const disputeDbId = disputeRows[i].getAttribute('data-dispute-db-id');
    if (disputeDbId) {
      window.location.href = 'index.php?page=admin-dashboard&dispute_id=' + disputeDbId + '#disputesCard';
    }
  });
}

const previewLinks = document.querySelectorAll('.preview-doc-link[data-doc-summary]');
for (let i = 0; i < previewLinks.length; i++) {
  previewLinks[i].addEventListener('click', function (event) {
    const href = previewLinks[i].getAttribute('href');
    if (!href || href === '#') {
      event.preventDefault();
      const title = previewLinks[i].getAttribute('data-doc-title') || 'Submission Preview';
      const summary = previewLinks[i].getAttribute('data-doc-summary') || '';
      alert(title + '\n\n' + summary);
    }
  });
}
