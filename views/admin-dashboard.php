<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel — Localnest</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/admin-dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>

  <div class="app-shell">
    <aside class="sidebar sidebar-dark">
      <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-logo brand-logo-light">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="32" height="32" />
          <span>localnest</span>
        </a>
      </div>

      <nav class="sidebar-nav">
        <a href="#commissionCard" class="sidebar-link active">
          <i class="fa-solid fa-percent"></i> Commission Rate
        </a>
        <a href="#verificationsCard" class="sidebar-link">
          <i class="fa-solid fa-shield-halved"></i> Verifications
        </a>
        <a href="#disputesCard" class="sidebar-link">
          <i class="fa-solid fa-scale-balanced"></i> Dispute Center
        </a>
        <a href="#activityLogCard" class="sidebar-link">
          <i class="fa-solid fa-file-lines"></i> Activity Log
        </a>
        <a href="index.php?page=home" class="sidebar-link">
          <i class="fa-solid fa-globe"></i> Public Homepage
        </a>
        <a href="index.php?page=profile-settings" class="sidebar-link">
          <i class="fa-solid fa-user-gear"></i> Profile &amp; Settings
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
        <span class="topbar-title">Platform Administration</span>
        <div class="topbar-user">
          <span class="badge badge-role">Admin</span>
          <span class="topbar-user-name"><?= htmlspecialchars($admin['full_name']) ?></span>
          <span class="avatar-circle"><?= htmlspecialchars($initials) ?></span>
        </div>
      </header>

      <main class="dashboard-content">
        <div>
          <h1 class="page-title">Admin Control Panel</h1>
          <p class="page-subtitle">Manage platform commission, verify Host and Guide submissions, resolve disputes, and audit system logs.</p>
        </div>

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

        <section id="commissionCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Platform Commission Rate</h2>
              <p class="card-subtitle">Applied automatically to confirmed Host earnings across the platform.</p>
            </div>
          </div>

          <div class="commission-grid">
            <form method="POST" action="index.php?page=admin-dashboard">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="update_commission" />

              <label for="commissionRateInput" class="form-label">Commission Percentage (0% – 50%)</label>
              <div class="commission-input-group">
                <input
                  type="number"
                  id="commissionRateInput"
                  name="commission_rate"
                  class="form-control"
                  min="0"
                  max="50"
                  step="0.5"
                  value="<?= htmlspecialchars((string) $commissionRate) ?>"
                  required
                />
                <button type="submit" class="btn btn-primary">Save Rate</button>
              </div>
            </form>

            <div class="commission-preview-box">
              <div class="commission-preview-label">Live Breakdown on a ৳2,000.00 Booking</div>
              <div class="commission-preview-value">
                Platform Fee: <span id="exampleFeePreview">৳<?= number_format($exampleFee, 2) ?></span>
                &nbsp;·&nbsp;
                Host Payout: <span id="exampleNetPreview">৳<?= number_format($exampleNet, 2) ?></span>
              </div>
            </div>
          </div>
        </section>

        <section id="verificationsCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Host Listing, Tour Package &amp; Guide Verification Queue</h2>
              <p class="card-subtitle">Approving a homestay or tour package publishes it directly to the public homepage.</p>
            </div>
            <span class="card-meta-right"><?= count($verifications) ?> item(s)</span>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Type</th>
                  <th>Submission</th>
                  <th>Submitted By</th>
                  <th>Document / Photo</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($verifications)): ?>
                  <tr>
                    <td colspan="6">No pending or reviewed verifications yet. Submissions from Hosts and Guides appear here.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($verifications as $ver): ?>
                    <?php
                      $vBadge = 'badge-pending';
                      if ($ver['status'] === 'Approved') {
                          $vBadge = 'badge-approved';
                      } elseif ($ver['status'] === 'Rejected') {
                          $vBadge = 'badge-rejected';
                      }
                    ?>
                    <tr>
                      <td><span class="badge badge-neutral"><?= htmlspecialchars($ver['submission_type']) ?></span></td>
                      <td><span class="cell-primary"><?= htmlspecialchars($ver['item_title']) ?></span></td>
                      <td><?= htmlspecialchars($ver['submitted_by']) ?></td>
                      <td>
                        <?php if (!empty($ver['file_path'])): ?>
                          <a href="<?= htmlspecialchars($ver['file_path']) ?>" target="_blank">View File</a>
                        <?php else: ?>
                          <span class="cell-secondary">No attachment</span>
                        <?php endif; ?>
                      </td>
                      <td><span class="badge <?= $vBadge ?>"><?= htmlspecialchars($ver['status']) ?></span></td>
                      <td>
                        <div class="action-btns">
                          <form method="POST" action="index.php?page=admin-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="verification_action" />
                            <input type="hidden" name="verification_id" value="<?= (int) $ver['id'] ?>" />
                            <input type="hidden" name="action_type" value="approve" />
                            <button type="submit" class="btn btn-accept">Approve</button>
                          </form>
                          <form method="POST" action="index.php?page=admin-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="verification_action" />
                            <input type="hidden" name="verification_id" value="<?= (int) $ver['id'] ?>" />
                            <input type="hidden" name="action_type" value="reject" />
                            <button type="submit" class="btn btn-reject">Reject</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>

        <section id="disputesCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Dispute Resolution Center</h2>
              <p class="card-subtitle">Log booking complaints, review details, issue refunds or payouts, or remove closed records.</p>
            </div>
            <span class="card-meta-right"><?= count($disputes) ?> case(s)</span>
          </div>

          <div class="dispute-split-grid">
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Ref</th>
                    <th>Parties</th>
                    <th>Issue</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($disputes)): ?>
                    <tr>
                      <td colspan="5">No dispute cases logged yet. Use the form below to open a case.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($disputes as $dsp): ?>
                      <tr>
                        <td><strong><?= htmlspecialchars($dsp['booking_ref']) ?></strong></td>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($dsp['traveler_name']) ?></span>
                          <span class="cell-secondary">vs <?= htmlspecialchars($dsp['partner_name']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($dsp['complaint_title']) ?></td>
                        <td>
                          <span class="badge <?= $dsp['status'] === 'Under review' ? 'badge-pending' : 'badge-approved' ?>">
                            <?= htmlspecialchars($dsp['status']) ?>
                          </span>
                        </td>
                        <td>
                          <div class="action-btns">
                            <a href="index.php?page=admin-dashboard&amp;dispute_id=<?= (int) $dsp['id'] ?>#disputesCard" class="btn btn-outline-primary">View</a>
                            <form method="POST" action="index.php?page=admin-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="delete_dispute" />
                              <input type="hidden" name="dispute_id" value="<?= (int) $dsp['id'] ?>" />
                              <button type="submit" class="btn btn-remove">Delete</button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <div class="dispute-detail-card">
              <?php if ($selectedDispute): ?>
                <div class="dispute-detail-header">
                  <strong>Case <?= htmlspecialchars($selectedDispute['booking_ref']) ?></strong>
                  <span class="badge <?= $selectedDispute['status'] === 'Under review' ? 'badge-pending' : 'badge-approved' ?>">
                    <?= htmlspecialchars($selectedDispute['status']) ?>
                  </span>
                </div>
                <p class="cell-secondary">
                  Traveler: <?= htmlspecialchars($selectedDispute['traveler_name']) ?> · Partner: <?= htmlspecialchars($selectedDispute['partner_name']) ?>
                </p>

                <div class="complaint-box">
                  <div class="cell-primary"><?= htmlspecialchars($selectedDispute['complaint_title']) ?></div>
                  <p class="mt-12"><?= htmlspecialchars($selectedDispute['complaint_desc']) ?></p>
                </div>

                <div class="dispute-actions-col">
                  <form method="POST" action="index.php?page=admin-dashboard">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                    <input type="hidden" name="form_type" value="resolve_dispute" />
                    <input type="hidden" name="dispute_id" value="<?= (int) $selectedDispute['id'] ?>" />
                    <input type="hidden" name="resolution" value="refund_traveler" />
                    <button type="submit" class="btn btn-primary btn-block">Resolve — Refund Traveler</button>
                  </form>

                  <form method="POST" action="index.php?page=admin-dashboard">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                    <input type="hidden" name="form_type" value="resolve_dispute" />
                    <input type="hidden" name="dispute_id" value="<?= (int) $selectedDispute['id'] ?>" />
                    <input type="hidden" name="resolution" value="payout_host" />
                    <button type="submit" class="btn btn-outline-primary btn-block">Resolve — Release Partner Payout</button>
                  </form>
                </div>
              <?php else: ?>
                <p class="form-hint">Select or log a dispute case to inspect details and record a decision.</p>
              <?php endif; ?>
            </div>
          </div>

          <div class="create-dispute-box">
            <h3 class="card-title mb-16">Log New Dispute Case</h3>
            <form method="POST" action="index.php?page=admin-dashboard">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="create_dispute" />

              <div class="dispute-form-grid">
                <div>
                  <label for="booking_ref" class="form-label">Booking Reference</label>
                  <input type="text" id="booking_ref" name="booking_ref" class="form-control" placeholder="e.g. BK-101" required />
                </div>
                <div>
                  <label for="traveler_name" class="form-label">Traveler Name</label>
                  <input type="text" id="traveler_name" name="traveler_name" class="form-control" placeholder="e.g. MD. Akimul Islam" required />
                </div>
                <div>
                  <label for="partner_name" class="form-label">Host / Guide Name</label>
                  <input type="text" id="partner_name" name="partner_name" class="form-control" placeholder="e.g. Meherunnissa Ponni" required />
                </div>
              </div>

              <div class="form-row-2">
                <div class="form-group">
                  <label for="complaint_title" class="form-label">Complaint Summary</label>
                  <input type="text" id="complaint_title" name="complaint_title" class="form-control" placeholder="Short issue title" required />
                </div>
                <div class="form-group">
                  <label for="complaint_desc" class="form-label">Details</label>
                  <input type="text" id="complaint_desc" name="complaint_desc" class="form-control" placeholder="Explain what happened..." required />
                </div>
              </div>

              <button type="submit" class="btn btn-primary">Log Dispute Case</button>
            </form>
          </div>
        </section>

        <section id="activityLogCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Recent System Activity Log</h2>
              <p class="card-subtitle">Read directly from <code>logs/activity.txt</code> using PHP file handling.</p>
            </div>
          </div>

          <?php if (empty($recentLogs)): ?>
            <p class="form-hint">No log entries recorded yet.</p>
          <?php else: ?>
            <ul class="audit-log-list">
              <?php foreach ($recentLogs as $line): ?>
                <li class="audit-log-item"><?= htmlspecialchars($line) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>
      </main>
    </div>
  </div>

  <script src="js/admin-dashboard.js"></script>
</body>
</html>
