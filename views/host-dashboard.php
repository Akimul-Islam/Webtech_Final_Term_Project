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
          <span class="topbar-user-name">Meherunnissa Ponni</span>
          <span class="badge badge-role">Role: Homestay Host</span>
          <div class="avatar-circle">MP</div>
        </div>
      </header>

      <main class="dashboard-content">
        <div class="page-header">
          <h1 class="page-title">Homestay Host Dashboard</h1>
          <p class="page-subtitle">
            Welcome back, Meherunnissa. Track your earnings, set seasonal rates, and manage booking requests.
          </p>
        </div>

        <section aria-labelledby="analyticsHeading" class="analytics-section">
          <div class="analytics-header">
            <h2 id="analyticsHeading" class="card-title">
              Earnings &amp; Booking Analytics
            </h2>
            <span class="card-meta-right">As of October 23, 2026 &middot; BDT (&#2547;)</span>
          </div>
          <div class="grid-3-kpi">
            <div class="kpi-card">
              <div class="kpi-label">Confirmed Bookings This Month</div>
              <div id="kpiConfirmedCount" class="kpi-value">18</div>
              <div class="kpi-subtext">October 2026 &middot; to date</div>
            </div>

            <div class="kpi-card">
              <div class="kpi-label">Estimated Gross Earnings (&#2547;)</div>
              <div id="kpiGrossEarnings" class="kpi-value">43,200.00</div>
              <div class="kpi-subtext">Confirmed bookings only</div>
            </div>

            <div class="kpi-card">
              <div class="kpi-label">Net Income After Commission (&#2547;)</div>
              <div id="kpiNetIncome" class="kpi-value kpi-value-blue">38,880.00</div>
              <div id="kpiCommissionSubtext" class="kpi-subtext">&#2547;4,320.00 estimated commission</div>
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
                    <th class="text-right">Commission &middot; 10% (&#2547;)</th>
                    <th class="text-right">Est. net (&#2547;)</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="row-current-month">October 2026 &middot; current</td>
                    <td id="octBookingsCell" class="text-right fw-bold">18</td>
                    <td id="octGrossCell" class="text-right fw-bold">43,200.00</td>
                    <td id="octCommCell" class="text-right fw-bold">4,320.00</td>
                    <td id="octNetCell" class="text-right fw-bold">38,880.00</td>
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
            Estimates assume a 10% Localnest commission: net = gross &minus; commission. Pending requests, taxes, and other expenses are excluded.
          </p>
        </section>

        <section id="myListingsCard" class="card" aria-labelledby="myListingsHeading">
          <div class="section-subrow">
            <div>
              <h2 id="myListingsHeading" class="card-title">My Homestay Listings &amp; Place Photos</h2>
              <p class="card-subtitle">Add a new homestay property, upload place photos for Admin verification, or remove old listings.</p>
            </div>
            <span id="hostListingCount" class="card-meta-right">2 listings</span>
          </div>

          <div class="listing-grid-layout">
            <form id="addHomestayListingForm" method="POST" action="index.php?page=host-dashboard" enctype="multipart/form-data" novalidate>
              <input type="hidden" name="form_type" value="add_homestay_listing" />

              <div class="form-group">
                <label for="homestayTitleInput" class="form-label">Homestay Title</label>
                <input
                  type="text"
                  id="homestayTitleInput"
                  name="homestay_title"
                  class="form-control"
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
                    value="1800"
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
                ></textarea>
              </div>

              <button type="submit" class="btn btn-primary">Submit Listing &amp; Photos</button>
              <span id="homestayListingFeedback" class="form-hint mt-8">New listings are sent to the Admin for photo verification before publishing.</span>
            </form>

            <div>
              <div class="table-responsive">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Homestay &amp; Location</th>
                      <th>Base Rate</th>
                      <th>Photos</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="hostListingsTableBody">
                    <tr>
                      <td>
                        <span class="cell-primary">Srimangal Green Homestay</span>
                        <span class="cell-secondary">Srimangal, Sylhet</span>
                      </td>
                      <td>
                        <span class="cell-primary">&#2547;1,500</span>
                        <span class="cell-secondary">/ night</span>
                      </td>
                      <td>
                        <span class="cell-secondary">6 photos &middot; JPG</span>
                      </td>
                      <td>
                        <span class="badge badge-approved">Approved</span>
                      </td>
                      <td>
                        <button type="button" class="btn btn-reject btn-delete-listing">Delete</button>
                      </td>
                    </tr>

                    <tr>
                      <td>
                        <span class="cell-primary">Cox's Bazar Sea Breeze Villa</span>
                        <span class="cell-secondary">Inani Beach, Cox's Bazar</span>
                      </td>
                      <td>
                        <span class="cell-primary">&#2547;2,500</span>
                        <span class="cell-secondary">/ night</span>
                      </td>
                      <td>
                        <span class="cell-secondary">4 photos &middot; JPG</span>
                      </td>
                      <td>
                        <span class="badge badge-pending">Pending</span>
                      </td>
                      <td>
                        <button type="button" class="btn btn-reject btn-delete-listing">Delete</button>
                      </td>
                    </tr>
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
              <input type="hidden" name="form_type" value="seasonal_pricing" />
              <div class="form-group">
                <label for="seasonalListingSelect" class="form-label">Select Homestay Listing</label>
                <select id="seasonalListingSelect" name="homestay_listing" class="form-control">
                  <option value="Srimangal Green Homestay">Srimangal Green Homestay</option>
                  <option value="Cox's Bazar Sea Breeze Villa">Cox's Bazar Sea Breeze Villa</option>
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
                <span id="seasonalRuleCount" class="card-meta-right">2 rules</span>
              </div>
              <p class="form-hint mt-0 mb-10">
                Srimangal Green Homestay &middot; Base rate &#2547;1,500 / night
              </p>

              <div id="seasonalRulesList">
                <div class="seasonal-rule-item">
                  <div>
                    <div class="cell-primary rule-name">Weekend</div>
                    <div class="cell-secondary">Oct 1 &ndash; Nov 30, 2026 &middot; Sat &amp; Sun</div>
                  </div>
                  <div class="rule-right-group">
                    <div class="text-right">
                      <div class="cell-primary rule-price">&#2547;1,800</div>
                      <div class="cell-secondary">/ night</div>
                    </div>
                    <button type="button" class="btn btn-reject btn-delete-rule">Delete</button>
                  </div>
                </div>

                <div class="seasonal-rule-item">
                  <div>
                    <div class="cell-primary rule-name">Holiday</div>
                    <div class="cell-secondary">Dec 24 &ndash; Dec 31, 2026 &middot; Every night</div>
                  </div>
                  <div class="rule-right-group">
                    <div class="text-right">
                      <div class="cell-primary rule-price">&#2547;2,200</div>
                      <div class="cell-secondary">/ night</div>
                    </div>
                    <button type="button" class="btn btn-reject btn-delete-rule">Delete</button>
                  </div>
                </div>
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
              <div class="toggle-wrap">
                <span id="instantBookingStateText">Off</span>
                <button
                  type="button"
                  id="instantBookingToggle"
                  class="toggle-switch"
                  role="switch"
                  aria-checked="false"
                  aria-label="Allow Instant Booking"
                ></button>
              </div>
            </div>

            <div class="section-subrow">
              <span class="subrow-title">Srimangal Green Homestay</span>
              <span id="hostPendingBadge" class="badge badge-info">3 pending requests</span>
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
                  <!-- Request 1 -->
                  <tr data-request-price="2800">
                    <td>
                      <span class="cell-primary">Tanvir Ahmed</span>
                      <span class="cell-secondary">2 guests</span>
                    </td>
                    <td>
                      <span class="d-block">Oct 25, 2026</span>
                      <span class="d-block">Oct 28, 2026</span>
                      <span class="cell-secondary">2 nights</span>
                    </td>
                    <td>
                      <span class="cell-primary">&#2547;2,800.00</span>
                      <span class="cell-secondary">Stay total</span>
                    </td>
                    <td class="request-status-cell">
                      <span class="badge badge-pending">Pending</span>
                    </td>
                    <td class="request-actions-cell">
                      <div class="action-btns">
                        <button type="button" class="btn btn-accept btn-host-accept">Accept</button>
                        <button type="button" class="btn btn-reject btn-host-reject">Reject</button>
                      </div>
                    </td>
                  </tr>

                  <tr data-request-price="3000">
                    <td>
                      <span class="cell-primary">Nusrat Jahan</span>
                      <span class="cell-secondary">2 guests</span>
                    </td>
                    <td>
                      <span class="d-block">Oct 29, 2026</span>
                      <span class="d-block">Nov 1, 2026</span>
                      <span class="cell-secondary">2 nights</span>
                    </td>
                    <td>
                      <span class="cell-primary">&#2547;3,000.00</span>
                      <span class="cell-secondary">Stay total</span>
                    </td>
                    <td class="request-status-cell">
                      <span class="badge badge-pending">Pending</span>
                    </td>
                    <td class="request-actions-cell">
                      <div class="action-btns">
                        <button type="button" class="btn btn-accept btn-host-accept">Accept</button>
                        <button type="button" class="btn btn-reject btn-host-reject">Reject</button>
                      </div>
                    </td>
                  </tr>

                  <tr data-request-price="2400">
                    <td>
                      <span class="cell-primary">Farhan Sadik</span>
                      <span class="cell-secondary">2 guests</span>
                    </td>
                    <td>
                      <span class="d-block">Nov 4, 2026</span>
                      <span class="d-block">Nov 6, 2026</span>
                      <span class="cell-secondary">2 nights</span>
                    </td>
                    <td>
                      <span class="cell-primary">&#2547;2,400.00</span>
                      <span class="cell-secondary">Stay total</span>
                    </td>
                    <td class="request-status-cell">
                      <span class="badge badge-pending">Pending</span>
                    </td>
                    <td class="request-actions-cell">
                      <div class="action-btns">
                        <button type="button" class="btn btn-accept btn-host-accept">Accept</button>
                        <button type="button" class="btn btn-reject btn-host-reject">Reject</button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p id="instantBookingFootnote" class="form-hint mt-14">
              Instant booking is off. New requests require your approval. Accepting confirms the booking at the negotiated stay total; rejecting declines the request.
            </p>
          </section>

        </div>
      </main>
    </div>
  </div>

  <script src="js/host-dashboard.js"></script>
</body>
</html>
