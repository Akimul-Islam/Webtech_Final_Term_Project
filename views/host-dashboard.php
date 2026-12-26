<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Homestay Host Dashboard — Localnest</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/host-dashboard.css" />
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
        <a href="#myListingsCard" class="sidebar-link active">
          <i class="fa-solid fa-house"></i> Homestay Listings
        </a>
        <a href="#seasonalPricingCard" class="sidebar-link">
          <i class="fa-solid fa-calendar-days"></i> Seasonal Pricing
        </a>
        <a href="#bookingManagementCard" class="sidebar-link">
          <i class="fa-solid fa-clipboard-check"></i> Booking Requests
        </a>
        <a href="#ajaxNegotiationCard" class="sidebar-link">
          <i class="fa-solid fa-comments"></i> Messages &amp; Offers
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
        <span class="topbar-title">Homestay Host Workspace</span>
        <div class="topbar-user">
          <span class="badge badge-role">Host</span>
          <span class="topbar-user-name"><?= htmlspecialchars($host['full_name']) ?></span>
          <span class="avatar-circle"><?= htmlspecialchars($initials) ?></span>
        </div>
      </header>

      <main class="dashboard-content">
        <div>
          <h1 class="page-title">Host Dashboard</h1>
          <p class="page-subtitle">Publish homestays with photos, set seasonal rates, manage bookings, and settle traveler offers.</p>

          <div class="grid-3-kpi">
            <div class="kpi-card">
              <div class="kpi-label">Confirmed Stays</div>
              <div class="kpi-value"><?= (int) $earningsSummary['confirmed_count'] ?></div>
              <div class="kpi-subtext">Real confirmed bookings</div>
            </div>
            <div class="kpi-card">
              <div class="kpi-label">Gross Booking Revenue</div>
              <div class="kpi-value">৳<?= number_format((float) $earningsSummary['gross_earnings'], 2) ?></div>
              <div class="kpi-subtext">Platform fee (<?= htmlspecialchars((string) $commissionRate) ?>%): ৳<?= number_format((float) $earningsSummary['commission_amt'], 2) ?></div>
            </div>
            <div class="kpi-card">
              <div class="kpi-label">Net Host Income</div>
              <div class="kpi-value kpi-value-blue">৳<?= number_format((float) $earningsSummary['net_income'], 2) ?></div>
              <div class="kpi-subtext">After platform commission</div>
            </div>
          </div>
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

        <section id="myListingsCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Homestay Listings &amp; Place Photo Upload</h2>
              <p class="card-subtitle">New homestays go to Admin for verification before appearing on the public homepage.</p>
            </div>
            <span class="card-meta-right"><?= count($hostListings) ?> listing(s)</span>
          </div>

          <div class="listing-grid-layout">
            <form method="POST" action="index.php?page=host-dashboard" enctype="multipart/form-data">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="add_homestay_listing" />

              <div class="form-group">
                <label for="homestay_title" class="form-label">Homestay Title</label>
                <input type="text" id="homestay_title" name="homestay_title" class="form-control" placeholder="e.g. Tea Valley Eco Cottage" required />
              </div>

              <div class="form-row-2">
                <div class="form-group">
                  <label for="homestay_location" class="form-label">Location</label>
                  <input type="text" id="homestay_location" name="homestay_location" class="form-control" placeholder="e.g. Sreemangal, Sylhet" required />
                </div>

                <div class="form-group">
                  <label for="base_price" class="form-label">Price / Night (৳)</label>
                  <input type="number" id="base_price" name="base_price" class="form-control" min="500" max="50000" placeholder="2200" required />
                </div>
              </div>

              <div class="form-group">
                <label for="homestay_photo" class="form-label">Homestay Photo (JPG or PNG)</label>
                <input type="file" id="homestay_photo" name="homestay_photo" class="form-control" accept="image/jpeg,image/png" required />
              </div>

              <div class="form-group">
                <label for="homestay_description" class="form-label">Description</label>
                <textarea id="homestay_description" name="homestay_description" class="form-control" placeholder="Rooms, amenities, and nearby attractions..." required></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-block">Submit Homestay Listing</button>
            </form>

            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Property</th>
                    <th>Base Price</th>
                    <th>Photo</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($hostListings)): ?>
                    <tr>
                      <td colspan="5">No homestay listings added yet.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($hostListings as $hl): ?>
                      <?php
                        $badgeClass = 'badge-pending';
                        if ($hl['status'] === 'Approved') {
                            $badgeClass = 'badge-approved';
                        } elseif ($hl['status'] === 'Rejected') {
                            $badgeClass = 'badge-rejected';
                        }
                      ?>
                      <tr>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($hl['title']) ?></span>
                          <span class="cell-secondary"><?= htmlspecialchars($hl['location']) ?></span>
                        </td>
                        <td>৳<?= number_format((float) $hl['base_price'], 0) ?> / night</td>
                        <td>
                          <?php if (!empty($hl['photo_path'])): ?>
                            <a href="<?= htmlspecialchars($hl['photo_path']) ?>" target="_blank">View Photo</a>
                          <?php else: ?>
                            None
                          <?php endif; ?>
                        </td>
                        <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($hl['status']) ?></span></td>
                        <td>
                          <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="delete_listing" />
                            <input type="hidden" name="listing_id" value="<?= (int) $hl['id'] ?>" />
                            <button type="submit" class="btn btn-remove">Delete</button>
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
          <section id="seasonalPricingCard" class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Seasonal &amp; Holiday Pricing</h2>
                <p class="card-subtitle">Configure weekend or peak-season rates for your properties.</p>
              </div>
            </div>

            <form method="POST" action="index.php?page=host-dashboard">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="seasonal_pricing" />

              <div class="form-group">
                <label for="seasonHomestaySelect" class="form-label">Homestay Property</label>
                <select id="seasonHomestaySelect" name="homestay_id" class="form-control" required>
                  <?php if (empty($hostListings)): ?>
                    <option value="">Create a homestay listing first</option>
                  <?php else: ?>
                    <?php foreach ($hostListings as $hl): ?>
                      <option value="<?= (int) $hl['id'] ?>"><?= htmlspecialchars($hl['title']) ?></option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>

              <div class="form-row-2">
                <div class="form-group">
                  <label for="season_type" class="form-label">Season Type</label>
                  <select id="season_type" name="season_type" class="form-control">
                    <option value="Weekend">Weekend</option>
                    <option value="Holiday">Holiday</option>
                    <option value="Custom Dates">Custom Dates</option>
                  </select>
                </div>

                <div class="form-group">
                  <label for="price_per_night" class="form-label">Rate / Night (৳)</label>
                  <input type="number" id="price_per_night" name="price_per_night" class="form-control" min="500" max="50000" placeholder="2800" required />
                </div>
              </div>

              <div class="form-row-2">
                <div class="form-group">
                  <label for="start_date" class="form-label">Start Date</label>
                  <input type="date" id="start_date" name="start_date" class="form-control" required />
                </div>

                <div class="form-group">
                  <label for="end_date" class="form-label">End Date</label>
                  <input type="date" id="end_date" name="end_date" class="form-control" required />
                </div>
              </div>

              <button type="submit" class="btn btn-primary">Add Seasonal Rule</button>
            </form>

            <div class="rules-divider">
              <?php if (empty($seasonalRules)): ?>
                <p class="form-hint">No seasonal pricing rules saved yet.</p>
              <?php else: ?>
                <?php foreach ($seasonalRules as $rule): ?>
                  <div class="seasonal-rule-item">
                    <div>
                      <span class="cell-primary"><?= htmlspecialchars($rule['homestay_title']) ?> — <?= htmlspecialchars($rule['season_type']) ?></span>
                      <span class="cell-secondary"><?= htmlspecialchars($rule['start_date']) ?> to <?= htmlspecialchars($rule['end_date']) ?></span>
                    </div>
                    <strong>৳<?= number_format((float) $rule['price_per_night'], 0) ?>/night</strong>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </section>

          <section id="bookingManagementCard" class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Booking Approval Management</h2>
                <p class="card-subtitle">Toggle instant confirmation or review settled stay bookings manually.</p>
              </div>
            </div>

            <div class="instant-booking-bar">
              <div>
                <span class="cell-primary">Instant Booking: <?= ((int) $host['instant_booking'] === 1) ? 'Enabled' : 'Disabled' ?></span>
                <span class="cell-secondary">When enabled, settled offers confirm automatically.</span>
              </div>
              <form method="POST" action="index.php?page=host-dashboard">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                <input type="hidden" name="form_type" value="toggle_instant_booking" />
                <button type="submit" class="btn btn-outline-primary">
                  <?= ((int) $host['instant_booking'] === 1) ? 'Turn Off' : 'Turn On' ?>
                </button>
              </form>
            </div>

            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Guest &amp; Property</th>
                    <th>Dates</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($bookingRequests)): ?>
                    <tr>
                      <td colspan="5">No bookings yet. Settling a traveler offer below creates a booking here.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($bookingRequests as $bk): ?>
                      <?php
                        $bkBadge = 'badge-pending';
                        if ($bk['status'] === 'Confirmed') {
                            $bkBadge = 'badge-approved';
                        } elseif ($bk['status'] === 'Rejected') {
                            $bkBadge = 'badge-rejected';
                        }
                      ?>
                      <tr>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($bk['guest_name']) ?></span>
                          <span class="cell-secondary"><?= htmlspecialchars($bk['homestay_title']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($bk['checkin_date']) ?> → <?= htmlspecialchars($bk['checkout_date']) ?></td>
                        <td>৳<?= number_format((float) $bk['negotiated_price'], 0) ?></td>
                        <td><span class="badge <?= $bkBadge ?>"><?= htmlspecialchars($bk['status']) ?></span></td>
                        <td>
                          <?php if ($bk['status'] === 'Pending'): ?>
                            <div class="action-btns">
                              <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                                <input type="hidden" name="form_type" value="booking_request_action" />
                                <input type="hidden" name="booking_id" value="<?= (int) $bk['id'] ?>" />
                                <input type="hidden" name="booking_action" value="accept" />
                                <button type="submit" class="btn btn-accept">Accept</button>
                              </form>
                              <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                                <input type="hidden" name="form_type" value="booking_request_action" />
                                <input type="hidden" name="booking_id" value="<?= (int) $bk['id'] ?>" />
                                <input type="hidden" name="booking_action" value="reject" />
                                <button type="submit" class="btn btn-reject">Reject</button>
                              </form>
                            </div>
                          <?php else: ?>
                            <span class="cell-secondary">Updated</span>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>

        <section id="ajaxNegotiationCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Traveler Messages &amp; Offer Settlement</h2>
              <p class="card-subtitle">Reply to travelers via AJAX and accept their latest Taka offer to create a booking.</p>
            </div>
            <span class="badge badge-info">AJAX Live</span>
          </div>

          <div class="negotiation-grid">
            <div>
              <div class="conv-list-header">
                <span>Traveler Threads</span>
                <span><?= count($conversations) ?></span>
              </div>

              <?php if (empty($conversations)): ?>
                <p class="form-hint">No traveler inquiries yet. Threads appear when a traveler clicks <strong>View / Book</strong> on your approved homestay.</p>
              <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                  <a
                    href="index.php?page=host-dashboard&amp;conv=<?= (int) $conv['id'] ?>#ajaxNegotiationCard"
                    class="conv-item <?= ($activeConversation && (int) $activeConversation['id'] === (int) $conv['id']) ? 'active' : '' ?>"
                  >
                    <div class="conv-name"><?= htmlspecialchars($conv['traveler_name']) ?></div>
                    <div class="conv-listing">
                      <?= htmlspecialchars($conv['listing_title']) ?> · <?= htmlspecialchars($conv['offer_status']) ?>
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
                      <?= htmlspecialchars($activeConversation['traveler_name']) ?> — <?= htmlspecialchars($activeConversation['listing_title']) ?>
                    </div>
                    <div class="chat-header-meta">
                      Listed Rate: ৳<?= number_format((float) $activeConversation['listed_price'], 2) ?>
                    </div>
                  </div>
                  <span class="badge <?= $activeConversation['offer_status'] === 'Settled' ? 'badge-approved' : 'badge-pending' ?>">
                    <?= htmlspecialchars($activeConversation['offer_status']) ?>
                  </span>
                </div>

                <div id="chatMessagesContainer" class="chat-messages">
                  <?php if (empty($activeMessages)): ?>
                    <p id="emptyMessagesHint" class="form-hint">No messages in this thread yet.</p>
                  <?php else: ?>
                    <?php foreach ($activeMessages as $msg): ?>
                      <?php $isMine = ((int) $msg['sender_id'] === $hostId); ?>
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
                      Settled at ৳<?= number_format((float) $activeConversation['settled_price'], 2) ?> — booking added above.
                    </span>
                  <?php elseif ($activeConversation['latest_offer'] !== null): ?>
                    <span>Traveler offered <strong>৳<?= number_format((float) $activeConversation['latest_offer'], 2) ?></strong></span>
                    <form method="POST" action="index.php?page=host-dashboard" class="inline-form">
                      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                      <input type="hidden" name="form_type" value="settle_offer" />
                      <input type="hidden" name="conversation_id" value="<?= (int) $activeConversation['id'] ?>" />
                      <button type="submit" class="btn btn-accept">
                        Accept &amp; Settle ৳<?= number_format((float) $activeConversation['latest_offer'], 0) ?>
                      </button>
                    </form>
                  <?php else: ?>
                    <span>Waiting for traveler to propose a price offer.</span>
                  <?php endif; ?>
                </div>

                <form id="ajaxNegotiationForm" class="chat-composer">
                  <input type="hidden" name="conversation_id" value="<?= (int) $activeConversation['id'] ?>" />
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />

                  <div class="chat-composer-reply">
                    <input
                      type="text"
                      id="negotiationMessageInput"
                      name="message"
                      class="form-control"
                      placeholder="Reply to <?= htmlspecialchars($activeConversation['traveler_name']) ?>..."
                      required
                    />
                    <button type="submit" class="btn btn-primary">
                      <i class="fa-solid fa-paper-plane"></i> Reply
                    </button>
                  </div>
                  <span id="negotiationCaption" class="form-hint">Replies send instantly via AJAX.</span>
                </form>
              <?php else: ?>
                <div class="chat-messages">
                  <p class="form-hint">Select a traveler conversation on the left to reply or settle an offer.</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script src="js/negotiation.js"></script>
</body>
</html>
