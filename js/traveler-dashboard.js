/**
 * ============================================================================
 * TRAVELER DASHBOARD SCRIPT (js/traveler-dashboard.js)
 * 1. Client-side Split Cost Calculator (live division across participants)
 * 2. Two-Way AJAX Booking Negotiation & Price Settlement (api/negotiations.php):
 *    - Switch threads via GET fetch()
 *    - Send messages & offers via POST fetch()
 *    - Accept & Settle Host/Guide counter-offers via POST fetch(), automatically
 *      syncing the settled price into the Smart Itinerary & Split Cost Calculator
 *    - Polls active thread every 5 seconds so Host/Guide replies arrive live
 * ============================================================================
 */

const timeline = document.getElementById('itineraryTimeline');
const homestaysTotalInput = document.getElementById('homestaysTotalInput');
const toursTotalInput = document.getElementById('toursTotalInput');
const participantsInput = document.getElementById('participantsInput');
const totalTripCostDisplay = document.getElementById('totalTripCostDisplay');
const costPerPersonDisplay = document.getElementById('costPerPersonDisplay');
const splitCostFootnote = document.getElementById('splitCostFootnote');

function calculateSplitCost() {
  if (!homestaysTotalInput || !toursTotalInput || !participantsInput) return;

  const homestaysTotal = parseFloat(homestaysTotalInput.value) || 0;
  const toursTotal = parseFloat(toursTotalInput.value) || 0;
  let participants = parseInt(participantsInput.value, 10) || 1;

  if (participants < 1) {
    participants = 1;
  }

  const totalCost = homestaysTotal + toursTotal;
  const perPerson = totalCost / participants;

  totalTripCostDisplay.textContent = '৳' + totalCost.toFixed(2);
  costPerPersonDisplay.textContent = perPerson.toFixed(2);

  if (splitCostFootnote) {
    splitCostFootnote.textContent =
      'Based on current itinerary prices for all ' +
      participants +
      (participants === 1 ? ' participant.' : ' participants.');
  }
}

function syncSettledPriceToItineraryDom(listingTitle, settledPrice) {
  if (!timeline) return;
  const items = timeline.querySelectorAll('.itinerary-item');
  let homestaySum = 0;
  let tourSum = 0;
  let matched = false;

  for (let i = 0; i < items.length; i++) {
    const titleEl = items[i].querySelector('.itinerary-info-title');
    if (titleEl && titleEl.textContent.trim() === listingTitle) {
      items[i].setAttribute('data-price', settledPrice);
      const priceEl = items[i].querySelector('.itinerary-price');
      if (priceEl) {
        priceEl.textContent = '৳' + settledPrice.toFixed(2);
      }
      matched = true;
    }

    const itemType = items[i].getAttribute('data-type');
    const itemPrice = parseFloat(items[i].getAttribute('data-price')) || 0;
    if (itemType === 'Homestay') {
      homestaySum += itemPrice;
    } else {
      tourSum += itemPrice;
    }
  }

  if (matched && homestaysTotalInput && toursTotalInput) {
    homestaysTotalInput.value = homestaySum.toFixed(2);
    toursTotalInput.value = tourSum.toFixed(2);
    calculateSplitCost();
  }
}

if (homestaysTotalInput && toursTotalInput && participantsInput) {
  homestaysTotalInput.addEventListener('input', calculateSplitCost);
  toursTotalInput.addEventListener('input', calculateSplitCost);
  participantsInput.addEventListener('input', calculateSplitCost);
}

// ============================================================================
// TWO-WAY AJAX NEGOTIATION & SETTLEMENT
// ============================================================================
const convItems = document.querySelectorAll('.conv-item');
const chatHeaderAvatar = document.getElementById('chatHeaderAvatar');
const chatHeaderTitle = document.getElementById('chatHeaderTitle');
const chatHeaderMeta = document.getElementById('chatHeaderMeta');
const chatHeaderPriceLabel = document.getElementById('chatHeaderPriceLabel');
const chatHeaderPrice = document.getElementById('chatHeaderPrice');
const chatMessagesContainer = document.getElementById('chatMessagesContainer');
const settlementActionBar = document.getElementById('settlementActionBar');
const settlementStatusText = document.getElementById('settlementStatusText');
const settleNegotiationForm = document.getElementById('settleNegotiationForm');
const settleConversationId = document.getElementById('settleConversationId');
const settleOfferBtn = document.getElementById('settleOfferBtn');
const ajaxForm = document.getElementById('ajaxNegotiationForm');
const conversationIdInput = document.getElementById('negotiationConversationId');
const messageInput = document.getElementById('negotiationMessageInput');
const offerInput = document.getElementById('negotiationOfferInput');
const negotiationCaption = document.getElementById('negotiationCaption');

let lastRenderedMessageCount = chatMessagesContainer
  ? chatMessagesContainer.querySelectorAll('.chat-bubble-wrap').length
  : 0;
let lastRenderedStatusKey = '';

