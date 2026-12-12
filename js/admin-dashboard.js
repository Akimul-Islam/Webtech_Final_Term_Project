const commissionForm = document.getElementById('commissionForm');
const commissionInput = document.getElementById('commissionRateInput');
const previewText = document.getElementById('commissionPreviewText');
const currentRateCaption = document.getElementById('currentRateCaption');

function calculateCommissionPreview() {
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

if (commissionForm) {
  commissionForm.addEventListener('submit', function (event) {
    event.preventDefault();
    calculateCommissionPreview();
    currentRateCaption.textContent =
      'Current rate: ' +
      commissionInput.value +
      '% · Applied to new bookings after the rate is updated.';
  });
}

const verificationsTableBody = document.getElementById('verificationsTableBody');
const pendingVerificationsCount = document.getElementById('pendingVerificationsCount');

function updatePendingVerificationsCounter() {
  if (!verificationsTableBody || !pendingVerificationsCount) return;
  const pendingCount = verificationsTableBody.querySelectorAll('.badge-pending').length;
  pendingVerificationsCount.textContent =
    pendingCount + (pendingCount === 1 ? ' pending submission' : ' pending submissions');
}

const approveButtons = document.querySelectorAll('.btn-verify-approve');
for (let i = 0; i < approveButtons.length; i++) {
  approveButtons[i].addEventListener('click', function () {
    const row = approveButtons[i].closest('tr');
    row.querySelector('.verification-status-cell').innerHTML =
      '<span class="badge badge-approved">Approved</span>';
    updatePendingVerificationsCounter();
  });
}

const rejectButtons = document.querySelectorAll('.btn-verify-reject');
for (let i = 0; i < rejectButtons.length; i++) {
  rejectButtons[i].addEventListener('click', function () {
    const row = rejectButtons[i].closest('tr');
    row.querySelector('.verification-status-cell').innerHTML =
      '<span class="badge badge-rejected">Rejected</span>';
    updatePendingVerificationsCounter();
  });
}

const deleteVerificationButtons = document.querySelectorAll('.btn-verify-delete');
for (let i = 0; i < deleteVerificationButtons.length; i++) {
  deleteVerificationButtons[i].addEventListener('click', function () {
    const row = deleteVerificationButtons[i].closest('tr');
    if (row) {
      row.remove();
      updatePendingVerificationsCounter();
    }
  });
}

const disputesTableBody = document.getElementById('disputesTableBody');
const activeDisputesCounter = document.getElementById('activeDisputesCounter');
const deleteDisputeButtons = document.querySelectorAll('.btn-delete-dispute');

function updateActiveDisputesCounter() {
  if (!disputesTableBody || !activeDisputesCounter) return;
  const count = disputesTableBody.querySelectorAll('tr').length;
  activeDisputesCounter.textContent =
    count + (count === 1 ? ' active dispute' : ' active disputes');
}

for (let i = 0; i < deleteDisputeButtons.length; i++) {
  deleteDisputeButtons[i].addEventListener('click', function () {
    const row = deleteDisputeButtons[i].closest('tr');
    if (row) {
      row.remove();
      updateActiveDisputesCounter();
    }
  });
}

const resolveTravelerBtn = document.getElementById('resolveTravelerBtn');
const resolveHostBtn = document.getElementById('resolveHostBtn');
const disputeStatusBadge = document.getElementById('detailDisputeStatusBadge');
const disputeResolutionNote = document.getElementById('disputeResolutionNote');

if (resolveTravelerBtn) {
  resolveTravelerBtn.addEventListener('click', function () {
    disputeStatusBadge.textContent = 'Resolved · Refunded';
    disputeStatusBadge.className = 'badge badge-approved';
    disputeResolutionNote.textContent =
      'Decision recorded: Resolved for Traveler (Refund).';
  });
}

if (resolveHostBtn) {
  resolveHostBtn.addEventListener('click', function () {
    disputeStatusBadge.textContent = 'Resolved · Payout';
    disputeStatusBadge.className = 'badge badge-approved';
    disputeResolutionNote.textContent =
      'Decision recorded: Resolved for Host/Guide (Payout).';
  });
}
