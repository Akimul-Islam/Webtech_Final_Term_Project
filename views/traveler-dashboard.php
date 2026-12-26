<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Traveler Dashboard — Localnest</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/traveler-dashboard.css" />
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
        <a href="#itineraryCard" class="sidebar-link active">
          <i class="fa-solid fa-route"></i> Itinerary &amp; Split Cost
        </a>
        <a href="#customTourRequestCard" class="sidebar-link">
          <i class="fa-solid fa-compass"></i> Request Custom Tour
        </a>
        <a href="#ajaxNegotiationCard" class="sidebar-link">
          <i class="fa-solid fa-comments"></i> Messages &amp; Offers
        </a>
        <a href="index.php?page=home" class="sidebar-link">
          <i class="fa-solid fa-magnifying-glass"></i> Browse Listings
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
        <span class="topbar-title">Traveler Workspace</span>
        <div class="topbar-user">
          <span class="badge badge-role">Traveler</span>
          <span class="topbar-user-name"><?= htmlspecialchars($traveler['full_name']) ?></span>
          <span class="avatar-circle"><?= htmlspecialchars($initials) ?></span>
        </div>
      </header>

      <main class="dashboard-content">
        <div>
          <h1 class="page-title">Welcome, <?= htmlspecialchars($traveler['full_name']) ?></h1>
          <p class="page-subtitle">Plan your itinerary, split group trip costs, request custom guided tours, and negotiate prices live.</p>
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

        <div class="grid-traveler-top">
          <section id="itineraryCard" class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Dynamic Itinerary Builder</h2>
                <p class="card-subtitle">Combine approved homestays and local tours by trip day.</p>
              </div>
              <span class="card-meta-right"><?= count($itineraryItems) ?> item(s)</span>
            </div>

            <form method="POST" action="index.php?page=traveler-dashboard" id="addItineraryForm" class="itinerary-controls">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="add_itinerary" />

              <div>
                <label for="listingRefSelect" class="form-label">Approved Homestay or Tour</label>
                <select id="listingRefSelect" name="listing_ref" class="form-control" required>
                  <?php if (empty($catalogListings)): ?>
                    <option value="">No approved listings available yet</option>
                  <?php else: ?>
                    <?php foreach ($catalogListings as $catItem): ?>
                      <option value="<?= htmlspecialchars($catItem['type'] . ':' . $catItem['id']) ?>">
                        [<?= htmlspecialchars($catItem['category']) ?>] <?= htmlspecialchars($catItem['title']) ?> — ৳<?= number_format((float) $catItem['price'], 0) ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>

              <div>
                <label for="dayNumberInput" class="form-label">Day #</label>
                <input type="number" id="dayNumberInput" name="day_number" class="form-control" min="1" max="14" value="1" required />
              </div>

              <button type="submit" class="btn btn-primary">Add</button>
            </form>

            <div class="itinerary-timeline">
              <?php if (empty($itineraryItems)): ?>
                <div class="status-banner">Your itinerary is empty. Select an approved listing above to start building your trip.</div>
              <?php else: ?>
                <?php foreach ($itineraryItems as $item): ?>
                  <div class="itinerary-item">
                    <span class="day-pill">Day <?= (int) $item['day_number'] ?></span>
                    <div>
                      <div class="itinerary-info-title"><?= htmlspecialchars($item['title']) ?></div>
                      <span class="cell-secondary"><?= htmlspecialchars($item['listing_type']) ?></span>
                    </div>
                    <span class="itinerary-price">৳<?= number_format((float) $item['price'], 0) ?></span>
                    <form method="POST" action="index.php?page=traveler-dashboard" class="inline-form">
                      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                      <input type="hidden" name="form_type" value="delete_itinerary_item" />
                      <input type="hidden" name="itinerary_item_id" value="<?= (int) $item['id'] ?>" />
                      <button type="submit" class="btn btn-remove">Remove</button>
                    </form>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </section>

          <section id="splitCostCard" class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Group Split-Cost Calculator</h2>
                <p class="card-subtitle">Auto-filled from your itinerary; adjust numbers anytime.</p>
              </div>
            </div>

            <div class="cost-input-row">
              <label for="homestaysTotalInput">Homestays Total (৳)</label>
              <input
                type="number"
                id="homestaysTotalInput"
                class="form-control"
                min="0"
                step="50"
                value="<?= htmlspecialchars(number_format($homestaysTotal, 2, '.', '')) ?>"
              />
            </div>

            <div class="cost-input-row">
              <label for="toursTotalInput">Guided Tours Total (৳)</label>
              <input
                type="number"
                id="toursTotalInput"
                class="form-control"
                min="0"
                step="50"
                value="<?= htmlspecialchars(number_format($toursTotal, 2, '.', '')) ?>"
              />
            </div>

            <div class="cost-input-row">
              <label for="participantsInput">Group Travelers</label>
              <input type="number" id="participantsInput" class="form-control" min="1" max="50" value="4" />
            </div>

            <div class="split-summary-box">
              <div class="split-summary-row">
                <span>Total Combined Trip Cost</span>
                <strong id="totalTripCost">৳<?= number_format($totalTripCost, 2) ?></strong>
              </div>
              <div class="split-per-person-row">
                <span class="split-per-person-label">Cost Per Traveler</span>
                <span id="perPersonCost" class="split-per-person-value">৳<?= number_format($perPersonCost, 2) ?></span>
              </div>
            </div>
          </section>
        </div>

        <section id="customTourRequestCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Request a Custom Local Tour</h2>
              <p class="card-subtitle">Post your trip plan so local guides can submit custom itinerary bids.</p>
            </div>
          </div>

          <form method="POST" action="index.php?page=traveler-dashboard">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
            <input type="hidden" name="form_type" value="request_custom_tour" />

            <div class="tour-req-grid">
              <div>
                <label for="reqDestination" class="form-label">Destination</label>
                <input type="text" id="reqDestination" name="destination" class="form-control" placeholder="e.g. Sreemangal Tea Gardens" required />
              </div>

              <div>
                <label for="reqDate" class="form-label">Preferred Date</label>
                <input type="date" id="reqDate" name="preferred_date" class="form-control" required />
              </div>

              <div>
                <label for="reqGroupSize" class="form-label">Group Size</label>
                <input type="number" id="reqGroupSize" name="group_size" class="form-control" min="1" max="50" value="2" required />
              </div>

              <div>
                <label for="reqBudget" class="form-label">Target Budget (৳)</label>
                <input type="number" id="reqBudget" name="budget" class="form-control" min="500" max="100000" placeholder="2500" required />
              </div>
            </div>

            <div class="form-group">
              <label for="reqNotes" class="form-label">What You Want to Explore</label>
              <textarea id="reqNotes" name="notes" class="form-control" placeholder="Describe sights, local food, or transport preferences..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Post Custom Tour Request</button>
          </form>
        </section>

        <section id="ajaxNegotiationCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Booking Price Negotiation Chat (AJAX)</h2>
              <p class="card-subtitle">Send messages and Taka price offers to Hosts or Guides without reloading the page.</p>
            </div>
            <span class="badge badge-info">AJAX Live</span>
          </div>

          <div class="negotiation-grid">
            <div>
              <div class="conv-list-header">
                <span>Conversations</span>
                <span><?= count($conversations) ?></span>
              </div>

              <?php if (empty($conversations)): ?>
                <p class="form-hint">No conversations yet. Click <strong>View / Book</strong> on any approved listing on the <a href="index.php?page=home">Homepage</a> to start negotiating.</p>
              <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                  <a
                    href="index.php?page=traveler-dashboard&amp;conv=<?= (int) $conv['id'] ?>#ajaxNegotiationCard"
                    class="conv-item <?= ($activeConversation && (int) $activeConversation['id'] === (int) $conv['id']) ? 'active' : '' ?>"
                  >
                    <div class="conv-name">
                      <?= htmlspecialchars($conv['partner_name']) ?> (<?= htmlspecialchars($conv['partner_role']) ?>)
                    </div>
                    <div class="conv-listing">
                      <?= htmlspecialchars($conv['listing_title']) ?> · Listed ৳<?= number_format((float) $conv['listed_price'], 0) ?>
                    </div>
                  </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="chat-panel">
              <?php if ($activeConversation): ?>
                <div class="chat-header">
                  <div>
                    <div class="chat-header-title">
                      <?= htmlspecialchars($activeConversation['partner_name']) ?> — <?= htmlspecialchars($activeConversation['listing_title']) ?>
                    </div>
                    <div class="chat-header-meta">
                      <?= htmlspecialchars($activeConversation['partner_role']) ?> · Listed Price: ৳<?= number_format((float) $activeConversation['listed_price'], 2) ?>
                    </div>
                  </div>
                  <span class="badge <?= $activeConversation['offer_status'] === 'Settled' ? 'badge-approved' : 'badge-pending' ?>">
                    <?= htmlspecialchars($activeConversation['offer_status']) ?>
                  </span>
                </div>

                <div id="chatMessagesContainer" class="chat-messages">
                  <?php if (empty($activeMessages)): ?>
                    <p id="emptyMessagesHint" class="form-hint">Send your first message or price offer below.</p>
                  <?php else: ?>
                    <?php foreach ($activeMessages as $msg): ?>
                      <?php $isMine = ((int) $msg['sender_id'] === $travelerId); ?>
                      <div class="chat-bubble-wrap <?= $isMine ? 'outgoing' : 'incoming' ?>">
                        <div class="chat-bubble">
                          <?= htmlspecialchars($msg['message_text']) ?>
                          <?php if ($msg['offer_price'] !== null): ?>
                            (Offer: ৳<?= number_format((float) $msg['offer_price'], 2) ?>)
                          <?php endif; ?>
                        </div>
                        <span class="chat-timestamp">
                          <?= $isMine ? 'You' : htmlspecialchars($msg['sender_name']) ?> · <?= htmlspecialchars(date('g:i A', strtotime($msg['created_at']))) ?>
                        </span>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>

                <div class="settlement-bar <?= $activeConversation['offer_status'] === 'Settled' ? 'settlement-settled' : '' ?>">
                  <?php if ($activeConversation['offer_status'] === 'Settled'): ?>
                    <span>
                      <i class="fa-solid fa-circle-check"></i>
                      Deal settled at ৳<?= number_format((float) $activeConversation['settled_price'], 2) ?> with <?= htmlspecialchars($activeConversation['partner_name']) ?>.
                    </span>
                  <?php else: ?>
                    <span id="latestOfferText">
                      <?php if ($activeConversation['latest_offer'] !== null): ?>
                        Latest traveler offer: ৳<?= number_format((float) $activeConversation['latest_offer'], 2) ?> (waiting for partner approval)
                      <?php else: ?>
                        Enter an optional Taka offer below to propose a custom price.
                      <?php endif; ?>
                    </span>
                  <?php endif; ?>
                </div>

                <form id="ajaxNegotiationForm" class="chat-composer">
                  <input type="hidden" name="conversation_id" value="<?= (int) $activeConversation['id'] ?>" />
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />

                  <div class="chat-composer-grid">
                    <input
                      type="text"
                      id="negotiationMessageInput"
                      name="message"
                      class="form-control"
                      placeholder="Write a message to <?= htmlspecialchars($activeConversation['partner_name']) ?>..."
                      required
                    />
                    <input
                      type="number"
                      id="negotiationOfferInput"
                      name="offer_price"
                      class="form-control"
                      min="500"
                      max="100000"
                      placeholder="Offer ৳ (opt.)"
                    />
                    <button type="submit" class="btn btn-primary">
                      <i class="fa-solid fa-paper-plane"></i> Send
                    </button>
                  </div>
                  <span id="negotiationCaption" class="form-hint">Sent asynchronously via Fetch JSON API.</span>
                </form>
              <?php else: ?>
                <div class="chat-messages">
                  <p class="form-hint">Select or start a conversation from an approved listing to chat and negotiate.</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script src="js/traveler-dashboard.js"></script>
  <script src="js/negotiation.js"></script>
</body>
</html>
