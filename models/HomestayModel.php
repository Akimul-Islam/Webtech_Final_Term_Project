<?php
/**
 * ============================================================================
 * HOMESTAY MODEL (models/HomestayModel.php)
 * Handles Homepage search (Homestays + Tours) and Host CRUD operations
 * (Listings + Homestay Place Photos + Dynamic Seasonal Pricing Rules).
 * ============================================================================
 */

class HomestayModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * READ: Return approved Homestays and Local Tours for the Public Homepage
     * and the Live AJAX Search API (api/listings.php).
     */
    public function getApprovedCatalog(string $destination = '', string $category = 'all'): array
    {
        $results = [];
        $likeTerm = '%' . $destination . '%';

        // 1. Fetch Approved Homestays when category is 'all' or 'Homestay'
        if ($category === 'all' || $category === 'Homestay') {
            if ($destination !== '') {
                $sql = "SELECT id, title, location, base_price AS price, photo_path
                        FROM homestays
                        WHERE status = 'Approved'
                          AND (title LIKE ? OR location LIKE ?)
                        ORDER BY id DESC";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$likeTerm, $likeTerm]);
            } else {
                $sql = "SELECT id, title, location, base_price AS price, photo_path
                        FROM homestays
                        WHERE status = 'Approved'
                        ORDER BY id DESC";
                $stmt = $this->pdo->query($sql);
            }

            foreach ($stmt->fetchAll() as $row) {
                $results[] = [
                    'id'         => (int) $row['id'],
                    'category'   => 'Homestay',
                    'title'      => $row['title'],
                    'location'   => $row['location'],
                    'price'      => (float) $row['price'],
                    'unit'       => 'night',
                    'photo_path' => $row['photo_path'],
                ];
            }
        }

        // 2. Fetch Approved Tour Packages when category is 'all' or 'Local tour'
        if ($category === 'all' || $category === 'Local tour') {
            if ($destination !== '') {
                $sql = "SELECT id, title, location, price, photo_path
                        FROM tour_packages
                        WHERE status = 'Approved'
                          AND (title LIKE ? OR location LIKE ?)
                        ORDER BY id ASC";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$likeTerm, $likeTerm]);
            } else {
                $sql = "SELECT id, title, location, price, photo_path
                        FROM tour_packages
                        WHERE status = 'Approved'
                        ORDER BY id ASC";
                $stmt = $this->pdo->query($sql);
            }

            foreach ($stmt->fetchAll() as $row) {
                $results[] = [
                    'id'         => (int) $row['id'],
                    'category'   => 'Local tour',
                    'title'      => $row['title'],
                    'location'   => $row['location'],
                    'price'      => (float) $row['price'],
                    'unit'       => 'tour',
                    'photo_path' => $row['photo_path'],
                ];
            }
        }

        return $results;
    }

    /**
     * Find an approved Homestay or Tour Package with its owner details so a Traveler
     * clicking "View / Book" on the Homepage opens a real negotiation thread with its Host/Guide.
     */
    public function findCatalogListingForNegotiation(string $type, int $itemId): ?array
    {
        if ($type === 'Homestay') {
            $sql = "SELECT h.id, h.title, h.location, h.base_price AS price,
                           u.id AS partner_id, u.full_name AS partner_name
                    FROM homestays h
                    JOIN users u ON u.id = h.host_id
                    WHERE h.id = ? AND h.status = 'Approved'
                    LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$itemId]);
            $row = $stmt->fetch();
            if (!$row) {
                return null;
            }
            return [
                'partner_id'    => (int) $row['partner_id'],
                'partner_name'  => $row['partner_name'],
                'partner_role'  => 'Host',
                'listing_title' => $row['title'],
                'listing_meta'  => $row['title'] . ' · ' . $row['location'] . ' · 1 night',
                'listed_price'  => (float) $row['price'],
            ];
        }

        if ($type === 'Local tour' || $type === 'Tour') {
            $sql = "SELECT t.id, t.title, t.location, t.price, t.duration_label,
                           u.id AS partner_id, u.full_name AS partner_name
                    FROM tour_packages t
                    JOIN users u ON u.id = t.guide_id
                    WHERE t.id = ? AND t.status = 'Approved'
                    LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$itemId]);
            $row = $stmt->fetch();
            if (!$row) {
                return null;
            }
            return [
                'partner_id'    => (int) $row['partner_id'],
                'partner_name'  => $row['partner_name'],
                'partner_role'  => 'Guide',
                'listing_title' => $row['title'],
                'listing_meta'  => $row['title'] . ' · ' . $row['duration_label'],
                'listed_price'  => (float) $row['price'],
            ];
        }

        return null;
    }

    /**
     * READ: Get all homestay listings owned by a specific Host.
     */
    public function getHomestaysByHost(int $hostId): array
    {
        $sql = 'SELECT id, title, location, base_price, description, photo_path, photo_count, status
                FROM homestays
                WHERE host_id = ?
                ORDER BY id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$hostId]);
        return $stmt->fetchAll();
    }

    /**
     * CREATE: Add a new homestay listing with uploaded place photos and queue
     * a Pending verification entry for the Admin Panel.
     */
    public function createListing(
        int $hostId,
        string $hostName,
        string $title,
        string $location,
        float $basePrice,
        string $description,
        array $photoPaths
    ): int {
        $photoCount = count($photoPaths);
        $primaryPhoto = $photoCount > 0 ? $photoPaths[0] : null;

        $sql = 'INSERT INTO homestays (host_id, title, location, base_price, description, photo_path, photo_count, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $hostId,
            $title,
            $location,
            $basePrice,
            $description,
            $primaryPhoto,
            $photoCount,
            'Pending',
        ]);
        $homestayId = (int) $this->pdo->lastInsertId();

        // Save all uploaded place photo paths
        if ($photoCount > 0) {
            $photoStmt = $this->pdo->prepare(
                'INSERT INTO homestay_photos (homestay_id, file_path) VALUES (?, ?)'
            );
            foreach ($photoPaths as $path) {
                $photoStmt->execute([$homestayId, $path]);
            }
        }

        // Queue submission in Admin Verifications table
        $summary = ($photoCount === 1) ? '1 photo · Image' : ($photoCount . ' photos · Image');
        $verStmt = $this->pdo->prepare(
            'INSERT INTO verifications
             (submission_type, item_title, submitted_by, submitted_date, preview_label, file_summary, preview_file_path, related_homestay_id, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $verStmt->execute([
            'Host Listing',
            $title,
            $hostName,
            date('M j, Y'),
            'View listing photos',
            $summary,
            $primaryPhoto,
            $homestayId,
            'Pending',
        ]);

        return $homestayId;
    }

    /**
     * UPDATE: Update the nightly base price of a host's homestay listing.
     */
    public function updateListingBasePrice(int $listingId, int $hostId, float $newBasePrice): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE homestays SET base_price = ? WHERE id = ? AND host_id = ?'
        );
        $stmt->execute([$newBasePrice, $listingId, $hostId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * DELETE: Remove a homestay listing owned by this host.
     */
    public function deleteListing(int $listingId, int $hostId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM homestays WHERE id = ? AND host_id = ?');
        $stmt->execute([$listingId, $hostId]);
        if ($stmt->rowCount() > 0) {
            $verCleanup = $this->pdo->prepare('DELETE FROM verifications WHERE related_homestay_id = ?');
            $verCleanup->execute([$listingId]);
            return true;
        }
        return false;
    }

    /**
     * READ: Get active seasonal pricing rules for a host.
     */
    public function getSeasonalPricesByHost(int $hostId): array
    {
        $sql = 'SELECT id, homestay_title, season_type, price_per_night, start_date, end_date
                FROM seasonal_prices
                WHERE host_id = ?
                ORDER BY id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$hostId]);
        return $stmt->fetchAll();
    }

    /**
     * CREATE: Insert a new dynamic seasonal pricing rule.
     */
    public function addSeasonalPrice(
        int $hostId,
        string $homestayTitle,
        string $seasonType,
        float $pricePerNight,
        string $startDate,
        string $endDate
    ): int {
        $sql = 'INSERT INTO seasonal_prices (host_id, homestay_title, season_type, price_per_night, start_date, end_date)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$hostId, $homestayTitle, $seasonType, $pricePerNight, $startDate, $endDate]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * DELETE: Delete a seasonal pricing rule owned by this host.
     */
    public function deleteSeasonalPrice(int $ruleId, int $hostId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM seasonal_prices WHERE id = ? AND host_id = ?');
        $stmt->execute([$ruleId, $hostId]);
        return $stmt->rowCount() > 0;
    }
}
