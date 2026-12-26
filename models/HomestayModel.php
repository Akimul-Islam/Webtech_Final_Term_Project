<?php
// HomestayModel - public catalog search, host listings, and seasonal pricing

class HomestayModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getApprovedCatalog(string $destination = '', string $category = 'all'): array
    {
        $results  = [];
        $likeTerm = '%' . $destination . '%';

        if ($category === 'all' || $category === 'Homestay') {
            if ($destination !== '') {
                $stmt = $this->pdo->prepare(
                    "SELECT id, title, location, base_price AS price, photo_path
                     FROM homestays
                     WHERE status = 'Approved' AND (title LIKE ? OR location LIKE ?)
                     ORDER BY id DESC"
                );
                $stmt->execute([$likeTerm, $likeTerm]);
            } else {
                $stmt = $this->pdo->query(
                    "SELECT id, title, location, base_price AS price, photo_path
                     FROM homestays WHERE status = 'Approved' ORDER BY id DESC"
                );
            }
            foreach ($stmt->fetchAll() as $row) {
                $results[] = [
                    'id'         => (int) $row['id'],
                    'type'       => 'Homestay',
                    'category'   => 'Homestay',
                    'title'      => $row['title'],
                    'location'   => $row['location'],
                    'price'      => (float) $row['price'],
                    'unit'       => 'night',
                    'photo_path' => $row['photo_path'],
                ];
            }
        }

        if ($category === 'all' || $category === 'Local tour') {
            if ($destination !== '') {
                $stmt = $this->pdo->prepare(
                    "SELECT id, title, location, price, duration_label
                     FROM tour_packages
                     WHERE status = 'Approved' AND (title LIKE ? OR location LIKE ?)
                     ORDER BY id DESC"
                );
                $stmt->execute([$likeTerm, $likeTerm]);
            } else {
                $stmt = $this->pdo->query(
                    "SELECT id, title, location, price, duration_label
                     FROM tour_packages WHERE status = 'Approved' ORDER BY id DESC"
                );
            }
            foreach ($stmt->fetchAll() as $row) {
                $results[] = [
                    'id'         => (int) $row['id'],
                    'type'       => 'Tour',
                    'category'   => 'Local tour',
                    'title'      => $row['title'],
                    'location'   => $row['location'],
                    'price'      => (float) $row['price'],
                    'unit'       => 'tour',
                    'photo_path' => null,
                ];
            }
        }

        return $results;
    }

    public function findApprovedListing(string $type, int $id): ?array
    {
        if ($type === 'Homestay') {
            $stmt = $this->pdo->prepare(
                "SELECT id, host_id AS partner_id, title, base_price AS price
                 FROM homestays WHERE id = ? AND status = 'Approved' LIMIT 1"
            );
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? [
                'id'           => (int) $row['id'],
                'type'         => 'Homestay',
                'partner_id'   => (int) $row['partner_id'],
                'partner_role' => 'Host',
                'title'        => $row['title'],
                'price'        => (float) $row['price'],
            ] : null;
        }

        if ($type === 'Tour' || $type === 'Local tour') {
            $stmt = $this->pdo->prepare(
                "SELECT id, guide_id AS partner_id, title, price
                 FROM tour_packages WHERE id = ? AND status = 'Approved' LIMIT 1"
            );
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? [
                'id'           => (int) $row['id'],
                'type'         => 'Tour',
                'partner_id'   => (int) $row['partner_id'],
                'partner_role' => 'Guide',
                'title'        => $row['title'],
                'price'        => (float) $row['price'],
            ] : null;
        }

        return null;
    }

    public function getHomestaysByHost(int $hostId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, location, base_price, photo_path, status
             FROM homestays WHERE host_id = ? ORDER BY id DESC'
        );
        $stmt->execute([$hostId]);
        return $stmt->fetchAll();
    }

    public function createListing(
        int $hostId,
        string $hostName,
        string $title,
        string $location,
        float $basePrice,
        string $description,
        string $photoPath
    ): int {
        $stmt = $this->pdo->prepare(
            "INSERT INTO homestays (host_id, title, location, base_price, description, photo_path, status)
             VALUES (?, ?, ?, ?, ?, ?, 'Pending')"
        );
        $stmt->execute([$hostId, $title, $location, $basePrice, $description, $photoPath]);
        $homestayId = (int) $this->pdo->lastInsertId();

        $ver = $this->pdo->prepare(
            "INSERT INTO verifications (submission_type, item_title, submitted_by, file_path, related_type, related_id)
             VALUES ('Host Listing', ?, ?, ?, 'homestay', ?)"
        );
        $ver->execute([$title, $hostName, $photoPath, $homestayId]);

        return $homestayId;
    }

    public function deleteListing(int $listingId, int $hostId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM homestays WHERE id = ? AND host_id = ?');
        $stmt->execute([$listingId, $hostId]);
        if ($stmt->rowCount() > 0) {
            $delVer = $this->pdo->prepare(
                "DELETE FROM verifications WHERE related_type = 'homestay' AND related_id = ?"
            );
            $delVer->execute([$listingId]);
            return true;
        }
        return false;
    }

    public function getSeasonalPricesByHost(int $hostId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT sp.id, sp.season_type, sp.price_per_night, sp.start_date, sp.end_date, h.title AS homestay_title
             FROM seasonal_prices sp
             JOIN homestays h ON h.id = sp.homestay_id
             WHERE sp.host_id = ?
             ORDER BY sp.id DESC'
        );
        $stmt->execute([$hostId]);
        return $stmt->fetchAll();
    }

    public function addSeasonalPrice(
        int $hostId,
        int $homestayId,
        string $seasonType,
        float $pricePerNight,
        string $startDate,
        string $endDate
    ): bool {
        $own = $this->pdo->prepare('SELECT id FROM homestays WHERE id = ? AND host_id = ? LIMIT 1');
        $own->execute([$homestayId, $hostId]);
        if (!$own->fetch()) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO seasonal_prices (homestay_id, host_id, season_type, price_per_night, start_date, end_date)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$homestayId, $hostId, $seasonType, $pricePerNight, $startDate, $endDate]);
        return true;
    }
}
