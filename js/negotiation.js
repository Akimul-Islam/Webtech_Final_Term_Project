// Shared AJAX chat sender for Traveler, Host, and Guide dashboards

document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('ajaxNegotiationForm');
  var messagesBox = document.getElementById('chatMessagesContainer');
  var caption = document.getElementById('negotiationCaption');

  if (messagesBox) {
    messagesBox.scrollTop = messagesBox.scrollHeight;
  }

  if (!form) {
    return;
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();

    var convInput = form.querySelector('input[name="conversation_id"]');
    var csrfInput = form.querySelector('input[name="csrf"]');
    var msgInput = document.getElementById('negotiationMessageInput');
    var offerInput = document.getElementById('negotiationOfferInput');

    var message = msgInput ? msgInput.value.trim() : '';
    if (!message) {
      if (caption) {
        caption.textContent = 'Enter a message before sending.';
      }
      return;
    }

    var payload = {
      conversation_id: convInput ? convInput.value : 0,
      message: message,
      offer_price: offerInput ? offerInput.value.trim() : '',
      csrf: csrfInput ? csrfInput.value : ''
    };

    fetch('api/negotiations.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(function (res) {
        return res.json().then(function (data) {
          return { ok: res.ok, data: data };
        });
      })
      .then(function (result) {
        if (!result.ok || !result.data.saved) {
          if (caption) {
            caption.textContent = result.data.error || 'Could not send message.';
          }
          return;
        }

        var entry = result.data.entry;
        var emptyHint = document.getElementById('emptyMessagesHint');
        if (emptyHint) {
          emptyHint.remove();
        }

        var wrap = document.createElement('div');
        wrap.className = 'chat-bubble-wrap outgoing';

        var bubble = document.createElement('div');
        bubble.className = 'chat-bubble';
        var text = entry.message_text;
        if (entry.offer_price !== null && entry.offer_price !== undefined) {
          text += ' (Offer: ৳' + Number(entry.offer_price).toFixed(2) + ')';
        }
        bubble.textContent = text;

        var stamp = document.createElement('span');
        stamp.className = 'chat-timestamp';
        stamp.textContent = 'You · ' + entry.sent_time;

        wrap.appendChild(bubble);
        wrap.appendChild(stamp);

        if (messagesBox) {
          messagesBox.appendChild(wrap);
          messagesBox.scrollTop = messagesBox.scrollHeight;
        }

        msgInput.value = '';
        if (offerInput && entry.offer_price !== null && entry.offer_price !== undefined) {
          var latestOfferEl = document.getElementById('latestOfferText');
          if (latestOfferEl) {
            latestOfferEl.textContent = 'Latest traveler offer: ৳' + Number(entry.offer_price).toFixed(2) + ' (waiting for partner approval)';
          }
        }

        if (caption) {
          caption.textContent = 'Message sent via AJAX at ' + entry.sent_time + '.';
        }
      })
      .catch(function () {
        if (caption) {
          caption.textContent = 'Network error while sending message.';
        }
      });
  });
});
