<?php
/**
 * ============================================================================
 * TOUR MODEL (models/TourModel.php)
 * Handles Local Tour Guide CRUD operations:
 *  - Custom Tour Bidding (Read open requests, Create bid, Delete/withdraw bid)
 *  - Tour Progress Tracker (Read active tours, Update status, Delete tour entry)
 *  - Guide Portfolio & Certificate Verification (Read & Update/Create)
 * ============================================================================
 */

class TourModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * READ: Fetch open custom tour requests from travelers.
     */
    public function getOpenTourRequests(): array
    {
        $sql = 'SELECT id, traveler_name, destination, preferred_date, group_label, budget, default_offer_price, suggested_itinerary
                FROM tour_requests
                ORDER BY id ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Find a single tour request by traveler name (or ID fallback).
     */
    public function findTourRequestByTraveler(string $travelerName): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, traveler_name, destination, preferred_date, group_label, budget
             FROM tour_requests
             WHERE traveler_name = ?
             LIMIT 1'
        );
        $stmt->execute([$travelerName]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * READ: Fetch all bids submitted by this guide.
     */
    public function getBidsByGuide(int $guideId): array
    {
        $sql = 'SELECT id, traveler_name, destination, tour_date, proposed_price, proposed_itinerary, status
                FROM tour_bids
                WHERE guide_id = ?
                ORDER BY id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$guideId]);
        return $stmt->fetchAll();
    }

    /**
     * CREATE: Submit a custom tour bid for a traveler request.
     */
    public function submitTourBid(
        int $guideId,
        string $travelerName,
        string $destination,
        string $tourDate,
        float $proposedPrice,
        string $proposedItinerary
    ): int {
        $sql = 'INSERT INTO tour_bids (guide_id, traveler_name, destination, tour_date, proposed_price, proposed_itinerary, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $guideId,
            $travelerName,
            $destination,
            $tourDate,
            $proposedPrice,
            $proposedItinerary,
            'Pending',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * DELETE: Withdraw (delete) a submitted bid owned by this guide.
     */
    public function withdrawTourBid(int $bidId, int $guideId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tour_bids WHERE id = ? AND guide_id = ?');
        $stmt->execute([$bidId, $guideId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * READ: Fetch assigned tours in the Tour Progress Tracker for this guide.
     */
    public function getTourProgressByGuide(int $guideId): array
    {
        $sql = 'SELECT id, tour_title, traveler_name, tour_date, status
                FROM tour_progress
                WHERE guide_id = ?
                ORDER BY id ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$guideId]);
        return $stmt->fetchAll();
    }

    /**
     * UPDATE: Update a tour's progress status (Scheduled / In Progress / Completed).
     */
    public function updateTourProgress(int $progressId, int $guideId, string $status): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE tour_progress SET status = ? WHERE id = ? AND guide_id = ?'
        );
        $stmt->execute([$status, $progressId, $guideId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * DELETE: Remove a tour entry from the Tour Progress Tracker.
     */
    public function deleteTourProgress(int $progressId, int $guideId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tour_progress WHERE id = ? AND guide_id = ?');
        $stmt->execute([$progressId, $guideId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * READ: Get the guide's portfolio & verification record.
     */
    public function getPortfolioByGuide(int $guideId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT guiding_experience, photo_count, certificate_name, certificate_path, verification_status
             FROM guide_portfolios
             WHERE guide_id = ?
             LIMIT 1'
        );
        $stmt->execute([$guideId]);
        $row = $stmt->fetch();
        if ($row) {
            return $row;
        }

        return [
            'guiding_experience'  => '',
            'photo_count'         => 0,
            'certificate_name'    => 'No file chosen',
            'certificate_path'    => null,
            'verification_status' => 'Pending',
        ];
    }

    /**
     * CREATE / UPDATE: Save guide portfolio experience, uploaded tour photo count,
     * and tourism certificate, and queue an Admin verification submission.
     */
    public function saveGuidePortfolio(
        int $guideId,
        string $guideName,
        string $experience,
        ?int $newPhotoCount,
        ?string $certName,
        ?string $certPath
    ): void {
        $existing = $this->getPortfolioByGuide($guideId);
        $finalPhotoCount = ($newPhotoCount !== null && $newPhotoCount > 0)
            ? $newPhotoCount
            : (int) $existing['photo_count'];
        $finalCertName = ($certName !== null && $certName !== '')
            ? $certName
            : (string) $existing['certificate_name'];
        $finalCertPath = ($certPath !== null && $certPath !== '')
            ? $certPath
            : $existing['certificate_path'];

        $checkStmt = $this->pdo->prepare('SELECT id FROM guide_portfolios WHERE guide_id = ? LIMIT 1');
        $checkStmt->execute([$guideId]);

        if ($checkStmt->fetch()) {
            $upd = $this->pdo->prepare(
                'UPDATE guide_portfolios
                 SET guiding_experience = ?, photo_count = ?, certificate_name = ?, certificate_path = ?, verification_status = ?
                 WHERE guide_id = ?'
            );
            $upd->execute([$experience, $finalPhotoCount, $finalCertName, $finalCertPath, 'Pending', $guideId]);
        } else {
            $ins = $this->pdo->prepare(
                'INSERT INTO guide_portfolios (guide_id, guiding_experience, photo_count, certificate_name, certificate_path, verification_status)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ins->execute([$guideId, $experience, $finalPhotoCount, $finalCertName, $finalCertPath, 'Pending']);
        }

        // Queue verification submission for Admin
        $summary = $finalCertName . ' · ' . $finalPhotoCount . ' photos';
        $verStmt = $this->pdo->prepare(
            'INSERT INTO verifications
             (submission_type, item_title, submitted_by, submitted_date, preview_label, file_summary, preview_file_path, related_guide_id, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $verStmt->execute([
            'Guide Certificate',
            'Guide Portfolio & Certificate',
            $guideName,
            date('M j, Y'),
            'View certificate',
            $summary,
            $finalCertPath,
            $guideId,
            'Pending',
        ]);
    }
}
