<?php
/**
 * ============================================================================
 * TWO-WAY AJAX NEGOTIATION & PRICE SETTLEMENT API (api/negotiations.php)
 * Implements Lecture 11 (AJAX & JSON) & Lecture 12 (Securing Web APIs):
 *  - Accessible to authenticated Traveler, Host, and Guide accounts
 *  - BOLA ownership check: Traveler must match traveler_id; Host/Guide must match partner_id
 *  - GET  ?conversation_id=X          -> Fetch thread metadata, offer status & messages
 *  - POST { action: "send", ... }     -> Send chat message + optional offer / counter-offer (201)
 *  - POST { action: "settle", ... }   -> Accept & Settle the other party's offer price (200),
 *                                        syncing Traveler itinerary + Host bookings / Guide tours
 * ============================================================================
 */

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/BookingModel.php';

// 1. Authenticate session (401 Unauthorized)
if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in to use booking negotiation.']);
    exit;
}

$userId   = (int) $_SESSION['user_id'];
$role     = (string) $_SESSION['role'];
$userName = (string) ($_SESSION['user_name'] ?? $role);

// 2. Authorize allowed roles (403 Forbidden for Admin or unknown roles)
if (!in_array($role, ['Traveler', 'Host', 'Guide'], true)) {
    http_response_code(403);
    echo json_encode(['error' => 'Your role cannot participate in booking negotiations.']);
    exit;
}

$viewerType   = ($role === 'Traveler') ? 'traveler' : 'partner';
$bookingModel = new BookingModel($pdo);
$method       = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/**
 * Format conversation metadata relative to who is viewing (Traveler vs Host/Guide).
 */
function format_conversation_payload(array $conv, string $viewerType): array
{
    if ($viewerType === 'traveler') {
        $counterpartyName     = $conv['partner_name'];
        $counterpartyInitials = $conv['partner_initials'];
        $counterpartyRole     = $conv['partner_role'];
    } else {
        $counterpartyName     = $conv['traveler_name'];
        $counterpartyInitials = user_initials($conv['traveler_name']);
        $counterpartyRole     = 'Traveler';
    }

    return [
        'id'                    => (int) $conv['id'],
        'counterparty_name'     => $counterpartyName,
        'counterparty_initials' => $counterpartyInitials,
        'counterparty_role'     => $counterpartyRole,
        'listing_title'         => $conv['listing_title'],
        'listing_meta'          => $conv['listing_meta'],
        'listed_price'          => (float) $conv['listed_price'],
        'latest_offer'          => $conv['latest_offer'] !== null ? (float) $conv['latest_offer'] : null,
        'offered_by'            => $conv['offered_by'],
        'offer_status'          => $conv['offer_status'],
        'settled_price'         => $conv['settled_price'] !== null ? (float) $conv['settled_price'] : null,
    ];
}

if ($method === 'GET') {
    $convId = filter_var($_GET['conversation_id'] ?? '', FILTER_VALIDATE_INT);
    if ($convId === false || $convId <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'A valid conversation_id is required.']);
        exit;
    }

    $conversation = $bookingModel->getConversationById($convId);
    if (!$conversation) {
        http_response_code(404);
        echo json_encode(['error' => 'Conversation not found.']);
        exit;
    }

    // Ownership authorization (BOLA defence)
    $isOwner = ($viewerType === 'traveler')
        ? ((int) $conversation['traveler_id'] === $userId)
        : ((int) $conversation['partner_id'] === $userId);

    if (!$isOwner) {
        http_response_code(403);
        echo json_encode(['error' => 'Not allowed to view this conversation.']);
        exit;
    }

    $messages = $bookingModel->getMessagesByConversation($convId);

    http_response_code(200);
    echo json_encode([
        'viewer_type'  => $viewerType,
        'conversation' => format_conversation_payload($conversation, $viewerType),
        'messages'     => $messages,
    ]);
    exit;
}

if ($method === 'POST') {
    $rawBody = file_get_contents('php://input');
    $data    = json_decode($rawBody, true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON request body.']);
        exit;
    }

    if (!verify_csrf($data['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid CSRF security token.']);
        exit;
    }

    $action = test_input((string) ($data['action'] ?? 'send'));
    $convId = filter_var($data['conversation_id'] ?? '', FILTER_VALIDATE_INT);

    if ($convId === false || $convId <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Please select a valid conversation.']);
        exit;
    }

    if ($action === 'settle') {
        $result = $bookingModel->settleNegotiationOffer($convId, $userId, $role, $userName);
        if (!$result['ok']) {
            http_response_code($result['code']);
            echo json_encode(['error' => $result['error']]);
            exit;
        }

        write_activity_log(
            'PRICE_SETTLED',
            $userName . ' (' . $role . ') settled conversation #' . $convId . ' at ৳' . $result['settled_price']
        );

        http_response_code(200);
        echo json_encode([
            'settled'      => true,
            'viewer_type'  => $viewerType,
            'entry'        => $result['message'],
            'conversation' => format_conversation_payload($result['conversation'], $viewerType),
        ]);
        exit;
    }

    // Default action: send chat message + optional offer / counter-offer
    $message  = test_input((string) ($data['message'] ?? ''));
    $rawOffer = isset($data['offer_price']) ? trim((string) $data['offer_price']) : '';

    if ($message === '' || mb_strlen($message) > 500) {
        http_response_code(400);
        echo json_encode(['error' => 'Message must be between 1 and 500 characters.']);
        exit;
    }

    $offerPrice = null;
    if ($rawOffer !== '' && $rawOffer !== '0') {
        $parsedOffer = filter_var($rawOffer, FILTER_VALIDATE_FLOAT);
        if ($parsedOffer === false || $parsedOffer < 500 || $parsedOffer > 100000) {
            http_response_code(400);
            echo json_encode(['error' => 'Offer price must be between ৳500 and ৳100,000 (or leave blank for message only).']);
            exit;
        }
        $offerPrice = (float) $parsedOffer;
    }

    $conversation = $bookingModel->getConversationById($convId);
    if (!$conversation) {
        http_response_code(404);
        echo json_encode(['error' => 'Conversation not found.']);
        exit;
    }

    $isOwner = ($viewerType === 'traveler')
        ? ((int) $conversation['traveler_id'] === $userId)
        : ((int) $conversation['partner_id'] === $userId);

    if (!$isOwner) {
        http_response_code(403);
        echo json_encode(['error' => 'Not allowed to post to this conversation.']);
        exit;
    }

    $saved = $bookingModel->sendNegotiationMessage(
        $convId,
        $userId,
        $role,
        $userName,
        $message,
        $offerPrice
    );

    write_activity_log(
        'AJAX_NEGOTIATION',
        $userName . ' (' . $role . ') sent message' . ($offerPrice ? ' with offer ৳' . $offerPrice : '') . ' on conversation #' . $convId
    );

    http_response_code(201);
    echo json_encode([
        'saved'        => true,
        'viewer_type'  => $viewerType,
        'entry'        => $saved['message'],
        'conversation' => format_conversation_payload($saved['conversation'], $viewerType),
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed.']);
