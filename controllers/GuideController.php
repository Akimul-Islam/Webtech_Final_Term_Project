<?php
/**
 * ============================================================================
 * GUIDE CONTROLLER (controllers/GuideController.php)
 * Handles Local Tour Guide CRUD operations:
 *  - CREATE: Submit personalized Custom Tour Bid (#submitTourBidForm)
 *  - READ:   Open traveler requests, submitted bids, active tours, portfolio
 *  - UPDATE: Update Tour Progress status & update Portfolio/Certificate (#guidePortfolioForm)
 *  - DELETE: Withdraw submitted bid & delete tour progress entry
 * ============================================================================
 */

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
                $errors[] = 'Invalid security token. Please try again.';
            } else {
                $formType = $_POST['form_type'] ?? '';

                if ($formType === 'submit_bid') {
                    // CREATE Custom Tour Bid
                    $selectedTraveler  = test_input($_POST['selected_tour_request'] ?? '');
                    $proposedPrice     = filter_var($_POST['proposed_price'] ?? '', FILTER_VALIDATE_FLOAT);
                    $proposedItinerary = test_input($_POST['proposed_itinerary'] ?? '');

                    if ($selectedTraveler === '') {
                        $errors[] = 'Please select an open traveler request from the table.';
                    }
                    if ($proposedPrice === false || $proposedPrice < 500 || $proposedPrice > 50000) {
                        $errors[] = 'Proposed price must be between ৳500 and ৳50,000.';
                    }
                    if (mb_strlen($proposedItinerary) < 20 || mb_strlen($proposedItinerary) > 2000) {
                        $errors[] = 'Proposed itinerary must be between 20 and 2000 characters.';
                    }

                    if (empty($errors)) {
                        $matchedReq  = $this->tourModel->findTourRequestByTraveler($selectedTraveler);
                        $destination = $matchedReq ? $matchedReq['destination'] : 'Sylhet, Bangladesh';
                        $tourDate    = $matchedReq ? $matchedReq['preferred_date'] : date('M j, Y');

                        $this->tourModel->submitTourBid(
                            $guideId,
                            $selectedTraveler,
                            $destination,
                            $tourDate,
                            (float) $proposedPrice,
                            $proposedItinerary
                        );

                        write_activity_log('GUIDE_BID_SUBMITTED', $guide['full_name'] . ' sent ৳' . $proposedPrice . ' bid to ' . $selectedTraveler);
                        set_flash('success', 'Sent custom tour bid of ৳' . number_format((float) $proposedPrice, 2) . ' to ' . $selectedTraveler . '.');
                        header('Location: index.php?page=guide-dashboard#customTourBiddingCard');
                        exit;
                    }
                } elseif ($formType === 'withdraw_bid') {
                    // DELETE (Withdraw) Submitted Tour Bid
                    $bidId = filter_var($_POST['bid_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($bidId !== false && $bidId > 0) {
                        $this->tourModel->withdrawTourBid($bidId, $guideId);
                        write_activity_log('GUIDE_BID_WITHDRAWN', $guide['full_name'] . ' withdrew bid #' . $bidId);
                        set_flash('success', 'Your tour bid has been withdrawn.');
                        header('Location: index.php?page=guide-dashboard#customTourBiddingCard');
                        exit;
                    }
                } elseif ($formType === 'update_tour_progress') {
                    // UPDATE Tour Progress Status
                    $progressId = filter_var($_POST['progress_id'] ?? '', FILTER_VALIDATE_INT);
                    $status     = test_input($_POST['status'] ?? '');
                    $allowedStatuses = ['Scheduled', 'In Progress', 'Completed'];

                    if ($progressId !== false && $progressId > 0 && in_array($status, $allowedStatuses, true)) {
                        $this->tourModel->updateTourProgress($progressId, $guideId, $status);
                        write_activity_log('TOUR_PROGRESS_UPDATED', $guide['full_name'] . ' updated tour #' . $progressId . ' to ' . $status);
                        set_flash('success', 'Tour progress updated to "' . $status . '".');
                        header('Location: index.php?page=guide-dashboard#tourProgressCard');
                        exit;
                    } else {
                        $errors[] = 'Please choose a valid tour status.';
                    }
                } elseif ($formType === 'delete_tour_progress') {
                    // DELETE Tour Progress Entry
                    $progressId = filter_var($_POST['progress_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($progressId !== false && $progressId > 0) {
                        $this->tourModel->deleteTourProgress($progressId, $guideId);
                        write_activity_log('TOUR_PROGRESS_DELETED', $guide['full_name'] . ' deleted tour progress #' . $progressId);
                        set_flash('success', 'Tour entry removed from tracker.');
                        header('Location: index.php?page=guide-dashboard#tourProgressCard');
                        exit;
                    }
                } elseif ($formType === 'guide_portfolio') {
                    // UPDATE / CREATE Guide Portfolio & Verification Files
                    $experience = test_input($_POST['guiding_experience'] ?? '');
                    if (mb_strlen($experience) < 20 || mb_strlen($experience) > 1500) {
                        $errors[] = 'Guiding experience must be between 20 and 1500 characters.';
                    }

                    // Optional multiple tour photos
                    $uploadedPhotoCount = null;
                    $photoFiles = $_FILES['tour_photos'] ?? null;
                    if ($photoFiles && is_array($photoFiles['error']) && $photoFiles['error'][0] !== UPLOAD_ERR_NO_FILE) {
                        $tourDir = __DIR__ . '/../uploads/tours';
                        if (!is_dir($tourDir)) {
                            mkdir($tourDir, 0755, true);
                        }
                        $allowedImg = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
                        $savedCount = 0;

                        for ($i = 0; $i < count($photoFiles['name']); $i++) {
                            if ($photoFiles['error'][$i] === UPLOAD_ERR_NO_FILE) {
                                continue;
                            }
                            if ($photoFiles['error'][$i] !== UPLOAD_ERR_OK || $photoFiles['size'][$i] > 5 * 1024 * 1024) {
                                $errors[] = 'Each tour photo must be a valid image up to 5 MB.';
                                break;
                            }
                            $mime = detect_file_mime($photoFiles['tmp_name'][$i]);
                            if (!isset($allowedImg[$mime])) {
                                $errors[] = 'Tour photos must be JPG or PNG images.';
                                break;
                            }
                            $destName = 'tour_' . $guideId . '_' . time() . '_' . $i . '.' . $allowedImg[$mime];
                            if (move_uploaded_file($photoFiles['tmp_name'][$i], $tourDir . '/' . $destName)) {
                                $savedCount++;
                            }
                        }
                        if ($savedCount > 0) {
                            $uploadedPhotoCount = $savedCount;
                        }
                    }

                    // Optional tourism certificate (PDF / JPG / PNG)
                    $certDisplayName = null;
                    $certRelPath     = null;
                    if (!empty($_FILES['tourism_certificate']) && $_FILES['tourism_certificate']['error'] !== UPLOAD_ERR_NO_FILE) {
                        $cert = $_FILES['tourism_certificate'];
                        if ($cert['error'] !== UPLOAD_ERR_OK || $cert['size'] > 5 * 1024 * 1024) {
                            $errors[] = 'Tourism certificate must be 5 MB or smaller.';
                        } else {
                            $mime = detect_file_mime($cert['tmp_name']);
                            $allowedCert = [
                                'application/pdf' => 'pdf',
                                'image/jpeg'      => 'jpg',
                                'image/png'       => 'png',
                            ];
                            if (!isset($allowedCert[$mime])) {
                                $errors[] = 'Tourism certificate must be a PDF, JPG, or PNG file.';
                            } else {
                                $certDir = __DIR__ . '/../uploads/certificates';
                                if (!is_dir($certDir)) {
                                    mkdir($certDir, 0755, true);
                                }
                                $safeFile = 'cert_' . $guideId . '_' . time() . '.' . $allowedCert[$mime];
                                if (move_uploaded_file($cert['tmp_name'], $certDir . '/' . $safeFile)) {
                                    $certDisplayName = basename($cert['name']);
                                    $certRelPath     = 'uploads/certificates/' . $safeFile;
                                }
                            }
                        }
                    }

                    if (empty($errors)) {
                        $this->tourModel->saveGuidePortfolio(
                            $guideId,
                            $guide['full_name'],
                            $experience,
                            $uploadedPhotoCount,
                            $certDisplayName,
                            $certRelPath
                        );
                        write_activity_log('GUIDE_PORTFOLIO_SUBMITTED', $guide['full_name'] . ' submitted portfolio for Admin verification');
                        set_flash('success', 'Portfolio and verification files submitted to Admin for review.');
                        header('Location: index.php?page=guide-dashboard#guidePortfolioCard');
                        exit;
                    }
                } elseif ($formType === 'send_negotiation') {
                    $convId   = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    $message  = test_input($_POST['message'] ?? '');
                    $rawOffer = trim((string) ($_POST['offer_price'] ?? ''));
                    $offerVal = ($rawOffer !== '' && $rawOffer !== '0') ? (float) $rawOffer : null;

                    if ($convId !== false && $convId > 0 && $message !== '') {
                        $this->bookingModel->sendNegotiationMessage($convId, $guideId, 'Guide', $guide['full_name'], $message, $offerVal);
                        set_flash('success', 'Reply sent to traveler.');
                        header('Location: index.php?page=guide-dashboard&conv=' . $convId . '#ajaxNegotiationCard');
                        exit;
                    }
                } elseif ($formType === 'settle_negotiation') {
                    $convId = filter_var($_POST['conversation_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($convId !== false && $convId > 0) {
                        $res = $this->bookingModel->settleNegotiationOffer($convId, $guideId, 'Guide', $guide['full_name']);
                        if ($res['ok']) {
                            set_flash('success', 'Offer accepted! Tour price settled at ৳' . number_format($res['settled_price'], 2) . ' and scheduled in your tracker.');
                            header('Location: index.php?page=guide-dashboard&conv=' . $convId . '#ajaxNegotiationCard');
                            exit;
                        }
                        $errors[] = $res['error'];
                    }
                }
            }
        }

        // READ Guide dashboard data & incoming Traveler negotiation threads from MySQL
        $openRequests     = $this->tourModel->getOpenTourRequests();
        $submittedBids    = $this->tourModel->getBidsByGuide($guideId);
        $tourProgressList = $this->tourModel->getTourProgressByGuide($guideId);
        $portfolio        = $this->tourModel->getPortfolioByGuide($guideId);

        $conversations = $this->bookingModel->getConversationsByPartner($guideId);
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

        $firstName = explode(' ', str_replace(['MD.', 'Md.'], '', $guide['full_name']))[0] ?: $guide['full_name'];
        $initials  = user_initials($guide['full_name']);
        $csrfToken = csrf_token();

        require __DIR__ . '/../views/guide-dashboard.php';
    }
}
