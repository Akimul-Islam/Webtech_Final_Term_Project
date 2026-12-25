<?php
/**
 * ============================================================================
 * USER MODEL (models/UserModel.php)
 * Lecture 07 (Model Layer) & Lecture 10/12 (PDO Prepared Statements & Hashing)
 * Note: Never outputs HTML. Never returns password_hash to views or APIs.
 * ============================================================================
 */

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Find a user by email for login authentication.
     */
    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT id, full_name, email, phone, password_hash, role, profile_photo, instant_booking
                FROM users
                WHERE email = ?
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Find safe public/profile columns by user ID (excludes password_hash - Lecture 12 Slide 73).
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, full_name, email, phone, role, profile_photo, instant_booking
                FROM users
                WHERE id = ?
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Read only the password hash when verifying current_password during password change.
     */
    public function getPasswordHashById(int $id): ?string
    {
        $stmt = $this->pdo->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? (string) $row['password_hash'] : null;
    }

    /**
     * Check if an email is already taken by a different user ID.
     */
    public function emailExistsForOtherUser(string $email, int $excludeUserId): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
        $stmt->execute([$email, $excludeUserId]);
        return (bool) $stmt->fetch();
    }

    /**
     * CREATE: Insert a new registered user with a bcrypt password hash.
     */
    public function createUser(string $fullName, string $email, string $passwordHash, string $role): int
    {
        $sql = 'INSERT INTO users (full_name, email, phone, password_hash, role)
                VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$fullName, $email, '+880 1700-000000', $passwordHash, $role]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * UPDATE: Update user profile details (and optional uploaded profile photo).
     */
    public function updateProfile(int $userId, string $fullName, string $email, string $phone, ?string $photoPath = null): void
    {
        if ($photoPath !== null) {
            $sql = 'UPDATE users
                    SET full_name = ?, email = ?, phone = ?, profile_photo = ?
                    WHERE id = ?';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$fullName, $email, $phone, $photoPath, $userId]);
        } else {
            $sql = 'UPDATE users
                    SET full_name = ?, email = ?, phone = ?
                    WHERE id = ?';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$fullName, $email, $phone, $userId]);
        }
    }

    /**
     * UPDATE: Save a new password hash for the user.
     */
    public function updatePassword(int $userId, string $newPasswordHash): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([$newPasswordHash, $userId]);
    }

    /**
     * UPDATE: Toggle Instant Booking preference for a Host account.
     */
    public function updateInstantBooking(int $hostId, int $enabled): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET instant_booking = ? WHERE id = ? AND role = ?');
        $stmt->execute([$enabled ? 1 : 0, $hostId, 'Host']);
    }

    /**
     * Seed starter conversation & itinerary rows for newly registered accounts so
     * their dashboards are immediately ready for interactive CRUD and AJAX testing.
     */
    public function seedStarterDataForNewUser(int $userId, string $fullName, string $role): void
    {
        if ($role === 'Traveler') {
            $itStmt = $this->pdo->prepare(
                'INSERT INTO itinerary_items (traveler_id, day_number, title, item_type, details, price)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $itStmt->execute([$userId, 1, 'Srimangal Tea Garden Cottage', 'Homestay', '2 nights · entire stay', 2200.00]);
            $itStmt->execute([$userId, 2, 'Ratargul Swamp Forest Boat Tour', 'Tour', 'Half day · group price', 1500.00]);

            $convStmt = $this->pdo->prepare(
                'INSERT INTO negotiation_conversations
                 (traveler_id, partner_id, partner_name, partner_initials, partner_role, listing_title, listing_meta, listed_price, offer_status, last_preview, last_time)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $convStmt->execute([
                $userId,
                2,
                'Meherunnissa Ponni',
                'MP',
                'Host',
                'Srimangal Tea Garden Cottage',
                'Srimangal Tea Garden Cottage · 2 nights · 4 guests',
                2200.00,
                'Open',
                'Welcome! Feel free to send an offer.',
                'Just now',
            ]);
            $convId = (int) $this->pdo->lastInsertId();

            $msgStmt = $this->pdo->prepare(
                'INSERT INTO negotiation_messages (conversation_id, sender_type, sender_label, message_text, offer_price, sent_time)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $msgStmt->execute([
                $convId,
                'partner',
                'Meherunnissa Ponni',
                'Welcome ' . $fullName . '! Feel free to message me or propose an offer before booking.',
                null,
                'Just now',
            ]);
        } elseif ($role === 'Host') {
            $initials = user_initials($fullName);
            $convStmt = $this->pdo->prepare(
                'INSERT INTO negotiation_conversations
                 (traveler_id, partner_id, partner_name, partner_initials, partner_role, listing_title, listing_meta, listed_price, latest_offer, offered_by, offer_status, last_preview, last_time)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $convStmt->execute([
                1,
                $userId,
                $fullName,
                $initials,
                'Host',
                'Homestay Stay Inquiry',
                'Homestay Stay Inquiry · 2 nights · 4 guests',
                2000.00,
                1800.00,
                'traveler',
                'Pending Offer',
                'Hi! Would you consider ৳1,800 for 2 nights?',
                'Just now',
            ]);
            $convId = (int) $this->pdo->lastInsertId();

            $msgStmt = $this->pdo->prepare(
                'INSERT INTO negotiation_messages (conversation_id, sender_type, sender_label, message_text, offer_price, sent_time)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $msgStmt->execute([
                $convId,
                'traveler',
                'MD. Akimul Islam',
                'Hi ' . $fullName . '! Would you consider ৳1,800 for a 2-night group stay?',
                1800.00,
                'Just now',
            ]);
        } elseif ($role === 'Guide') {
            $portStmt = $this->pdo->prepare(
                'INSERT INTO guide_portfolios (guide_id, guiding_experience, photo_count, certificate_name, verification_status)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $portStmt->execute([
                $userId,
                'Local tour guide in Bangladesh offering cultural, nature, and heritage tours.',
                0,
                'No certificate uploaded yet',
                'Pending',
            ]);

            $progStmt = $this->pdo->prepare(
                'INSERT INTO tour_progress (guide_id, tour_title, traveler_name, tour_date, status)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $progStmt->execute([$userId, 'Old Dhaka Heritage & Food Walk', 'MD. Akimul Islam', 'Nov 10, 2026', 'Scheduled']);

            $initials = user_initials($fullName);
            $convStmt = $this->pdo->prepare(
                'INSERT INTO negotiation_conversations
                 (traveler_id, partner_id, partner_name, partner_initials, partner_role, listing_title, listing_meta, listed_price, latest_offer, offered_by, offer_status, last_preview, last_time)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $convStmt->execute([
                1,
                $userId,
                $fullName,
                $initials,
                'Guide',
                'Private Local Guided Tour',
                'Private Local Guided Tour · Half day · 4 travelers',
                1500.00,
                1350.00,
                'traveler',
                'Pending Offer',
                'Can we settle on ৳1,350 for 4 travelers?',
                'Just now',
            ]);
            $convId = (int) $this->pdo->lastInsertId();

            $msgStmt = $this->pdo->prepare(
                'INSERT INTO negotiation_messages (conversation_id, sender_type, sender_label, message_text, offer_price, sent_time)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $msgStmt->execute([
                $convId,
                'traveler',
                'MD. Akimul Islam',
                'Hello ' . $fullName . '! Can we settle on ৳1,350 for our group of 4 travelers?',
                1350.00,
                'Just now',
            ]);
        }
    }
}
