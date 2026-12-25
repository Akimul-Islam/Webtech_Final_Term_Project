<?php
/**
 * ============================================================================
 * HOST CONTROLLER (controllers/HostController.php)
 * Handles Homestay Host CRUD operations:
 *  - CREATE: Submit new Homestay Listing + Multiple Place Photos (#addHomestayListingForm)
 *            & add Dynamic Seasonal Pricing Rule (#seasonalPricingForm)
 *  - READ:   Earnings analytics, submitted homestay listings, seasonal rules,
 *            and incoming guest booking requests
 *  - UPDATE: Update listing base rate, toggle Instant Booking, Accept/Reject requests
 *  - DELETE: Delete homestay listing, delete seasonal pricing rule
 * ============================================================================
 */

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/HomestayModel.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/AdminModel.php';

class HostController
{
    private UserModel $userModel;
    private HomestayModel $homestayModel;
    private BookingModel $bookingModel;
    private AdminModel $adminModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel     = new UserModel($pdo);
        $this->homestayModel = new HomestayModel($pdo);
        $this->bookingModel  = new BookingModel($pdo);
        $this->adminModel    = new AdminModel($pdo);
    }

    public function handle(): void
    {
        require_role(['Host']);

        $hostId = (int) $_SESSION['user_id'];
        $host   = $this->userModel->findById($hostId);
        if (!$host) {
            header('Location: index.php?page=logout');
            exit;
        }

        $errors   = [];
        $success  = get_flash('success');
        $flashErr = get_flash('error');
        if ($flashErr !== '') {
            $errors[] = $flashErr;
        }

        // Sticky values for Add Homestay Listing form
        $stickyListing = [
            'title'       => '',
            'location'    => '',
            'base_price'  => '1800',
            'description' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf'] ?? null)) {
                $errors[] = 'Invalid security token. Please submit the form again.';
            } else {
                $formType = $_POST['form_type'] ?? '';

                if ($formType === 'add_homestay_listing') {
                    // CREATE Homestay Listing + Upload Homestay Place Photos
                    $title       = test_input($_POST['homestay_title'] ?? '');
                    $location    = test_input($_POST['homestay_location'] ?? '');
                    $basePrice   = filter_var($_POST['base_price'] ?? '', FILTER_VALIDATE_FLOAT);
                    $description = test_input($_POST['homestay_description'] ?? '');

                    $stickyListing = [
                        'title'       => $title,
                        'location'    => $location,
                        'base_price'  => (string) ($_POST['base_price'] ?? '1800'),
                        'description' => $description,
                    ];

                    if (mb_strlen($title) < 3 || mb_strlen($title) > 120) {
                        $errors[] = 'Homestay Title must be between 3 and 120 characters.';
                    }
                    if (mb_strlen($location) < 3 || mb_strlen($location) > 120) {
                        $errors[] = 'Location must be between 3 and 120 characters.';
                    }
                    if ($basePrice === false || $basePrice < 500 || $basePrice > 50000) {
                        $errors[] = 'Base Price per night must be between ৳500 and ৳50,000.';
                    }
                    if (mb_strlen($description) < 20 || mb_strlen($description) > 1500) {
                        $errors[] = 'Property Description must be between 20 and 1500 characters.';
                    }

                    // Validate multiple uploaded Homestay Place Photos ($_FILES['homestay_photos'])
                    $savedPhotoPaths = [];
                    $files = $_FILES['homestay_photos'] ?? null;
                    $hasSelectedFiles = $files
                        && is_array($files['error'])
                        && count($files['error']) > 0
                        && $files['error'][0] !== UPLOAD_ERR_NO_FILE;

                    if (!$hasSelectedFiles) {
                        $errors[] = 'Please upload at least one Homestay Place Photo (JPG or PNG).';
                    } elseif (empty($errors)) {
                        $uploadDir = __DIR__ . '/../uploads/homestays';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }
                        $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

                        $fileCount = count($files['name']);
                        for ($i = 0; $i < $fileCount; $i++) {
                            if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                                continue;
                            }
                            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                                $errors[] = 'One of the uploaded place photos had an upload error.';
                                break;
                            }
                            if ($files['size'][$i] > 5 * 1024 * 1024) {
                                $errors[] = 'Each homestay photo must be 5 MB or smaller.';
                                break;
                            }
                            $mime = detect_file_mime($files['tmp_name'][$i]);
                            if (!isset($allowedMimes[$mime])) {
                                $errors[] = 'Only JPG and PNG images are allowed for homestay place photos.';
                                break;
                            }

                            $safeName = 'homestay_' . $hostId . '_' . time() . '_' . $i . '.' . $allowedMimes[$mime];
                            $target   = $uploadDir . '/' . $safeName;
                            if (move_uploaded_file($files['tmp_name'][$i], $target)) {
                                $savedPhotoPaths[] = 'uploads/homestays/' . $safeName;
                            } else {
                                $errors[] = 'Failed to save uploaded photo on server.';
                                break;
                            }
                        }
                    }

                    if (empty($errors)) {
                        $this->homestayModel->createListing(
                            $hostId,
                            $host['full_name'],
                            $title,
                            $location,
                            (float) $basePrice,
                            $description,
                            $savedPhotoPaths
                        );
                        write_activity_log('HOMESTAY_CREATED', $host['full_name'] . ' submitted "' . $title . '" with ' . count($savedPhotoPaths) . ' photo(s)');
                        set_flash('success', 'Submitted "' . $title . '" with ' . count($savedPhotoPaths) . ' place photo(s) for Admin verification.');
                        header('Location: index.php?page=host-dashboard#myListingsCard');
                        exit;
                    }
                } elseif ($formType === 'update_listing_price') {
                    // UPDATE homestay nightly base price
                    $listingId = filter_var($_POST['listing_id'] ?? '', FILTER_VALIDATE_INT);
                    $newPrice  = filter_var($_POST['base_price'] ?? '', FILTER_VALIDATE_FLOAT);

                    if ($listingId === false || $listingId <= 0 || $newPrice === false || $newPrice < 500 || $newPrice > 50000) {
                        $errors[] = 'Updated nightly base price must be between ৳500 and ৳50,000.';
                    } else {
                        $this->homestayModel->updateListingBasePrice($listingId, $hostId, (float) $newPrice);
                        write_activity_log('HOMESTAY_PRICE_UPDATED', $host['full_name'] . ' updated listing #' . $listingId . ' base price to ৳' . $newPrice);
                        set_flash('success', 'Updated homestay base rate to ৳' . number_format((float) $newPrice, 2) . ' / night.');
                        header('Location: index.php?page=host-dashboard#myListingsCard');
                        exit;
                    }
                } elseif ($formType === 'delete_listing') {
                    // DELETE homestay listing
                    $listingId = filter_var($_POST['listing_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($listingId !== false && $listingId > 0) {
                        $this->homestayModel->deleteListing($listingId, $hostId);
                        write_activity_log('HOMESTAY_DELETED', $host['full_name'] . ' deleted homestay listing #' . $listingId);
                        set_flash('success', 'Homestay listing deleted.');
                        header('Location: index.php?page=host-dashboard#myListingsCard');
                        exit;
                    }
                } elseif ($formType === 'seasonal_pricing') {
                    // CREATE Dynamic Seasonal Pricing Rule
                    $homestayTitle = test_input($_POST['homestay_listing'] ?? '');
                    $seasonType    = test_input($_POST['season_type'] ?? '');
                    $pricePerNight = filter_var($_POST['price_per_night'] ?? '', FILTER_VALIDATE_FLOAT);
                    $startDateRaw  = test_input($_POST['start_date'] ?? '');
                    $endDateRaw    = test_input($_POST['end_date'] ?? '');

                    $allowedSeasons = ['Weekend', 'Holiday', 'Custom Dates'];
                    if ($homestayTitle === '') {
                        $errors[] = 'Please select a homestay listing for the seasonal rule.';
                    }
                    if (!in_array($seasonType, $allowedSeasons, true)) {
                        $errors[] = 'Invalid season type selected.';
                    }
                    if ($pricePerNight === false || $pricePerNight < 500 || $pricePerNight > 50000) {
                        $errors[] = 'Seasonal price per night must be between ৳500 and ৳50,000.';
                    }

                    $startDt = DateTime::createFromFormat('m/d/Y', $startDateRaw);
                    $endDt   = DateTime::createFromFormat('m/d/Y', $endDateRaw);
                    if (!$startDt || !$endDt) {
                        $errors[] = 'Start Date and End Date must use MM/DD/YYYY format.';
                    } elseif ($endDt < $startDt) {
                        $errors[] = 'End Date must be on or after Start Date.';
                    }

                    if (empty($errors)) {
                        $this->homestayModel->addSeasonalPrice(
                            $hostId,
                            $homestayTitle,
                            $seasonType,
                            (float) $pricePerNight,
                            $startDt->format('m/d/Y'),
                            $endDt->format('m/d/Y')
                        );
                        write_activity_log('SEASONAL_RULE_ADDED', $host['full_name'] . ' added ' . $seasonType . ' rule for ' . $homestayTitle);
                        set_flash('success', 'Applied ' . $seasonType . ' pricing rule (৳' . number_format((float) $pricePerNight, 2) . '/night).');
                        header('Location: index.php?page=host-dashboard#seasonalPricingCard');
                        exit;
                    }
                } elseif ($formType === 'delete_seasonal_rule') {
                    // DELETE Dynamic Seasonal Pricing Rule
                    $ruleId = filter_var($_POST['rule_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($ruleId !== false && $ruleId > 0) {
                        $this->homestayModel->deleteSeasonalPrice($ruleId, $hostId);
                        write_activity_log('SEASONAL_RULE_DELETED', $host['full_name'] . ' deleted seasonal rule #' . $ruleId);
                        set_flash('success', 'Seasonal pricing rule deleted.');
                        header('Location: index.php?page=host-dashboard#seasonalPricingCard');
                        exit;
                    }
                } elseif ($formType === 'toggle_instant_booking') {
                    // UPDATE Instant Booking toggle
                    $newState = ((int) $host['instant_booking'] === 1) ? 0 : 1;
                    $this->userModel->updateInstantBooking($hostId, $newState);
                    write_activity_log('INSTANT_BOOKING_TOGGLED', $host['full_name'] . ' set Instant Booking to ' . ($newState ? 'On' : 'Off'));
                    set_flash('success', 'Instant Booking is now ' . ($newState ? 'On' : 'Off') . '.');
                    header('Location: index.php?page=host-dashboard#bookingManagementCard');
                    exit;
                } elseif ($formType === 'booking_request_action') {
                    // UPDATE Booking Request status (Accept / Reject)
                    $bookingId = filter_var($_POST['booking_id'] ?? '', FILTER_VALIDATE_INT);
                    $action    = test_input($_POST['booking_action'] ?? '');

                    if ($bookingId !== false && $bookingId > 0 && in_array($action, ['accept', 'reject'], true)) {
                        $newStatus = ($action === 'accept') ? 'Confirmed' : 'Rejected';
                        $this->bookingModel->updateBookingStatus($bookingId, $hostId, $newStatus);
                        write_activity_log('BOOKING_' . strtoupper($newStatus), $host['full_name'] . ' marked booking #' . $bookingId . ' as ' . $newStatus);
                        set_flash('success', 'Booking request has been ' . strtolower($newStatus) . '.');
                        header('Location: index.php?page=host-dashboard#bookingManagementCard');
                        exit;
                    }
                } elseif ($formType === 'send_negotiation') {
                    $convId   = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    $message  = test_input($_POST['message'] ?? '');
                    $rawOffer = trim((string) ($_POST['offer_price'] ?? ''));
                    $offerVal = ($rawOffer !== '' && $rawOffer !== '0') ? (float) $rawOffer : null;

                    if ($convId !== false && $convId > 0 && $message !== '') {
                        $this->bookingModel->sendNegotiationMessage($convId, $hostId, 'Host', $host['full_name'], $message, $offerVal);
                        set_flash('success', 'Reply sent to traveler.');
                        header('Location: index.php?page=host-dashboard&conv=' . $convId . '#ajaxNegotiationCard');
                        exit;
                    }
                } elseif ($formType === 'settle_negotiation') {
                    $convId = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($convId !== false && $convId > 0) {
                        $res = $this->bookingModel->settleNegotiationOffer($convId, $hostId, 'Host', $host['full_name']);
                        if ($res['ok']) {
                            set_flash('success', 'Offer accepted! Price settled at ৳' . number_format($res['settled_price'], 2) . ' and added to Booking Requests.');
                            header('Location: index.php?page=host-dashboard&conv=' . $convId . '#ajaxNegotiationCard');
                            exit;
                        }
                        $errors[] = $res['error'];
                    }
                }
            }
        }

        // READ all Host dashboard data from MySQL
        $hostListings    = $this->homestayModel->getHomestaysByHost($hostId);
        $seasonalRules   = $this->homestayModel->getSeasonalPricesByHost($hostId);
        $bookingRequests = $this->bookingModel->getBookingRequestsByHost($hostId);
        $commissionRate  = $this->adminModel->getCommissionRate();
        $earningsSummary = $this->bookingModel->getHostEarningsSummary($hostId, $commissionRate);

        $pendingRequestCount = 0;
        foreach ($bookingRequests as $req) {
            if ($req['status'] === 'Pending') {
                $pendingRequestCount++;
            }
        }

        // READ incoming Guest Negotiation conversations & active messages for this Host
        $conversations = $this->bookingModel->getConversationsByPartner($hostId);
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

        $firstName = explode(' ', str_replace(['MD.', 'Md.'], '', $host['full_name']))[0] ?: $host['full_name'];
        $initials  = user_initials($host['full_name']);
        $csrfToken = csrf_token();

        require __DIR__ . '/../views/host-dashboard.php';
    }
}
