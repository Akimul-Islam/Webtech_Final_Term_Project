const requestRows = document.querySelectorAll('#tourBidRequestsBody tr');
const bidTargetSummary = document.getElementById('bidTargetSummary');
const bidProposedPrice = document.getElementById('bidProposedPrice');
const bidProposedItinerary = document.getElementById('bidProposedItinerary');
const selectedTourRequestInput = document.getElementById('selectedTourRequestInput');
const submitTourBidForm = document.getElementById('submitTourBidForm');
const submittedBidsTableBody = document.getElementById('submittedBidsTableBody');
const submittedBidsCount = document.getElementById('submittedBidsCount');

function updateSubmittedBidsCounter() {
  if (!submittedBidsTableBody || !submittedBidsCount) return;
  const count = submittedBidsTableBody.querySelectorAll('tr').length;
  submittedBidsCount.textContent = count + (count === 1 ? ' active bid' : ' active bids');
}

function attachDeleteBidEvent(button) {
  button.addEventListener('click', function () {
    const row = button.closest('tr');
    if (row) {
      row.remove();
      updateSubmittedBidsCounter();
    }
  });
}

const deleteBidButtons = document.querySelectorAll('.btn-delete-bid');
for (let i = 0; i < deleteBidButtons.length; i++) {
  attachDeleteBidEvent(deleteBidButtons[i]);
}

for (let i = 0; i < requestRows.length; i++) {
  requestRows[i].addEventListener('click', function () {
    for (let j = 0; j < requestRows.length; j++) {
      requestRows[j].classList.remove('row-selected');
      requestRows[j].querySelector('input[type="radio"]').checked = false;
    }
    const row = requestRows[i];
    row.classList.add('row-selected');
    row.querySelector('input[type="radio"]').checked = true;

    const traveler = row.getAttribute('data-traveler');
    const destination = row.getAttribute('data-destination');
    const date = row.getAttribute('data-date');
    const group = row.getAttribute('data-group');

    bidTargetSummary.textContent =
      'For ' + traveler + ' · ' + destination + ' · ' + date + ' · ' + group;
    bidProposedPrice.value = row.getAttribute('data-price');
    bidProposedItinerary.value = row.getAttribute('data-itinerary');
    if (selectedTourRequestInput) {
      selectedTourRequestInput.value = traveler;
    }
  });
}

if (submitTourBidForm) {
  submitTourBidForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const priceValue = bidProposedPrice.value.trim();
    const itineraryValue = bidProposedItinerary.value.trim();

    if (priceValue === '' || itineraryValue === '') {
      alert('Please enter a proposed price and itinerary details.');
      return;
    }

    const selectedRow = document.querySelector('#tourBidRequestsBody tr.row-selected');
    const traveler = selectedRow ? selectedRow.getAttribute('data-traveler') : 'Traveler';
    const destination = selectedRow ? selectedRow.getAttribute('data-destination') : 'Bangladesh';
    const date = selectedRow ? selectedRow.getAttribute('data-date') : 'Upcoming';
    const formattedPrice = (parseFloat(priceValue) || 0).toFixed(2);

    if (submittedBidsTableBody) {
      const newBidRow = document.createElement('tr');
      newBidRow.innerHTML =
        '<td>' +
        '  <span class="cell-primary">' + traveler + '</span>' +
        '  <span class="cell-secondary">' + destination + ' &middot; ' + date + '</span>' +
        '</td>' +
        '<td class="fw-bold">৳' + formattedPrice + '</td>' +
        '<td><span class="badge badge-pending">Pending</span></td>' +
        '<td>' +
        '  <button type="button" class="btn btn-reject btn-delete-bid">Withdraw Bid</button>' +
        '</td>';

      submittedBidsTableBody.appendChild(newBidRow);
      attachDeleteBidEvent(newBidRow.querySelector('.btn-delete-bid'));
      updateSubmittedBidsCounter();
    }

    bidTargetSummary.textContent =
      'Bid of ৳' + formattedPrice + ' sent to ' + traveler + '!';
  });
}

const tourProgressFeedback = document.getElementById('tourProgressFeedback');
const updateStatusButtons = document.querySelectorAll('.btn-save-tour-status');

for (let i = 0; i < updateStatusButtons.length; i++) {
  updateStatusButtons[i].addEventListener('click', function () {
    const row = updateStatusButtons[i].closest('tr');
    const tourTitle = row.cells[0].textContent;
    const selectedStatus = row.querySelector('.tour-status-select').value;

    tourProgressFeedback.textContent =
      'Saved: "' + tourTitle + '" status updated to ' + selectedStatus + '.';
  });
}

const deleteTourButtons = document.querySelectorAll('.btn-delete-tour');
for (let i = 0; i < deleteTourButtons.length; i++) {
  deleteTourButtons[i].addEventListener('click', function () {
    const row = deleteTourButtons[i].closest('tr');
    if (row) {
      const tourTitle = row.cells[0].textContent;
      row.remove();
      tourProgressFeedback.textContent =
        'Deleted tour entry: "' + tourTitle + '".';
    }
  });
}

const tourPhotosInput = document.getElementById('tourPhotosInput');
const tourPhotosFileName = document.getElementById('tourPhotosFileName');
const tourismCertInput = document.getElementById('tourismCertInput');
const tourismCertFileName = document.getElementById('tourismCertFileName');

if (tourPhotosInput) {
  tourPhotosInput.addEventListener('change', function () {
    const count = tourPhotosInput.files.length;
    if (count === 1) {
      tourPhotosFileName.textContent = tourPhotosInput.files[0].name;
    } else if (count > 1) {
      tourPhotosFileName.textContent = count + ' files selected';
    }
  });
}

if (tourismCertInput) {
  tourismCertInput.addEventListener('change', function () {
    if (tourismCertInput.files.length > 0) {
      tourismCertFileName.textContent = tourismCertInput.files[0].name;
    }
  });
}

const portfolioForm = document.getElementById('guidePortfolioForm');
const portfolioSubmitHint = document.getElementById('portfolioSubmitHint');

if (portfolioForm) {
  portfolioForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const experience = document.getElementById('guideExperienceInput').value.trim();
    if (experience === '') {
      alert('Please describe your previous guiding experience.');
      return;
    }

    portfolioSubmitHint.textContent =
      'Portfolio validated and ready to submit to Admin via PHP.';
  });
}
