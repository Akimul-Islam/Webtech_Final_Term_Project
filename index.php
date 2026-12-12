<?php
/**
 * ============================================================================
 * FRONT CONTROLLER / ROUTER (index.php)
 * Project: Local Nest - Pure PHP MVC Architecture (No Frameworks)
 *
 * How it works:
 * All pages are accessed through index.php?page=<page_name>.
 * Currently, each route loads its corresponding view from views/*.php.
 * Once you create your controllers inside controllers/, replace the require
 * line for each route with the 3-line controller call shown in the 'login'
 * comment below.
 * ============================================================================
 */

session_start();

// Determine which page the user requested (default is 'home')
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'home':
        require __DIR__ . '/views/home.php';
        break;

    case 'login':
        // Once LoginController is created, replace the line below with:
        // require_once __DIR__ . '/controllers/LoginController.php';
        // $controller = new LoginController();
        // $controller->handle();
        require __DIR__ . '/views/login.php';
        break;

    case 'register':
        require __DIR__ . '/views/register.php';
        break;

    case 'profile-settings':
        require __DIR__ . '/views/profile-settings.php';
        break;

    case 'traveler-dashboard':
        require __DIR__ . '/views/traveler-dashboard.php';
        break;

    case 'host-dashboard':
        require __DIR__ . '/views/host-dashboard.php';
        break;

    case 'guide-dashboard':
        require __DIR__ . '/views/guide-dashboard.php';
        break;

    case 'admin-dashboard':
        require __DIR__ . '/views/admin-dashboard.php';
        break;

    case 'logout':
        // TODO: Move session_destroy() logic into LoginController::logout() when ready
        header('Location: index.php?page=login');
        exit;

    default:
        require __DIR__ . '/views/home.php';
        break;
}
?>
