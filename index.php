<?php
// Front Controller (index.php) - routes ?page=... to the matching controller

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$page = trim((string) ($_GET['page'] ?? 'home'));

if ($page === 'logout') {
    require_once __DIR__ . '/controllers/LoginController.php';
    (new LoginController($pdo))->logout();
    exit;
}

$routes = [
    'home'               => 'HomeController',
    'login'              => 'LoginController',
    'register'           => 'RegisterController',
    'profile-settings'   => 'ProfileController',
    'traveler-dashboard' => 'TravelerController',
    'host-dashboard'     => 'HostController',
    'guide-dashboard'    => 'GuideController',
    'admin-dashboard'    => 'AdminController',
];

$controllerClass = $routes[$page] ?? 'HomeController';
require_once __DIR__ . '/controllers/' . $controllerClass . '.php';
(new $controllerClass($pdo))->handle();
