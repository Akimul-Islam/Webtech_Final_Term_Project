<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Traveler Dashboard — Localnest</title>
  <link rel="stylesheet" href="css/traveler-dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body data-page="traveler-dashboard">

  <div class="app-shell">

    <aside class="sidebar">
      <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-logo">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
          <span>localnest</span>
        </a>
      </div>

      <nav class="sidebar-nav" aria-label="Traveler Sidebar Navigation">
        <a href="index.php?page=traveler-dashboard" class="sidebar-link active">
          <i class="fa-solid fa-table-cells-large"></i>
          <span>Dashboard</span>
        </a>

        <a href="index.php?page=home#featuredSection" class="sidebar-link">
          <i class="fa-regular fa-compass"></i>
          <span>Browse Stays/Tours</span>
        </a>

        <a href="#itineraryBuilderCard" class="sidebar-link">
          <i class="fa-regular fa-calendar"></i>
          <span>My Itinerary</span>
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
          <span class="topbar-user-name"><?= htmlspecialchars($traveler['full_name']) ?></span>
          <span class="badge badge-role">Role: Traveler</span>
          <div class="avatar-circle">
            <?php if (!empty($traveler['profile_photo'])): ?>
              <img src="<?= htmlspecialchars($traveler['profile_photo']) ?>" alt="Avatar" class="avatar-img" />
            <?php else: ?>
              <?= htmlspecialchars($initials) ?>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <main class="dashboard-content">
        <div class="page-header">
          <h1 class="page-title">Traveler Dashboard</h1>
          <p class="page-subtitle">
            Plan your itinerary, split trip costs, and connect with local hosts and guides.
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

        <div class="grid-traveler-top">

          <section id="itineraryBuilderCard" class="card" aria-labelledby="itineraryHeading">
            <div class="card-header">
              <div>
                <h2 id="itineraryHeading" class="card-title">Smart Itinerary Builder</h2>
                <p id="itinerarySummarySubtitle" class="card-subtitle">
                  Your Bangladesh getaway &middot; <?= (int) $totalDays ?> day(s), <?= count($itineraryItems) ?> saved experience(s).
                </p>
              </div>
            </div>

            <form id="addItineraryForm" method="POST" action="index.php?page=traveler-dashboard" class="itinerary-controls" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="add_itinerary" />
              <div>
                <label for="savedListingSelect" class="form-label">Saved destination / listing</label>
                <select id="savedListingSelect" name="saved_listing" class="form-control">
                  <?php foreach ($catalogListings as $catItem): ?>
                    <?php
                      $itType = ($catItem['category'] === 'Homestay') ? 'Homestay' : 'Tour';
                      $itMeta = ($itType === 'Homestay') ? '1 night · entire stay' : 'Guided · group price';
                      $optVal = $catItem['title'] . '|' . $itType . '|' . $itMeta . '|' . $catItem['price'];
                    ?>
                    <option value="<?= htmlspecialchars($optVal) ?>">
                      <?= htmlspecialchars($catItem['title']) ?> (&#2547;<?= number_format((float) $catItem['price'], 0) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div>
                <label for="itineraryDayInput" class="form-label">Day #</label>
                <input
                  type="number"
                  id="itineraryDayInput"
                  name="day_number"
                  class="form-control"
                  value="3"
                  min="1"
                  max="14"
                  required
                />
              </div>

              <button type="submit" class="btn btn-primary">+ Add to Itinerary</button>
            </form>

            <div id="itineraryTimeline" class="itinerary-timeline">
              <?php if (empty($itineraryItems)): ?>
                <p class="form-hint">Your itinerary is empty. Select a destination above and click + Add to Itinerary.</p>
              <?php else: ?>
                <?php foreach ($itineraryItems as $item): ?>
                  <div
                    class="itinerary-item"
                    data-day="<?= (int) $item['day_number'] ?>"
                    data-type="<?= htmlspecialchars($item['item_type']) ?>"
                    data-price="<?= htmlspecialchars((string) $item['price']) ?>"
                  >
                    <span class="day-pill">Day <?= (int) $item['day_number'] ?></span>
                    <div>
                      <div class="itinerary-info-title"><?= htmlspecialchars($item['title']) ?></div>
                      <div class="itinerary-info-meta">
                        <span class="badge <?= $item['item_type'] === 'Homestay' ? 'badge-info' : 'badge-neutral' ?>">
                          <?= htmlspecialchars($item['item_type']) ?>
                        </span>
                        <span><?= htmlspecialchars($item['details']) ?></span>
                      </div>
                    </div>
                    <div class="itinerary-price">&#2547;<?= number_format((float) $item['price'], 2) ?></div>

                    <div class="itinerary-actions-group">
                      <form method="POST" action="index.php?page=traveler-dashboard" class="inline-form">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                        <input type="hidden" name="form_type" value="update_itinerary_day" />
                        <input type="hidden" name="itinerary_item_id" value="<?= (int) $item['id'] ?>" />
                        <input
                          type="number"
                          name="day_number"
                          value="<?= (int) $item['day_number'] ?>"
                          min="1"
                          max="14"
                          class="form-control day-edit-input"
                          aria-label="Update Day Number"
                        />
                        <button type="submit" class="btn btn-sm-update">Update</button>
                      </form>

                      <form method="POST" action="index.php?page=traveler-dashboard" class="inline-form">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                        <input type="hidden" name="form_type" value="delete_itinerary_item" />
                        <input type="hidden" name="itinerary_item_id" value="<?= (int) $item['id'] ?>" />
                        <button type="submit" class="btn btn-remove btn-remove-itinerary">Remove</button>
                      </form>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </section>

          <section class="card" aria-labelledby="splitCostHeading">
            <div class="card-header">
              <div>
                <h2 id="splitCostHeading" class="card-title">Split Cost Calculator</h2>
                <p class="card-subtitle">Share the cost of your selected itinerary.</p>
              </div>
            </div>

            <div class="cost-input-row">
              <span>Homestays Total (&#2547;)</span>
              <input
                type="number"
                id="homestaysTotalInput"
                value="<?= number_format($homestaysTotal, 2, '.', '') ?>"
                min="0"
                step="100"
                aria-label="Homestays Total in Taka"
              />
            </div>

            <div class="cost-input-row cost-input-row-spaced">
              <span>Tours Total (&#2547;)</span>
              <input
                type="number"
                id="toursTotalInput"
                value="<?= number_format($toursTotal, 2, '.', '') ?>"
                min="0"
                step="100"
                aria-label="Tours Total in Taka"
              />
            </div>

            <div class="form-group">
              <label for="participantsInput" class="form-label">Number of Participants</label>
              <input
                type="number"
                id="participantsInput"
                class="form-control"
                value="4"
                min="1"
                max="50"
              />
            </div>

            <div class="split-summary-box">
              <div class="split-summary-row">
                <span>Total Trip Cost</span>
                <strong id="totalTripCostDisplay">&#2547;<?= number_format($totalTripCost, 2, '.', '') ?></strong>
              </div>
              <div class="split-per-person-row">
                <span class="split-per-person-label">Cost Per Person (&#2547;)</span>
                <span id="costPerPersonDisplay" class="split-per-person-value"><?= number_format($perPersonCost, 2, '.', '') ?></span>
              </div>
            </div>

            <p id="splitCostFootnote" class="form-hint">
              Based on listed prices for all 4 participants. Negotiation offers are not included.
            </p>
          </section>
        </div>

        <section id="ajaxNegotiationCard" class="card" aria-labelledby="negotiationHeading">
          <div class="card-header">
            <div>
              <h2 id="negotiationHeading" class="card-title">AJAX Booking Negotiation</h2>
              <p class="card-subtitle">
                Message your hosts and guides, and discuss a price before booking.
              </p>
            </div>
          </div>

          <div class="negotiation-grid">
            <div>
              <div class="conv-list-header">
                <span>Active conversations</span>
                <span id="activeConvCount"><?= count($conversations) ?></span>
              </div>

              <?php foreach ($conversations as $conv): ?>
                <?php
                  $isActive = $activeConversation && ((int) $activeConversation['id'] === (int) $conv['id']);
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
                    <div class="avatar-circle"><?= htmlspecialchars($conv['partner_initials']) ?></div>
                    <div class="conv-name-wrap">
                      <div class="conv-name">
                        <span><?= htmlspecialchars($conv['partner_name']) ?></span>
                        <span class="conv-time"><?= htmlspecialchars($conv['last_time']) ?></span>
                      </div>
                      <div class="conv-role"><?= htmlspecialchars($conv['partner_role']) ?></div>
                    </div>
                  </div>
                  <div class="conv-listing-row">
                    <div class="conv-listing"><?= htmlspecialchars($conv['listing_title']) ?></div>
                    <span class="conv-offer-pill <?= $pillClass ?>"><?= htmlspecialchars($pillText) ?></span>
                  </div>
                  <div class="conv-preview"><?= htmlspecialchars($conv['last_preview']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="chat-panel" data-viewer-type="traveler">
              <?php
                $actStatus   = $activeConversation['offer_status'] ?? 'Open';
                $actSettled  = isset($activeConversation['settled_price']) && $activeConversation['settled_price'] !== null
                    ? (float) $activeConversation['settled_price'] : null;
                $actLatest   = isset($activeConversation['latest_offer']) && $activeConversation['latest_offer'] !== null
                    ? (float) $activeConversation['latest_offer'] : null;
                $actOfferedBy = $activeConversation['offered_by'] ?? null;
                $actListed   = (float) ($activeConversation['listed_price'] ?? 0);

                $barClass = '';
                $canSettle = false;
                if ($actStatus === 'Settled' && $actSettled !== null) {
                    $barClass = 'settlement-settled';
                    $barText  = 'Price Settled at ৳' . number_format($actSettled, 2) . ' — Synced to your Smart Itinerary & Split Cost Calculator.';
                } elseif ($actLatest !== null && $actOfferedBy === 'partner') {
                    $barClass  = 'settlement-pending';
                    $canSettle = true;
                    $barText   = 'Counter-offer from ' . ($activeConversation['partner_name'] ?? 'Host/Guide') . ': ৳' . number_format($actLatest, 2) . ' (Listed: ৳' . number_format($actListed, 2) . ')';
                } elseif ($actLatest !== null && $actOfferedBy === 'traveler') {
                    $barText = 'Your offer of ৳' . number_format($actLatest, 2) . ' is pending — waiting for ' . ($activeConversation['partner_name'] ?? 'Host/Guide') . ' to accept or counter.';
                } else {
                    $barText = 'No offer settled yet. Send an offer below to negotiate the price.';
                }
              ?>
              <div class="chat-header">
                <div class="chat-header-left">
                  <div id="chatHeaderAvatar" class="avatar-circle">
                    <?= htmlspecialchars($activeConversation['partner_initials'] ?? 'LN') ?>
                  </div>
                  <div>
                    <div id="chatHeaderTitle" class="chat-header-title">
                      <?= htmlspecialchars(($activeConversation['partner_name'] ?? 'Host') . ' · ' . ($activeConversation['partner_role'] ?? 'Host')) ?>
                    </div>
                    <div id="chatHeaderMeta" class="chat-header-meta">
                      <?= htmlspecialchars($activeConversation['listing_meta'] ?? '') ?>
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
                    $isMine      = ($msg['sender_type'] === 'traveler');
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
                <form id="settleNegotiationForm" method="POST" action="index.php?page=traveler-dashboard" class="<?= $canSettle ? 'inline-form' : 'inline-form is-hidden' ?>">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                  <input type="hidden" name="form_type" value="settle_negotiation" />
                  <input type="hidden" id="settleConversationId" name="conversation_id" value="<?= (int) ($activeConversation['id'] ?? 0) ?>" />
                  <button type="submit" id="settleOfferBtn" class="btn-settle-offer">
                    Accept &amp; Settle &#2547;<?= number_format((float) ($actLatest ?? 0), 2) ?>
                  </button>
                </form>
              </div>

              <form id="ajaxNegotiationForm" method="POST" action="index.php?page=traveler-dashboard" class="chat-composer" novalidate>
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
                    <label for="negotiationMessageInput" class="form-label">Message</label>
                    <input
                      type="text"
                      id="negotiationMessageInput"
                      name="message"
                      class="form-control"
                      placeholder="Write a message or propose a price..."
                      required
                    />
                  </div>

                  <div>
                    <label for="negotiationOfferInput" class="form-label">Offer Price (&#2547;)</label>
                    <input
                      type="number"
                      id="negotiationOfferInput"
                      name="offer_price"
                      class="form-control"
                      value="<?= htmlspecialchars((string) ($actLatest ?? max(500, $actListed - 200))) ?>"
                      min="500"
                      placeholder="Optional"
                    />
                  </div>

                  <button type="submit" id="sendAjaxBtn" class="btn btn-primary">
                    Send via AJAX
                  </button>
                </div>

                <span id="negotiationCaption" class="form-hint negotiation-caption">
                  Messages and offers sync in real time with your Host or Guide via AJAX (api/negotiations.php).
                </span>
              </form>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script src="js/traveler-dashboard.js"></script>
</body>
</html>
