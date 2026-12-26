<?php
// GuideController - tour packages, custom tour bids, tour progress, certificate, and offer settlement

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/TourModel.php';
require_once __DIR__ . '/../models/BookingModel.php';

class GuideController
{
    private UserModel $userModel;
    private TourModel $tourModel;
    private BookingModel $bookingModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel    = new UserModel($pdo);
        $this->tourModel    = new TourModel($pdo);
        $this->bookingModel = new BookingModel($pdo);
    }

    public function handle(): void
    {
        require_role(['Guide']);

        $guideId = (int) $_SESSION['user_id'];
        $guide   = $this->userModel->findById($guideId);
        if (!$guide) {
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

                if ($formType === 'create_tour_package') {
                    $title    = test_input($_POST['tour_title'] ?? '');
                    $location = test_input($_POST['tour_location'] ?? '');
                    $price    = filter_var($_POST['tour_price'] ?? '', FILTER_VALIDATE_FLOAT);
                    $duration = test_input($_POST['duration_label'] ?? 'Full day');

                    if (strlen($title) < 3 || strlen($location) < 3) {
                        $errors[] = 'Enter a tour title and location.';
                    } elseif (!$price || $price < 500 || $price > 50000) {
                        $errors[] = 'Tour price must be between ৳500 and ৳50,000.';
                    } else {
                        $this->tourModel->createTourPackage($guideId, $guide['full_name'], $title, $location, (float) $price, $duration ?: 'Full day');
                        write_activity_log('TOUR_CREATED', $title . ' by ' . $guide['full_name']);
                        set_flash('success', 'Tour package submitted to Admin for verification.');
                        header('Location: index.php?page=guide-dashboard#tourPackagesCard');
                        exit;
                    }
                } elseif ($formType === 'submit_bid') {
                    $requestId = filter_var($_POST['request_id'] ?? '', FILTER_VALIDATE_INT);
                    $price     = filter_var($_POST['proposed_price'] ?? '', FILTER_VALIDATE_FLOAT);
                    $itinerary = test_input($_POST['proposed_itinerary'] ?? '');

                    if (!$requestId) {
                        $errors[] = 'Select an open traveler tour request first.';
                    } elseif (!$price || $price < 500 || $price > 50000) {
                        $errors[] = 'Bid price must be between ৳500 and ৳50,000.';
                    } elseif (strlen($itinerary) < 10) {
                        $errors[] = 'Describe the proposed itinerary.';
                    } elseif ($this->tourModel->submitTourBid($requestId, $guideId, (float) $price, $itinerary)) {
                        set_flash('success', 'Bid sent to traveler.');
                        header('Location: index.php?page=guide-dashboard#customTourBiddingCard');
                        exit;
                    }
                } elseif ($formType === 'withdraw_bid') {
                    $bidId = filter_var($_POST['bid_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($bidId) {
                        $this->tourModel->withdrawTourBid($bidId, $guideId);
                        set_flash('success', 'Bid withdrawn.');
                        header('Location: index.php?page=guide-dashboard#customTourBiddingCard');
                        exit;
                    }
                } elseif ($formType === 'update_tour_progress') {
                    $progressId = filter_var($_POST['progress_id'] ?? '', FILTER_VALIDATE_INT);
                    $status     = test_input($_POST['status'] ?? '');
                    if ($progressId && in_array($status, ['Scheduled', 'In Progress', 'Completed'], true)) {
                        $this->tourModel->updateTourProgress($progressId, $guideId, $status);
                        set_flash('success', 'Tour status updated to ' . $status . '.');
                        header('Location: index.php?page=guide-dashboard#tourProgressCard');
                        exit;
                    }
                } elseif ($formType === 'guide_portfolio') {
                    $experience = test_input($_POST['guiding_experience'] ?? '');
                    if (strlen($experience) < 10) {
                        $errors[] = 'Describe your guiding experience.';
                    }

                    $certPath = null;
                    $cert = $_FILES['tourism_certificate'] ?? null;
                    if ($cert && $cert['error'] !== UPLOAD_ERR_NO_FILE) {
                        if ($cert['error'] !== UPLOAD_ERR_OK || $cert['size'] > 5 * 1024 * 1024) {
                            $errors[] = 'Certificate must be 5 MB or smaller.';
                        } else {
                            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($cert['tmp_name']);
                            $exts = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
                            if (!isset($exts[$mime])) {
                                $errors[] = 'Certificate must be PDF, JPG, or PNG.';
                            } else {
                                $dir = __DIR__ . '/../uploads/certificates';
                                if (!is_dir($dir)) {
                                    mkdir($dir, 0755, true);
                                }
                                $name = 'cert_' . $guideId . '_' . time() . '.' . $exts[$mime];
                                if (move_uploaded_file($cert['tmp_name'], $dir . '/' . $name)) {
                                    $certPath = 'uploads/certificates/' . $name;
                                }
                            }
                        }
                    }

                    if (empty($errors)) {
                        $this->tourModel->saveGuidePortfolio($guideId, $guide['full_name'], $experience, $certPath);
                        set_flash('success', 'Portfolio submitted to Admin.');
                        header('Location: index.php?page=guide-dashboard#guidePortfolioCard');
                        exit;
                    }
                } elseif ($formType === 'settle_offer') {
                    $convId = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($convId && $this->bookingModel->settleOffer($convId, $guideId, 'Guide')) {
                        write_activity_log('OFFER_SETTLED', 'Tour conversation #' . $convId . ' settled by ' . $guide['full_name']);
                        set_flash('success', 'Offer accepted and tour scheduled.');
                        header('Location: index.php?page=guide-dashboard&conv=' . $convId . '#tourProgressCard');
                        exit;
                    }
                }
            }
        }

        $guidePackages    = $this->tourModel->getPackagesByGuide($guideId);
        $openRequests     = $this->tourModel->getOpenTourRequests();
        $submittedBids    = $this->tourModel->getBidsByGuide($guideId);
        $tourProgressList = $this->tourModel->getTourProgressByGuide($guideId);
        $portfolio        = $this->tourModel->getPortfolioByGuide($guideId);
        $conversations     = $this->bookingModel->getConversationsForUser($guideId, 'Guide');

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

        $initials  = user_initials($guide['full_name']);
        $csrfToken = csrf_token();

        require __DIR__ . '/../views/guide-dashboard.php';
    }
}
