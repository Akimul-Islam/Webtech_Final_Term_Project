/**
 * Registration form script (js/register.js)
 * Submits directly to RegisterController.php for server-side PHP validation,
 * password_hash(PASSWORD_DEFAULT), and MySQL insertion.
 */
const regPasswordInput = document.getElementById('regPassword');
const regConfirmInput = document.getElementById('regConfirmPassword');
const regBanner = document.getElementById('registerStatusBanner');

function checkPasswordMatchHint() {
  if (!regPasswordInput || !regConfirmInput || !regBanner) return;
  if (regConfirmInput.value.length > 0 && regPasswordInput.value !== regConfirmInput.value) {
    regBanner.textContent = 'Passwords do not match yet.';
    regBanner.className = 'status-banner status-error';
  } else if (regBanner.textContent === 'Passwords do not match yet.') {
    regBanner.className = 'status-banner is-hidden';
  }
}

if (regPasswordInput && regConfirmInput) {
  regPasswordInput.addEventListener('input', checkPasswordMatchHint);
  regConfirmInput.addEventListener('input', checkPasswordMatchHint);
}
