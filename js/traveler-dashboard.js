// Traveler Dashboard - live group split cost calculator

document.addEventListener('DOMContentLoaded', function () {
  var homestaysInput = document.getElementById('homestaysTotalInput');
  var toursInput = document.getElementById('toursTotalInput');
  var participantsInput = document.getElementById('participantsInput');
  var totalTripEl = document.getElementById('totalTripCost');
  var perPersonEl = document.getElementById('perPersonCost');

  function updateSplitCost() {
    if (!homestaysInput || !toursInput || !participantsInput) {
      return;
    }
    var stays = Math.max(0, parseFloat(homestaysInput.value) || 0);
    var tours = Math.max(0, parseFloat(toursInput.value) || 0);
    var people = Math.max(1, parseInt(participantsInput.value, 10) || 1);
    var total = stays + tours;

    if (totalTripEl) {
      totalTripEl.textContent = '৳' + total.toFixed(2);
    }
    if (perPersonEl) {
      perPersonEl.textContent = '৳' + (total / people).toFixed(2);
    }
  }

  [homestaysInput, toursInput, participantsInput].forEach(function (input) {
    if (input) {
      input.addEventListener('input', updateSplitCost);
    }
  });
});
