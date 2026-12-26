<?php
// HomeController - public homepage search and category filtering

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
        $destination = substr(test_input($_GET['destination'] ?? ''), 0, 100);
        $category    = test_input($_GET['category'] ?? 'all');

        if (!in_array($category, ['all', 'Homestay', 'Local tour'], true)) {
            $category = 'all';
        }

        $listings      = $this->homestayModel->getApprovedCatalog($destination, $category);
        $isLoggedIn    = !empty($_SESSION['user_id']);
        $dashboardPage = $isLoggedIn ? role_dashboard_page($_SESSION['role'] ?? '') : 'login';

        require __DIR__ . '/../views/home.php';
    }
}
