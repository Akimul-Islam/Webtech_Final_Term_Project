<?php
/**
 * ============================================================================
 * PUBLIC LISTINGS AJAX SEARCH API (api/listings.php)
 * Implements Lecture 11 (Slide 46-51 & 62 - Live AJAX Search with JSON & PDO):
 *  - Outputs ONLY JSON with Content-Type: application/json
 *  - Uses PDO prepared statements via HomestayModel::getApprovedCatalog()
 * ============================================================================
 */

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed. Use GET.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/HomestayModel.php';

$destination = test_input($_GET['destination'] ?? '');
$category    = test_input($_GET['category'] ?? 'all');

if (mb_strlen($destination) > 100) {
    $destination = mb_substr($destination, 0, 100);
}

$allowedCategories = ['all', 'Homestay', 'Local tour'];
if (!in_array($category, $allowedCategories, true)) {
    $category = 'all';
}

$homestayModel = new HomestayModel($pdo);
$listings      = $homestayModel->getApprovedCatalog($destination, $category);

http_response_code(200);
echo json_encode($listings);
