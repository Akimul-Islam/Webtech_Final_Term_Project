<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Account &amp; Profile Settings — Localnest</title>
  <link rel="stylesheet" href="css/profile-settings.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body data-page="profile">

  <div class="app-shell">
    <aside class="sidebar">
      <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-logo">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
          <span>localnest</span>
        </a>
      </div>

      <nav class="sidebar-nav" aria-label="Profile Sidebar Navigation">
        <a href="index.php?page=<?= htmlspecialchars($dashboardPage ?? 'traveler-dashboard') ?>" id="backToDashboardLink" class="sidebar-link">
          <i class="fa-solid fa-arrow-left"></i>
          <span>Back to Dashboard</span>
        </a>

        <a href="index.php?page=profile-settings" class="sidebar-link active">
          <i class="fa-regular fa-user"></i>
          <span>Profile Settings</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <a href="index.php?page=logout" id="logoutBtn" class="sidebar-link">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <div class="main-wrapper">
      <header class="topbar">
        <div class="topbar-title">Profile Settings</div>
        <div class="topbar-user">
          <span id="topbarUserName" class="topbar-user-name"><?= htmlspecialchars($user['full_name']) ?></span>
          <span id="topbarUserRole" class="badge badge-role">Role: <?= htmlspecialchars($user['role']) ?></span>
          <div id="topbarAvatar" class="avatar-circle">
            <?php if (!empty($user['profile_photo'])): ?>
              <img src="<?= htmlspecialchars($user['profile_photo']) ?>" alt="Profile Photo" class="avatar-img" />
            <?php else: ?>
              <?= htmlspecialchars($initials) ?>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <main class="dashboard-content">
        <div class="page-header">
          <h1 class="page-title">Account &amp; Profile Settings</h1>
          <p class="page-subtitle">
            Manage your personal information and keep your account secure.
          </p>
        </div>

        <div class="grid-2-col">
          <section class="card" aria-labelledby="manageProfileHeading">
            <div class="card-header">
              <div>
                <h2 id="manageProfileHeading" class="card-title">Manage Profile Information</h2>
                <p class="card-subtitle">Keep your profile and contact details up to date.</p>
              </div>
            </div>

            <?php if (!empty($profileErrors)): ?>
              <div id="profileStatusBanner" class="status-banner status-error" role="alert">
                <?= htmlspecialchars(implode(' ', $profileErrors)) ?>
              </div>
            <?php elseif (!empty($profileSuccess)): ?>
              <div id="profileStatusBanner" class="status-banner status-success" role="status">
                <?= htmlspecialchars($profileSuccess) ?>
              </div>
            <?php else: ?>
              <div id="profileStatusBanner" class="status-banner is-hidden" role="status"></div>
            <?php endif; ?>

            <form id="profileInfoForm" method="POST" action="index.php?page=profile-settings" enctype="multipart/form-data" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>" />
              <input type="hidden" name="form_type" value="profile_info" />
              <div class="photo-upload-row">
                <div id="profilePreviewAvatar" class="avatar-circle avatar-lg">
                  <?php if (!empty($user['profile_photo'])): ?>
                    <img src="<?= htmlspecialchars($user['profile_photo']) ?>" alt="Profile Photo" class="avatar-img" />
                  <?php else: ?>
                    <?= htmlspecialchars($initials) ?>
                  <?php endif; ?>
                </div>
                <div>
                  <div class="photo-upload-actions">
                    <label for="profilePhotoInput" class="btn btn-outline btn-upload-photo">
                      Upload New Photo
                    </label>
                    <input
                      type="file"
                      id="profilePhotoInput"
                      name="profile_photo"
                      accept="image/jpeg,image/png"
                      class="is-hidden"
                    />
                    <span id="profilePhotoFileName" class="file-input-name">
                      <?= !empty($user['profile_photo']) ? htmlspecialchars(basename($user['profile_photo'])) : 'No file chosen' ?>
                    </span>
                  </div>
                  <span class="form-hint form-hint-flush">JPG or PNG, up to 2 MB.</span>
                </div>
              </div>

              <div class="form-group">
                <label for="profileFullName" class="form-label">Full Name</label>
                <input
                  type="text"
                  id="profileFullName"
                  name="full_name"
                  class="form-control"
                  value="<?= htmlspecialchars($user['full_name']) ?>"
                  required
                />
              </div>

              <div class="form-group">
                <label for="profileEmail" class="form-label">Email Address</label>
                <input
                  type="email"
                  id="profileEmail"
                  name="email"
                  class="form-control"
                  value="<?= htmlspecialchars($user['email']) ?>"
                  required
                />
              </div>

              <div class="form-group form-group-last">
                <label for="profilePhone" class="form-label">Phone Number</label>
                <input
                  type="tel"
                  id="profilePhone"
                  name="phone"
                  class="form-control"
                  value="<?= htmlspecialchars($user['phone']) ?>"
                  required
                />
              </div>

              <button type="submit" class="btn btn-primary">Save Profile Changes</button>
            </form>
          </section>

          <section class="card" aria-labelledby="changePasswordHeading">
            <div class="card-header">
              <div>
                <h2 id="changePasswordHeading" class="card-title">Change / Reset Password</h2>
                <p class="card-subtitle">Choose a strong password to protect your account.</p>
              </div>
            </div>

            <?php if (!empty($passwordErrors)): ?>
              <div id="passwordStatusBanner" class="status-banner status-error" role="alert">
                <?= htmlspecialchars(implode(' ', $passwordErrors)) ?>
              </div>
            <?php elseif (!empty($passwordSuccess)): ?>
              <div id="passwordStatusBanner" class="status-banner status-success" role="status">
                <?= htmlspecialchars($passwordSuccess) ?>
              </div>
            <?php else: ?>
              <div id="passwordStatusBanner" class="status-banner is-hidden" role="status"></div>
            <?php endif; ?>

            <form id="changePasswordForm" method="POST" action="index.php?page=profile-settings" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>" />
              <input type="hidden" name="form_type" value="change_password" />
              <div class="form-group">
                <label for="currentPassword" class="form-label">Current Password</label>
                <input
                  type="password"
                  id="currentPassword"
                  name="current_password"
                  class="form-control"
                  placeholder="Enter your current password"
                  required
                />
              </div>

              <div class="form-group">
                <label for="newPassword" class="form-label">New Password</label>
                <input
                  type="password"
                  id="newPassword"
                  name="new_password"
                  class="form-control"
                  placeholder="Enter a new password"
                  required
                />
                <span class="form-hint">Use at least 8 characters.</span>
              </div>

              <div class="form-group form-group-last">
                <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                <input
                  type="password"
                  id="confirmNewPassword"
                  name="confirm_new_password"
                  class="form-control"
                  placeholder="Re-enter your new password"
                  required
                />
              </div>

              <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
          </section>
        </div>
      </main>
    </div>
  </div>

  <script src="js/profile-settings.js"></script>
</body>
</html>
