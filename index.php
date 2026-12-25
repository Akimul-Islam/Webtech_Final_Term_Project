<?php
/**
 * ============================================================================
 * FRONT CONTROLLER / ENTRY POINT (index.php)
 * Project: Local Nest — Integrated Homestay & Local Experience Booking Platform
 * Architecture: Plain PHP MVC (No Frameworks — Lectures 07–12)
 *
 * Lecture 07 (Slide 18): No HTML and no SQL in this file. Every browser request
 * enters here, starts the secured session, loads the PDO connection, and
 * dispatches to the matching Controller method.
 * ============================================================================
 */

// Lecture 09 (Slide 17 & 37) & Lecture 12 (Slide 25): Secure session cookie flags
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$page = isset($_GET['page']) ? trim((string) $_GET['page']) : 'home';

switch ($page) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController($pdo);
        $controller->handle();
        break;

    case 'login':
        require_once __DIR__ . '/controllers/LoginController.php';
        $controller = new LoginController($pdo);
        $controller->handle();
        break;

    case 'register':
        require_once __DIR__ . '/controllers/RegisterController.php';
        $controller = new RegisterController($pdo);
        $controller->handle();
        break;

    case 'profile-settings':
        require_once __DIR__ . '/controllers/ProfileController.php';
        $controller = new ProfileController($pdo);
        $controller->handle();
        break;

    case 'traveler-dashboard':
        require_once __DIR__ . '/controllers/TravelerController.php';
        $controller = new TravelerController($pdo);
        $controller->handle();
        break;

    case 'host-dashboard':
        require_once __DIR__ . '/controllers/HostController.php';
        $controller = new HostController($pdo);
        $controller->handle();
        break;

    case 'guide-dashboard':
        require_once __DIR__ . '/controllers/GuideController.php';
        $controller = new GuideController($pdo);
        $controller->handle();
        break;

    case 'admin-dashboard':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController($pdo);
        $controller->handle();
        break;

    case 'logout':
        require_once __DIR__ . '/controllers/LoginController.php';
        $controller = new LoginController($pdo);
        $controller->logout();
        break;

    default:
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController($pdo);
        $controller->handle();
        break;
}
