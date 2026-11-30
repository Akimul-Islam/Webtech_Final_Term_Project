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
      <!-- Top Header Bar -->
      <header class="topbar">
        <div class="topbar-title">Dashboard</div>
        <div class="topbar-user">
          <span class="topbar-user-name">MD. Akimul Islam</span>
          <span class="badge badge-role">Role: Traveler</span>
          <div class="avatar-circle">AI</div>
        </div>
      </header>

      <main class="dashboard-content">
        <div class="page-header">
          <h1 class="page-title">Traveler Dashboard</h1>
          <p class="page-subtitle">
            Plan your itinerary, split trip costs, and connect with local hosts and guides.
          </p>
        </div>

        <div class="grid-traveler-top">

          <section id="itineraryBuilderCard" class="card" aria-labelledby="itineraryHeading">
            <div class="card-header">
              <div>
                <h2 id="itineraryHeading" class="card-title">Smart Itinerary Builder</h2>
                <p id="itinerarySummarySubtitle" class="card-subtitle">
                  Your Sylhet getaway &middot; 3 days, 4 saved experiences.
                </p>
              </div>
            </div>

            <form id="addItineraryForm" method="POST" action="index.php?page=traveler-dashboard" class="itinerary-controls" novalidate>
              <input type="hidden" name="form_type" value="add_itinerary" />
              <div>
                <label for="savedListingSelect" class="form-label">Saved destination / listing</label>
                <select id="savedListingSelect" name="saved_listing" class="form-control">
                  <option value="Sylhet · Jaflong & Dawki River Tour|Tour|Evening · group price|1500">
                    Sylhet &middot; Jaflong &amp; Dawki River Tour (&#2547;1,500)
                  </option>
                  <option value="Srimangal Tea Garden Cottage|Homestay|2 nights · entire stay|2200">
                    Srimangal Tea Garden Cottage (&#2547;2,200)
                  </option>
                  <option value="Nilgiri & Chimbuk Hill Sunrise Trek|Tour|Morning · group price|1200">
                    Nilgiri &amp; Chimbuk Hill Sunrise Trek (&#2547;1,200)
                  </option>
                  <option value="Sajek Cloud View Eco Stay|Homestay|2 nights · entire stay|1800">
                    Sajek Cloud View Eco Stay (&#2547;1,800)
                  </option>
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

            <!-- Dynamic Timeline List (Manipulated via JavaScript DOM methods) -->
            <div id="itineraryTimeline" class="itinerary-timeline">
              <!-- Item 1 -->
              <div class="itinerary-item" data-day="1" data-type="Homestay" data-price="2400">
                <span class="day-pill">Day 1</span>
                <div>
                  <div class="itinerary-info-title">Srimangal Green Homestay</div>
                  <div class="itinerary-info-meta">
                    <span class="badge badge-info">Homestay</span>
                    <span>2 nights &middot; entire stay</span>
                  </div>
                </div>
                <div class="itinerary-price">&#2547;2400.00</div>
                <button type="button" class="btn btn-remove btn-remove-itinerary">Remove</button>
              </div>

              <!-- Item 2 -->
              <div class="itinerary-item" data-day="2" data-type="Tour" data-price="1200">
                <span class="day-pill">Day 2</span>
                <div>
                  <div class="itinerary-info-title">Lawachara Rainforest Trail</div>
                  <div class="itinerary-info-meta">
                    <span class="badge badge-neutral">Tour</span>
                    <span>Half day &middot; group price</span>
                  </div>
                </div>
                <div class="itinerary-price">&#2547;1200.00</div>
                <button type="button" class="btn btn-remove btn-remove-itinerary">Remove</button>
              </div>

              <!-- Item 3 -->
              <div class="itinerary-item" data-day="3" data-type="Homestay" data-price="1600">
                <span class="day-pill">Day 3</span>
                <div>
                  <div class="itinerary-info-title">Surma Riverside Guesthouse</div>
                  <div class="itinerary-info-meta">
                    <span class="badge badge-info">Homestay</span>
                    <span>1 night &middot; entire stay</span>
                  </div>
                </div>
                <div class="itinerary-price">&#2547;1600.00</div>
                <button type="button" class="btn btn-remove btn-remove-itinerary">Remove</button>
              </div>

              <!-- Item 4 -->
              <div class="itinerary-item" data-day="3" data-type="Tour" data-price="800">
                <span class="day-pill">Day 3</span>
                <div>
                  <div class="itinerary-info-title">Sylheti Seven-Layer Tea &amp; Food Tour</div>
                  <div class="itinerary-info-meta">
                    <span class="badge badge-neutral">Tour</span>
                    <span>Evening &middot; group price</span>
                  </div>
                </div>
                <div class="itinerary-price">&#2547;800.00</div>
                <button type="button" class="btn btn-remove btn-remove-itinerary">Remove</button>
              </div>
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
                value="4000.00"
                min="0"
                step="100"
                aria-label="Homestays Total in Taka"
              />
            </div>

            <!-- Tours Total Row (Auto-synced with itinerary + editable) -->
            <div class="cost-input-row cost-input-row-spaced">
              <span>Tours Total (&#2547;)</span>
              <input
                type="number"
                id="toursTotalInput"
                value="2000.00"
                min="0"
                step="100"
                aria-label="Tours Total in Taka"
              />
            </div>

            <!-- Number of Participants -->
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
                <strong id="totalTripCostDisplay">&#2547;6000.00</strong>
              </div>
              <div class="split-per-person-row">
                <span class="split-per-person-label">Cost Per Person (&#2547;)</span>
                <span id="costPerPersonDisplay" class="split-per-person-value">1500.00</span>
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
                <span id="activeConvCount">3</span>
              </div>

              <div class="conv-item active" data-conv-id="meherunnissa">
                <div class="conv-item-top">
                  <div class="avatar-circle">MP</div>
                  <div class="conv-name-wrap">
                    <div class="conv-name">
                      <span>Meherunnissa Ponni</span>
                      <span class="conv-time">10:24</span>
                    </div>
                    <div class="conv-role">Host</div>
                  </div>
                </div>
                <div class="conv-listing">Srimangal Green Homestay</div>
                <div class="conv-preview" data-conv-preview="meherunnissa">Happy to consider an offer.</div>
              </div>

              <div class="conv-item" data-conv-id="jemam">
                <div class="conv-item-top">
                  <div class="avatar-circle">JI</div>
                  <div class="conv-name-wrap">
                    <div class="conv-name">
                      <span>Jemam Bin Islam</span>
                      <span class="conv-time">09:45</span>
                    </div>
                    <div class="conv-role">Guide</div>
                  </div>
                </div>
                <div class="conv-listing">Lawachara Rainforest Trail</div>
                <div class="conv-preview" data-conv-preview="jemam">We can start at 8 AM.</div>
              </div>

              <div class="conv-item" data-conv-id="farzana">
                <div class="conv-item-top">
                  <div class="avatar-circle">FR</div>
                  <div class="conv-name-wrap">
                    <div class="conv-name">
                      <span>Farzana Rahman</span>
                      <span class="conv-time">Yesterday</span>
                    </div>
                    <div class="conv-role">Host</div>
                  </div>
                </div>
                <div class="conv-listing">Surma Riverside Guesthouse</div>
                <div class="conv-preview" data-conv-preview="farzana">Your group is welcome!</div>
              </div>
            </div>

            <div class="chat-panel">
              <!-- Chat Header -->
              <div class="chat-header">
                <div class="chat-header-left">
                  <div id="chatHeaderAvatar" class="avatar-circle">MP</div>
                  <div>
                    <div id="chatHeaderTitle" class="chat-header-title">
                      Meherunnissa Ponni &middot; Host
                    </div>
                    <div id="chatHeaderMeta" class="chat-header-meta">
                      Srimangal Green Homestay &middot; 2 nights &middot; 4 guests
                    </div>
                  </div>
                </div>
                <div class="text-right">
                  <div class="chat-price-label">Itinerary price</div>
                  <div id="chatHeaderPrice" class="chat-price-value">&#2547;2,400.00</div>
                </div>
              </div>

              <div id="chatMessagesContainer" class="chat-messages" aria-live="polite">
                <div class="chat-day-divider">Today</div>

                <div class="chat-bubble-wrap outgoing">
                  <div class="chat-bubble">
                    Hi Meherunnissa! We're planning a two-night stay in Srimangal for 4 guests. Is there any flexibility on the price?
                  </div>
                  <div class="chat-timestamp">You &middot; 10:20 AM</div>
                </div>

                <div class="chat-bubble-wrap incoming">
                  <div class="chat-bubble">
                    Hi Akimul! Yes, the listed total is &#2547;2,400 for your group. I'm happy to consider an offer for the two nights.
                  </div>
                  <div class="chat-timestamp">Meherunnissa &middot; 10:24 AM</div>
                </div>
              </div>

              <form id="ajaxNegotiationForm" method="POST" action="index.php?page=traveler-dashboard" class="chat-composer" novalidate>
                <input type="hidden" name="form_type" value="send_negotiation" />
                <div class="chat-composer-grid">
                  <div>
                    <label for="negotiationMessageInput" class="form-label">Message</label>
                    <input
                      type="text"
                      id="negotiationMessageInput"
                      name="message"
                      class="form-control"
                      value="Would you accept &#2547;2,200 for the two-night stay?"
                      placeholder="Write a message to negotiate..."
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
                      value="2200"
                      min="1"
                      required
                    />
                  </div>

                  <button type="submit" id="sendAjaxBtn" class="btn btn-primary">
                    Send via AJAX
                  </button>
                </div>

                <span id="negotiationCaption" class="form-hint negotiation-caption">
                  Proposed offer only. Your itinerary remains at &#2547;2,400 until a new price is agreed.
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
