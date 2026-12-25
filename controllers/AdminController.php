<?php
/**
 * ============================================================================
 * ADMIN CONTROLLER (controllers/AdminController.php)
 * Handles Admin CRUD operations:
 *  - CREATE: Log a new Booking Dispute case (#createDisputeForm)
 *  - READ:   Platform commission rate, User & Listing Verifications,
 *            Active Disputes + Saved Conversation Logs, and File Audit Logs
 *  - UPDATE: Update Commission Rate (%), Approve/Reject Verifications,
 *            and Resolve Disputes (Refund Traveler / Payout Host)
 *  - DELETE: Delete Verification Submissions & Delete Dispute Records
 * ============================================================================
 */

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AdminModel.php';

class AdminController
{
    private UserModel $userModel;
    private AdminModel $adminModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel  = new UserModel($pdo);
        $this->adminModel = new AdminModel($pdo);
    }

    public function handle(): void
    {
        require_role(['Admin']);

        $adminId = (int) $_SESSION['user_id'];
        $admin   = $this->userModel->findById($adminId);
        if (!$admin) {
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

                if ($formType === 'update_commission') {
                    // UPDATE Platform Commission Rate
                    $rate = filter_var($_POST['commission_rate'] ?? '', FILTER_VALIDATE_FLOAT);
                    if ($rate === false || $rate < 0 || $rate > 50) {
                        $errors[] = 'Commission rate must be a number between 0% and 50%.';
                    } else {
                        $this->adminModel->updateCommissionRate((float) $rate);
                        write_activity_log('COMMISSION_UPDATED', $admin['full_name'] . ' set platform commission to ' . $rate . '%');
                        set_flash('success', 'Platform commission rate updated to ' . $rate . '%.');
                        header('Location: index.php?page=admin-dashboard#commissionCard');
                        exit;
                    }
                } elseif ($formType === 'verification_action') {
                    // UPDATE (Approve / Reject) or DELETE Verification Submission
                    $verId  = filter_var($_POST['verification_id'] ?? '', FILTER_VALIDATE_INT);
                    $action = test_input($_POST['action_type'] ?? '');

                    if ($verId !== false && $verId > 0) {
                        if ($action === 'approve') {
                            $this->adminModel->updateVerificationStatus($verId, 'Approved');
                            write_activity_log('VERIFICATION_APPROVED', $admin['full_name'] . ' approved verification #' . $verId);
                            set_flash('success', 'Submission approved and published.');
                        } elseif ($action === 'reject') {
                            $this->adminModel->updateVerificationStatus($verId, 'Rejected');
                            write_activity_log('VERIFICATION_REJECTED', $admin['full_name'] . ' rejected verification #' . $verId);
                            set_flash('success', 'Submission marked as rejected.');
                        } elseif ($action === 'delete') {
                            $this->adminModel->deleteVerification($verId);
                            write_activity_log('VERIFICATION_DELETED', $admin['full_name'] . ' deleted verification #' . $verId);
                            set_flash('success', 'Verification submission deleted.');
                        }
                        header('Location: index.php?page=admin-dashboard#verificationsCard');
                        exit;
                    }
                } elseif ($formType === 'create_dispute') {
                    // CREATE New Booking Dispute Case
                    $bookingCode    = test_input($_POST['booking_code'] ?? '');
                    $listingTitle   = test_input($_POST['listing_title'] ?? '');
                    $travelerName   = test_input($_POST['traveler_name'] ?? '');
                    $partnerName    = test_input($_POST['partner_name'] ?? '');
                    $partnerRole    = test_input($_POST['partner_role'] ?? 'Host');
                    $bookingTotal   = filter_var($_POST['booking_total'] ?? '', FILTER_VALIDATE_FLOAT);
                    $complaintTitle = test_input($_POST['complaint_title'] ?? '');
                    $complaintDesc  = test_input($_POST['complaint_desc'] ?? '');

                    if ($bookingCode === '' || $listingTitle === '' || $travelerName === '' || $partnerName === '' || $complaintTitle === '' || $complaintDesc === '') {
                        $errors[] = 'Please complete all fields to log a new booking dispute.';
                    } elseif (!in_array($partnerRole, ['Host', 'Guide'], true)) {
                        $errors[] = 'Partner role must be Host or Guide.';
                    } elseif ($bookingTotal === false || $bookingTotal < 500 || $bookingTotal > 100000) {
                        $errors[] = 'Booking total must be between ৳500 and ৳100,000.';
                    } else {
                        $newDisputeId = $this->adminModel->createDispute(
                            $bookingCode,
                            $listingTitle,
                            $travelerName,
                            $partnerName,
                            $partnerRole,
                            (float) $bookingTotal,
                            $complaintTitle,
                            $complaintDesc
                        );
                        write_activity_log('DISPUTE_CREATED', $admin['full_name'] . ' logged dispute for booking ' . $bookingCode);
                        set_flash('success', 'New booking dispute logged for ' . $bookingCode . '.');
                        header('Location: index.php?page=admin-dashboard&dispute_id=' . $newDisputeId . '#disputesCard');
                        exit;
                    }
                } elseif ($formType === 'resolve_dispute') {
                    // UPDATE Dispute Resolution
                    $disputeId  = filter_var($_POST['dispute_id'] ?? '', FILTER_VALIDATE_INT);
                    $resolution = test_input($_POST['resolution'] ?? '');

                    if ($disputeId !== false && $disputeId > 0 && in_array($resolution, ['refund_traveler', 'payout_host'], true)) {
                        $label = ($resolution === 'refund_traveler')
                            ? 'Resolved · Refunded'
                            : 'Resolved · Payout';
                        $this->adminModel->resolveDispute($disputeId, $label);
                        write_activity_log('DISPUTE_RESOLVED', $admin['full_name'] . ' resolved dispute #' . $disputeId . ' (' . $label . ')');
                        set_flash('success', 'Dispute decision recorded: ' . $label . '.');
                        header('Location: index.php?page=admin-dashboard&dispute_id=' . $disputeId . '#disputesCard');
                        exit;
                    }
                } elseif ($formType === 'delete_dispute') {
                    // DELETE Dispute Record
                    $disputeId = filter_var($_POST['dispute_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($disputeId !== false && $disputeId > 0) {
                        $this->adminModel->deleteDispute($disputeId);
                        write_activity_log('DISPUTE_DELETED', $admin['full_name'] . ' deleted dispute #' . $disputeId);
                        set_flash('success', 'Dispute record deleted.');
                        header('Location: index.php?page=admin-dashboard#disputesCard');
                        exit;
                    }
                }
            }
        }

        // READ Admin dashboard data from MySQL
        $commissionRate = $this->adminModel->getCommissionRate();
        $verifications  = $this->adminModel->getAllVerifications();
        $disputes       = $this->adminModel->getAllDisputes();

        $pendingVerCount = 0;
        foreach ($verifications as $v) {
            if ($v['status'] === 'Pending') {
                $pendingVerCount++;
            }
        }

        $requestedDisputeId = isset($_GET['dispute_id']) ? (int) $_GET['dispute_id'] : 0;
        $selectedDispute    = null;
        if ($requestedDisputeId > 0) {
            $selectedDispute = $this->adminModel->getDisputeWithMessages($requestedDisputeId);
        }
        if (!$selectedDispute && !empty($disputes)) {
            $selectedDispute = $this->adminModel->getDisputeWithMessages((int) $disputes[0]['id']);
        }

        // Supplement 10: Read recent audit log lines using fopen / fgets / feof / fclose
        $recentLogs = read_recent_activity_logs(6);

        $exampleFee = round((2000 * $commissionRate) / 100, 2);
        $exampleNet = round(2000 - $exampleFee, 2);
        $initials   = user_initials($admin['full_name']);
        $csrfToken  = csrf_token();

        require __DIR__ . '/../views/admin-dashboard.php';
    }
}
