<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Homestay Host Dashboard — Localnest</title>
  <link rel="stylesheet" href="css/host-dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body data-page="host-dashboard">

  <div class="app-shell">

    <aside class="sidebar">
      <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-logo">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
          <span>localnest</span>
        </a>
      </div>

      <nav class="sidebar-nav" aria-label="Host Sidebar Navigation">
        <a href="index.php?page=host-dashboard" class="sidebar-link active">
          <i class="fa-solid fa-table-cells-large"></i>
          <span>Dashboard</span>
        </a>

        <a href="#myListingsCard" class="sidebar-link">
          <i class="fa-solid fa-house"></i>
          <span>My Listings</span>
        </a>

        <a href="#seasonalPricingCard" class="sidebar-link">
          <i class="fa-regular fa-calendar"></i>
          <span>Seasonal Pricing</span>
        </a>

        <a href="#bookingManagementCard" class="sidebar-link">
          <i class="fa-regular fa-file-lines"></i>
          <span>Booking Requests</span>
        </a>

        <a href="#ajaxNegotiationCard" class="sidebar-link">
          <i class="fa-regular fa-comment"></i>
          <span>Messages</span>
        </a>

        <a href="index.php?page=profile-settings" class="sidebar-link">
          <i class="fa-solid fa-gear"></i>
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
          <span class="topbar-user-name"><?= htmlspecialchars($host['full_name']) ?></span>
          <span class="badge badge-role">Role: Homestay Host</span>
          <div class="avatar-circle">
            <?php if (!empty($host['profile_photo'])): ?>
              <img src="<?= htmlspecialchars($host['profile_photo']) ?>" alt="Avatar" class="avatar-img" />
            <?php else: ?>
              <?= htmlspecialchars($initials) ?>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <main class="dashboard-content">
        <div class="page-header">
          <h1 class="page-title">Homestay Host Dashboard</h1>
          <p class="page-subtitle">
            Welcome back, <?= htmlspecialchars($firstName) ?>. Track your earnings, upload place photos, set seasonal rates, and manage booking requests.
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

        <section aria-labelledby="analyticsHeading" class="analytics-section">
          <div class="analytics-header">
            <h2 id="analyticsHeading" class="card-title">
              Earnings &amp; Booking Analytics
            </h2>
            <span class="card-meta-right">Live MySQL Summary &middot; BDT (&#2547;)</span>
          </div>
          <div class="grid-3-kpi">
            <div class="kpi-card">
              <div class="kpi-label">Confirmed Bookings This Month</div>
              <div id="kpiConfirmedCount" class="kpi-value"><?= (int) $earningsSummary['confirmed_count'] ?></div>
              <div class="kpi-subtext">October 2026 &middot; to date</div>
            </div>

            <div class="kpi-card">
              <div class="kpi-label">Estimated Gross Earnings (&#2547;)</div>
              <div id="kpiGrossEarnings" class="kpi-value"><?= number_format($earningsSummary['gross_earnings'], 2) ?></div>
              <div class="kpi-subtext">Confirmed bookings only</div>
            </div>

            <div class="kpi-card">
              <div class="kpi-label">Net Income After Commission (&#2547;)</div>
              <div id="kpiNetIncome" class="kpi-value kpi-value-blue"><?= number_format($earningsSummary['net_income'], 2) ?></div>
              <div id="kpiCommissionSubtext" class="kpi-subtext">
                &#2547;<?= number_format($earningsSummary['commission_amt'], 2) ?> estimated commission (<?= htmlspecialchars((string) $commissionRate) ?>%)
              </div>
            </div>
          </div>

          <div class="card income-summary-card">
            <h3 class="income-summary-title">
              Monthly income summary
            </h3>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Month</th>
                    <th class="text-right">Confirmed bookings</th>
                    <th class="text-right">Est. gross (&#2547;)</th>
                    <th class="text-right">Commission &middot; <?= htmlspecialchars((string) $commissionRate) ?>% (&#2547;)</th>
                    <th class="text-right">Est. net (&#2547;)</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="row-current-month">October 2026 &middot; current</td>
                    <td id="octBookingsCell" class="text-right fw-bold"><?= (int) $earningsSummary['confirmed_count'] ?></td>
                    <td id="octGrossCell" class="text-right fw-bold"><?= number_format($earningsSummary['gross_earnings'], 2) ?></td>
                    <td id="octCommCell" class="text-right fw-bold"><?= number_format($earningsSummary['commission_amt'], 2) ?></td>
                    <td id="octNetCell" class="text-right fw-bold"><?= number_format($earningsSummary['net_income'], 2) ?></td>
                  </tr>
                  <tr>
                    <td>September 2026</td>
                    <td class="text-right">16</td>
                    <td class="text-right">38,400.00</td>
                    <td class="text-right">3,840.00</td>
                    <td class="text-right">34,560.00</td>
                  </tr>
                  <tr>
                    <td>August 2026</td>
                    <td class="text-right">14</td>
                    <td class="text-right">33,600.00</td>
                    <td class="text-right">3,360.00</td>
                    <td class="text-right">30,240.00</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <p class="form-hint mb-18">
            Estimates apply the active <?= htmlspecialchars((string) $commissionRate) ?>% Localnest commission rate set by Admin: net = gross &minus; commission.
          </p>
        </section>

        <section id="myListingsCard" class="card" aria-labelledby="myListingsHeading">
          <div class="section-subrow">
            <div>
              <h2 id="myListingsHeading" class="card-title">My Homestay Listings &amp; Place Photos</h2>
              <p class="card-subtitle">Add a new homestay property, upload place photos for Admin verification, update nightly rates, or remove old listings.</p>
            </div>
            <span id="hostListingCount" class="card-meta-right">
              <?= count($hostListings) ?> <?= count($hostListings) === 1 ? 'listing' : 'listings' ?>
            </span>
          </div>

          <div class="listing-grid-layout">
            <form id="addHomestayListingForm" method="POST" action="index.php?page=host-dashboard" enctype="multipart/form-data" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="add_homestay_listing" />

              <div class="form-group">
                <label for="homestayTitleInput" class="form-label">Homestay Title</label>
                <input
                  type="text"
                  id="homestayTitleInput"
                  name="homestay_title"
                  class="form-control"
                  value="<?= htmlspecialchars($stickyListing['title']) ?>"
                  placeholder="e.g., Paharpur Heritage Cottage"
                  required
                />
              </div>

              <div class="form-row-2">
                <div class="form-group">
                  <label for="homestayLocationInput" class="form-label">Location</label>
                  <input
                    type="text"
                    id="homestayLocationInput"
                    name="homestay_location"
                    class="form-control"
                    value="<?= htmlspecialchars($stickyListing['location']) ?>"
                    placeholder="e.g., Srimangal, Sylhet"
                    required
                  />
                </div>

                <div class="form-group">
                  <label for="homestayBasePriceInput" class="form-label">Base Price / Night (&#2547;)</label>
                  <input
                    type="number"
                    id="homestayBasePriceInput"
                    name="base_price"
                    class="form-control"
                    value="<?= htmlspecialchars($stickyListing['base_price']) ?>"
                    min="500"
                    step="100"
                    required
                  />
                </div>
              </div>

              <div class="form-group mb-6">
                <label class="form-label">Upload Homestay Place Photos (JPG/PNG)</label>
                <div class="file-input-box">
                  <label for="homestayPhotosInput" class="file-input-btn">Choose photos</label>
                  <input
                    type="file"
                    id="homestayPhotosInput"
                    name="homestay_photos[]"
                    accept="image/jpeg,image/png"
                    multiple
                    class="is-hidden"
                  />
                  <span id="homestayPhotosFileName" class="file-input-name">No photos chosen</span>
                </div>
              </div>
              <span class="form-hint mb-14">Upload clear photos of bedrooms, exterior, and surroundings (max 5 MB per photo).</span>

              <div class="form-group">
                <label for="homestayDescInput" class="form-label">Property Description</label>
                <textarea
                  id="homestayDescInput"
                  name="homestay_description"
                  class="form-control"
                  placeholder="Describe rooms, amenities, and nearby local attractions..."
                  required
                ><?= htmlspecialchars($stickyListing['description']) ?></textarea>
              </div>

              <button type="submit" class="btn btn-primary">Submit Listing &amp; Photos</button>
              <span id="homestayListingFeedback" class="form-hint mt-8">
                New listings are sent to the Admin for photo verification before publishing on the Homepage.
              </span>
            </form>

            <div>
              <div class="table-responsive">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Homestay &amp; Location</th>
                      <th>Base Rate (Update)</th>
                      <th>Photos</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="hostListingsTableBody">
                    <?php if (empty($hostListings)): ?>
                      <tr>
                        <td colspan="5">No homestay listings yet. Submit your first property and place photos on the left.</td>
                      </tr>
                    <?php else: ?>
                      <?php foreach ($hostListings as $listing): ?>
                        <?php
                          $badgeClass = 'badge-pending';
                          if ($listing['status'] === 'Approved') {
                              $badgeClass = 'badge-approved';
                          } elseif ($listing['status'] === 'Rejected') {
                              $badgeClass = 'badge-rejected';
                          }
                        ?>
                        <tr>
                          <td>
                            <span class="cell-primary"><?= htmlspecialchars($listing['title']) ?></span>
                            <span class="cell-secondary"><?= htmlspecialchars($listing['location']) ?></span>
                          </td>
                          <td>
                            <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="update_listing_price" />
                              <input type="hidden" name="listing_id" value="<?= (int) $listing['id'] ?>" />
                              <input
                                type="number"
                                name="base_price"
                                value="<?= number_format((float) $listing['base_price'], 0, '.', '') ?>"
                                min="500"
                                step="100"
                                class="form-control price-edit-input"
                                aria-label="Base Price"
                              />
                              <button type="submit" class="btn btn-sm-save">Save</button>
                            </form>
                          </td>
                          <td>
                            <?php if (!empty($listing['photo_path'])): ?>
                              <a href="<?= htmlspecialchars($listing['photo_path']) ?>" target="_blank" rel="noopener">
                                View photo
                              </a>
                            <?php endif; ?>
                            <span class="cell-secondary"><?= (int) $listing['photo_count'] ?> photo(s)</span>
                          </td>
                          <td>
                            <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($listing['status']) ?></span>
                          </td>
                          <td>
                            <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="delete_listing" />
                              <input type="hidden" name="listing_id" value="<?= (int) $listing['id'] ?>" />
                              <button type="submit" class="btn btn-reject btn-delete-listing">Delete</button>
                            </form>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </section>

        <div class="grid-2-col">

          <section id="seasonalPricingCard" class="card" aria-labelledby="seasonalPricingHeading">
            <div class="card-header">
              <div>
                <h2 id="seasonalPricingHeading" class="card-title">Dynamic Seasonal Pricing</h2>
                <p class="card-subtitle">Set nightly rates for weekends and special dates.</p>
              </div>
            </div>

            <form id="seasonalPricingForm" method="POST" action="index.php?page=host-dashboard" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="seasonal_pricing" />
              <div class="form-group">
                <label for="seasonalListingSelect" class="form-label">Select Homestay Listing</label>
                <select id="seasonalListingSelect" name="homestay_listing" class="form-control">
                  <?php if (empty($hostListings)): ?>
                    <option value="Srimangal Green Homestay">Srimangal Green Homestay</option>
                  <?php else: ?>
                    <?php foreach ($hostListings as $hl): ?>
                      <option value="<?= htmlspecialchars($hl['title']) ?>">
                        <?= htmlspecialchars($hl['title']) ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>

              <div class="form-row-2">
                <div class="form-group mb-4">
                  <label for="seasonTypeSelect" class="form-label">Season/Day Type</label>
                  <select id="seasonTypeSelect" name="season_type" class="form-control">
                    <option value="Weekend">Weekend</option>
                    <option value="Holiday">Holiday</option>
                    <option value="Custom Dates">Custom Dates</option>
                  </select>
                </div>

                <div class="form-group mb-4">
                  <label for="seasonalPriceInput" class="form-label">Price Per Night (&#2547;)</label>
                  <input
                    type="number"
                    id="seasonalPriceInput"
                    name="price_per_night"
                    class="form-control"
                    value="1800.00"
                    min="500"
                    step="100"
                    required
                  />
                </div>
              </div>
              <span class="form-hint mb-14">
                Options: Weekend, Holiday, Custom Dates
              </span>

              <div class="form-row-2">
                <div class="form-group mb-4">
                  <label for="seasonStartDate" class="form-label">Start Date</label>
                  <input
                    type="text"
                    id="seasonStartDate"
                    name="start_date"
                    class="form-control"
                    value="12/01/2026"
                    placeholder="MM/DD/YYYY"
                    required
                  />
                </div>

                <div class="form-group mb-4">
                  <label for="seasonEndDate" class="form-label">End Date</label>
                  <input
                    type="text"
                    id="seasonEndDate"
                    name="end_date"
                    class="form-control"
                    value="12/20/2026"
                    placeholder="MM/DD/YYYY"
                    required
                  />
                </div>
              </div>
              <span class="form-hint mb-16">
                Dates use MM/DD/YYYY. Weekend rates apply to Saturday and Sunday nights in this range.
              </span>

              <button type="submit" class="btn btn-primary mb-22">
                Apply Seasonal Price
              </button>
            </form>

            <div class="rules-divider">
              <div class="section-subrow-tight">
                <span class="subrow-title">Active pricing rules</span>
                <span id="seasonalRuleCount" class="card-meta-right">
                  <?= count($seasonalRules) ?> <?= count($seasonalRules) === 1 ? 'rule' : 'rules' ?>
                </span>
              </div>

              <div id="seasonalRulesList">
                <?php if (empty($seasonalRules)): ?>
                  <p class="form-hint">No seasonal pricing rules configured yet.</p>
                <?php else: ?>
                  <?php foreach ($seasonalRules as $rule): ?>
                    <div class="seasonal-rule-item">
                      <div>
                        <div class="cell-primary rule-name">
                          <?= htmlspecialchars($rule['season_type']) ?> &middot; <?= htmlspecialchars($rule['homestay_title']) ?>
                        </div>
                        <div class="cell-secondary">
                          <?= htmlspecialchars($rule['start_date']) ?> &ndash; <?= htmlspecialchars($rule['end_date']) ?>
                        </div>
                      </div>
                      <div class="rule-right-group">
                        <div class="text-right">
                          <div class="cell-primary rule-price">&#2547;<?= number_format((float) $rule['price_per_night'], 0) ?></div>
                          <div class="cell-secondary">/ night</div>
                        </div>
                        <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                          <input type="hidden" name="form_type" value="delete_seasonal_rule" />
                          <input type="hidden" name="rule_id" value="<?= (int) $rule['id'] ?>" />
                          <button type="submit" class="btn btn-reject btn-delete-rule">Delete</button>
                        </form>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </section>

          <section id="bookingManagementCard" class="card" aria-labelledby="bookingManagementHeading">
            <div class="card-header">
              <div>
                <h2 id="bookingManagementHeading" class="card-title">Flexible Booking Management</h2>
                <p class="card-subtitle">Review negotiated offers before confirming a guest's stay.</p>
              </div>
            </div>

            <div class="instant-booking-bar">
              <div>
                <div class="subrow-title">Allow Instant Booking</div>
                <div class="subrow-subtitle">(No manual approval needed)</div>
              </div>
              <form method="POST" action="index.php?page=host-dashboard" class="toggle-wrap">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                <input type="hidden" name="form_type" value="toggle_instant_booking" />
                <span id="instantBookingStateText"><?= ((int) $host['instant_booking'] === 1) ? 'On' : 'Off' ?></span>
                <button
                  type="submit"
                  id="instantBookingToggle"
                  class="toggle-switch <?= ((int) $host['instant_booking'] === 1) ? 'active' : '' ?>"
                  aria-label="Allow Instant Booking"
                ></button>
              </form>
            </div>

            <div class="section-subrow">
              <span class="subrow-title">Incoming Guest Requests</span>
              <span id="hostPendingBadge" class="badge badge-info">
                <?= (int) $pendingRequestCount ?> pending request(s)
              </span>
            </div>

            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Guest Name</th>
                    <th>Check-in/Out Dates</th>
                    <th>Negotiated Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="hostBookingRequestsBody">
                  <?php if (empty($bookingRequests)): ?>
                    <tr>
                      <td colspan="5">No booking requests yet.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($bookingRequests as $req): ?>
                      <?php
                        $reqBadge = 'badge-pending';
                        if ($req['status'] === 'Confirmed') {
                            $reqBadge = 'badge-approved';
                        } elseif ($req['status'] === 'Rejected') {
                            $reqBadge = 'badge-rejected';
                        }
                      ?>
                      <tr>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($req['guest_name']) ?></span>
                          <span class="cell-secondary"><?= (int) $req['guest_count'] ?> guests &middot; <?= htmlspecialchars($req['homestay_title']) ?></span>
                        </td>
                        <td>
                          <span class="d-block"><?= htmlspecialchars($req['checkin_date']) ?></span>
                          <span class="d-block"><?= htmlspecialchars($req['checkout_date']) ?></span>
                          <span class="cell-secondary"><?= (int) $req['nights'] ?> nights</span>
                        </td>
                        <td>
                          <span class="cell-primary">&#2547;<?= number_format((float) $req['negotiated_price'], 2) ?></span>
                          <span class="cell-secondary">Stay total</span>
                        </td>
                        <td class="request-status-cell">
                          <span class="badge <?= $reqBadge ?>"><?= htmlspecialchars($req['status']) ?></span>
                        </td>
                        <td class="request-actions-cell">
                          <div class="action-btns">
                            <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="booking_request_action" />
                              <input type="hidden" name="booking_id" value="<?= (int) $req['id'] ?>" />
                              <input type="hidden" name="booking_action" value="accept" />
                              <button type="submit" class="btn btn-accept btn-host-accept">Accept</button>
                            </form>

                            <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="booking_request_action" />
                              <input type="hidden" name="booking_id" value="<?= (int) $req['id'] ?>" />
                              <input type="hidden" name="booking_action" value="reject" />
                              <button type="submit" class="btn btn-reject btn-host-reject">Reject</button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <p id="instantBookingFootnote" class="form-hint mt-14">
              Instant booking is currently <?= ((int) $host['instant_booking'] === 1) ? 'on' : 'off' ?>. Accepting confirms the booking and updates your monthly earnings analytics in MySQL.
            </p>
          </section>

        </div>

        <section id="ajaxNegotiationCard" class="card negotiation-card-spaced" aria-labelledby="hostNegotiationHeading">
          <div class="card-header">
            <div>
              <h2 id="hostNegotiationHeading" class="card-title">AJAX Guest Negotiation &amp; Price Settlement</h2>
              <p class="card-subtitle">
                Read incoming Traveler messages, reply or send a counter-offer via AJAX, or click Accept &amp; Settle to lock in the negotiated stay total.
              </p>
            </div>
          </div>

          <div class="negotiation-grid">
            <div>
              <div class="conv-list-header">
                <span>Traveler conversations</span>
                <span id="activeConvCount"><?= count($conversations) ?></span>
              </div>

              <?php if (empty($conversations)): ?>
                <p class="form-hint">No incoming traveler messages yet.</p>
              <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                  <?php
                    $isActive = $activeConversation && ((int) $activeConversation['id'] === (int) $conv['id']);
                    $tInitials = user_initials($conv['traveler_name']);
                    $pillClass = '';
                    $pillText  = 'Listed · ৳' . number_format((float) $conv['listed_price'], 0);
                    if (($conv['offer_status'] ?? '') === 'Settled' && $conv['settled_price'] !== null) {
                        $pillClass = 'pill-settled';
                        $pillText  = 'Settled · ৳' . number_format((float) $conv['settled_price'], 0);
                    } elseif ($conv['latest_offer'] !== null) {
                        $pillClass = 'pill-pending';
                        $pillText  = 'Offer · ৳' . number_format((float) $conv['latest_offer'], 0);
                    }
                  ?>
                  <div class="conv-item <?= $isActive ? 'active' : '' ?>" data-conv-id="<?= (int) $conv['id'] ?>">
                    <div class="conv-item-top">
                      <div class="avatar-circle"><?= htmlspecialchars($tInitials) ?></div>
                      <div class="conv-name-wrap">
                        <div class="conv-name">
                          <span><?= htmlspecialchars($conv['traveler_name']) ?></span>
                          <span class="conv-time"><?= htmlspecialchars($conv['last_time']) ?></span>
                        </div>
                        <div class="conv-role">Traveler</div>
                      </div>
                    </div>
                    <div class="conv-listing-row">
                      <div class="conv-listing"><?= htmlspecialchars($conv['listing_title']) ?></div>
                      <span class="conv-offer-pill <?= $pillClass ?>"><?= htmlspecialchars($pillText) ?></span>
                    </div>
                    <div class="conv-preview"><?= htmlspecialchars($conv['last_preview']) ?></div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="chat-panel" data-viewer-type="partner">
              <?php
                $actStatus    = $activeConversation['offer_status'] ?? 'Open';
                $actSettled   = isset($activeConversation['settled_price']) && $activeConversation['settled_price'] !== null
                    ? (float) $activeConversation['settled_price'] : null;
                $actLatest    = isset($activeConversation['latest_offer']) && $activeConversation['latest_offer'] !== null
                    ? (float) $activeConversation['latest_offer'] : null;
                $actOfferedBy = $activeConversation['offered_by'] ?? null;
                $actListed    = (float) ($activeConversation['listed_price'] ?? 0);
                $actTraveler  = $activeConversation['traveler_name'] ?? 'Traveler';

                $barClass  = '';
                $canSettle = false;
                if ($actStatus === 'Settled' && $actSettled !== null) {
                    $barClass = 'settlement-settled';
                    $barText  = 'Price Settled at ৳' . number_format($actSettled, 2) . ' — Added to Flexible Booking Management above.';
                } elseif ($actLatest !== null && $actOfferedBy === 'traveler') {
                    $barClass  = 'settlement-pending';
                    $canSettle = true;
                    $barText   = $actTraveler . ' offered ৳' . number_format($actLatest, 2) . ' (Listed: ৳' . number_format($actListed, 2) . ')';
                } elseif ($actLatest !== null && $actOfferedBy === 'partner') {
                    $barText = 'Your counter-offer of ৳' . number_format($actLatest, 2) . ' was sent — waiting for ' . $actTraveler . ' to accept.';
                } else {
                    $barText = 'No active price offer yet. Reply or send a counter-offer below.';
                }
              ?>
              <div class="chat-header">
                <div class="chat-header-left">
                  <div id="chatHeaderAvatar" class="avatar-circle">
                    <?= htmlspecialchars(user_initials($actTraveler)) ?>
                  </div>
                  <div>
                    <div id="chatHeaderTitle" class="chat-header-title">
                      <?= htmlspecialchars($actTraveler . ' · Traveler') ?>
                    </div>
                    <div id="chatHeaderMeta" class="chat-header-meta">
                      <?= htmlspecialchars($activeConversation['listing_meta'] ?? 'No conversation selected') ?>
                    </div>
                  </div>
                </div>
                <div class="text-right">
                  <div id="chatHeaderPriceLabel" class="chat-price-label">
                    <?= ($actStatus === 'Settled' && $actSettled !== null) ? 'Settled price' : 'Listed price' ?>
                  </div>
                  <div id="chatHeaderPrice" class="chat-price-value">
                    &#2547;<?= number_format(($actStatus === 'Settled' && $actSettled !== null) ? $actSettled : $actListed, 2) ?>
                  </div>
                </div>
              </div>

              <div id="chatMessagesContainer" class="chat-messages" aria-live="polite">
                <div class="chat-day-divider">Conversation History</div>

                <?php foreach ($activeMessages as $msg): ?>
                  <?php
                    $isMine      = ($msg['sender_type'] === 'partner');
                    $authorLabel = $isMine ? 'You' : $msg['sender_label'];
                  ?>
                  <div class="chat-bubble-wrap <?= $isMine ? 'outgoing' : 'incoming' ?>">
                    <div class="chat-bubble">
                      <?= htmlspecialchars($msg['message_text']) ?>
                      <?php if ($msg['offer_price'] !== null): ?>
                        <strong>(Offer: &#2547;<?= number_format((float) $msg['offer_price'], 2) ?>)</strong>
                      <?php endif; ?>
                    </div>
                    <div class="chat-timestamp">
                      <?= htmlspecialchars($authorLabel) ?> &middot; <?= htmlspecialchars($msg['sent_time']) ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>

              <div id="settlementActionBar" class="settlement-bar <?= $barClass ?>">
                <span id="settlementStatusText"><?= htmlspecialchars($barText) ?></span>
                <form id="settleNegotiationForm" method="POST" action="index.php?page=host-dashboard" class="<?= $canSettle ? 'inline-form' : 'inline-form is-hidden' ?>">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                  <input type="hidden" name="form_type" value="settle_negotiation" />
                  <input type="hidden" id="settleConversationId" name="conversation_id" value="<?= (int) ($activeConversation['id'] ?? 0) ?>" />
                  <button type="submit" id="settleOfferBtn" class="btn-settle-offer">
                    Accept &amp; Settle &#2547;<?= number_format((float) ($actLatest ?? 0), 2) ?>
                  </button>
                </form>
              </div>

              <form id="ajaxNegotiationForm" method="POST" action="index.php?page=host-dashboard" class="chat-composer" novalidate>
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                <input type="hidden" name="form_type" value="send_negotiation" />
                <input
                  type="hidden"
                  id="negotiationConversationId"
                  name="conversation_id"
                  value="<?= (int) ($activeConversation['id'] ?? 0) ?>"
                />

                <div class="chat-composer-grid">
                  <div>
                    <label for="negotiationMessageInput" class="form-label">Reply Message</label>
                    <input
                      type="text"
                      id="negotiationMessageInput"
                      name="message"
                      class="form-control"
                      placeholder="Reply to guest or explain your counter-offer..."
                      required
                    />
                  </div>

                  <div>
                    <label for="negotiationOfferInput" class="form-label">Counter-Offer (&#2547;)</label>
                    <input
                      type="number"
                      id="negotiationOfferInput"
                      name="offer_price"
                      class="form-control"
                      min="500"
                      placeholder="Optional"
                    />
                  </div>

                  <button type="submit" id="sendAjaxBtn" class="btn btn-primary">
                    Send via AJAX
                  </button>
                </div>

                <span id="negotiationCaption" class="form-hint negotiation-caption">
                  Leave Counter-Offer blank to send a regular message, or enter a price to send a counter-offer via AJAX.
                </span>
              </form>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script src="js/host-dashboard.js"></script>
</body>
</html>
