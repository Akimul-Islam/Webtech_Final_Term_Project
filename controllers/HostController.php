<?php
// HostController - homestay listings with single photo, seasonal pricing, bookings, and offer settlement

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

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf'] ?? null)) {
                $errors[] = 'Invalid form token.';
            } else {
                $formType = $_POST['form_type'] ?? '';

                if ($formType === 'add_homestay_listing') {
                    $title       = test_input($_POST['homestay_title'] ?? '');
                    $location    = test_input($_POST['homestay_location'] ?? '');
                    $basePrice   = filter_var($_POST['base_price'] ?? '', FILTER_VALIDATE_FLOAT);
                    $description = test_input($_POST['homestay_description'] ?? '');
                    $file        = $_FILES['homestay_photo'] ?? null;

                    if (strlen($title) < 3 || strlen($location) < 3) {
                        $errors[] = 'Enter a homestay title and location.';
                    }
                    if (!$basePrice || $basePrice < 500 || $basePrice > 50000) {
                        $errors[] = 'Base price must be between ৳500 and ৳50,000.';
                    }
                    if (strlen($description) < 10) {
                        $errors[] = 'Enter a short property description.';
                    }
                    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
                        $errors[] = 'Upload a homestay photo (JPG or PNG).';
                    } elseif ($file['size'] > 5 * 1024 * 1024) {
                        $errors[] = 'Photo must be 5 MB or smaller.';
                    } elseif (empty($errors)) {
                        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
                        $exts = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
                        if (!isset($exts[$mime])) {
                            $errors[] = 'Only JPG and PNG photos are allowed.';
                        } else {
                            $dir = __DIR__ . '/../uploads/homestays';
                            if (!is_dir($dir)) {
                                mkdir($dir, 0755, true);
                            }
                            $name = 'homestay_' . $hostId . '_' . time() . '.' . $exts[$mime];
                            if (move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
                                $this->homestayModel->createListing(
                                    $hostId,
                                    $host['full_name'],
                                    $title,
                                    $location,
                                    (float) $basePrice,
                                    $description,
                                    'uploads/homestays/' . $name
                                );
                                write_activity_log('HOMESTAY_ADDED', $title . ' by ' . $host['full_name']);
                                set_flash('success', 'Listing submitted to Admin for verification.');
                                header('Location: index.php?page=host-dashboard#myListingsCard');
                                exit;
                            }
                            $errors[] = 'Could not save uploaded photo.';
                        }
                    }
                } elseif ($formType === 'delete_listing') {
                    $listingId = filter_var($_POST['listing_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($listingId) {
                        $this->homestayModel->deleteListing($listingId, $hostId);
                        set_flash('success', 'Listing deleted.');
                        header('Location: index.php?page=host-dashboard#myListingsCard');
                        exit;
                    }
                } elseif ($formType === 'seasonal_pricing') {
                    $homestayId = filter_var($_POST['homestay_id'] ?? '', FILTER_VALIDATE_INT);
                    $seasonType = test_input($_POST['season_type'] ?? '');
                    $price      = filter_var($_POST['price_per_night'] ?? '', FILTER_VALIDATE_FLOAT);
                    $startDate  = test_input($_POST['start_date'] ?? '');
                    $endDate    = test_input($_POST['end_date'] ?? '');

                    $sDt = DateTime::createFromFormat('Y-m-d', $startDate);
                    $eDt = DateTime::createFromFormat('Y-m-d', $endDate);

                    if (!$homestayId) {
                        $errors[] = 'Create and select a homestay listing first.';
                    } elseif (!in_array($seasonType, ['Weekend', 'Holiday', 'Custom Dates'], true)) {
                        $errors[] = 'Choose a valid season type.';
                    } elseif (!$price || $price < 500 || $price > 50000) {
                        $errors[] = 'Price must be between ৳500 and ৳50,000.';
                    } elseif (!$sDt || !$eDt || $eDt < $sDt) {
                        $errors[] = 'Choose valid start and end dates.';
                    } elseif ($this->homestayModel->addSeasonalPrice($hostId, $homestayId, $seasonType, (float) $price, $startDate, $endDate)) {
                        set_flash('success', 'Seasonal pricing rule added.');
                        header('Location: index.php?page=host-dashboard#seasonalPricingCard');
                        exit;
                    }
                } elseif ($formType === 'toggle_instant_booking') {
                    $next = ((int) $host['instant_booking'] === 1) ? 0 : 1;
                    $this->userModel->updateInstantBooking($hostId, $next);
                    set_flash('success', 'Instant booking turned ' . ($next ? 'on' : 'off') . '.');
                    header('Location: index.php?page=host-dashboard#bookingManagementCard');
                    exit;
                } elseif ($formType === 'booking_request_action') {
                    $bookingId = filter_var($_POST['booking_id'] ?? '', FILTER_VALIDATE_INT);
                    $action    = test_input($_POST['booking_action'] ?? '');
                    if ($bookingId && in_array($action, ['accept', 'reject'], true)) {
                        $status = ($action === 'accept') ? 'Confirmed' : 'Rejected';
                        $this->bookingModel->updateBookingStatus($bookingId, $hostId, $status);
                        set_flash('success', 'Booking marked as ' . $status . '.');
                        header('Location: index.php?page=host-dashboard#bookingManagementCard');
                        exit;
                    }
                } elseif ($formType === 'settle_offer') {
                    $convId = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($convId && $this->bookingModel->settleOffer($convId, $hostId, 'Host')) {
                        write_activity_log('OFFER_SETTLED', 'Conversation #' . $convId . ' settled by ' . $host['full_name']);
                        set_flash('success', 'Offer accepted and booking created.');
                        header('Location: index.php?page=host-dashboard&conv=' . $convId . '#bookingManagementCard');
                        exit;
                    }
                }
            }
        }

        $hostListings    = $this->homestayModel->getHomestaysByHost($hostId);
        $seasonalRules   = $this->homestayModel->getSeasonalPricesByHost($hostId);
        $bookingRequests = $this->bookingModel->getBookingRequestsByHost($hostId);
        $commissionRate  = $this->adminModel->getCommissionRate();
        $earningsSummary = $this->bookingModel->getHostEarningsSummary($hostId, $commissionRate);
        $conversations   = $this->bookingModel->getConversationsForUser($hostId, 'Host');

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

        $initials  = user_initials($host['full_name']);
        $csrfToken = csrf_token();

        require __DIR__ . '/../views/host-dashboard.php';
    }
}
