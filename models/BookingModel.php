<?php
// BookingModel - traveler itinerary, negotiation conversations/messages, and host bookings

class BookingModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getItineraryByTraveler(int $travelerId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, day_number, listing_type, listing_id, title, price
             FROM itinerary_items
             WHERE traveler_id = ?
             ORDER BY day_number ASC, id ASC'
        );
        $stmt->execute([$travelerId]);
        return $stmt->fetchAll();
    }

    public function addItineraryItem(
        int $travelerId,
        int $dayNumber,
        string $listingType,
        int $listingId,
        string $title,
        float $price
    ): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO itinerary_items (traveler_id, day_number, listing_type, listing_id, title, price)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$travelerId, $dayNumber, $listingType, $listingId, $title, $price]);
        return (int) $this->pdo->lastInsertId();
    }

    public function deleteItineraryItem(int $itemId, int $travelerId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM itinerary_items WHERE id = ? AND traveler_id = ?');
        $stmt->execute([$itemId, $travelerId]);
        return $stmt->rowCount() > 0;
    }

    public function getConversationsForUser(int $userId, string $role): array
    {
        $whereCol = ($role === 'Traveler') ? 'nc.traveler_id' : 'nc.partner_id';
        $sql = "SELECT nc.id, nc.traveler_id, nc.partner_id, nc.partner_role,
                       nc.listing_type, nc.listing_id, nc.listing_title, nc.listed_price,
                       nc.latest_offer, nc.offer_status, nc.settled_price,
                       t.full_name AS traveler_name, p.full_name AS partner_name
                FROM negotiation_conversations nc
                JOIN users t ON t.id = nc.traveler_id
                JOIN users p ON p.id = nc.partner_id
                WHERE {$whereCol} = ?
                ORDER BY nc.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getConversationById(int $convId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT nc.id, nc.traveler_id, nc.partner_id, nc.partner_role,
                    nc.listing_type, nc.listing_id, nc.listing_title, nc.listed_price,
                    nc.latest_offer, nc.offer_status, nc.settled_price,
                    t.full_name AS traveler_name, p.full_name AS partner_name
             FROM negotiation_conversations nc
             JOIN users t ON t.id = nc.traveler_id
             JOIN users p ON p.id = nc.partner_id
             WHERE nc.id = ? LIMIT 1'
        );
        $stmt->execute([$convId]);
        return $stmt->fetch() ?: null;
    }

    public function findOrCreateConversation(
        int $travelerId,
        int $partnerId,
        string $partnerRole,
        string $listingType,
        int $listingId,
        string $listingTitle,
        float $listedPrice
    ): int {
        $find = $this->pdo->prepare(
            'SELECT id FROM negotiation_conversations
             WHERE traveler_id = ? AND partner_id = ? AND listing_type = ? AND listing_id = ?
             LIMIT 1'
        );
        $find->execute([$travelerId, $partnerId, $listingType, $listingId]);
        $row = $find->fetch();
        if ($row) {
            return (int) $row['id'];
        }

        $ins = $this->pdo->prepare(
            'INSERT INTO negotiation_conversations
             (traveler_id, partner_id, partner_role, listing_type, listing_id, listing_title, listed_price)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $ins->execute([
            $travelerId,
            $partnerId,
            $partnerRole,
            $listingType,
            $listingId,
            $listingTitle,
            $listedPrice,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function getMessagesByConversation(int $convId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT nm.id, nm.sender_id, nm.message_text, nm.offer_price, nm.created_at,
                    u.full_name AS sender_name
             FROM negotiation_messages nm
             JOIN users u ON u.id = nm.sender_id
             WHERE nm.conversation_id = ?
             ORDER BY nm.id ASC'
        );
        $stmt->execute([$convId]);
        return $stmt->fetchAll();
    }

    public function addMessage(int $convId, int $senderId, string $messageText, ?float $offerPrice): array
    {
        $ins = $this->pdo->prepare(
            'INSERT INTO negotiation_messages (conversation_id, sender_id, message_text, offer_price)
             VALUES (?, ?, ?, ?)'
        );
        $ins->execute([$convId, $senderId, $messageText, $offerPrice]);
        $msgId = (int) $this->pdo->lastInsertId();

        if ($offerPrice !== null) {
            $upd = $this->pdo->prepare(
                "UPDATE negotiation_conversations
                 SET latest_offer = ?, offer_status = 'Open', settled_price = NULL
                 WHERE id = ? AND traveler_id = ?"
            );
            $upd->execute([$offerPrice, $convId, $senderId]);
        }

        return [
            'id'           => $msgId,
            'sender_id'    => $senderId,
            'message_text' => $messageText,
            'offer_price'  => $offerPrice,
            'sent_time'    => date('g:i A'),
        ];
    }

    public function settleOffer(int $convId, int $partnerId, string $partnerRole): bool
    {
        $conv = $this->getConversationById($convId);
        if (
            !$conv ||
            (int) $conv['partner_id'] !== $partnerId ||
            $conv['offer_status'] === 'Settled' ||
            $conv['latest_offer'] === null
        ) {
            return false;
        }

        $settledPrice = (float) $conv['latest_offer'];

        $upd = $this->pdo->prepare(
            "UPDATE negotiation_conversations
             SET offer_status = 'Settled', settled_price = ?
             WHERE id = ?"
        );
        $upd->execute([$settledPrice, $convId]);

        if ($partnerRole === 'Host') {
            $hostStmt = $this->pdo->prepare('SELECT instant_booking FROM users WHERE id = ?');
            $hostStmt->execute([$partnerId]);
            $hostRow = $hostStmt->fetch();
            $status = ($hostRow && (int) $hostRow['instant_booking'] === 1) ? 'Confirmed' : 'Pending';

            $insBk = $this->pdo->prepare(
                'INSERT INTO bookings (host_id, traveler_id, homestay_title, checkin_date, checkout_date, negotiated_price, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $insBk->execute([
                $partnerId,
                (int) $conv['traveler_id'],
                $conv['listing_title'],
                date('Y-m-d', strtotime('+3 days')),
                date('Y-m-d', strtotime('+5 days')),
                $settledPrice,
                $status,
            ]);
        } else {
            $insTour = $this->pdo->prepare(
                "INSERT INTO tour_progress (guide_id, traveler_name, tour_title, tour_date, status)
                 VALUES (?, ?, ?, ?, 'Scheduled')"
            );
            $insTour->execute([
                $partnerId,
                $conv['traveler_name'],
                $conv['listing_title'],
                date('Y-m-d', strtotime('+3 days')),
            ]);
        }

        return true;
    }

    public function getBookingRequestsByHost(int $hostId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT b.id, b.homestay_title, b.checkin_date, b.checkout_date, b.negotiated_price, b.status,
                    u.full_name AS guest_name
             FROM bookings b
             JOIN users u ON u.id = b.traveler_id
             WHERE b.host_id = ?
             ORDER BY b.id DESC'
        );
        $stmt->execute([$hostId]);
        return $stmt->fetchAll();
    }

    public function updateBookingStatus(int $bookingId, int $hostId, string $status): bool
    {
        $stmt = $this->pdo->prepare('UPDATE bookings SET status = ? WHERE id = ? AND host_id = ?');
        $stmt->execute([$status, $bookingId, $hostId]);
        return $stmt->rowCount() > 0;
    }

    public function getHostEarningsSummary(int $hostId, float $commissionRate): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) AS confirmed_count, COALESCE(SUM(negotiated_price), 0) AS gross_earnings
             FROM bookings
             WHERE host_id = ? AND status = 'Confirmed'"
        );
        $stmt->execute([$hostId]);
        $row = $stmt->fetch();

        $count      = (int) ($row['confirmed_count'] ?? 0);
        $gross      = (float) ($row['gross_earnings'] ?? 0);
        $commission = round(($gross * $commissionRate) / 100, 2);

        return [
            'confirmed_count' => $count,
            'gross_earnings'  => $gross,
            'commission_amt'  => $commission,
            'net_income'      => round($gross - $commission, 2),
        ];
    }
}
