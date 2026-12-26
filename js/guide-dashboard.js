// Guide Dashboard - fill bid target hidden input when clicking an open tour request row

document.addEventListener('DOMContentLoaded', function () {
  var rows = document.querySelectorAll('#tourBidRequestsBody .row-clickable');
  var requestIdInput = document.getElementById('selectedRequestIdInput');
  var priceInput = document.getElementById('bidProposedPrice');
  var summaryEl = document.getElementById('bidTargetSummary');

  rows.forEach(function (row) {
    row.addEventListener('click', function () {
      rows.forEach(function (r) {
        r.classList.remove('row-selected');
      });
      row.classList.add('row-selected');

      var radio = row.querySelector('input[type="radio"]');
      if (radio) {
        radio.checked = true;
      }
      if (requestIdInput) {
        requestIdInput.value = row.dataset.requestId || '';
      }
      if (priceInput && row.dataset.budget) {
        priceInput.value = row.dataset.budget;
      }
      if (summaryEl) {
        summaryEl.textContent = 'Bidding for ' + (row.dataset.traveler || '') + ' — ' + (row.dataset.destination || '');
      }
    });
  });
});
