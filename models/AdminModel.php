<?php
/**
 * ============================================================================
 * ADMIN MODEL (models/AdminModel.php)
 * Handles Admin CRUD operations:
 *  - Platform Commission Rate (Read, Update)
 *  - User & Listing Verification Queue (Read, Update Approve/Reject + sync, Delete)
 *  - Booking Dispute Management (Create new dispute, Read disputes & messages,
 *    Update resolution, Delete dispute)
 * ============================================================================
 */

class AdminModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * READ: Get the active platform commission percentage.
     */
    public function getCommissionRate(): float
    {
        $stmt = $this->pdo->prepare(
            'SELECT setting_value FROM platform_settings WHERE setting_key = ? LIMIT 1'
        );
        $stmt->execute(['commission_rate']);
        $row = $stmt->fetch();
        return $row ? (float) $row['setting_value'] : 10.0;
    }

    /**
     * UPDATE: Update the platform commission rate percentage.
     */
    public function updateCommissionRate(float $rate): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO platform_settings (setting_key, setting_value)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $stmt->execute(['commission_rate', (string) $rate]);
    }

    /**
     * READ: Fetch all user & listing verification submissions.
     */
    public function getAllVerifications(): array
    {
        $sql = 'SELECT id, submission_type, item_title, submitted_by, submitted_date,
                       preview_label, file_summary, preview_file_path, related_homestay_id,
                       related_guide_id, status
                FROM verifications
                ORDER BY id DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * UPDATE: Approve or Reject a verification submission, and automatically
     * publish/reject the linked Homestay or Guide Portfolio in MySQL!
     */
    public function updateVerificationStatus(int $verificationId, string $newStatus): bool
    {
        $findStmt = $this->pdo->prepare(
            'SELECT id, related_homestay_id, related_guide_id FROM verifications WHERE id = ? LIMIT 1'
        );
        $findStmt->execute([$verificationId]);
        $ver = $findStmt->fetch();
        if (!$ver) {
            return false;
        }

        $upd = $this->pdo->prepare('UPDATE verifications SET status = ? WHERE id = ?');
        $upd->execute([$newStatus, $verificationId]);

        if (!empty($ver['related_homestay_id'])) {
            $homeStmt = $this->pdo->prepare('UPDATE homestays SET status = ? WHERE id = ?');
            $homeStmt->execute([$newStatus, (int) $ver['related_homestay_id']]);
        }

        if (!empty($ver['related_guide_id'])) {
            $guideStatus = ($newStatus === 'Approved') ? 'Verified' : 'Rejected';
            $guideStmt = $this->pdo->prepare(
                'UPDATE guide_portfolios SET verification_status = ? WHERE guide_id = ?'
            );
            $guideStmt->execute([$guideStatus, (int) $ver['related_guide_id']]);
        }

        return true;
    }

    /**
     * DELETE: Delete a verification submission record.
     */
    public function deleteVerification(int $verificationId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM verifications WHERE id = ?');
        $stmt->execute([$verificationId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * READ: Get all disputes ordered by newest first.
     */
    public function getAllDisputes(): array
    {
        $sql = 'SELECT id, dispute_code, booking_code, listing_title, booking_dates,
                       booking_total, traveler_name, partner_name, partner_role,
                       complaint_title, complaint_desc, status
                FROM disputes
                ORDER BY id DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * READ: Get one dispute along with its saved negotiation conversation messages.
     */
    public function getDisputeWithMessages(int $disputeId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, dispute_code, booking_code, listing_title, booking_dates,
                    booking_total, traveler_name, partner_name, partner_role,
                    complaint_title, complaint_desc, status
             FROM disputes
             WHERE id = ?
             LIMIT 1'
        );
        $stmt->execute([$disputeId]);
        $dispute = $stmt->fetch();
        if (!$dispute) {
            return null;
        }

        $msgStmt = $this->pdo->prepare(
            'SELECT id, author_label, sent_time, message_text
             FROM dispute_messages
             WHERE dispute_id = ?
             ORDER BY id ASC'
        );
        $msgStmt->execute([$disputeId]);
        $dispute['messages'] = $msgStmt->fetchAll();

        return $dispute;
    }

    /**
     * CREATE: Log a new booking dispute case in the Admin Panel.
     */
    public function createDispute(
        string $bookingCode,
        string $listingTitle,
        string $travelerName,
        string $partnerName,
        string $partnerRole,
        float $bookingTotal,
        string $complaintTitle,
        string $complaintDesc
    ): int {
        $nextNum = 1043 + (int) $this->pdo->query('SELECT COUNT(*) FROM disputes')->fetchColumn();
        $disputeCode = 'DSP-' . $nextNum;

        $sql = 'INSERT INTO disputes
                (dispute_code, booking_code, listing_title, booking_dates, booking_total,
                 traveler_name, partner_name, partner_role, complaint_title, complaint_desc, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $disputeCode,
            $bookingCode,
            $listingTitle,
            date('M j, Y'),
            $bookingTotal,
            $travelerName,
            $partnerName,
            $partnerRole,
            $complaintTitle,
            $complaintDesc,
            'Under review',
        ]);
        $disputeId = (int) $this->pdo->lastInsertId();

        $msgStmt = $this->pdo->prepare(
            'INSERT INTO dispute_messages (dispute_id, author_label, sent_time, message_text)
             VALUES (?, ?, ?, ?)'
        );
        $msgStmt->execute([
            $disputeId,
            $travelerName . ' · Traveler',
            date('M j · H:i'),
            $complaintDesc,
        ]);

        return $disputeId;
    }

    /**
     * UPDATE: Record a final resolution decision on a dispute.
     */
    public function resolveDispute(int $disputeId, string $resolutionLabel): bool
    {
        $stmt = $this->pdo->prepare('UPDATE disputes SET status = ? WHERE id = ?');
        $stmt->execute([$resolutionLabel, $disputeId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * DELETE: Delete a dispute case (cascade deletes its dispute_messages).
     */
    public function deleteDispute(int $disputeId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM disputes WHERE id = ?');
        $stmt->execute([$disputeId]);
        return $stmt->rowCount() > 0;
    }
}