function createMessageBubbleElement(msg, viewerType) {
  const wrap = document.createElement('div');
  const isMine = msg.sender_type === viewerType;
  wrap.className = 'chat-bubble-wrap ' + (isMine ? 'outgoing' : 'incoming');

  const bubble = document.createElement('div');
  bubble.className = 'chat-bubble';
  bubble.appendChild(document.createTextNode(msg.message_text));

  if (msg.offer_price !== null && msg.offer_price !== undefined && msg.offer_price !== '') {
    const offerStrong = document.createElement('strong');
    const numericOffer = parseFloat(msg.offer_price) || 0;
    offerStrong.textContent = ' (Offer: ৳' + numericOffer.toFixed(2) + ')';
    bubble.appendChild(offerStrong);
  }

  const timeEl = document.createElement('div');
  timeEl.className = 'chat-timestamp';
  const label = isMine ? 'You' : msg.sender_label;
  timeEl.textContent = label + ' · ' + msg.sent_time;

  wrap.appendChild(bubble);
  wrap.appendChild(timeEl);
  return wrap;
}

function updateConversationHeaderAndBar(conv, viewerType) {
  if (chatHeaderAvatar) chatHeaderAvatar.textContent = conv.counterparty_initials;
  if (chatHeaderTitle) {
    chatHeaderTitle.textContent = conv.counterparty_name + ' · ' + conv.counterparty_role;
  }
  if (chatHeaderMeta) chatHeaderMeta.textContent = conv.listing_meta;
  if (conversationIdInput) conversationIdInput.value = conv.id;
  if (settleConversationId) settleConversationId.value = conv.id;

  const isSettled = conv.offer_status === 'Settled' && conv.settled_price !== null;
  if (chatHeaderPriceLabel) {
    chatHeaderPriceLabel.textContent = isSettled ? 'Settled price' : 'Listed price';
  }
  if (chatHeaderPrice) {
    const shownPrice = isSettled ? conv.settled_price : conv.listed_price;
    chatHeaderPrice.textContent = '৳' + shownPrice.toFixed(2);
  }

  // Update left sidebar pill on matching conversation item
  const card = document.querySelector('.conv-item[data-conv-id="' + conv.id + '"]');
  if (card) {
    const pill = card.querySelector('.conv-offer-pill');
    if (pill) {
      if (isSettled) {
        pill.className = 'conv-offer-pill pill-settled';
        pill.textContent = 'Settled · ৳' + Math.round(conv.settled_price).toLocaleString('en-IN');
      } else if (conv.latest_offer !== null) {
        pill.className = 'conv-offer-pill pill-pending';
        pill.textContent = 'Offer · ৳' + Math.round(conv.latest_offer).toLocaleString('en-IN');
      } else {
        pill.className = 'conv-offer-pill';
        pill.textContent = 'Listed · ৳' + Math.round(conv.listed_price).toLocaleString('en-IN');
      }
    }
  }

  // Update settlement bar state
  if (!settlementActionBar || !settlementStatusText || !settleNegotiationForm) return;

  if (isSettled) {
    settlementActionBar.className = 'settlement-bar settlement-settled';
    settlementStatusText.textContent =
      'Price Settled at ৳' +
      conv.settled_price.toFixed(2) +
      ' — Synced to your Smart Itinerary & Split Cost Calculator.';
    settleNegotiationForm.className = 'inline-form is-hidden';
    syncSettledPriceToItineraryDom(conv.listing_title, conv.settled_price);
  } else if (conv.latest_offer !== null && conv.offered_by !== viewerType) {
    settlementActionBar.className = 'settlement-bar settlement-pending';
    settlementStatusText.textContent =
      'Counter-offer from ' +
      conv.counterparty_name +
      ': ৳' +
      conv.latest_offer.toFixed(2) +
      ' (Listed: ৳' +
      conv.listed_price.toFixed(2) +
      ')';
    settleNegotiationForm.className = 'inline-form';
    if (settleOfferBtn) {
      settleOfferBtn.textContent = 'Accept & Settle ৳' + conv.latest_offer.toFixed(2);
    }
  } else if (conv.latest_offer !== null && conv.offered_by === viewerType) {
    settlementActionBar.className = 'settlement-bar';
    settlementStatusText.textContent =
      'Your offer of ৳' +
      conv.latest_offer.toFixed(2) +
      ' is pending — waiting for ' +
      conv.counterparty_name +
      ' to accept or counter.';
    settleNegotiationForm.className = 'inline-form is-hidden';
  } else {
    settlementActionBar.className = 'settlement-bar';
    settlementStatusText.textContent =
      'No offer settled yet. Send an offer below to negotiate the price.';
    settleNegotiationForm.className = 'inline-form is-hidden';
  }
}

