<?php
// TravelerController - itinerary builder, custom tour requests, split cost, and negotiation view

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/HomestayModel.php';
require_once __DIR__ . '/../models/TourModel.php';

class TravelerController
{
    private UserModel $userModel;
    private BookingModel $bookingModel;
    private HomestayModel $homestayModel;
    private TourModel $tourModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel     = new UserModel($pdo);
        $this->bookingModel  = new BookingModel($pdo);
        $this->homestayModel = new HomestayModel($pdo);
        $this->tourModel     = new TourModel($pdo);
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
                $errors[] = 'Invalid form token.';
            } else {
                $formType = $_POST['form_type'] ?? '';

                if ($formType === 'add_itinerary') {
                    // Format: "Homestay:3" or "Tour:2"
                    $ref    = test_input($_POST['listing_ref'] ?? '');
                    $dayNum = filter_var($_POST['day_number'] ?? '', FILTER_VALIDATE_INT);
                    $parts  = explode(':', $ref);

                    if (count($parts) !== 2 || !in_array($parts[0], ['Homestay', 'Tour'], true)) {
                        $errors[] = 'Choose an approved homestay or tour.';
                    } elseif ($dayNum === false || $dayNum < 1 || $dayNum > 14) {
                        $errors[] = 'Day number must be between 1 and 14.';
                    } else {
                        $listing = $this->homestayModel->findApprovedListing($parts[0], (int) $parts[1]);
                        if (!$listing) {
                            $errors[] = 'Selected listing was not found.';
                        } else {
                            $this->bookingModel->addItineraryItem(
                                $travelerId,
                                $dayNum,
                                $listing['type'],
                                $listing['id'],
                                $listing['title'],
                                $listing['price']
                            );
                            set_flash('success', 'Added "' . $listing['title'] . '" to Day ' . $dayNum . '.');
                            header('Location: index.php?page=traveler-dashboard');
                            exit;
                        }
                    }
                } elseif ($formType === 'delete_itinerary_item') {
                    $itemId = filter_var($_POST['itinerary_item_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($itemId) {
                        $this->bookingModel->deleteItineraryItem($itemId, $travelerId);
                        set_flash('success', 'Itinerary item removed.');
                        header('Location: index.php?page=traveler-dashboard');
                        exit;
                    }
                } elseif ($formType === 'request_custom_tour') {
                    $destination = test_input($_POST['destination'] ?? '');
                    $prefDate    = test_input($_POST['preferred_date'] ?? '');
                    $groupSize   = filter_var($_POST['group_size'] ?? '', FILTER_VALIDATE_INT);
                    $budget      = filter_var($_POST['budget'] ?? '', FILTER_VALIDATE_FLOAT);
                    $notes       = test_input($_POST['notes'] ?? '');

                    $dt = DateTime::createFromFormat('Y-m-d', $prefDate);
                    if (strlen($destination) < 3) {
                        $errors[] = 'Enter a destination for your custom tour.';
                    } elseif (!$dt || $dt->format('Y-m-d') !== $prefDate) {
                        $errors[] = 'Choose a valid preferred date.';
                    } elseif (!$groupSize || $groupSize < 1 || $groupSize > 50) {
                        $errors[] = 'Group size must be between 1 and 50.';
                    } elseif (!$budget || $budget < 500 || $budget > 100000) {
                        $errors[] = 'Budget must be between ৳500 and ৳100,000.';
                    } elseif (strlen($notes) < 5) {
                        $errors[] = 'Add short notes about what you want to see.';
                    } else {
                        $this->tourModel->createTourRequest($travelerId, $destination, $prefDate, $groupSize, (float) $budget, $notes);
                        set_flash('success', 'Custom tour request posted for local guides.');
                        header('Location: index.php?page=traveler-dashboard#customTourRequestCard');
                        exit;
                    }
                }
            }
        }

        // Open or create a negotiation thread when clicking "View / Book" on the Homepage
        if (isset($_GET['start_type'], $_GET['start_id'])) {
            $listing = $this->homestayModel->findApprovedListing(
                test_input((string) $_GET['start_type']),
                (int) $_GET['start_id']
            );
            if ($listing) {
                $convId = $this->bookingModel->findOrCreateConversation(
                    $travelerId,
                    $listing['partner_id'],
                    $listing['partner_role'],
                    $listing['type'],
                    $listing['id'],
                    $listing['title'],
                    $listing['price']
                );
                header('Location: index.php?page=traveler-dashboard&conv=' . $convId . '#ajaxNegotiationCard');
                exit;
            }
        }

        $itineraryItems = $this->bookingModel->getItineraryByTraveler($travelerId);
        $homestaysTotal = 0.0;
        $toursTotal     = 0.0;
        foreach ($itineraryItems as $item) {
            if ($item['listing_type'] === 'Homestay') {
                $homestaysTotal += (float) $item['price'];
            } else {
                $toursTotal += (float) $item['price'];
            }
        }
        $totalTripCost = $homestaysTotal + $toursTotal;
        $perPersonCost = $totalTripCost / 4;

        $catalogListings = $this->homestayModel->getApprovedCatalog();
        $conversations   = $this->bookingModel->getConversationsForUser($travelerId, 'Traveler');

        $selectedConvId = (int) ($_GET['conv'] ?? 0);
        $activeConversation = null;
        foreach ($conversations as $c) {
            if ((int) $c['id'] === $selectedConvId) {
                $activeConversation = $c;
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
