<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account — Localnest</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/login.css" />
  <link rel="stylesheet" href="css/register.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>

  <div class="auth-page">
    <header class="auth-header">
      <a href="index.php?page=home" class="brand-logo">
        <img src="photos/localnest logo.svg" alt="Localnest Logo" width="32" height="32" />
        <span>localnest</span>
      </a>
      <a href="index.php?page=login" class="auth-header-link">Already have an account? Sign In</a>
    </header>

    <main class="auth-main">
      <div class="auth-card auth-card-wide">
        <h1 class="auth-title">Create Your Account</h1>
        <p class="auth-subtitle">Join Localnest as a Traveler, Homestay Host, or Local Tour Guide.</p>

        <?php if (!empty($errors)): ?>
          <div class="status-banner status-error">
            <?php foreach ($errors as $err): ?>
              <div><?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=register">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />

          <div class="form-group">
            <label for="full_name" class="form-label">Full Name</label>
            <input
              type="text"
              id="full_name"
              name="full_name"
              class="form-control"
              placeholder="e.g. MD. Akimul Islam"
              value="<?= htmlspecialchars($fullName) ?>"
              required
            />
          </div>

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
            <label for="role" class="form-label">Account Role</label>
            <select id="role" name="role" class="form-control">
              <option value="Traveler" <?= $role === 'Traveler' ? 'selected' : '' ?>>Traveler (Book stays &amp; custom tours)</option>
              <option value="Host" <?= $role === 'Host' ? 'selected' : '' ?>>Homestay Host (List properties &amp; manage bookings)</option>
              <option value="Guide" <?= $role === 'Guide' ? 'selected' : '' ?>>Local Tour Guide (Offer tours &amp; bid on requests)</option>
            </select>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="password" class="form-label">Password</label>
              <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Min. 8 characters"
                required
              />
            </div>

            <div class="form-group">
              <label for="confirm_password" class="form-label">Confirm Password</label>
              <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                class="form-control"
                placeholder="Repeat password"
                required
              />
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <p class="auth-footer-text">
          Already registered? <a href="index.php?page=login">Sign in here</a>
        </p>
      </div>
    </main>
  </div>

</body>
</html>
