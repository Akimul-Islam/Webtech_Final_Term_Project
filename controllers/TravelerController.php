<?php
/**
 * ============================================================================
 * TRAVELER CONTROLLER (controllers/TravelerController.php)
 * Handles Traveler CRUD operations:
 *  - CREATE: Add experience/homestay to Smart Itinerary (#addItineraryForm)
 *            & send negotiation message/offer (via AJAX api/negotiations.php or POST fallback)
 *  - READ:   Load itinerary timeline, split cost totals, and negotiation chats
 *  - UPDATE: Change assigned Day # of any itinerary item & update offer price
 *  - DELETE: Remove an item from the itinerary
 * ============================================================================
 */

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/HomestayModel.php';

class TravelerController
{
    private UserModel $userModel;
    private BookingModel $bookingModel;
    private HomestayModel $homestayModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel     = new UserModel($pdo);
        $this->bookingModel  = new BookingModel($pdo);
        $this->homestayModel = new HomestayModel($pdo);
    }

    public function handle(): void
    {
        require_role(['Traveler']);

        $travelerId = (int) $_SESSION['user_id'];
        $traveler   = $this->userModel->findById($travelerId);
        if (!$traveler) {
            header('Location: index.php?page=logout');
            exit;
        }

        $errors   = [];
        $success  = get_flash('success');
        $flashErr = get_flash('error');
        if ($flashErr !== '') {
            $errors[] = $flashErr;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf'] ?? null)) {
                $errors[] = 'Invalid security token. Please try again.';
            } else {
                $formType = $_POST['form_type'] ?? '';

                if ($formType === 'add_itinerary') {
                    // CREATE itinerary item
                    $savedListing = test_input($_POST['saved_listing'] ?? '');
                    $dayRaw       = filter_var($_POST['day_number'] ?? '', FILTER_VALIDATE_INT);

                    $parts = explode('|', $savedListing);
                    if (count($parts) !== 4) {
                        $errors[] = 'Please choose a valid destination or listing.';
                    } elseif ($dayRaw === false || $dayRaw < 1 || $dayRaw > 14) {
                        $errors[] = 'Day number must be a whole number between 1 and 14.';
                    } else {
                        $title   = test_input($parts[0]);
                        $type    = ($parts[1] === 'Homestay') ? 'Homestay' : 'Tour';
                        $details = test_input($parts[2]);
                        $price   = (float) $parts[3];

                        if ($title === '' || $price <= 0) {
                            $errors[] = 'Invalid listing price or title.';
                        } else {
                            $this->bookingModel->addItineraryItem($travelerId, $dayRaw, $title, $type, $details, $price);
                            write_activity_log('ITINERARY_ADD', $traveler['full_name'] . ' added "' . $title . '" to Day ' . $dayRaw);
                            set_flash('success', 'Added "' . $title . '" to Day ' . $dayRaw . ' of your itinerary.');
                            header('Location: index.php?page=traveler-dashboard#itineraryBuilderCard');
                            exit;
                        }
                    }
                } elseif ($formType === 'update_itinerary_day') {
                    // UPDATE itinerary item Day #
                    $itemId = filter_var($_POST['itinerary_item_id'] ?? '', FILTER_VALIDATE_INT);
                    $newDay = filter_var($_POST['day_number'] ?? '', FILTER_VALIDATE_INT);

                    if ($itemId === false || $itemId <= 0 || $newDay === false || $newDay < 1 || $newDay > 14) {
                        $errors[] = 'Please enter a valid Day # between 1 and 14.';
                    } else {
                        $this->bookingModel->updateItineraryItemDay($itemId, $travelerId, $newDay);
                        write_activity_log('ITINERARY_UPDATE', $traveler['full_name'] . ' moved itinerary item #' . $itemId . ' to Day ' . $newDay);
                        set_flash('success', 'Itinerary item updated to Day ' . $newDay . '.');
                        header('Location: index.php?page=traveler-dashboard#itineraryBuilderCard');
                        exit;
                    }
                } elseif ($formType === 'delete_itinerary_item') {
                    // DELETE itinerary item
                    $itemId = filter_var($_POST['itinerary_item_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($itemId !== false && $itemId > 0) {
                        $this->bookingModel->deleteItineraryItem($itemId, $travelerId);
                        write_activity_log('ITINERARY_DELETE', $traveler['full_name'] . ' removed itinerary item #' . $itemId);
                        set_flash('success', 'Removed item from your itinerary.');
                        header('Location: index.php?page=traveler-dashboard#itineraryBuilderCard');
                        exit;
                    }
                } elseif ($formType === 'send_negotiation') {
                    // Non-JS POST fallback for negotiation form (normal JS uses fetch -> api/negotiations.php)
                    $convId   = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    $message  = test_input($_POST['message'] ?? '');
                    $rawOffer = trim((string) ($_POST['offer_price'] ?? ''));

                    $offerVal = null;
                    if ($rawOffer !== '' && $rawOffer !== '0') {
                        $parsed = filter_var($rawOffer, FILTER_VALIDATE_FLOAT);
                        if ($parsed === false || $parsed < 500 || $parsed > 100000) {
                            $errors[] = 'Offer price must be between ৳500 and ৳100,000.';
                        } else {
                            $offerVal = (float) $parsed;
                        }
                    }

                    if ($convId === false || $convId <= 0) {
                        $errors[] = 'Please select a valid conversation.';
                    } elseif ($message === '' || mb_strlen($message) > 500) {
                        $errors[] = 'Message must be between 1 and 500 characters.';
                    } elseif (empty($errors)) {
                        $saved = $this->bookingModel->sendNegotiationMessage(
                            $convId,
                            $travelerId,
                            'Traveler',
                            $traveler['full_name'],
                            $message,
                            $offerVal
                        );
                        if ($saved) {
                            write_activity_log('NEGOTIATION_OFFER', $traveler['full_name'] . ' sent negotiation message');
                            set_flash('success', 'Your negotiation message has been sent.');
                            header('Location: index.php?page=traveler-dashboard&conv=' . $convId . '#ajaxNegotiationCard');
                            exit;
                        }
                        $errors[] = 'Could not send message to that conversation.';
                    }
                } elseif ($formType === 'settle_negotiation') {
                    $convId = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($convId !== false && $convId > 0) {
                        $res = $this->bookingModel->settleNegotiationOffer($convId, $travelerId, 'Traveler', $traveler['full_name']);
                        if ($res['ok']) {
                            set_flash('success', 'Offer accepted! Price settled at ৳' . number_format($res['settled_price'], 2) . ' and updated in your itinerary.');
                            header('Location: index.php?page=traveler-dashboard&conv=' . $convId . '#ajaxNegotiationCard');
                            exit;
                        }
                        $errors[] = $res['error'];
                    }
                }
            }
        }

        // If Traveler clicked "View / Book" on a Homepage card, open/create conversation with its Host or Guide
        if (isset($_GET['start_type'], $_GET['start_id'])) {
            $startType = test_input((string) $_GET['start_type']);
            $startId   = filter_var($_GET['start_id'], FILTER_VALIDATE_INT);
            if ($startId !== false && $startId > 0) {
                $targetListing = $this->homestayModel->findCatalogListingForNegotiation($startType, $startId);
                if ($targetListing) {
                    $openedConvId = $this->bookingModel->findOrCreateConversation(
                        $travelerId,
                        $targetListing['partner_id'],
                        $targetListing['partner_name'],
                        $targetListing['partner_role'],
                        $targetListing['listing_title'],
                        $targetListing['listing_meta'],
                        $targetListing['listed_price']
                    );
                    header('Location: index.php?page=traveler-dashboard&conv=' . $openedConvId . '#ajaxNegotiationCard');
                    exit;
                }
            }
        }

        // READ itinerary items & compute live Homestays / Tours totals
        $itineraryItems = $this->bookingModel->getItineraryByTraveler($travelerId);
        $homestaysTotal = 0.0;
        $toursTotal     = 0.0;
        $daysMap        = [];

        foreach ($itineraryItems as $item) {
            $daysMap[(int) $item['day_number']] = true;
            if ($item['item_type'] === 'Homestay') {
                $homestaysTotal += (float) $item['price'];
            } else {
                $toursTotal += (float) $item['price'];
            }
        }

        $totalDays     = max(1, count($daysMap));
        $totalTripCost = $homestaysTotal + $toursTotal;
        $perPersonCost = $totalTripCost / 4;

        // Approved catalog options for the itinerary dropdown
        $catalogListings = $this->homestayModel->getApprovedCatalog('', 'all');

        // READ negotiation conversations & active thread messages
        $conversations = $this->bookingModel->getConversationsByTraveler($travelerId);
        $selectedConvId = isset($_GET['conv']) ? (int) $_GET['conv'] : 0;
        $activeConversation = null;

        foreach ($conversations as $conv) {
            if ((int) $conv['id'] === $selectedConvId) {
                $activeConversation = $conv;
                break;
            }
        }
        if (!$activeConversation && !empty($conversations)) {
            $activeConversation = $conversations[0];
        }

        $activeMessages = $activeConversation
            ? $this->bookingModel->getMessagesByConversation((int) $activeConversation['id'])
            : [];

        $initials  = user_initials($traveler['full_name']);
        $csrfToken = csrf_token();

        require __DIR__ . '/../views/traveler-dashboard.php';
    }
}
