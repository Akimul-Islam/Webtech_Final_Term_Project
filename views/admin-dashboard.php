<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel — Localnest</title>
  <link rel="stylesheet" href="css/admin-dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body data-page="admin-dashboard">

  <div class="app-shell">

    <aside class="sidebar sidebar-dark">
      <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-logo brand-logo-light">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
          <span>localnest</span>
        </a>
      </div>

      <nav class="sidebar-nav" aria-label="Admin Sidebar Navigation">
        <a href="index.php?page=admin-dashboard" class="sidebar-link active">
          <i class="fa-solid fa-table-cells-large"></i>
          <span>Dashboard</span>
        </a>

        <a href="#verificationsCard" class="sidebar-link">
          <i class="fa-regular fa-circle-check"></i>
          <span>Verifications</span>
        </a>

        <a href="#disputesCard" class="sidebar-link">
          <i class="fa-regular fa-comment"></i>
          <span>Disputes</span>
        </a>

        <a href="#commissionCard" class="sidebar-link">
          <i class="fa-solid fa-percent"></i>
          <span>Commission Settings</span>
        </a>

        <a href="index.php?page=profile-settings" class="sidebar-link">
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
        <div class="topbar-title">Dashboard</div>

        <div class="topbar-user">
          <span class="topbar-user-name"><?= htmlspecialchars($admin['full_name']) ?></span>
          <span class="badge badge-role">Role: Admin</span>
          <div class="avatar-circle">
            <?php if (!empty($admin['profile_photo'])): ?>
              <img src="<?= htmlspecialchars($admin['profile_photo']) ?>" alt="Avatar" class="avatar-img" />
            <?php else: ?>
              <?= htmlspecialchars($initials) ?>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <main class="dashboard-content">

        <div class="page-header">
          <h1 class="page-title">Admin Panel</h1>
          <p class="page-subtitle">
            Manage platform commission, review submissions, and resolve booking disputes.
          </p>
        </div>

        <?php if (!empty($errors)): ?>
          <div class="status-banner status-error" role="alert">
            <?= htmlspecialchars(implode(' ', $errors)) ?>
          </div>
        <?php elseif (!empty($success)): ?>
          <div class="status-banner status-success" role="status">
            <?= htmlspecialchars($success) ?>
          </div>
        <?php endif; ?>

        <section id="commissionCard" class="card" aria-labelledby="commissionHeading">

          <div class="card-header">
            <div>
              <h2 id="commissionHeading" class="card-title">Platform Commission Management</h2>
              <p class="card-subtitle">
                Set the percentage deducted from each booking before host or guide earnings are paid.
              </p>
            </div>
          </div>

          <form id="commissionForm" method="POST" action="index.php?page=admin-dashboard" class="commission-grid" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
            <input type="hidden" name="form_type" value="update_commission" />

            <div>
              <label for="commissionRateInput" class="form-label">
                Platform Commission Rate (%)
              </label>

              <div class="commission-input-group">
                <input
                  type="number"
                  id="commissionRateInput"
                  name="commission_rate"
                  class="form-control"
                  value="<?= htmlspecialchars((string) $commissionRate) ?>"
                  min="0"
                  max="50"
                  step="0.5"
                  required
                />

                <button type="submit" class="btn btn-primary">
                  Update Rate
                </button>
              </div>
            </div>

            <div class="commission-preview-box">
              <div class="commission-preview-label">
                Automatic calculation preview
              </div>

              <div id="commissionPreviewText" class="commission-preview-value">
                Example &#2547;2,000 Booking &rarr; Platform Fee: &#2547;<?= htmlspecialchars((string) $exampleFee) ?> | Host/Guide Net Earnings: &#2547;<?= htmlspecialchars((string) $exampleNet) ?>
              </div>
            </div>

          </form>

          <p id="currentRateCaption" class="form-hint mt-10">
            Current rate: <?= htmlspecialchars((string) $commissionRate) ?>% &middot; Synced directly with Host earnings analytics in MySQL.
          </p>

        </section>

        <section id="verificationsCard" class="card" aria-labelledby="verificationsHeading">

          <div class="card-header">
            <div>
              <h2 id="verificationsHeading" class="card-title">
                User &amp; Listing Verification
              </h2>

              <p class="card-subtitle">
                Review documents and uploaded homestay place photos before approving submissions for publication.
              </p>
            </div>

            <span id="pendingVerificationsCount" class="card-meta-right">
              <?= (int) $pendingVerCount ?> pending <?= $pendingVerCount === 1 ? 'submission' : 'submissions' ?>
            </span>
          </div>

          <div class="table-responsive">
            <table class="data-table">

              <thead>
                <tr>
                  <th>Submission Type</th>
                  <th>Submitted By</th>
                  <th>Document/Photo Preview Link</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>

              <tbody id="verificationsTableBody">
                <?php if (empty($verifications)): ?>
                  <tr>
                    <td colspan="5">No verification submissions in queue.</td>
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
                      <td>
                        <span class="cell-primary"><?= htmlspecialchars($ver['submission_type']) ?></span>
                        <span class="cell-secondary"><?= htmlspecialchars($ver['item_title']) ?></span>
                      </td>

                      <td>
                        <span class="cell-primary"><?= htmlspecialchars($ver['submitted_by']) ?></span>
                        <span class="cell-secondary"><?= htmlspecialchars($ver['submitted_date']) ?></span>
                      </td>

                      <td>
                        <?php if (!empty($ver['preview_file_path'])): ?>
                          <a
                            href="<?= htmlspecialchars($ver['preview_file_path']) ?>"
                            target="_blank"
                            rel="noopener"
                            class="preview-doc-link"
                          ><?= htmlspecialchars($ver['preview_label']) ?></a>
                        <?php else: ?>
                          <a
                            href="#"
                            class="preview-doc-link"
                            data-doc-title="<?= htmlspecialchars($ver['item_title'] . ' — ' . $ver['submission_type']) ?>"
                            data-doc-summary="<?= htmlspecialchars('Submitted by ' . $ver['submitted_by'] . ' (' . $ver['file_summary'] . ')') ?>"
                          ><?= htmlspecialchars($ver['preview_label']) ?></a>
                        <?php endif; ?>

                        <span class="cell-secondary"><?= htmlspecialchars($ver['file_summary']) ?></span>
                      </td>

                      <td class="verification-status-cell">
                        <span class="badge <?= $vBadge ?>"><?= htmlspecialchars($ver['status']) ?></span>
                      </td>

                      <td>
                        <div class="action-btns">
                          <form method="POST" action="index.php?page=admin-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="verification_action" />
                            <input type="hidden" name="verification_id" value="<?= (int) $ver['id'] ?>" />
                            <input type="hidden" name="action_type" value="approve" />
                            <button type="submit" class="btn btn-accept btn-verify-approve">
                              Approve &amp; Publish
                            </button>
                          </form>

                          <form method="POST" action="index.php?page=admin-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="verification_action" />
                            <input type="hidden" name="verification_id" value="<?= (int) $ver['id'] ?>" />
                            <input type="hidden" name="action_type" value="reject" />
                            <button type="submit" class="btn btn-reject btn-verify-reject">
                              Reject
                            </button>
                          </form>

                          <form method="POST" action="index.php?page=admin-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="verification_action" />
                            <input type="hidden" name="verification_id" value="<?= (int) $ver['id'] ?>" />
                            <input type="hidden" name="action_type" value="delete" />
                            <button type="submit" class="btn btn-delete-neutral btn-verify-delete">
                              Delete
                            </button>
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

        <section id="disputesCard" class="card" aria-labelledby="disputesHeading">

          <div class="card-header">
            <div>
              <h2 id="disputesHeading" class="card-title">
                Booking Dispute Management
              </h2>

              <p class="card-subtitle">
                Review the complaint and saved negotiation history before choosing a resolution, or log a new dispute case.
              </p>
            </div>

            <span id="activeDisputesCounter" class="card-meta-right">
              <?= count($disputes) ?> <?= count($disputes) === 1 ? 'dispute' : 'disputes' ?>
            </span>
          </div>

          <div class="dispute-split-grid">

            <div>
              <h3 class="dispute-subhead">
                Active disputes (click a row to inspect)
              </h3>

              <div class="table-responsive">
                <table class="data-table">

                  <thead>
                    <tr>
                      <th>Dispute ID</th>
                      <th>Booking ID</th>
                      <th>Involved Parties</th>
                      <th>Complaint Reason</th>
                      <th>Action</th>
                    </tr>
                  </thead>

                  <tbody id="disputesTableBody">
                    <?php if (empty($disputes)): ?>
                      <tr>
                        <td colspan="5">No disputes on record.</td>
                      </tr>
                    <?php else: ?>
                      <?php foreach ($disputes as $dsp): ?>
                        <?php $isSelected = $selectedDispute && ((int) $selectedDispute['id'] === (int) $dsp['id']); ?>
                        <tr
                          class="row-clickable <?= $isSelected ? 'row-selected' : '' ?>"
                          data-dispute-db-id="<?= (int) $dsp['id'] ?>"
                        >
                          <td>
                            <span class="cell-primary dispute-id-text"><?= htmlspecialchars($dsp['dispute_code']) ?></span>
                            <span class="cell-secondary dispute-selected-tag">
                              <?= $isSelected ? 'Selected' : htmlspecialchars($dsp['status']) ?>
                            </span>
                          </td>

                          <td><?= htmlspecialchars($dsp['booking_code']) ?></td>

                          <td>
                            <span class="cell-primary"><?= htmlspecialchars($dsp['traveler_name']) ?></span>
                            <span class="cell-secondary"><?= htmlspecialchars($dsp['partner_name']) ?> &middot; <?= htmlspecialchars($dsp['partner_role']) ?></span>
                          </td>

                          <td><?= htmlspecialchars($dsp['complaint_title']) ?></td>

                          <td>
                            <form method="POST" action="index.php?page=admin-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="delete_dispute" />
                              <input type="hidden" name="dispute_id" value="<?= (int) $dsp['id'] ?>" />
                              <button type="submit" class="btn btn-reject btn-delete-dispute">Delete</button>
                            </form>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

              <div class="create-dispute-box">
                <h3 class="dispute-subhead">Log New Dispute Case (Create)</h3>
                <form id="createDisputeForm" method="POST" action="index.php?page=admin-dashboard" novalidate>
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                  <input type="hidden" name="form_type" value="create_dispute" />

                  <div class="dispute-form-grid">
                    <div>
                      <label for="newDisputeBookingCode" class="form-label">Booking ID</label>
                      <input type="text" id="newDisputeBookingCode" name="booking_code" class="form-control" placeholder="e.g., BK-2095" required />
                    </div>
                    <div>
                      <label for="newDisputeListing" class="form-label">Listing / Tour</label>
                      <input type="text" id="newDisputeListing" name="listing_title" class="form-control" placeholder="e.g., Sajek Cloud View" required />
                    </div>
                    <div>
                      <label for="newDisputeTotal" class="form-label">Booking Total (&#2547;)</label>
                      <input type="number" id="newDisputeTotal" name="booking_total" class="form-control" value="1800" min="500" required />
                    </div>
                    <div>
                      <label for="newDisputeTraveler" class="form-label">Traveler Name</label>
                      <input type="text" id="newDisputeTraveler" name="traveler_name" class="form-control" placeholder="e.g., MD. Akimul Islam" required />
                    </div>
                    <div>
                      <label for="newDisputePartner" class="form-label">Host / Guide Name</label>
                      <input type="text" id="newDisputePartner" name="partner_name" class="form-control" placeholder="e.g., Farzana Rahman" required />
                    </div>
                    <div>
                      <label for="newDisputeRole" class="form-label">Partner Role</label>
                      <select id="newDisputeRole" name="partner_role" class="form-control">
                        <option value="Host">Host</option>
                        <option value="Guide">Guide</option>
                      </select>
                    </div>
                  </div>

                  <div class="dispute-form-grid">
                    <div>
                      <label for="newDisputeReason" class="form-label">Complaint Reason</label>
                      <input type="text" id="newDisputeReason" name="complaint_title" class="form-control" placeholder="Short summary" required />
                    </div>
                    <div>
                      <label for="newDisputeDesc" class="form-label">Details &amp; Initial Evidence</label>
                      <input type="text" id="newDisputeDesc" name="complaint_desc" class="form-control" placeholder="Describe what happened..." required />
                    </div>
                    <div>
                      <label class="form-label">Record Case</label>
                      <button type="submit" class="btn btn-primary btn-block">+ Open Dispute Case</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            <div class="dispute-detail-card">
              <?php if ($selectedDispute): ?>
                <?php
                  $dspBadgeClass = ($selectedDispute['status'] === 'Under review') ? 'badge-info' : 'badge-approved';
                ?>
                <div class="dispute-detail-header">
                  <h3 id="detailDisputeId" class="dispute-detail-id">
                    <?= htmlspecialchars($selectedDispute['dispute_code']) ?>
                  </h3>

                  <span id="detailDisputeStatusBadge" class="badge <?= $dspBadgeClass ?>">
                    <?= htmlspecialchars($selectedDispute['status']) ?>
                  </span>
                </div>

                <div id="detailBookingTitle" class="dispute-booking-title">
                  <?= htmlspecialchars($selectedDispute['booking_code']) ?> &middot; <?= htmlspecialchars($selectedDispute['listing_title']) ?>
                </div>

                <div id="detailBookingMeta" class="dispute-booking-meta">
                  <?= htmlspecialchars($selectedDispute['booking_dates']) ?> &middot; Booking total: &#2547;<?= number_format((float) $selectedDispute['booking_total'], 2) ?>
                </div>

                <div id="detailParties" class="dispute-parties">
                  <?= htmlspecialchars($selectedDispute['traveler_name']) ?> (Traveler) &middot; <?= htmlspecialchars($selectedDispute['partner_name']) ?> (<?= htmlspecialchars($selectedDispute['partner_role']) ?>)
                </div>

                <div class="complaint-box">
                  <div class="complaint-label">
                    Complaint reason
                  </div>

                  <div id="detailComplaintTitle" class="complaint-title">
                    <?= htmlspecialchars($selectedDispute['complaint_title']) ?>
                  </div>

                  <p id="detailComplaintDesc" class="complaint-desc">
                    <?= htmlspecialchars($selectedDispute['complaint_desc']) ?>
                  </p>
                </div>

                <div class="saved-conv-header">
                  <span class="saved-conv-title">
                    Saved negotiation conversation
                  </span>

                  <span id="detailMsgCount" class="card-meta-right">
                    <?= count($selectedDispute['messages']) ?> message(s)
                  </span>
                </div>

                <div id="detailMessagesBox" class="saved-conv-box">
                  <?php foreach ($selectedDispute['messages'] as $dMsg): ?>
                    <div class="saved-msg-item">
                      <div class="saved-msg-author">
                        <?= htmlspecialchars($dMsg['author_label']) ?>
                      </div>
                      <div class="saved-msg-time">
                        <?= htmlspecialchars($dMsg['sent_time']) ?>
                      </div>
                      <div>
                        <?= htmlspecialchars($dMsg['message_text']) ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>

                <div class="dispute-actions-col">
                  <form method="POST" action="index.php?page=admin-dashboard">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                    <input type="hidden" name="form_type" value="resolve_dispute" />
                    <input type="hidden" name="dispute_id" value="<?= (int) $selectedDispute['id'] ?>" />
                    <input type="hidden" name="resolution" value="refund_traveler" />
                    <button type="submit" id="resolveTravelerBtn" class="btn btn-outline-primary btn-block">
                      Resolve for Traveler (Refund)
                    </button>
                  </form>

                  <form method="POST" action="index.php?page=admin-dashboard">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                    <input type="hidden" name="form_type" value="resolve_dispute" />
                    <input type="hidden" name="dispute_id" value="<?= (int) $selectedDispute['id'] ?>" />
                    <input type="hidden" name="resolution" value="payout_host" />
                    <button type="submit" id="resolveHostBtn" class="btn btn-outline-primary btn-block">
                      Resolve for Host/Guide (Payout)
                    </button>
                  </form>
                </div>

                <p id="disputeResolutionNote" class="form-hint mt-10">
                  Current decision status: <?= htmlspecialchars($selectedDispute['status']) ?>.
                </p>
              <?php else: ?>
                <p class="form-hint">No active dispute selected.</p>
              <?php endif; ?>
            </div>
          </div>

        </section>

        <section class="card" aria-labelledby="auditLogHeading">
          <div class="card-header">
            <div>
              <h2 id="auditLogHeading" class="card-title">Security &amp; Activity Audit Log</h2>
              <p class="card-subtitle">
                Recent platform events recorded on the server in <code>logs/activity.txt</code> using PHP file handling.
              </p>
            </div>
          </div>

          <?php if (empty($recentLogs)): ?>
            <p class="form-hint">No activity logged yet. Log in, update rates, or submit listings to generate audit entries.</p>
          <?php else: ?>
            <ul class="audit-log-list">
              <?php foreach ($recentLogs as $logLine): ?>
                <li class="audit-log-item"><?= htmlspecialchars($logLine) ?></li>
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
