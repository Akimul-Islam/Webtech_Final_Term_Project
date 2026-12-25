/**
 * Login form script (js/login.js)
 * Form submissions go directly to LoginController.php for server-side validation,
 * password_verify(), session regeneration, and "Remember Me" cookie handling.
 */
const loginEmailInput = document.getElementById('loginEmail');
const loginStatusBanner = document.getElementById('loginStatusBanner');

if (loginEmailInput && loginStatusBanner) {
  loginEmailInput.addEventListener('input', function () {
    if (loginStatusBanner.classList.contains('status-error')) {
      loginStatusBanner.classList.remove('status-error');
      loginStatusBanner.textContent = 'Enter your email and password to access your dashboard.';
    }
  });
}
