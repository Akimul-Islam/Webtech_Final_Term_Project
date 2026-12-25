<?php
/**
 * ============================================================================
 * BOOKING MODEL (models/BookingModel.php)
 * Handles:
 *  1. Traveler Smart Itinerary CRUD (Read, Create, Update Day #, Delete)
 *  2. Two-Way AJAX Negotiation & Price Settlement across Traveler, Host & Guide:
 *     - Read conversations for Traveler OR Host/Guide
 *     - Open new negotiation threads from Homepage listings
 *     - Send messages, offers, and counter-offers from either side
 *     - Accept & Settle price (syncs Traveler itinerary + Host bookings / Guide tours)
 *  3. Host Booking Requests & Live Monthly Earnings Summary (Read, Update)
 * ============================================================================
 */

class BookingModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * READ: Get all itinerary items for a traveler ordered by Day #.
     */
    public function getItineraryByTraveler(int $travelerId): array
    {
        $sql = 'SELECT id, day_number, title, item_type, details, price
                FROM itinerary_items
                WHERE traveler_id = ?
                ORDER BY day_number ASC, id ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$travelerId]);
        return $stmt->fetchAll();
    }

    /**
     * CREATE: Add an experience or homestay to the traveler's itinerary.
     */
    public function addItineraryItem(
        int $travelerId,
        int $dayNumber,
        string $title,
        string $itemType,
        string $details,
        float $price
    ): int {
        $sql = 'INSERT INTO itinerary_items (traveler_id, day_number, title, item_type, details, price)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$travelerId, $dayNumber, $title, $itemType, $details, $price]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * UPDATE: Update the assigned Day # of an existing itinerary item.
     */
    public function updateItineraryItemDay(int $itemId, int $travelerId, int $newDayNumber): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE itinerary_items SET day_number = ? WHERE id = ? AND traveler_id = ?'
        );
        $stmt->execute([$newDayNumber, $itemId, $travelerId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * DELETE: Remove an item from the traveler's itinerary.
     */
    public function deleteItineraryItem(int $itemId, int $travelerId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM itinerary_items WHERE id = ? AND traveler_id = ?');
        $stmt->execute([$itemId, $travelerId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * READ: Get all negotiation conversations for a Traveler.
     */
    public function getConversationsByTraveler(int $travelerId): array
    {
        $sql = 'SELECT nc.id, nc.traveler_id, nc.partner_id, nc.partner_name, nc.partner_initials,
                       nc.partner_role, nc.listing_title, nc.listing_meta, nc.listed_price,
                       nc.latest_offer, nc.offered_by, nc.offer_status, nc.settled_price,
                       nc.last_preview, nc.last_time,
                       t.full_name AS traveler_name
                FROM negotiation_conversations nc
                JOIN users t ON t.id = nc.traveler_id
                WHERE nc.traveler_id = ?
                ORDER BY nc.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$travelerId]);
        return $stmt->fetchAll();
    }

    /**
     * READ: Get all incoming negotiation conversations for a Host or Local Tour Guide.
     */
    public function getConversationsByPartner(int $partnerId): array
    {
        $sql = 'SELECT nc.id, nc.traveler_id, nc.partner_id, nc.partner_name, nc.partner_initials,
                       nc.partner_role, nc.listing_title, nc.listing_meta, nc.listed_price,
                       nc.latest_offer, nc.offered_by, nc.offer_status, nc.settled_price,
                       nc.last_preview, nc.last_time,
                       t.full_name AS traveler_name
                FROM negotiation_conversations nc
                JOIN users t ON t.id = nc.traveler_id
                WHERE nc.partner_id = ?
                ORDER BY nc.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$partnerId]);
        return $stmt->fetchAll();
    }

    /**
     * READ: Find one conversation by ID with both traveler and partner names.
     */
    public function getConversationById(int $conversationId): ?array
    {
        $sql = 'SELECT nc.id, nc.traveler_id, nc.partner_id, nc.partner_name, nc.partner_initials,
                       nc.partner_role, nc.listing_title, nc.listing_meta, nc.listed_price,
                       nc.latest_offer, nc.offered_by, nc.offer_status, nc.settled_price,
                       nc.last_preview, nc.last_time,
                       t.full_name AS traveler_name
                FROM negotiation_conversations nc
                JOIN users t ON t.id = nc.traveler_id
                WHERE nc.id = ?
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$conversationId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * CREATE / READ: Find or start a conversation between a Traveler and a Host/Guide
     * when clicking "View / Book" on any listing from the Public Homepage.
     */
    public function findOrCreateConversation(
        int $travelerId,
        int $partnerId,
        string $partnerName,
        string $partnerRole,
        string $listingTitle,
        string $listingMeta,
        float $listedPrice
    ): int {
        $find = $this->pdo->prepare(
            'SELECT id FROM negotiation_conversations
             WHERE traveler_id = ? AND partner_id = ? AND listing_title = ?
             LIMIT 1'
        );
        $find->execute([$travelerId, $partnerId, $listingTitle]);
        $existing = $find->fetch();
        if ($existing) {
            return (int) $existing['id'];
        }

        $initials = user_initials($partnerName);
        $ins = $this->pdo->prepare(
            'INSERT INTO negotiation_conversations
             (traveler_id, partner_id, partner_name, partner_initials, partner_role,
              listing_title, listing_meta, listed_price, offer_status, last_preview, last_time)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $ins->execute([
            $travelerId,
            $partnerId,
            $partnerName,
            $initials,
            $partnerRole,
            $listingTitle,
            $listingMeta,
            $listedPrice,
            'Open',
            'Conversation started — propose an offer.',
            date('g:i A'),
        ]);
        $convId = (int) $this->pdo->lastInsertId();

        $msgStmt = $this->pdo->prepare(
            'INSERT INTO negotiation_messages (conversation_id, sender_type, sender_label, message_text, offer_price, sent_time)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $msgStmt->execute([
            $convId,
            'partner',
            $partnerName,
            'Hello! Thanks for checking out "' . $listingTitle . '" (listed at ৳' . number_format($listedPrice, 2) . '). Send a message or propose an offer anytime.',
            null,
            date('g:i A'),
        ]);

        return $convId;
    }

    /**
     * READ: Get all chat messages inside a conversation.
     */
    public function getMessagesByConversation(int $conversationId): array
    {
        $sql = 'SELECT id, sender_type, sender_label, message_text, offer_price, sent_time
                FROM negotiation_messages
                WHERE conversation_id = ?
                ORDER BY id ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$conversationId]);
        return $stmt->fetchAll();
    }

    /**
     * CREATE + UPDATE: Send a chat message (with an optional price offer or counter-offer)
     * from either the Traveler ('traveler') OR the Host/Guide ('partner').
     */
    public function sendNegotiationMessage(
        int $conversationId,
        int $senderUserId,
        string $senderRole,
        string $senderName,
        string $messageText,
        ?float $offerPrice
    ): ?array {
        $conv = $this->getConversationById($conversationId);
        if (!$conv) {
            return null;
        }

        // Verify caller belongs to this conversation
        if ($senderRole === 'Traveler') {
            if ((int) $conv['traveler_id'] !== $senderUserId) {
                return null;
            }
            $senderType = 'traveler';
        } elseif ($senderRole === 'Host' || $senderRole === 'Guide') {
            if ((int) $conv['partner_id'] !== $senderUserId) {
                return null;
            }
            $senderType = 'partner';
        } else {
            return null;
        }

        $sentTime = date('g:i A');
        $cleanOffer = ($offerPrice !== null && $offerPrice >= 500) ? round($offerPrice, 2) : null;

        $ins = $this->pdo->prepare(
            'INSERT INTO negotiation_messages (conversation_id, sender_type, sender_label, message_text, offer_price, sent_time)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ins->execute([$conversationId, $senderType, $senderName, $messageText, $cleanOffer, $sentTime]);
        $messageId = (int) $this->pdo->lastInsertId();

        $preview = mb_substr($messageText, 0, 52) . (mb_strlen($messageText) > 52 ? '...' : '');

        if ($cleanOffer !== null) {
            // A new offer or counter-offer re-opens price settlement for the other party to accept
            $upd = $this->pdo->prepare(
                'UPDATE negotiation_conversations
                 SET latest_offer = ?, offered_by = ?, offer_status = ?, settled_price = NULL,
                     last_preview = ?, last_time = ?
                 WHERE id = ?'
            );
            $upd->execute([$cleanOffer, $senderType, 'Pending Offer', $preview, $sentTime, $conversationId]);
        } else {
            $upd = $this->pdo->prepare(
                'UPDATE negotiation_conversations
                 SET last_preview = ?, last_time = ?
                 WHERE id = ?'
            );
            $upd->execute([$preview, $sentTime, $conversationId]);
        }

        $updatedConv = $this->getConversationById($conversationId);

        return [
            'message' => [
                'id'              => $messageId,
                'conversation_id' => $conversationId,
                'sender_type'     => $senderType,
                'sender_label'    => $senderName,
                'message_text'    => $messageText,
                'offer_price'     => $cleanOffer,
                'sent_time'       => $sentTime,
                'preview'         => $preview,
            ],
            'conversation' => $updatedConv,
        ];
    }

    /**
     * UPDATE + CREATE (PRICE SETTLEMENT):
     * Allows the receiving party (Host/Guide accepting Traveler's offer, OR Traveler
     * accepting Host/Guide's counter-offer) to settle the final negotiated price!
     * Syncs:
     *  1. negotiation_conversations (offer_status = 'Settled', settled_price = latest_offer)
     *  2. negotiation_messages (records official settlement message)
     *  3. itinerary_items (updates or adds the listing at settled_price for the Traveler)
     *  4. bookings (creates/updates booking request at settled_price for Host) OR
     *     tour_bids + tour_progress (records accepted tour at settled_price for Guide)
     */
    public function settleNegotiationOffer(
        int $conversationId,
        int $accepterUserId,
        string $accepterRole,
        string $accepterName
    ): array {
        $conv = $this->getConversationById($conversationId);
        if (!$conv) {
            return ['ok' => false, 'code' => 404, 'error' => 'Conversation not found.'];
        }

        if ($accepterRole === 'Traveler') {
            if ((int) $conv['traveler_id'] !== $accepterUserId) {
                return ['ok' => false, 'code' => 403, 'error' => 'Not allowed to settle this conversation.'];
            }
            $accepterType = 'traveler';
        } elseif ($accepterRole === 'Host' || $accepterRole === 'Guide') {
            if ((int) $conv['partner_id'] !== $accepterUserId) {
                return ['ok' => false, 'code' => 403, 'error' => 'Not allowed to settle this conversation.'];
            }
            $accepterType = 'partner';
        } else {
            return ['ok' => false, 'code' => 403, 'error' => 'Invalid role.'];
        }

        if ($conv['offer_status'] === 'Settled' && $conv['settled_price'] !== null) {
            return ['ok' => false, 'code' => 400, 'error' => 'This negotiation price is already settled.'];
        }

        $latestOffer = $conv['latest_offer'] !== null ? (float) $conv['latest_offer'] : 0.0;
        if ($latestOffer < 500) {
            return ['ok' => false, 'code' => 400, 'error' => 'No active price offer to settle yet.'];
        }

        // Only the receiving party can accept & settle an offer
        if ($conv['offered_by'] === $accepterType) {
            return [
                'ok'    => false,
                'code'  => 400,
                'error' => 'Waiting for the other party to accept or counter your offer.',
            ];
        }

        $settledPrice  = round($latestOffer, 2);
        $sentTime      = date('g:i A');
        $formattedAmt  = number_format($settledPrice, 2);
        $settlePreview = 'Price settled at ৳' . $formattedAmt;
        $settleMsgText = 'Offer accepted! Final booking price settled at ৳' . $formattedAmt . '.';

        // 1. Mark conversation settled
        $updConv = $this->pdo->prepare(
            "UPDATE negotiation_conversations
             SET offer_status = 'Settled', settled_price = ?, last_preview = ?, last_time = ?
             WHERE id = ?"
        );
        $updConv->execute([$settledPrice, $settlePreview, $sentTime, $conversationId]);

        // 2. Add confirmation message in chat history
        $insMsg = $this->pdo->prepare(
            'INSERT INTO negotiation_messages (conversation_id, sender_type, sender_label, message_text, offer_price, sent_time)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $insMsg->execute([$conversationId, $accepterType, $accepterName, $settleMsgText, $settledPrice, $sentTime]);
        $msgId = (int) $this->pdo->lastInsertId();

        $travelerId   = (int) $conv['traveler_id'];
        $partnerId    = (int) $conv['partner_id'];
        $listingTitle = $conv['listing_title'];
        $travelerName = $conv['traveler_name'];

        // 3. Sync Traveler's Smart Itinerary price (update existing row or add new row)
        $findIt = $this->pdo->prepare(
            'SELECT id FROM itinerary_items WHERE traveler_id = ? AND title = ? LIMIT 1'
        );
        $findIt->execute([$travelerId, $listingTitle]);
        $itRow = $findIt->fetch();

        if ($itRow) {
            $updIt = $this->pdo->prepare(
                'UPDATE itinerary_items SET price = ?, details = ? WHERE id = ?'
            );
            $updIt->execute([$settledPrice, 'Settled price via negotiation', (int) $itRow['id']]);
        } else {
            $itemType = ($conv['partner_role'] === 'Host') ? 'Homestay' : 'Tour';
            $this->addItineraryItem($travelerId, 1, $listingTitle, $itemType, 'Settled price via negotiation', $settledPrice);
        }

        // 4. Sync Host's Flexible Booking Management OR Guide's Tour Tracker
        if ($conv['partner_role'] === 'Host') {
            $hostStmt = $this->pdo->prepare('SELECT instant_booking FROM users WHERE id = ? LIMIT 1');
            $hostStmt->execute([$partnerId]);
            $hostRow = $hostStmt->fetch();
            $bookingStatus = ($hostRow && (int) $hostRow['instant_booking'] === 1) ? 'Confirmed' : 'Pending';

            $findBk = $this->pdo->prepare(
                "SELECT id FROM bookings
                 WHERE host_id = ? AND guest_name = ? AND homestay_title = ? AND status = 'Pending'
                 LIMIT 1"
            );
            $findBk->execute([$partnerId, $travelerName, $listingTitle]);
            $existingBk = $findBk->fetch();

            if ($existingBk) {
                $updBk = $this->pdo->prepare(
                    'UPDATE bookings SET negotiated_price = ?, status = ? WHERE id = ?'
                );
                $updBk->execute([$settledPrice, $bookingStatus, (int) $existingBk['id']]);
            } else {
                $bkCode   = 'BK-' . (2100 + $conversationId * 7 + rand(1, 5));
                $checkin  = date('M j, Y', strtotime('+3 days'));
                $checkout = date('M j, Y', strtotime('+5 days'));
                $insBk = $this->pdo->prepare(
                    'INSERT INTO bookings
                     (booking_code, host_id, guest_name, guest_count, homestay_title, checkin_date, checkout_date, nights, negotiated_price, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $insBk->execute([
                    $bkCode,
                    $partnerId,
                    $travelerName,
                    4,
                    $listingTitle,
                    $checkin,
                    $checkout,
                    2,
                    $settledPrice,
                    $bookingStatus,
                ]);
            }
        } else {
            // Partner is a Guide: sync settled tour to tour_progress & tour_bids
            $tourDate = date('M j, Y', strtotime('+4 days'));
            $findProg = $this->pdo->prepare(
                'SELECT id FROM tour_progress WHERE guide_id = ? AND tour_title = ? AND traveler_name = ? LIMIT 1'
            );
            $findProg->execute([$partnerId, $listingTitle, $travelerName]);
            if (!$findProg->fetch()) {
                $insProg = $this->pdo->prepare(
                    'INSERT INTO tour_progress (guide_id, tour_title, traveler_name, tour_date, status)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $insProg->execute([$partnerId, $listingTitle, $travelerName, $tourDate, 'Scheduled']);
            }

            $insBid = $this->pdo->prepare(
                'INSERT INTO tour_bids (guide_id, traveler_name, destination, tour_date, proposed_price, proposed_itinerary, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $insBid->execute([
                $partnerId,
                $travelerName,
                $listingTitle,
                $tourDate,
                $settledPrice,
                'Settled via AJAX negotiation with ' . $travelerName,
                'Accepted',
            ]);
        }

        $updatedConv = $this->getConversationById($conversationId);

        return [
            'ok'           => true,
            'code'         => 200,
            'settled_price'=> $settledPrice,
            'message'      => [
                'id'              => $msgId,
                'conversation_id' => $conversationId,
                'sender_type'     => $accepterType,
                'sender_label'    => $accepterName,
                'message_text'    => $settleMsgText,
                'offer_price'     => $settledPrice,
                'sent_time'       => $sentTime,
                'preview'         => $settlePreview,
            ],
            'conversation' => $updatedConv,
        ];
    }

    /**
     * READ: Get booking requests for a Host.
     */
    public function getBookingRequestsByHost(int $hostId): array
    {
        $sql = 'SELECT id, booking_code, guest_name, guest_count, homestay_title,
                       checkin_date, checkout_date, nights, negotiated_price, status
                FROM bookings
                WHERE host_id = ?
                ORDER BY id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$hostId]);
        return $stmt->fetchAll();
    }

    /**
     * UPDATE: Accept (Confirmed) or Reject a booking request owned by this Host.
     */
    public function updateBookingStatus(int $bookingId, int $hostId, string $newStatus): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE bookings SET status = ? WHERE id = ? AND host_id = ?'
        );
        $stmt->execute([$newStatus, $bookingId, $hostId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * READ: Compute Host monthly earnings summary using confirmed DB bookings
     * plus historical baseline, dynamically applying the Admin's commission rate.
     */
    public function getHostEarningsSummary(int $hostId, float $commissionRate): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) AS extra_count, COALESCE(SUM(negotiated_price), 0) AS extra_gross
             FROM bookings
             WHERE host_id = ? AND status = 'Confirmed'"
        );
        $stmt->execute([$hostId]);
        $row = $stmt->fetch();

        $baseCount = ($hostId === 2) ? 18 : 0;
        $baseGross = ($hostId === 2) ? 43200.00 : 0.00;

        $confirmedCount = $baseCount + (int) ($row['extra_count'] ?? 0);
        $grossEarnings  = $baseGross + (float) ($row['extra_gross'] ?? 0);
        $commissionAmt  = round(($grossEarnings * $commissionRate) / 100, 2);
        $netIncome      = round($grossEarnings - $commissionAmt, 2);

        return [
            'confirmed_count' => $confirmedCount,
            'gross_earnings'  => $grossEarnings,
            'commission_rate' => $commissionRate,
            'commission_amt'  => $commissionAmt,
            'net_income'      => $netIncome,
        ];
    }
}
