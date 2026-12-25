/**
 * ============================================================================
 * LOCAL TOUR GUIDE DASHBOARD SCRIPT (js/guide-dashboard.js)
 * 1. Selecting an open traveler request row populates the custom tour bid form.
 * 2. Choosing tour photos or a certificate updates the file name display.
 * 3. Two-Way AJAX Traveler Negotiation & Price Settlement (api/negotiations.php):
 *    - Receive Traveler tour inquiries & offers live
 *    - Reply or send a counter-offer via AJAX (201 Created)
 *    - Accept & Settle an offer via AJAX (200 OK), automatically scheduling
 *      the settled tour in Tour Progress Tracker!
 * ============================================================================
 */

const requestRows = document.querySelectorAll('#tourBidRequestsBody tr.row-clickable');
const bidTargetSummary = document.getElementById('bidTargetSummary');
const bidProposedPrice = document.getElementById('bidProposedPrice');
const bidProposedItinerary = document.getElementById('bidProposedItinerary');
const bidGroupHelperText = document.getElementById('bidGroupHelperText');
const selectedTourRequestInput = document.getElementById('selectedTourRequestInput');

for (let i = 0; i < requestRows.length; i++) {
  requestRows[i].addEventListener('click', function () {
    for (let j = 0; j < requestRows.length; j++) {
      requestRows[j].classList.remove('row-selected');
      const r = requestRows[j].querySelector('input[type="radio"]');
      if (r) r.checked = false;
    }

    const row = requestRows[i];
    row.classList.add('row-selected');
    const radio = row.querySelector('input[type="radio"]');
    if (radio) radio.checked = true;

    const traveler = row.getAttribute('data-traveler') || '';
    const destination = row.getAttribute('data-destination') || '';
    const date = row.getAttribute('data-date') || '';
    const group = row.getAttribute('data-group') || '';

    if (bidTargetSummary) {
      bidTargetSummary.textContent =
        'For ' + traveler + ' · ' + destination + ' · ' + date + ' · ' + group;
    }
    if (bidProposedPrice) {
      bidProposedPrice.value = row.getAttribute('data-price') || '1500.00';
    }
    if (bidProposedItinerary) {
      bidProposedItinerary.value = row.getAttribute('data-itinerary') || '';
    }
    if (bidGroupHelperText) {
      bidGroupHelperText.textContent = 'Total for all ' + group + ' · BDT (৳)';
    }
    if (selectedTourRequestInput) {
      selectedTourRequestInput.value = traveler;
    }
  });
}

const tourPhotosInput = document.getElementById('tourPhotosInput');
const tourPhotosFileName = document.getElementById('tourPhotosFileName');
const tourismCertInput = document.getElementById('tourismCertInput');
const tourismCertFileName = document.getElementById('tourismCertFileName');

if (tourPhotosInput && tourPhotosFileName) {
  tourPhotosInput.addEventListener('change', function () {
    const count = tourPhotosInput.files.length;
    if (count === 0) {
      tourPhotosFileName.textContent = 'No files chosen';
    } else if (count === 1) {
      tourPhotosFileName.textContent = tourPhotosInput.files[0].name;
    } else {
      tourPhotosFileName.textContent = count + ' files selected';
    }
  });
}

if (tourismCertInput && tourismCertFileName) {
  tourismCertInput.addEventListener('change', function () {
    if (tourismCertInput.files.length > 0) {
      tourismCertFileName.textContent = tourismCertInput.files[0].name;
    }
  });
}

// ============================================================================
// TWO-WAY AJAX TRAVELER NEGOTIATION & PRICE SETTLEMENT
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

  if (!settlementActionBar || !settlementStatusText || !settleNegotiationForm) return;

  if (isSettled) {
    settlementActionBar.className = 'settlement-bar settlement-settled';
    settlementStatusText.textContent =
      'Price Settled at ৳' +
      conv.settled_price.toFixed(2) +
      ' — Scheduled in your Tour Progress Tracker above.';
    settleNegotiationForm.className = 'inline-form is-hidden';
  } else if (conv.latest_offer !== null && conv.offered_by !== viewerType) {
    settlementActionBar.className = 'settlement-bar settlement-pending';
    settlementStatusText.textContent =
      conv.counterparty_name +
      ' offered ৳' +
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
      'Your counter-offer of ৳' +
      conv.latest_offer.toFixed(2) +
      ' was sent — waiting for ' +
      conv.counterparty_name +
      ' to accept.';
    settleNegotiationForm.className = 'inline-form is-hidden';
  } else {
    settlementActionBar.className = 'settlement-bar';
    settlementStatusText.textContent =
      'No active price offer yet. Reply or send a counter-offer below.';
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
    // Ignore transient poll errors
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
        if (offerInput) offerInput.value = '';
        if (negotiationCaption) {
          negotiationCaption.textContent =
            'Reply delivered via AJAX (201 Created) to ' +
            data.conversation.counterparty_name +
            '.';
        }
      } else if (negotiationCaption) {
        negotiationCaption.textContent = data.error || 'Validation failed.';
      }
    } catch (err) {
      if (negotiationCaption) {
        negotiationCaption.textContent = 'Network error while sending AJAX reply.';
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

        // Reload cleanly after 900ms so the newly scheduled tour row appears in Tour Progress Tracker
        setTimeout(function () {
          window.location.href = 'index.php?page=guide-dashboard&conv=' + convId + '#tourProgressCard';
        }, 900);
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

setInterval(function () {
  const currentId = conversationIdInput ? parseInt(conversationIdInput.value, 10) : 0;
  if (currentId > 0) {
    loadConversationViaAjax(currentId, true);
  }
}, 5000);
