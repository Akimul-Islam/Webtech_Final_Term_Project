<?php
// TourModel - tour packages, custom tour requests, guide bids, progress, and portfolio

class TourModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getPackagesByGuide(int $guideId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, location, price, duration_label, status
             FROM tour_packages WHERE guide_id = ? ORDER BY id DESC'
        );
        $stmt->execute([$guideId]);
        return $stmt->fetchAll();
    }

    public function createTourPackage(
        int $guideId,
        string $guideName,
        string $title,
        string $location,
        float $price,
        string $durationLabel
    ): int {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tour_packages (guide_id, title, location, price, duration_label, status)
             VALUES (?, ?, ?, ?, ?, 'Pending')"
        );
        $stmt->execute([$guideId, $title, $location, $price, $durationLabel]);
        $pkgId = (int) $this->pdo->lastInsertId();

        $ver = $this->pdo->prepare(
            "INSERT INTO verifications (submission_type, item_title, submitted_by, related_type, related_id)
             VALUES ('Tour Package', ?, ?, 'tour', ?)"
        );
        $ver->execute([$title, $guideName, $pkgId]);

        return $pkgId;
    }

    public function createTourRequest(
        int $travelerId,
        string $destination,
        string $preferredDate,
        int $groupSize,
        float $budget,
        string $notes
    ): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO tour_requests (traveler_id, destination, preferred_date, group_size, budget, notes)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$travelerId, $destination, $preferredDate, $groupSize, $budget, $notes]);
        return (int) $this->pdo->lastInsertId();
    }

    public function getOpenTourRequests(): array
    {
        $sql = 'SELECT tr.id, tr.destination, tr.preferred_date, tr.group_size, tr.budget, tr.notes,
                       u.full_name AS traveler_name
                FROM tour_requests tr
                JOIN users u ON u.id = tr.traveler_id
                ORDER BY tr.id DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getBidsByGuide(int $guideId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT tb.id, tb.proposed_price, tb.status,
                    tr.destination, tr.preferred_date, u.full_name AS traveler_name
             FROM tour_bids tb
             JOIN tour_requests tr ON tr.id = tb.request_id
             JOIN users u ON u.id = tr.traveler_id
             WHERE tb.guide_id = ?
             ORDER BY tb.id DESC'
        );
        $stmt->execute([$guideId]);
        return $stmt->fetchAll();
    }

    public function submitTourBid(int $requestId, int $guideId, float $proposedPrice, string $proposedItinerary): bool
    {
        $check = $this->pdo->prepare('SELECT id FROM tour_requests WHERE id = ? LIMIT 1');
        $check->execute([$requestId]);
        if (!$check->fetch()) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO tour_bids (request_id, guide_id, proposed_price, proposed_itinerary)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$requestId, $guideId, $proposedPrice, $proposedItinerary]);
        return true;
    }

    public function withdrawTourBid(int $bidId, int $guideId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tour_bids WHERE id = ? AND guide_id = ?');
        $stmt->execute([$bidId, $guideId]);
        return $stmt->rowCount() > 0;
    }

    public function getTourProgressByGuide(int $guideId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, traveler_name, tour_title, tour_date, status
             FROM tour_progress WHERE guide_id = ? ORDER BY id DESC'
        );
        $stmt->execute([$guideId]);
        return $stmt->fetchAll();
    }

    public function updateTourProgress(int $progressId, int $guideId, string $status): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE tour_progress SET status = ? WHERE id = ? AND guide_id = ?'
        );
        $stmt->execute([$status, $progressId, $guideId]);
        return $stmt->rowCount() > 0;
    }

    public function getPortfolioByGuide(int $guideId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT guiding_experience, certificate_path, verification_status
             FROM guide_portfolios WHERE guide_id = ? LIMIT 1'
        );
        $stmt->execute([$guideId]);
        return $stmt->fetch() ?: [
            'guiding_experience'  => '',
            'certificate_path'    => null,
            'verification_status' => 'Pending',
        ];
    }

    public function saveGuidePortfolio(
        int $guideId,
        string $guideName,
        string $experience,
        ?string $certPath
    ): void {
        $existing = $this->getPortfolioByGuide($guideId);
        $finalPath = $certPath ?: $existing['certificate_path'];

        $check = $this->pdo->prepare('SELECT id FROM guide_portfolios WHERE guide_id = ? LIMIT 1');
        $check->execute([$guideId]);

        if ($check->fetch()) {
            $upd = $this->pdo->prepare(
                "UPDATE guide_portfolios
                 SET guiding_experience = ?, certificate_path = ?, verification_status = 'Pending'
                 WHERE guide_id = ?"
            );
            $upd->execute([$experience, $finalPath, $guideId]);
        } else {
            $ins = $this->pdo->prepare(
                "INSERT INTO guide_portfolios (guide_id, guiding_experience, certificate_path, verification_status)
                 VALUES (?, ?, ?, 'Pending')"
            );
            $ins->execute([$guideId, $experience, $finalPath]);
        }

        $ver = $this->pdo->prepare(
            "INSERT INTO verifications (submission_type, item_title, submitted_by, file_path, related_type, related_id)
             VALUES ('Guide Certificate', 'Tourism Certificate', ?, ?, 'guide', ?)"
        );
        $ver->execute([$guideName, $finalPath, $guideId]);
    }
}
