<?php
// AdminModel - platform commission, verifications, and disputes

class AdminModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getCommissionRate(): float
    {
        $stmt = $this->pdo->prepare('SELECT setting_value FROM platform_settings WHERE setting_key = ?');
        $stmt->execute(['commission_rate']);
        $row = $stmt->fetch();
        return $row ? (float) $row['setting_value'] : 10.0;
    }

    public function updateCommissionRate(float $rate): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO platform_settings (setting_key, setting_value)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $stmt->execute(['commission_rate', (string) $rate]);
    }

    public function getAllVerifications(): array
    {
        return $this->pdo->query(
            'SELECT id, submission_type, item_title, submitted_by, file_path, related_type, related_id, status, created_at
             FROM verifications ORDER BY id DESC'
        )->fetchAll();
    }

    public function updateVerificationStatus(int $verId, string $newStatus): bool
    {
        $find = $this->pdo->prepare('SELECT related_type, related_id FROM verifications WHERE id = ?');
        $find->execute([$verId]);
        $ver = $find->fetch();
        if (!$ver) {
            return false;
        }

        $upd = $this->pdo->prepare('UPDATE verifications SET status = ? WHERE id = ?');
        $upd->execute([$newStatus, $verId]);

        $relId = (int) $ver['related_id'];
        if ($ver['related_type'] === 'homestay') {
            $this->pdo->prepare('UPDATE homestays SET status = ? WHERE id = ?')->execute([$newStatus, $relId]);
        } elseif ($ver['related_type'] === 'tour') {
            $this->pdo->prepare('UPDATE tour_packages SET status = ? WHERE id = ?')->execute([$newStatus, $relId]);
        } elseif ($ver['related_type'] === 'guide') {
            $gStatus = ($newStatus === 'Approved') ? 'Verified' : 'Rejected';
            $this->pdo->prepare('UPDATE guide_portfolios SET verification_status = ? WHERE guide_id = ?')->execute([$gStatus, $relId]);
        }

        return true;
    }

    public function getAllDisputes(): array
    {
        return $this->pdo->query(
            'SELECT id, booking_ref, traveler_name, partner_name, complaint_title, complaint_desc, status
             FROM disputes ORDER BY id DESC'
        )->fetchAll();
    }

    public function getDisputeById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, booking_ref, traveler_name, partner_name, complaint_title, complaint_desc, status
             FROM disputes WHERE id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function createDispute(
        string $bookingRef,
        string $travelerName,
        string $partnerName,
        string $complaintTitle,
        string $complaintDesc
    ): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO disputes (booking_ref, traveler_name, partner_name, complaint_title, complaint_desc)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$bookingRef, $travelerName, $partnerName, $complaintTitle, $complaintDesc]);
        return (int) $this->pdo->lastInsertId();
    }

    public function resolveDispute(int $disputeId, string $resolutionLabel): bool
    {
        $stmt = $this->pdo->prepare('UPDATE disputes SET status = ? WHERE id = ?');
        $stmt->execute([$resolutionLabel, $disputeId]);
        return $stmt->rowCount() > 0;
    }

    public function deleteDispute(int $disputeId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM disputes WHERE id = ?');
        $stmt->execute([$disputeId]);
        return $stmt->rowCount() > 0;
    }
}
