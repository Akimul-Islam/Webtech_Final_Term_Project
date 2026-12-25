<?php
/**
 * ============================================================================
 * HOME CONTROLLER (controllers/HomeController.php)
 * Handles GET search/filter requests on the Public Homepage (Lecture 07 & 08).
 * ============================================================================
 */

require_once __DIR__ . '/../models/HomestayModel.php';

class HomeController
{
    private HomestayModel $homestayModel;

    public function __construct(PDO $pdo)
    {
        $this->homestayModel = new HomestayModel($pdo);
    }

    public function handle(): void
    {
        $destination = test_input($_GET['destination'] ?? '');
        $date        = test_input($_GET['date'] ?? '');
        $category    = test_input($_GET['category'] ?? 'all');
        $searchError = '';

        // 1. Validate optional destination length & safe characters
        if (mb_strlen($destination) > 100) {
            $destination = mb_substr($destination, 0, 100);
        }

        // 2. Validate optional YYYY-MM-DD date if provided
        if ($date !== '') {
            $dt = DateTime::createFromFormat('Y-m-d', $date);
            if (!$dt || $dt->format('Y-m-d') !== $date) {
                $searchError = 'Please select a valid date in YYYY-MM-DD format.';
                $date = '';
            }
        }

        // 3. Whitelist category filter
        $allowedCategories = ['all', 'Homestay', 'Local tour'];
        if (!in_array($category, $allowedCategories, true)) {
            $category = 'all';
        }

        // 4. Read approved listings from MySQL
        $listings = $this->homestayModel->getApprovedCatalog($destination, $category);

        // Current session state for navbar buttons
        $isLoggedIn    = !empty($_SESSION['user_id']);
        $currentRole   = $_SESSION['role'] ?? '';
        $dashboardPage = $isLoggedIn ? role_dashboard_page($currentRole) : 'login';

        require __DIR__ . '/../views/home.php';
    }
}
