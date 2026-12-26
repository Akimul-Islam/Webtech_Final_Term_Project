// Admin Dashboard - live commission breakdown preview on a ৳2,000 example booking

document.addEventListener('DOMContentLoaded', function () {
  var rateInput = document.getElementById('commissionRateInput');
  var feePreview = document.getElementById('exampleFeePreview');
  var netPreview = document.getElementById('exampleNetPreview');

  if (!rateInput) {
    return;
  }

  rateInput.addEventListener('input', function () {
    var rate = Math.min(50, Math.max(0, parseFloat(rateInput.value) || 0));
    var fee = (2000 * rate) / 100;
    var net = 2000 - fee;

    if (feePreview) {
      feePreview.textContent = '৳' + fee.toFixed(2);
    }
    if (netPreview) {
      netPreview.textContent = '৳' + net.toFixed(2);
    }
  });
});
