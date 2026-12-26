<?php
// AJAX JSON endpoint for sending negotiation chat messages and traveler price offers

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/BookingModel.php';

if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please sign in first.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$role   = (string) $_SESSION['role'];

if (!in_array($role, ['Traveler', 'Host', 'Guide'], true)) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST method required.']);
    exit;
}

$data = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON request.']);
    exit;
}

if (!verify_csrf($data['csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid security token.']);
    exit;
}

$convId   = filter_var($data['conversation_id'] ?? 0, FILTER_VALIDATE_INT);
$message  = trim((string) ($data['message'] ?? ''));
$rawOffer = trim((string) ($data['offer_price'] ?? ''));

if (!$convId || $convId <= 0) {
    http_response_code(422);
    echo json_encode(['error' => 'Select a conversation first.']);
    exit;
}

if ($message === '' || strlen($message) > 500) {
    http_response_code(422);
    echo json_encode(['error' => 'Enter a message (1 to 500 characters).']);
    exit;
}

$offerPrice = null;
if ($role === 'Traveler' && $rawOffer !== '') {
    $parsed = filter_var($rawOffer, FILTER_VALIDATE_FLOAT);
    if ($parsed === false || $parsed < 500 || $parsed > 100000) {
        http_response_code(422);
        echo json_encode(['error' => 'Offer price must be between ৳500 and ৳100,000.']);
        exit;
    }
    $offerPrice = round((float) $parsed, 2);
}

$bookingModel = new BookingModel($pdo);
$conversation = $bookingModel->getConversationById($convId);

if (!$conversation) {
    http_response_code(404);
    echo json_encode(['error' => 'Conversation not found.']);
    exit;
}

$belongsToUser = ($role === 'Traveler')
    ? ((int) $conversation['traveler_id'] === $userId)
    : ((int) $conversation['partner_id'] === $userId);

if (!$belongsToUser) {
    http_response_code(403);
    echo json_encode(['error' => 'You do not have access to this conversation.']);
    exit;
}

$entry = $bookingModel->addMessage($convId, $userId, $message, $offerPrice);

http_response_code(201);
echo json_encode([
    'saved' => true,
    'entry' => $entry,
]);
