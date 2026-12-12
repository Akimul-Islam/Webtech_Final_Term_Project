<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Local Tour Guide Dashboard — Localnest</title>
  <link rel="stylesheet" href="css/guide-dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body data-page="guide-dashboard">

  <div class="app-shell">
    <aside class="sidebar">
      <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-logo">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
          <span>localnest</span>
        </a>
      </div>

      <nav class="sidebar-nav" aria-label="Guide Sidebar Navigation">
        <a href="index.php?page=guide-dashboard" class="sidebar-link active">
          <i class="fa-solid fa-table-cells-large"></i>
          <span>Dashboard</span>
        </a>

        <a href="#customTourBiddingCard" class="sidebar-link">
          <i class="fa-regular fa-file-lines"></i>
          <span>Custom Tour Bids</span>
        </a>

        <a href="#tourProgressCard" class="sidebar-link">
          <i class="fa-regular fa-compass"></i>
          <span>Active Tours</span>
        </a>

        <a href="#guidePortfolioCard" class="sidebar-link">
          <i class="fa-regular fa-circle-check"></i>
          <span>Portfolio &amp; Verification</span>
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
          <span class="topbar-user-name">Jemam Bin Islam</span>
          <span class="badge badge-role">Role: Local Tour Guide</span>
          <div class="avatar-circle">JI</div>
        </div>
      </header>

      <main class="dashboard-content">
        <div class="page-header">
          <h1 class="page-title">Local Tour Guide Dashboard</h1>
          <p class="page-subtitle">
            Welcome back, Jemam. Send personalized offers, manage your tours, and keep your portfolio up to date.
          </p>
        </div>

        <section id="customTourBiddingCard" class="card" aria-labelledby="customBiddingHeading">
          <div class="card-header">
            <div>
              <h2 id="customBiddingHeading" class="card-title">Custom Tour Bidding</h2>
              <p class="card-subtitle">
                Select an open traveler request and send a tailored itinerary and price.
              </p>
            </div>
            <span id="openRequestsCounter" class="card-meta-right">3 open requests</span>
          </div>

          <div class="table-responsive mb-20">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Traveler Name</th>
                  <th>Destination</th>
                  <th>Preferred Date</th>
                  <th>Group Size</th>
                  <th class="text-right">Traveler Budget</th>
                </tr>
              </thead>
              <tbody id="tourBidRequestsBody">
                <tr
                  class="row-clickable row-selected"
                  data-traveler="Tasnim Zara"
                  data-destination="Srimangal, Sylhet"
                  data-date="Oct 28, 2026"
                  data-group="4 travelers"
                  data-price="1800.00"
                  data-itinerary="8:00 AM hotel pickup in Srimangal. Guided Lawachara National Park trail walk, a visit to Madhabpur Lake & Finlay Tea Estate, and traditional lunch at a local restaurant. Return by 3:00 PM.&#10;&#10;Includes private Chander Gari transport, guiding, and entry fees for 4 travelers. Lunch is paid separately."
                >
                  <td>
                    <label class="request-radio-label">
                      <input type="radio" name="selectedTourRequest" checked />
                      <span class="traveler-name-span">Tasnim Zara</span>
                    </label>
                  </td>
                  <td>Srimangal, Sylhet</td>
                  <td>Oct 28, 2026</td>
                  <td>4 travelers</td>
                  <td class="text-right fw-bold">&#2547;2,000.00</td>
                </tr>

                <tr
                  class="row-clickable"
                  data-traveler="Tanvir Ahmed"
                  data-destination="Inani Beach, Cox's Bazar"
                  data-date="Oct 30, 2026"
                  data-group="2 travelers"
                  data-price="1350.00"
                  data-itinerary="2:00 PM hotel pickup in Cox's Bazar. Scenic Marine Drive tour to Himchari Waterfall and Inani Coral Beach, sunset photography stop, and fresh seafood dinner by the beach. Return by 8:30 PM."
                >
                  <td>
                    <label class="request-radio-label">
                      <input type="radio" name="selectedTourRequest" />
                      <span class="traveler-name-span">Tanvir Ahmed</span>
                    </label>
                  </td>
                  <td>Inani Beach, Cox's Bazar</td>
                  <td>Oct 30, 2026</td>
                  <td>2 travelers</td>
                  <td class="text-right fw-bold">&#2547;1,500.00</td>
                </tr>

               
                <tr
                  class="row-clickable"
                  data-traveler="Nusrat Jahan"
                  data-destination="Sajek Valley, Rangamati"
                  data-date="Nov 2, 2026"
                  data-group="6 travelers"
                  data-price="2750.00"
                  data-itinerary="5:00 AM private Chander Gari pickup for 6 travelers from Khagrachari. Konglak Para sunrise viewpoint, Ruilui Para heritage walk, and Hazachora Waterfall visit. Return by 2:30 PM."
                >
                  <td>
                    <label class="request-radio-label">
                      <input type="radio" name="selectedTourRequest" />
                      <span class="traveler-name-span">Nusrat Jahan</span>
                    </label>
                  </td>
                  <td>Sajek Valley, Rangamati</td>
                  <td>Nov 2, 2026</td>
                  <td>6 travelers</td>
                  <td class="text-right fw-bold">&#2547;3,000.00</td>
                </tr>
              </tbody>
            </table>
          </div>


          <div>
            <div class="bid-summary-row">
              <h3 class="bid-summary-title">Submit Personalized Offer</h3>
              <span id="bidTargetSummary" class="bid-summary-target">
                For Tasnim Zara &middot; Srimangal, Sylhet &middot; Oct 28, 2026 &middot; 4 travelers
              </span>
            </div>

            <form id="submitTourBidForm" method="POST" action="index.php?page=guide-dashboard" class="bid-form-grid" novalidate>
              <input type="hidden" name="form_type" value="submit_bid" />
              <input type="hidden" id="selectedTourRequestInput" name="selected_tour_request" value="Tasnim Zara" />
              <div>
                <div class="form-group mb-6">
                  <label for="bidProposedPrice" class="form-label">Proposed Price (&#2547;)</label>
                  <input
                    type="number"
                    id="bidProposedPrice"
                    name="proposed_price"
                    class="form-control"
                    value="1800.00"
                    min="500"
                    step="50"
                    required
                  />
                </div>
                <span id="bidGroupHelperText" class="form-hint mb-14">
                  Total for all 4 travelers &middot; BDT (&#2547;)
                </span>
                <button type="submit" class="btn btn-primary">Send Bid</button>
              </div>

              <div>
                <label for="bidProposedItinerary" class="form-label">Proposed Itinerary &amp; Activity Details</label>
                <textarea id="bidProposedItinerary" name="proposed_itinerary" class="form-control bid-itinerary-textarea" required>8:00 AM hotel pickup in Srimangal. Guided Lawachara National Park trail walk, a visit to Madhabpur Lake &amp; Finlay Tea Estate, and traditional lunch at a local restaurant. Return by 3:00 PM.

Includes private Chander Gari transport, guiding, and entry fees for 4 travelers. Lunch is paid separately.</textarea>
              </div>
            </form>
          </div>

          <div class="bids-divider">
            <div class="bids-subhead-row">
              <h3 class="bid-summary-title">My Submitted Bids</h3>
              <span id="submittedBidsCount" class="card-meta-right">2 active bids</span>
            </div>

            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Traveler &amp; Destination</th>
                    <th>Offered Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="submittedBidsTableBody">
                  <tr>
                    <td>
                      <span class="cell-primary">Mahmudul Hasan</span>
                      <span class="cell-secondary">Bandarban, Chattogram &middot; Nov 5, 2026</span>
                    </td>
                    <td class="fw-bold">&#2547;2,400.00</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>
                      <button type="button" class="btn btn-reject btn-delete-bid">Withdraw Bid</button>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <span class="cell-primary">Rafiqul Islam</span>
                      <span class="cell-secondary">Ratargul, Sylhet &middot; Nov 8, 2026</span>
                    </td>
                    <td class="fw-bold">&#2547;1,600.00</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>
                      <button type="button" class="btn btn-reject btn-delete-bid">Withdraw Bid</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <div class="grid-2-col">

          <section id="tourProgressCard" class="card" aria-labelledby="tourProgressHeading">
            <div class="card-header">
              <div>
                <h2 id="tourProgressHeading" class="card-title">Tour Progress Tracker</h2>
                <p class="card-subtitle">Keep travelers informed as each assigned tour progresses.</p>
              </div>
            </div>

            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Tour Title</th>
                    <th>Traveler Name</th>
                    <th>Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="tourProgressTableBody">
                  <!-- Tour 1 -->
                  <tr>
                    <td class="fw-bold">Lawachara Rainforest Trail</td>
                    <td>MD. Akimul Islam</td>
                    <td>Oct 25, 2026</td>
                    <td>
                      <div class="action-btns">
                        <select class="form-control tour-status-select">
                          <option value="Scheduled" selected>Scheduled</option>
                          <option value="In Progress">In Progress</option>
                          <option value="Completed">Completed</option>
                        </select>
                        <button type="button" class="btn btn-update btn-save-tour-status">Update</button>
                        <button type="button" class="btn btn-reject btn-delete-tour">Delete</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Ratargul &amp; Bisnakandi Boat Tour</td>
                    <td>Farhan Sadik</td>
                    <td>Oct 23, 2026</td>
                    <td>
                      <div class="action-btns">
                        <select class="form-control tour-status-select">
                          <option value="Scheduled">Scheduled</option>
                          <option value="In Progress" selected>In Progress</option>
                          <option value="Completed">Completed</option>
                        </select>
                        <button type="button" class="btn btn-update btn-save-tour-status">Update</button>
                        <button type="button" class="btn btn-reject btn-delete-tour">Delete</button>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Sylheti Seven-Layer Tea &amp; Food Tour</td>
                    <td>Sadia Afrin</td>
                    <td>Oct 21, 2026</td>
                    <td>
                      <div class="action-btns">
                        <select class="form-control tour-status-select">
                          <option value="Scheduled">Scheduled</option>
                          <option value="In Progress">In Progress</option>
                          <option value="Completed" selected>Completed</option>
                        </select>
                        <button type="button" class="btn btn-update btn-save-tour-status">Update</button>
                        <button type="button" class="btn btn-reject btn-delete-tour">Delete</button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p class="form-hint mt-16">
              Status options: Scheduled, In Progress, Completed.
            </p>
            <p id="tourProgressFeedback" class="form-hint">
              Choose a status, then select Update to save that tour's progress.
            </p>
          </section>
          <section id="guidePortfolioCard" class="card" aria-labelledby="guidePortfolioHeading">
            <div class="card-header mb-10">
              <div>
                <h2 id="guidePortfolioHeading" class="card-title">Guide Portfolio &amp; Verification</h2>
              </div>
            </div>

            <div class="guide-verification-row">
              <span id="guideVerificationBadge" class="badge badge-verified-green">Verified</span>
              <span id="guideVerificationText" class="guide-verification-text">
                Your guide profile is approved.
              </span>
            </div>

            <form id="guidePortfolioForm" method="POST" action="index.php?page=guide-dashboard" enctype="multipart/form-data" novalidate>
              <input type="hidden" name="form_type" value="guide_portfolio" />
              <div class="form-group">
                <label for="guideExperienceInput" class="form-label">Previous Guiding Experience</label>
                <textarea id="guideExperienceInput" name="guiding_experience" class="form-control guide-experience-textarea" required>Local guide in Sylhet &amp; Chattogram Hill Tracts since 2019. I lead rainforest walks, tea estate tours, and heritage food trails across Bangladesh, guiding in Bangla and English.</textarea>
              </div>

              <div class="form-group">
                <label class="form-label">Upload Tour Photos</label>
                <div class="file-input-box">
                  <label for="tourPhotosInput" class="file-input-btn">Choose files</label>
                  <input
                    type="file"
                    id="tourPhotosInput"
                    name="tour_photos[]"
                    accept="image/jpeg,image/png"
                    multiple
                    class="is-hidden"
                  />
                  <span id="tourPhotosFileName" class="file-input-name">3 files selected</span>
                </div>
              </div>

              <div class="form-group mb-6">
                <label class="form-label">Upload Tourism Certificate (PDF/JPG)</label>
                <div class="file-input-box">
                  <label for="tourismCertInput" class="file-input-btn">Choose file</label>
                  <input
                    type="file"
                    id="tourismCertInput"
                    name="tourism_certificate"
                    accept=".pdf,image/jpeg,image/png"
                    class="is-hidden"
                  />
                  <span id="tourismCertFileName" class="file-input-name">tourism-certificate.pdf</span>
                </div>
              </div>

              <span class="form-hint mb-16">
                Photos: JPG/PNG. Certificate: PDF/JPG. Max 5 MB per file.
              </span>

              <button type="submit" class="btn btn-primary">Submit to Admin</button>
              <span id="portfolioSubmitHint" class="form-hint mt-8">
                Portfolio changes will be sent to the admin for review.
              </span>
            </form>
          </section>

        </div>
      </main>
    </div>
  </div>

  <script src="js/guide-dashboard.js"></script>
</body>
</html>
