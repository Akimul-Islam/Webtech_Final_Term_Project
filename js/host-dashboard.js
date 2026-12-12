const addHomestayListingForm = document.getElementById('addHomestayListingForm');
const homestayPhotosInput = document.getElementById('homestayPhotosInput');
const homestayPhotosFileName = document.getElementById('homestayPhotosFileName');
const hostListingsTableBody = document.getElementById('hostListingsTableBody');
const hostListingCount = document.getElementById('hostListingCount');
const homestayListingFeedback = document.getElementById('homestayListingFeedback');
const seasonalListingSelect = document.getElementById('seasonalListingSelect');

function updateListingCounter() {
  if (!hostListingsTableBody || !hostListingCount) return;
  const count = hostListingsTableBody.querySelectorAll('tr').length;
  hostListingCount.textContent = count + (count === 1 ? ' listing' : ' listings');
}

function attachDeleteListingEvent(button) {
  button.addEventListener('click', function () {
    const row = button.closest('tr');
    if (row) {
      row.remove();
      updateListingCounter();
    }
  });
}

const deleteListingButtons = document.querySelectorAll('.btn-delete-listing');
for (let i = 0; i < deleteListingButtons.length; i++) {
  attachDeleteListingEvent(deleteListingButtons[i]);
}

if (homestayPhotosInput) {
  homestayPhotosInput.addEventListener('change', function () {
    const count = homestayPhotosInput.files.length;
    if (count === 0) {
      homestayPhotosFileName.textContent = 'No photos chosen';
    } else if (count === 1) {
      homestayPhotosFileName.textContent = homestayPhotosInput.files[0].name;
    } else {
      homestayPhotosFileName.textContent = count + ' photos selected';
    }
  });
}

if (addHomestayListingForm) {
  addHomestayListingForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const title = document.getElementById('homestayTitleInput').value.trim();
    const location = document.getElementById('homestayLocationInput').value.trim();
    const basePrice = document.getElementById('homestayBasePriceInput').value.trim();
    const description = document.getElementById('homestayDescInput').value.trim();
    const photoCount = homestayPhotosInput ? homestayPhotosInput.files.length : 0;

    if (title === '' || location === '' || basePrice === '' || description === '') {
      alert('Please fill in the homestay title, location, base price, and description.');
      return;
    }

    if (photoCount === 0) {
      alert('Please select at least one homestay place photo (JPG/PNG).');
      return;
    }

    const photoLabel = photoCount === 1 ? '1 photo · JPG' : photoCount + ' photos · JPG';

    const newRow = document.createElement('tr');
    newRow.innerHTML =
      '<td>' +
      '  <span class="cell-primary">' + title + '</span>' +
      '  <span class="cell-secondary">' + location + '</span>' +
      '</td>' +
      '<td>' +
      '  <span class="cell-primary">৳' + basePrice + '</span>' +
      '  <span class="cell-secondary">/ night</span>' +
      '</td>' +
      '<td>' +
      '  <span class="cell-secondary">' + photoLabel + '</span>' +
      '</td>' +
      '<td>' +
      '  <span class="badge badge-pending">Pending</span>' +
      '</td>' +
      '<td>' +
      '  <button type="button" class="btn btn-reject btn-delete-listing">Delete</button>' +
      '</td>';

    hostListingsTableBody.appendChild(newRow);
    attachDeleteListingEvent(newRow.querySelector('.btn-delete-listing'));
    updateListingCounter();

    if (seasonalListingSelect) {
      const option = document.createElement('option');
      option.value = title;
      option.textContent = title;
      seasonalListingSelect.appendChild(option);
    }

    homestayListingFeedback.textContent =
      'Submitted "' + title + '" with ' + photoCount + ' photo(s) for Admin verification.';
    addHomestayListingForm.reset();
    homestayPhotosFileName.textContent = 'No photos chosen';
  });
}

const seasonalForm = document.getElementById('seasonalPricingForm');
const rulesList = document.getElementById('seasonalRulesList');
const seasonalRuleCount = document.getElementById('seasonalRuleCount');

function updateRuleCounter() {
  if (!rulesList || !seasonalRuleCount) return;
  const count = rulesList.querySelectorAll('.seasonal-rule-item').length;
  seasonalRuleCount.textContent = count + (count === 1 ? ' rule' : ' rules');
}

function attachDeleteRuleEvent(button) {
  button.addEventListener('click', function () {
    const ruleItem = button.closest('.seasonal-rule-item');
    if (ruleItem) {
      ruleItem.remove();
      updateRuleCounter();
    }
  });
}

const deleteRuleButtons = document.querySelectorAll('.btn-delete-rule');
for (let i = 0; i < deleteRuleButtons.length; i++) {
  attachDeleteRuleEvent(deleteRuleButtons[i]);
}

if (seasonalForm) {
  seasonalForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const seasonType = document.getElementById('seasonTypeSelect').value;
    const price = document.getElementById('seasonalPriceInput').value.trim();
    const startDate = document.getElementById('seasonStartDate').value.trim();
    const endDate = document.getElementById('seasonEndDate').value.trim();

    if (price === '' || startDate === '' || endDate === '') {
      alert('Please enter the price, start date, and end date.');
      return;
    }

    const newRule = document.createElement('div');
    newRule.className = 'seasonal-rule-item';
    newRule.innerHTML =
      '<div>' +
      '  <div class="cell-primary rule-name">' + seasonType + '</div>' +
      '  <div class="cell-secondary">' + startDate + ' &ndash; ' + endDate + '</div>' +
      '</div>' +
      '<div class="rule-right-group">' +
      '  <div class="text-right">' +
      '    <div class="cell-primary rule-price">৳' + price + '</div>' +
      '    <div class="cell-secondary">/ night</div>' +
      '  </div>' +
      '  <button type="button" class="btn btn-reject btn-delete-rule">Delete</button>' +
      '</div>';

    rulesList.appendChild(newRule);
    attachDeleteRuleEvent(newRule.querySelector('.btn-delete-rule'));
    updateRuleCounter();
  });
}

const instantToggle = document.getElementById('instantBookingToggle');
const instantStateText = document.getElementById('instantBookingStateText');

if (instantToggle) {
  instantToggle.addEventListener('click', function () {
    const isOn = instantToggle.classList.toggle('active');
    instantStateText.textContent = isOn ? 'On' : 'Off';
  });
}

const acceptButtons = document.querySelectorAll('.btn-host-accept');
for (let i = 0; i < acceptButtons.length; i++) {
  acceptButtons[i].addEventListener('click', function () {
    const row = acceptButtons[i].closest('tr');
    row.querySelector('.request-status-cell').innerHTML =
      '<span class="badge badge-approved">Confirmed</span>';
  });
}

const rejectButtons = document.querySelectorAll('.btn-host-reject');
for (let i = 0; i < rejectButtons.length; i++) {
  rejectButtons[i].addEventListener('click', function () {
    const row = rejectButtons[i].closest('tr');
    row.querySelector('.request-status-cell').innerHTML =
      '<span class="badge badge-rejected">Rejected</span>';
  });
}
