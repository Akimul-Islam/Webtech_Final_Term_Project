<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Local Tour Guide Dashboard — Localnest</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/guide-dashboard.css" />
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
        <a href="#tourPackagesCard" class="sidebar-link active">
          <i class="fa-solid fa-map-location-dot"></i> Tour Packages
        </a>
        <a href="#customTourBiddingCard" class="sidebar-link">
          <i class="fa-solid fa-hand-holding-dollar"></i> Custom Tour Bids
        </a>
        <a href="#tourProgressCard" class="sidebar-link">
          <i class="fa-solid fa-list-check"></i> Tour Progress
        </a>
        <a href="#guidePortfolioCard" class="sidebar-link">
          <i class="fa-solid fa-certificate"></i> Guide Portfolio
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
        <span class="topbar-title">Local Tour Guide Workspace</span>
        <div class="topbar-user">
          <span class="badge badge-role">Guide</span>
          <span class="topbar-user-name"><?= htmlspecialchars($guide['full_name']) ?></span>
          <span class="avatar-circle"><?= htmlspecialchars($initials) ?></span>
        </div>
      </header>

      <main class="dashboard-content">
        <div>
          <h1 class="page-title">Local Tour Guide Dashboard</h1>
          <p class="page-subtitle">Publish guided tour packages, bid on traveler custom tour requests, track scheduled tours, and verify your certificate.</p>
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

        <section id="tourPackagesCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">My Guided Tour Packages</h2>
              <p class="card-subtitle">Create tour packages for Admin approval so travelers can book them from the homepage.</p>
            </div>
            <span class="card-meta-right"><?= count($guidePackages) ?> package(s)</span>
          </div>

          <div class="pkg-grid-layout">
            <form method="POST" action="index.php?page=guide-dashboard">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="create_tour_package" />

              <div class="form-group">
                <label for="tour_title" class="form-label">Tour Title</label>
                <input type="text" id="tour_title" name="tour_title" class="form-control" placeholder="e.g. Old Dhaka Heritage Food Walk" required />
              </div>

              <div class="form-group">
                <label for="tour_location" class="form-label">Location</label>
                <input type="text" id="tour_location" name="tour_location" class="form-control" placeholder="e.g. Old Dhaka" required />
              </div>

              <div class="form-row-2">
                <div class="form-group">
                  <label for="tour_price" class="form-label">Price (৳)</label>
                  <input type="number" id="tour_price" name="tour_price" class="form-control" min="500" max="50000" placeholder="1500" required />
                </div>

                <div class="form-group">
                  <label for="duration_label" class="form-label">Duration</label>
                  <input type="text" id="duration_label" name="duration_label" class="form-control" value="Full day" required />
                </div>
              </div>

              <button type="submit" class="btn btn-primary btn-block">Submit Tour Package</button>
            </form>

            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Tour Package</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($guidePackages)): ?>
                    <tr>
                      <td colspan="4">No tour packages created yet.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($guidePackages as $pkg): ?>
                      <?php
                        $pkgBadge = 'badge-pending';
                        if ($pkg['status'] === 'Approved') {
                            $pkgBadge = 'badge-approved';
                        } elseif ($pkg['status'] === 'Rejected') {
                            $pkgBadge = 'badge-rejected';
                        }
                      ?>
                      <tr>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($pkg['title']) ?></span>
                          <span class="cell-secondary"><?= htmlspecialchars($pkg['location']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($pkg['duration_label']) ?></td>
                        <td>৳<?= number_format((float) $pkg['price'], 0) ?></td>
                        <td><span class="badge <?= $pkgBadge ?>"><?= htmlspecialchars($pkg['status']) ?></span></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <section id="customTourBiddingCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Open Traveler Custom Tour Requests &amp; Bidding</h2>
              <p class="card-subtitle">Click an open request row below to send a custom price and itinerary bid.</p>
            </div>
            <span class="card-meta-right"><?= count($openRequests) ?> open request(s)</span>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Select</th>
                  <th>Traveler</th>
                  <th>Destination &amp; Notes</th>
                  <th>Date &amp; Group</th>
                  <th>Budget</th>
                </tr>
              </thead>
              <tbody id="tourBidRequestsBody">
                <?php if (empty($openRequests)): ?>
                  <tr>
                    <td colspan="5">No open custom tour requests yet. Travelers can post requests from their dashboard.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($openRequests as $idx => $req): ?>
                    <tr
                      class="row-clickable <?= $idx === 0 ? 'row-selected' : '' ?>"
                      data-request-id="<?= (int) $req['id'] ?>"
                      data-traveler="<?= htmlspecialchars($req['traveler_name']) ?>"
                      data-destination="<?= htmlspecialchars($req['destination']) ?>"
                      data-budget="<?= htmlspecialchars((string) (float) $req['budget']) ?>"
                    >
                      <td>
                        <input type="radio" name="pick_request" <?= $idx === 0 ? 'checked' : '' ?> />
                      </td>
                      <td><span class="cell-primary"><?= htmlspecialchars($req['traveler_name']) ?></span></td>
                      <td>
                        <span class="cell-primary"><?= htmlspecialchars($req['destination']) ?></span>
                        <span class="cell-secondary"><?= htmlspecialchars($req['notes']) ?></span>
                      </td>
                      <td><?= htmlspecialchars($req['preferred_date']) ?> · <?= (int) $req['group_size'] ?> guest(s)</td>
                      <td>৳<?= number_format((float) $req['budget'], 0) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <form method="POST" action="index.php?page=guide-dashboard" id="submitTourBidForm" class="mt-12">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
            <input type="hidden" name="form_type" value="submit_bid" />
            <input type="hidden" id="selectedRequestIdInput" name="request_id" value="<?= !empty($openRequests) ? (int) $openRequests[0]['id'] : '' ?>" />

            <span id="bidTargetSummary" class="form-hint">
              <?php if (!empty($openRequests)): ?>
                Bidding for <?= htmlspecialchars($openRequests[0]['traveler_name']) ?> — <?= htmlspecialchars($openRequests[0]['destination']) ?>
              <?php else: ?>
                Select an open request above once a traveler posts one.
              <?php endif; ?>
            </span>

            <div class="bid-form-grid">
              <div class="form-group">
                <label for="bidProposedPrice" class="form-label">Your Bid Price (৳)</label>
                <input
                  type="number"
                  id="bidProposedPrice"
                  name="proposed_price"
                  class="form-control"
                  min="500"
                  max="50000"
                  value="<?= !empty($openRequests) ? htmlspecialchars((string) (float) $openRequests[0]['budget']) : '' ?>"
                  required
                />
              </div>

              <div class="form-group">
                <label for="proposed_itinerary" class="form-label">Proposed Itinerary Plan</label>
                <textarea id="proposed_itinerary" name="proposed_itinerary" class="form-control" placeholder="Outline stops, timings, and local experiences included..." required></textarea>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Send Tour Bid</button>
          </form>

          <div class="bids-divider">
            <h3 class="card-title mb-16">My Submitted Bids</h3>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Traveler</th>
                    <th>Destination &amp; Date</th>
                    <th>Proposed Bid</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($submittedBids)): ?>
                    <tr>
                      <td colspan="5">You have not submitted any custom tour bids yet.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($submittedBids as $bid): ?>
                      <tr>
                        <td><?= htmlspecialchars($bid['traveler_name']) ?></td>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($bid['destination']) ?></span>
                          <span class="cell-secondary"><?= htmlspecialchars($bid['preferred_date']) ?></span>
                        </td>
                        <td>৳<?= number_format((float) $bid['proposed_price'], 0) ?></td>
                        <td><span class="badge badge-pending"><?= htmlspecialchars($bid['status']) ?></span></td>
                        <td>
                          <form method="POST" action="index.php?page=guide-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="withdraw_bid" />
                            <input type="hidden" name="bid_id" value="<?= (int) $bid['id'] ?>" />
                            <button type="submit" class="btn btn-remove">Withdraw</button>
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
          <section id="tourProgressCard" class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Scheduled Tour Progress</h2>
                <p class="card-subtitle">Settled tour offers appear here so you can update live tour status.</p>
              </div>
            </div>

            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Traveler &amp; Tour</th>
                    <th>Date</th>
                    <th>Update Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($tourProgressList)): ?>
                    <tr>
                      <td colspan="3">No scheduled tours yet. Settling a traveler offer below schedules the tour here.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($tourProgressList as $tp): ?>
                      <tr>
                        <td>
                          <span class="cell-primary"><?= htmlspecialchars($tp['tour_title']) ?></span>
                          <span class="cell-secondary">Traveler: <?= htmlspecialchars($tp['traveler_name']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($tp['tour_date']) ?></td>
                        <td>
                          <form method="POST" action="index.php?page=guide-dashboard" class="inline-form">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
                            <input type="hidden" name="form_type" value="update_tour_progress" />
                            <input type="hidden" name="progress_id" value="<?= (int) $tp['id'] ?>" />
                            <select name="status" class="form-control tour-status-select">
                              <option value="Scheduled" <?= $tp['status'] === 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                              <option value="In Progress" <?= $tp['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                              <option value="Completed" <?= $tp['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                            <button type="submit" class="btn btn-outline-primary">Save</button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </section>

          <section id="guidePortfolioCard" class="card">
            <div class="card-header">
              <div>
                <h2 class="card-title">Guide Portfolio &amp; Certificate</h2>
                <p class="card-subtitle">Submit your guiding background and tourism certificate to Admin.</p>
              </div>
            </div>

            <div class="guide-verification-row">
              <span>Verification Status:</span>
              <?php
                $vStatus = $portfolio['verification_status'] ?? 'Pending';
                $vBadge = 'badge-pending';
                if ($vStatus === 'Verified') {
                    $vBadge = 'badge-verified';
                } elseif ($vStatus === 'Rejected') {
                    $vBadge = 'badge-rejected';
                }
              ?>
              <span class="badge <?= $vBadge ?>"><?= htmlspecialchars($vStatus) ?></span>
              <?php if (!empty($portfolio['certificate_path'])): ?>
                <a href="<?= htmlspecialchars($portfolio['certificate_path']) ?>" target="_blank">View Certificate</a>
              <?php endif; ?>
            </div>

            <form method="POST" action="index.php?page=guide-dashboard" enctype="multipart/form-data">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>" />
              <input type="hidden" name="form_type" value="guide_portfolio" />

              <div class="form-group">
                <label for="guiding_experience" class="form-label">Guiding Experience &amp; Languages</label>
                <textarea id="guiding_experience" name="guiding_experience" class="form-control" placeholder="Years of guiding experience, regions covered, languages..." required><?= htmlspecialchars($portfolio['guiding_experience'] ?? '') ?></textarea>
              </div>

              <div class="form-group">
                <label for="tourism_certificate" class="form-label">Tourism Certificate (PDF, JPG, or PNG)</label>
                <input type="file" id="tourism_certificate" name="tourism_certificate" class="form-control" accept=".pdf,image/jpeg,image/png" />
              </div>

              <button type="submit" class="btn btn-primary">Save &amp; Submit for Verification</button>
            </form>
          </section>
        </div>

        <section id="ajaxNegotiationCard" class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title">Traveler Messages &amp; Tour Offer Settlement</h2>
              <p class="card-subtitle">Reply to travelers via AJAX and accept their Taka offer to schedule the tour.</p>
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
                <p class="form-hint">No traveler inquiries yet. Threads open when a traveler clicks <strong>View / Book</strong> on your approved tour package.</p>
              <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                  <a
                    href="index.php?page=guide-dashboard&amp;conv=<?= (int) $conv['id'] ?>#ajaxNegotiationCard"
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
                      Listed Price: ৳<?= number_format((float) $activeConversation['listed_price'], 2) ?>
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
                      <?php $isMine = ((int) $msg['sender_id'] === $guideId); ?>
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
                      Settled at ৳<?= number_format((float) $activeConversation['settled_price'], 2) ?> — tour scheduled above.
                    </span>
                  <?php elseif ($activeConversation['latest_offer'] !== null): ?>
                    <span>Traveler offered <strong>৳<?= number_format((float) $activeConversation['latest_offer'], 2) ?></strong></span>
                    <form method="POST" action="index.php?page=guide-dashboard" class="inline-form">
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
                  <p class="form-hint">Select a traveler thread on the left to reply or settle a tour offer.</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script src="js/guide-dashboard.js"></script>
  <script src="js/negotiation.js"></script>
</body>
</html>