async function loadConversationViaAjax(convId, isBackgroundPoll) {
  try {
    const res = await fetch('api/negotiations.php?conversation_id=' + encodeURIComponent(convId));
    const data = await res.json();
    if (res.status !== 200) return;

    const conv = data.conversation;
    const statusKey =
      conv.id + ':' + conv.offer_status + ':' + conv.latest_offer + ':' + conv.offered_by;

    if (
      isBackgroundPoll &&
      data.messages.length === lastRenderedMessageCount &&
      statusKey === lastRenderedStatusKey
    ) {
      return;
    }

    lastRenderedMessageCount = data.messages.length;
    lastRenderedStatusKey = statusKey;

    updateConversationHeaderAndBar(conv, data.viewer_type);

    if (!isBackgroundPoll && offerInput) {
      offerInput.value = conv.latest_offer
        ? conv.latest_offer
        : Math.max(500, conv.listed_price - 200);
    }

    if (chatMessagesContainer) {
      chatMessagesContainer.innerHTML = '';
      const divider = document.createElement('div');
      divider.className = 'chat-day-divider';
      divider.textContent = 'Conversation History';
      chatMessagesContainer.appendChild(divider);

      for (let i = 0; i < data.messages.length; i++) {
        chatMessagesContainer.appendChild(
          createMessageBubbleElement(data.messages[i], data.viewer_type)
        );
      }
      chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
    }
  } catch (err) {
    // Ignore transient background poll errors
  }
}

for (let i = 0; i < convItems.length; i++) {
  convItems[i].addEventListener('click', function () {
    for (let j = 0; j < convItems.length; j++) {
      convItems[j].classList.remove('active');
    }
    convItems[i].classList.add('active');

    const convId = convItems[i].getAttribute('data-conv-id');
    if (convId) {
      loadConversationViaAjax(convId, false);
    }
  });
}

if (ajaxForm) {
  ajaxForm.addEventListener('submit', async function (event) {
    event.preventDefault();

    const csrfField = ajaxForm.querySelector('input[name="csrf"]');
    const payload = {
      action: 'send',
      conversation_id: conversationIdInput ? parseInt(conversationIdInput.value, 10) : 0,
      message: messageInput ? messageInput.value.trim() : '',
      offer_price: offerInput ? offerInput.value.trim() : '',
      csrf: csrfField ? csrfField.value : '',
    };

    try {
      const res = await fetch('api/negotiations.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      const data = await res.json();

      if (res.status === 201 && data.entry) {
        chatMessagesContainer.appendChild(
          createMessageBubbleElement(data.entry, data.viewer_type)
        );
        chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
        lastRenderedMessageCount++;

        updateConversationHeaderAndBar(data.conversation, data.viewer_type);

        const activeCard = document.querySelector(
          '.conv-item[data-conv-id="' + payload.conversation_id + '"]'
        );
        if (activeCard) {
          const previewEl = activeCard.querySelector('.conv-preview');
          const timeEl = activeCard.querySelector('.conv-time');
          if (previewEl) previewEl.textContent = data.entry.preview;
          if (timeEl) timeEl.textContent = data.entry.sent_time;
        }

        if (messageInput) messageInput.value = '';
        if (negotiationCaption) {
          negotiationCaption.textContent =
            'Sent via AJAX (201 Created) — Delivered to ' +
            data.conversation.counterparty_name +
            "'s dashboard.";
        }
      } else if (negotiationCaption) {
        negotiationCaption.textContent = data.error || 'Validation failed.';
      }
    } catch (err) {
      if (negotiationCaption) {
        negotiationCaption.textContent = 'Network error while sending AJAX message.';
      }
    }
  });
}

if (settleNegotiationForm) {
  settleNegotiationForm.addEventListener('submit', async function (event) {
    event.preventDefault();

    const csrfField = settleNegotiationForm.querySelector('input[name="csrf"]');
    const convId = settleConversationId ? parseInt(settleConversationId.value, 10) : 0;

    try {
      const res = await fetch('api/negotiations.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'settle',
          conversation_id: convId,
          csrf: csrfField ? csrfField.value : '',
        }),
      });
      const data = await res.json();

      if (res.status === 200 && data.settled) {
        chatMessagesContainer.appendChild(
          createMessageBubbleElement(data.entry, data.viewer_type)
        );
        chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
        lastRenderedMessageCount++;

        updateConversationHeaderAndBar(data.conversation, data.viewer_type);

        const activeCard = document.querySelector('.conv-item[data-conv-id="' + convId + '"]');
        if (activeCard) {
          const previewEl = activeCard.querySelector('.conv-preview');
          const timeEl = activeCard.querySelector('.conv-time');
          if (previewEl) previewEl.textContent = data.entry.preview;
          if (timeEl) timeEl.textContent = data.entry.sent_time;
        }

        if (negotiationCaption) {
          negotiationCaption.textContent =
            'Price settled at ৳' +
            data.conversation.settled_price.toFixed(2) +
            ' and updated in your itinerary & booking!';
        }
      } else if (negotiationCaption) {
        negotiationCaption.textContent = data.error || 'Could not settle offer.';
      }
    } catch (err) {
      if (negotiationCaption) {
        negotiationCaption.textContent = 'Network error while settling price.';
      }
    }
  });
}

// Poll active conversation every 5 seconds so replies & settlements appear live
setInterval(function () {
  const currentId = conversationIdInput ? parseInt(conversationIdInput.value, 10) : 0;
  if (currentId > 0) {
    loadConversationViaAjax(currentId, true);
  }
}, 5000);
