<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile &amp; Settings — Localnest</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/profile-settings.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>

  <div class="app-shell">
    <aside class="sidebar">
      <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-logo">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="32" height="32" />
          <span>localnest</span>
        </a>
      </div>

      <nav class="sidebar-nav">
        <a href="index.php?page=<?= htmlspecialchars($dashboardPage) ?>" class="sidebar-link">
          <i class="fa-solid fa-gauge"></i> My Dashboard
        </a>
        <a href="index.php?page=profile-settings" class="sidebar-link active">
          <i class="fa-solid fa-user-gear"></i> Profile &amp; Settings
        </a>
        <a href="index.php?page=home" class="sidebar-link">
          <i class="fa-solid fa-globe"></i> Public Homepage
        </a>
      </nav>

      <div class="sidebar-footer">
        <a href="index.php?page=logout" class="sidebar-link">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </div>
    </aside>

    <div class="main-wrapper">
      <header class="topbar">
        <span class="topbar-title">Account &amp; Profile Settings</span>
        <div class="topbar-user">
          <span class="badge badge-role"><?= htmlspecialchars($user['role']) ?></span>
          <span class="topbar-user-name"><?= htmlspecialchars($user['full_name']) ?></span>
          <span class="avatar-circle"><?= htmlspecialchars($initials) ?></span>
        </div>
      </header>

      <main class="dashboard-content">
        <div>
          <h1 class="page-title">Account Settings</h1>
          <p class="page-subtitle">Update your contact details or change your password.</p>
        </div>

        <div class="grid-2-col">
          <section class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Contact Information</h2>
                <p class="card-subtitle">Keep your name, email, and phone number up to date.</p>
              </div>
              <span class="avatar-circle"><?= htmlspecialchars($initials) ?></span>
            </div>

            <?php if ($profileSuccess !== ''): ?>
              <div class="status-banner status-success profile-card-banner"><?= htmlspecialchars($profileSuccess) ?></div>
            <?php endif; ?>

            <?php if (!empty($profileErrors)): ?>
              <div class="status-banner status-error profile-card-banner">
                <?php foreach ($profileErrors as $err): ?>
                  <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=profile-settings">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="profile_info" />

              <div class="form-group">
                <label for="full_name" class="form-label">Full Name</label>
                <input
                  type="text"
                  id="full_name"
                  name="full_name"
                  class="form-control"
                  value="<?= htmlspecialchars($user['full_name']) ?>"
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
                  value="<?= htmlspecialchars($user['email']) ?>"
                  required
                />
              </div>

              <div class="form-group">
                <label for="phone" class="form-label">Phone Number</label>
                <input
                  type="text"
                  id="phone"
                  name="phone"
                  class="form-control"
                  value="<?= htmlspecialchars($user['phone']) ?>"
                  required
                />
              </div>

              <button type="submit" class="btn btn-primary">Save Profile</button>
            </form>
          </section>

          <section class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Change Password</h2>
                <p class="card-subtitle">Use at least 8 characters for your new password.</p>
              </div>
            </div>

            <?php if ($passwordSuccess !== ''): ?>
              <div class="status-banner status-success profile-card-banner"><?= htmlspecialchars($passwordSuccess) ?></div>
            <?php endif; ?>

            <?php if (!empty($passwordErrors)): ?>
              <div class="status-banner status-error profile-card-banner">
                <?php foreach ($passwordErrors as $err): ?>
                  <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=profile-settings">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="change_password" />

              <div class="form-group">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" id="current_password" name="current_password" class="form-control" required />
              </div>

              <div class="form-group">
                <label for="new_password" class="form-label">New Password</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required />
              </div>

              <div class="form-group">
                <label for="confirm_new_password" class="form-label">Confirm New Password</label>
                <input type="password" id="confirm_new_password" name="confirm_new_password" class="form-control" required />
              </div>

              <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
          </section>
        </div>
      </main>
    </div>
  </div>

</body>
</html>
