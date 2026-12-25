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
          <span class="topbar-user-name"><?= htmlspecialchars($guide['full_name']) ?></span>
          <span class="badge badge-role">Role: Local Tour Guide</span>
          <div class="avatar-circle">
            <?php if (!empty($guide['profile_photo'])): ?>
              <img src="<?= htmlspecialchars($guide['profile_photo']) ?>" alt="Avatar" class="avatar-img" />
            <?php else: ?>
              <?= htmlspecialchars($initials) ?>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <main class="dashboard-content">
        <div class="page-header">
          <h1 class="page-title">Local Tour Guide Dashboard</h1>
          <p class="page-subtitle">
            Welcome back, <?= htmlspecialchars($firstName) ?>. Send personalized offers, manage your tours, and keep your portfolio up to date.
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

        <?php $firstReq = !empty($openRequests) ? $openRequests[0] : null; ?>

        <section id="customTourBiddingCard" class="card" aria-labelledby="customBiddingHeading">
          <div class="card-header">
            <div>
              <h2 id="customBiddingHeading" class="card-title">Custom Tour Bidding</h2>
              <p class="card-subtitle">
                Select an open traveler request and send a tailored itinerary and price.
              </p>
            </div>
            <span id="openRequestsCounter" class="card-meta-right">
              <?= count($openRequests) ?> open request(s)
            </span>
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
                <?php foreach ($openRequests as $idx => $req): ?>
                  <tr
                    class="row-clickable <?= $idx === 0 ? 'row-selected' : '' ?>"
                    data-traveler="<?= htmlspecialchars($req['traveler_name']) ?>"
                    data-destination="<?= htmlspecialchars($req['destination']) ?>"
                    data-date="<?= htmlspecialchars($req['preferred_date']) ?>"
                    data-group="<?= htmlspecialchars($req['group_label']) ?>"
                    data-price="<?= number_format((float) $req['default_offer_price'], 2, '.', '') ?>"
                    data-itinerary="<?= htmlspecialchars($req['suggested_itinerary']) ?>"
                  >
                    <td>
                      <label class="request-radio-label">
                        <input type="radio" name="selectedTourRequestRadio" <?= $idx === 0 ? 'checked' : '' ?> />
                        <span class="traveler-name-span"><?= htmlspecialchars($req['traveler_name']) ?></span>
                      </label>
                    </td>
                    <td><?= htmlspecialchars($req['destination']) ?></td>
                    <td><?= htmlspecialchars($req['preferred_date']) ?></td>
                    <td><?= htmlspecialchars($req['group_label']) ?></td>
                    <td class="text-right fw-bold">&#2547;<?= number_format((float) $req['budget'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div>
            <div class="bid-summary-row">
              <h3 class="bid-summary-title">Submit Personalized Offer</h3>
              <span id="bidTargetSummary" class="bid-summary-target">
                <?php if ($firstReq): ?>
                  For <?= htmlspecialchars($firstReq['traveler_name']) ?> &middot; <?= htmlspecialchars($firstReq['destination']) ?> &middot; <?= htmlspecialchars($firstReq['preferred_date']) ?> &middot; <?= htmlspecialchars($firstReq['group_label']) ?>
                <?php endif; ?>
              </span>
            </div>

            <form id="submitTourBidForm" method="POST" action="index.php?page=guide-dashboard" class="bid-form-grid" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="submit_bid" />
              <input
                type="hidden"
                id="selectedTourRequestInput"
                name="selected_tour_request"
                value="<?= htmlspecialchars($firstReq['traveler_name'] ?? 'Tasnim Zara') ?>"
              />
              <div>
                <div class="form-group mb-6">
                  <label for="bidProposedPrice" class="form-label">Proposed Price (&#2547;)</label>
                  <input
                    type="number"
                    id="bidProposedPrice"
                    name="proposed_price"
                    class="form-control"
                    value="<?= number_format((float) ($firstReq['default_offer_price'] ?? 1800), 2, '.', '') ?>"
                    min="500"
                    step="50"
                    required
                  />
                </div>
                <span id="bidGroupHelperText" class="form-hint mb-14">
                  Total for all <?= htmlspecialchars($firstReq['group_label'] ?? '4 travelers') ?> &middot; BDT (&#2547;)
                </span>
                <button type="submit" class="btn btn-primary">Send Bid</button>
              </div>

              <div>
                <label for="bidProposedItinerary" class="form-label">Proposed Itinerary &amp; Activity Details</label>
                <textarea
                  id="bidProposedItinerary"
                  name="proposed_itinerary"
                  class="form-control bid-itinerary-textarea"
                  required
                ><?= htmlspecialchars($firstReq['suggested_itinerary'] ?? '') ?></textarea>
              </div>
            </form>
          </div>

          <div class="bids-divider">
            <div class="bids-subhead-row">
              <h3 class="bid-summary-title">My Submitted Bids</h3>
              <span id="submittedBidsCount" class="card-meta-right">
                <?= count($submittedBids) ?> <?= count($submittedBids) === 1 ? 'active bid' : 'active bids' ?>
              </span>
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
                  <?php if (empty($submittedBids)): ?>
                    <tr>
                      <td colspan="4">No submitted bids yet. Choose a traveler request above and click Send Bid.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($submittedBids as $bid): ?>
                      <tr>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($bid['traveler_name']) ?></span>
                          <span class="cell-secondary"><?= htmlspecialchars($bid['destination']) ?> &middot; <?= htmlspecialchars($bid['tour_date']) ?></span>
                        </td>
                        <td class="fw-bold">&#2547;<?= number_format((float) $bid['proposed_price'], 2) ?></td>
                        <td><span class="badge badge-pending"><?= htmlspecialchars($bid['status']) ?></span></td>
                        <td>
                          <form method="POST" action="index.php?page=guide-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="withdraw_bid" />
                            <input type="hidden" name="bid_id" value="<?= (int) $bid['id'] ?>" />
                            <button type="submit" class="btn btn-reject btn-delete-bid">Withdraw Bid</button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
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
                  <?php if (empty($tourProgressList)): ?>
                    <tr>
                      <td colspan="4">No assigned tours in your tracker.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($tourProgressList as $prog): ?>
                      <tr>
                        <td class="fw-bold"><?= htmlspecialchars($prog['tour_title']) ?></td>
                        <td><?= htmlspecialchars($prog['traveler_name']) ?></td>
                        <td><?= htmlspecialchars($prog['tour_date']) ?></td>
                        <td>
                          <div class="action-btns">
                            <form method="POST" action="index.php?page=guide-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="update_tour_progress" />
                              <input type="hidden" name="progress_id" value="<?= (int) $prog['id'] ?>" />
                              <select name="status" class="form-control tour-status-select">
                                <option value="Scheduled" <?= $prog['status'] === 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                <option value="In Progress" <?= $prog['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="Completed" <?= $prog['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                              </select>
                              <button type="submit" class="btn btn-update btn-save-tour-status">Update</button>
                            </form>

                            <form method="POST" action="index.php?page=guide-dashboard" class="inline-form">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                              <input type="hidden" name="form_type" value="delete_tour_progress" />
                              <input type="hidden" name="progress_id" value="<?= (int) $prog['id'] ?>" />
                              <button type="submit" class="btn btn-reject btn-delete-tour">Delete</button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <p class="form-hint mt-16">
              Status options: Scheduled, In Progress, Completed.
            </p>
            <p id="tourProgressFeedback" class="form-hint">
              Choose a status, then select Update to save that tour's progress in MySQL.
            </p>
          </section>

          <section id="guidePortfolioCard" class="card" aria-labelledby="guidePortfolioHeading">
            <div class="card-header mb-10">
              <div>
                <h2 id="guidePortfolioHeading" class="card-title">Guide Portfolio &amp; Verification</h2>
              </div>
            </div>

            <?php
              $verStatus = $portfolio['verification_status'] ?? 'Verified';
              $verBadgeClass = 'badge-verified-green';
              $verMessage = 'Your guide profile is approved.';
              if ($verStatus === 'Pending') {
                  $verBadgeClass = 'badge-pending';
                  $verMessage = 'Your portfolio submission is pending Admin review.';
              } elseif ($verStatus === 'Rejected') {
                  $verBadgeClass = 'badge-rejected';
                  $verMessage = 'Your last submission was rejected. Please upload updated documents.';
              }
            ?>
            <div class="guide-verification-row">
              <span id="guideVerificationBadge" class="badge <?= $verBadgeClass ?>">
                <?= htmlspecialchars($verStatus) ?>
              </span>
              <span id="guideVerificationText" class="guide-verification-text">
                <?= htmlspecialchars($verMessage) ?>
              </span>
            </div>

            <form id="guidePortfolioForm" method="POST" action="index.php?page=guide-dashboard" enctype="multipart/form-data" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="guide_portfolio" />
              <div class="form-group">
                <label for="guideExperienceInput" class="form-label">Previous Guiding Experience</label>
                <textarea
                  id="guideExperienceInput"
                  name="guiding_experience"
                  class="form-control guide-experience-textarea"
                  required
                ><?= htmlspecialchars($portfolio['guiding_experience'] ?? '') ?></textarea>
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
                  <span id="tourPhotosFileName" class="file-input-name">
                    <?= (int) ($portfolio['photo_count'] ?? 0) ?> file(s) on record
                  </span>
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
                  <span id="tourismCertFileName" class="file-input-name">
                    <?= htmlspecialchars($portfolio['certificate_name'] ?? 'No file chosen') ?>
                  </span>
                </div>
              </div>

              <span class="form-hint mb-16">
                Photos: JPG/PNG. Certificate: PDF/JPG. Max 5 MB per file.
              </span>

              <button type="submit" class="btn btn-primary">Submit to Admin</button>
              <span id="portfolioSubmitHint" class="form-hint mt-8">
                Portfolio changes are saved to MySQL and queued in the Admin Verification table.
              </span>
            </form>
          </section>

        </div>

        <section id="ajaxNegotiationCard" class="card negotiation-card-spaced" aria-labelledby="guideNegotiationHeading">
          <div class="card-header">
            <div>
              <h2 id="guideNegotiationHeading" class="card-title">AJAX Traveler Negotiation &amp; Price Settlement</h2>
              <p class="card-subtitle">
                Receive direct Traveler tour messages, send replies or counter-offers via AJAX, or click Accept &amp; Settle to confirm and schedule the tour.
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
                    $isActive  = $activeConversation && ((int) $activeConversation['id'] === (int) $conv['id']);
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
                    $barText  = 'Price Settled at ৳' . number_format($actSettled, 2) . ' — Scheduled in your Tour Progress Tracker above.';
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
                <form id="settleNegotiationForm" method="POST" action="index.php?page=guide-dashboard" class="<?= $canSettle ? 'inline-form' : 'inline-form is-hidden' ?>">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                  <input type="hidden" name="form_type" value="settle_negotiation" />
                  <input type="hidden" id="settleConversationId" name="conversation_id" value="<?= (int) ($activeConversation['id'] ?? 0) ?>" />
                  <button type="submit" id="settleOfferBtn" class="btn-settle-offer">
                    Accept &amp; Settle &#2547;<?= number_format((float) ($actLatest ?? 0), 2) ?>
                  </button>
                </form>
              </div>

              <form id="ajaxNegotiationForm" method="POST" action="index.php?page=guide-dashboard" class="chat-composer" novalidate>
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
                      placeholder="Reply to traveler or propose a counter-offer..."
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

  <script src="js/guide-dashboard.js"></script>
</body>
</html>
