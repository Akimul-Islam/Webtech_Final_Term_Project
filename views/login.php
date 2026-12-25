<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Localnest</title>
  <link rel="stylesheet" href="css/login.css" />
</head>
<body class="auth-page" data-page="login">

  <header class="auth-header">
    <a href="index.php?page=home" class="brand-logo">
      <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
      <span>localnest</span>
    </a>
    <a href="index.php?page=home" class="auth-header-link">Back to Home</a>
  </header>

  <main class="auth-main">
    <section class="auth-card" aria-labelledby="loginHeading">
      <h1 id="loginHeading" class="auth-title">Welcome Back</h1>
      <p class="auth-subtitle">Log in to access your dashboard</p>

      <?php if (!empty($errors)): ?>
        <div id="loginStatusBanner" class="status-banner status-error" role="alert" aria-live="polite">
          <?= htmlspecialchars(implode(' ', $errors)) ?>
        </div>
      <?php elseif (!empty($success) || isset($_GET['logged_out'])): ?>
        <div id="loginStatusBanner" class="status-banner status-success" role="status" aria-live="polite">
          <?= htmlspecialchars(!empty($success) ? $success : 'You have logged out safely.') ?>
        </div>
      <?php else: ?>
        <div id="loginStatusBanner" class="status-banner" role="status" aria-live="polite">
          Enter your email and password to access your dashboard.
        </div>
      <?php endif; ?>

      <form id="loginForm" method="POST" action="index.php?page=login" novalidate>
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>" />

        <div class="form-group">
          <label for="loginEmail" class="form-label">Email Address</label>
          <input
            type="email"
            id="loginEmail"
            name="email"
            class="form-control"
            value="<?= htmlspecialchars($email ?? '') ?>"
            placeholder="Enter your email address"
            required
          />
        </div>

        <div class="form-group">
          <label for="loginPassword" class="form-label">Password</label>
          <input
            type="password"
            id="loginPassword"
            name="password"
            class="form-control"
            placeholder="Enter your password"
            required
          />
        </div>

        <div class="auth-options-row">
          <label class="checkbox-label">
            <input type="checkbox" id="rememberMe" name="remember" <?= !empty($rememberMe) ? 'checked' : '' ?> />
            <span>Remember Me</span>
          </label>
          <a href="index.php?page=profile-settings" id="forgotPasswordLink">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Log In</button>
      </form>

      <p class="auth-footer-text">
        Don't have an account? <a href="index.php?page=register">Register here</a>
      </p>
    </section>
  </main>

  <script src="js/login.js"></script>
</body>
</html>
