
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
          <span class="topbar-user-name">Rafid Tahasin</span>
          <span class="badge badge-role">Role: Admin</span>
          <div class="avatar-circle">RT</div>
        </div>
      </header>

      <main class="dashboard-content">

        <div class="page-header">
          <h1 class="page-title">Admin Panel</h1>
          <p class="page-subtitle">
            Manage platform commission, review submissions, and resolve booking disputes.
          </p>
        </div>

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
                  value="10"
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
                Example &#2547;2,000 Booking &rarr; Platform Fee: &#2547;200 | Host/Guide Net Earnings: &#2547;1,800
              </div>
            </div>

          </form>

          <p id="currentRateCaption" class="form-hint mt-10">
            Current rate: 10% &middot; Applied to new bookings after the rate is updated.
          </p>

        </section>

        <section id="verificationsCard" class="card" aria-labelledby="verificationsHeading">

          <div class="card-header">
            <div>
              <h2 id="verificationsHeading" class="card-title">
                User &amp; Listing Verification
              </h2>

              <p class="card-subtitle">
                Review documents and photos before approving submissions for publication.
              </p>
            </div>

            <span id="pendingVerificationsCount" class="card-meta-right">
              3 pending submissions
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

                <tr>
                  <td>
                    <span class="cell-primary">Host Listing</span>
                    <span class="cell-secondary">Srimangal Green Homestay</span>
                  </td>

                  <td>
                    <span class="cell-primary">Meherunnissa Ponni</span>
                    <span class="cell-secondary">Oct 23, 2026</span>
                  </td>

                  <td>
                    <a
                      href="#"
                      class="preview-doc-link"
                      data-doc-title="Srimangal Green Homestay — Listing Photos"
                      data-doc-meta="Submitted by Meherunnissa Ponni · 6 high-resolution JPG photos verified for property authenticity in Srimangal, Sylhet."
                    >View listing photos</a>

                    <span class="cell-secondary">6 photos &middot; JPG</span>
                  </td>

                  <td class="verification-status-cell">
                    <span class="badge badge-pending">Pending</span>
                  </td>

                  <td>
                    <div class="action-btns">
                      <button type="button" class="btn btn-accept btn-verify-approve">
                        Approve &amp; Publish
                      </button>

                      <button type="button" class="btn btn-reject btn-verify-reject">
                        Reject
                      </button>

                      <button type="button" class="btn btn-delete-neutral btn-verify-delete">
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>

                <tr>
                  <td>
                    <span class="cell-primary">Guide Certificate</span>
                    <span class="cell-secondary">Tourism certification</span>
                  </td>

                  <td>
                    <span class="cell-primary">Jemam Bin Islam</span>
                    <span class="cell-secondary">Oct 23, 2026</span>
                  </td>

                  <td>
                    <a
                      href="#"
                      class="preview-doc-link"
                      data-doc-title="Jemam Bin Islam — Bangladesh Tourism Board License"
                      data-doc-meta="File: tourism-certificate.pdf · Issued by Bangladesh Parjatan Corporation (Valid through 2028)."
                    >View certificate</a>

                    <span class="cell-secondary">tourism-certificate.pdf</span>
                  </td>

                  <td class="verification-status-cell">
                    <span class="badge badge-pending">Pending</span>
                  </td>

                  <td>
                    <div class="action-btns">
                      <button type="button" class="btn btn-accept btn-verify-approve">
                        Approve &amp; Publish
                      </button>

                      <button type="button" class="btn btn-reject btn-verify-reject">
                        Reject
                      </button>

                      <button type="button" class="btn btn-delete-neutral btn-verify-delete">
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>

                <tr>
                  <td>
                    <span class="cell-primary">Tour Package</span>
                    <span class="cell-secondary">Ratargul &amp; Bisnakandi Boat Tour</span>
                  </td>

                  <td>
                    <span class="cell-primary">Mahmudul Hasan</span>
                    <span class="cell-secondary">Oct 22, 2026</span>
                  </td>

                  <td>
                    <a
                      href="#"
                      class="preview-doc-link"
                      data-doc-title="Ratargul & Bisnakandi Boat Tour — Tour Package Dossier"
                      data-doc-meta="Submitted by Mahmudul Hasan · Includes 1 safety & itinerary PDF + 4 verified Sylhet destination photos."
                    >View itinerary &amp; photos</a>

                    <span class="cell-secondary">1 PDF &middot; 4 photos</span>
                  </td>

                  <td class="verification-status-cell">
                    <span class="badge badge-pending">Pending</span>
                  </td>

                  <td>
                    <div class="action-btns">
                      <button type="button" class="btn btn-accept btn-verify-approve">
                        Approve &amp; Publish
                      </button>

                      <button type="button" class="btn btn-reject btn-verify-reject">
                        Reject
                      </button>

                      <button type="button" class="btn btn-delete-neutral btn-verify-delete">
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>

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
                Review the complaint and saved negotiation history before choosing a resolution.
              </p>
            </div>

            <span id="activeDisputesCounter" class="card-meta-right">
              3 active disputes
            </span>
          </div>

          <div class="dispute-split-grid">

            <div>
              <h3 class="dispute-subhead">
                Active disputes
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

                    <tr class="row-clickable row-selected" data-dispute-id="DSP-1042">
                      <td>
                        <span class="cell-primary dispute-id-text">DSP-1042</span>
                        <span class="cell-secondary dispute-selected-tag">Selected</span>
                      </td>

                      <td>BK-2081</td>

                      <td>
                        <span class="cell-primary">Tanvir Ahmed</span>
                        <span class="cell-secondary">Meherunnissa Ponni &middot; Host</span>
                      </td>

                      <td>Airport pickup not provided</td>

                      <td>
                        <button type="button" class="btn btn-reject btn-delete-dispute">Delete</button>
                      </td>
                    </tr>

                    <tr class="row-clickable" data-dispute-id="DSP-1041">
                      <td>
                        <span class="cell-primary">DSP-1041</span>
                        <span class="cell-secondary dispute-selected-tag"></span>
                      </td>

                      <td>BK-2074</td>

                      <td>
                        <span class="cell-primary">Nusrat Jahan</span>
                        <span class="cell-secondary">Jemam Bin Islam &middot; Guide</span>
                      </td>

                      <td>Tour itinerary changed</td>

                      <td>
                        <button type="button" class="btn btn-reject btn-delete-dispute">Delete</button>
                      </td>
                    </tr>

                    <tr class="row-clickable" data-dispute-id="DSP-1039">
                      <td>
                        <span class="cell-primary">DSP-1039</span>
                        <span class="cell-secondary dispute-selected-tag"></span>
                      </td>

                      <td>BK-2068</td>

                      <td>
                        <span class="cell-primary">Tasnim Zara</span>
                        <span class="cell-secondary">Mahmudul Hasan &middot; Guide</span>
                      </td>

                      <td>Cancellation fee questioned</td>

                      <td>
                        <button type="button" class="btn btn-reject btn-delete-dispute">Delete</button>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>

              <p id="disputeTableFootnote" class="form-hint mt-12">
                The selected dispute's booking details and saved conversation are shown alongside this table. No resolution has been recorded.
              </p>
            </div>

            <div class="dispute-detail-card">

              <div class="dispute-detail-header">
                <h3 id="detailDisputeId" class="dispute-detail-id">
                  DSP-1042
                </h3>

                <span id="detailDisputeStatusBadge" class="badge badge-info">
                  Under review
                </span>
              </div>

              <div id="detailBookingTitle" class="dispute-booking-title">
                BK-2081 &middot; Srimangal Green Homestay
              </div>

              <div id="detailBookingMeta" class="dispute-booking-meta">
                Oct 20&ndash;22, 2026 &middot; Booking total: &#2547;2,400.00
              </div>

              <div id="detailParties" class="dispute-parties">
                Tanvir Ahmed (Traveler) &middot; Meherunnissa Ponni (Host)
              </div>

              <div class="complaint-box">
                <div class="complaint-label">
                  Complaint reason
                </div>

                <div id="detailComplaintTitle" class="complaint-title">
                  Airport pickup not provided
                </div>

                <p id="detailComplaintDesc" class="complaint-desc">
                  Traveler requests &#2547;500 for a taxi. Host is reviewing the updated arrival time and driver records.
                </p>
              </div>

              <div class="saved-conv-header">
                <span class="saved-conv-title">
                  Saved negotiation conversation
                </span>

                <span id="detailMsgCount" class="card-meta-right">
                  4 messages
                </span>
              </div>

              <div id="detailMessagesBox" class="saved-conv-box">

                <div class="saved-msg-item">
                  <div class="saved-msg-author">
                    Tanvir Ahmed &middot; Traveler
                  </div>

                  <div class="saved-msg-time">
                    Oct 22 &middot; 09:15
                  </div>

                  <div>
                    Our &#2547;2,400 booking included airport pickup, but no driver arrived. We paid &#2547;500 for a taxi. Could you reimburse that cost?
                  </div>
                </div>

                <div class="saved-msg-item">
                  <div class="saved-msg-author">
                    Meherunnissa Ponni &middot; Host
                  </div>

                  <div class="saved-msg-time">
                    Oct 22 &middot; 10:02
                  </div>

                  <div>
                    I arranged a driver for 14:00. The flight arrived later than the time shared. Please send your arrival time and taxi receipt so we can review.
                  </div>
                </div>

                <div class="saved-msg-item">
                  <div class="saved-msg-author">
                    Tanvir Ahmed &middot; Traveler
                  </div>

                  <div class="saved-msg-time">
                    Oct 22 &middot; 10:18
                  </div>

                  <div>
                    Attached flight delay notice and &#2547;500 airport taxi receipt for review.
                  </div>
                </div>

                <div class="saved-msg-item">
                  <div class="saved-msg-author">
                    Meherunnissa Ponni &middot; Host
                  </div>

                  <div class="saved-msg-time">
                    Oct 22 &middot; 10:40
                  </div>

                  <div>
                    Thank you, I have asked Admin support to help mediate the airport transfer fee.
                  </div>
                </div>

              </div>

              <div class="saved-conv-note">
                &#8964; More saved messages below &middot; Read-only history
              </div>

              <div class="dispute-actions-col">

                <button type="button" id="resolveTravelerBtn" class="btn btn-outline-primary btn-block">
                  Resolve for Traveler (Refund)
                </button>

                <button type="button" id="resolveHostBtn" class="btn btn-outline-primary btn-block">
                  Resolve for Host/Guide (Payout)
                </button>

              </div>

              <p id="disputeResolutionNote" class="form-hint mt-10">
                Review both parties' evidence before recording a final decision.
              </p>

            </div>
          </div>

        </section>

      </main>
    </div>
  </div>

  <script src="js/admin-dashboard.js"></script>
</body>
</html>
