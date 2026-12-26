<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In — Localnest</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/login.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>

  <div class="auth-page">
    <header class="auth-header">
      <a href="index.php?page=home" class="brand-logo">
        <img src="photos/localnest logo.svg" alt="Localnest Logo" width="32" height="32" />
        <span>localnest</span>
      </a>
      <a href="index.php?page=register" class="auth-header-link">Create an Account</a>
    </header>

    <main class="auth-main">
      <div class="auth-card">
        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Sign in to access your Localnest dashboard.</p>

        <?php if (isset($_GET['logged_out'])): ?>
          <div class="status-banner status-success">You have signed out.</div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
          <div class="status-banner status-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="status-banner status-error">
            <?php foreach ($errors as $err): ?>
              <div><?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />

          <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input
              type="email"
              id="email"
              name="email"
              class="form-control"
              placeholder="name@example.com"
              value="<?= htmlspecialchars($email) ?>"
              required
            />
          </div>

          <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input
              type="password"
              id="password"
              name="password"
              class="form-control"
              placeholder="Enter your password"
              required
            />
          </div>

          <div class="auth-options-row">
            <label class="checkbox-label">
              <input type="checkbox" name="remember" value="1" <?= $rememberMe ? 'checked' : '' ?> />
              <span>Remember my email</span>
            </label>
          </div>

          <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <p class="auth-footer-text">
          New to Localnest? <a href="index.php?page=register">Register here</a>
        </p>
      </div>
    </main>
  </div>

</body>
</html>
