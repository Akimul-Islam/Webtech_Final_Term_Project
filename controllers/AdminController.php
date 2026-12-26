<?php
// AdminController - commission rate, verification approvals, disputes, and activity log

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
                $errors[] = 'Invalid form token.';
            } else {
                $formType = $_POST['form_type'] ?? '';

                if ($formType === 'update_commission') {
                    $rate = filter_var($_POST['commission_rate'] ?? '', FILTER_VALIDATE_FLOAT);
                    if ($rate === false || $rate < 0 || $rate > 50) {
                        $errors[] = 'Commission rate must be between 0% and 50%.';
                    } else {
                        $this->adminModel->updateCommissionRate((float) $rate);
                        write_activity_log('COMMISSION_UPDATED', 'Rate set to ' . $rate . '%');
                        set_flash('success', 'Commission rate updated to ' . $rate . '%.');
                        header('Location: index.php?page=admin-dashboard#commissionCard');
                        exit;
                    }
                } elseif ($formType === 'verification_action') {
                    $verId  = filter_var($_POST['verification_id'] ?? '', FILTER_VALIDATE_INT);
                    $action = test_input($_POST['action_type'] ?? '');
                    if ($verId && in_array($action, ['approve', 'reject'], true)) {
                        $status = ($action === 'approve') ? 'Approved' : 'Rejected';
                        $this->adminModel->updateVerificationStatus($verId, $status);
                        write_activity_log('VERIFICATION_' . strtoupper($status), 'Submission #' . $verId);
                        set_flash('success', 'Submission marked as ' . $status . '.');
                        header('Location: index.php?page=admin-dashboard#verificationsCard');
                        exit;
                    }
                } elseif ($formType === 'create_dispute') {
                    $bookingRef     = test_input($_POST['booking_ref'] ?? '');
                    $travelerName   = test_input($_POST['traveler_name'] ?? '');
                    $partnerName    = test_input($_POST['partner_name'] ?? '');
                    $complaintTitle = test_input($_POST['complaint_title'] ?? '');
                    $complaintDesc  = test_input($_POST['complaint_desc'] ?? '');

                    if ($bookingRef === '' || $travelerName === '' || $partnerName === '' || $complaintTitle === '' || $complaintDesc === '') {
                        $errors[] = 'Fill in all dispute fields.';
                    } else {
                        $newId = $this->adminModel->createDispute($bookingRef, $travelerName, $partnerName, $complaintTitle, $complaintDesc);
                        write_activity_log('DISPUTE_OPENED', 'Booking ' . $bookingRef);
                        set_flash('success', 'Dispute case logged.');
                        header('Location: index.php?page=admin-dashboard&dispute_id=' . $newId . '#disputesCard');
                        exit;
                    }
                } elseif ($formType === 'resolve_dispute') {
                    $disputeId  = filter_var($_POST['dispute_id'] ?? '', FILTER_VALIDATE_INT);
                    $resolution = test_input($_POST['resolution'] ?? '');
                    if ($disputeId && in_array($resolution, ['refund_traveler', 'payout_host'], true)) {
                        $label = ($resolution === 'refund_traveler') ? 'Resolved (Refund)' : 'Resolved (Payout)';
                        $this->adminModel->resolveDispute($disputeId, $label);
                        write_activity_log('DISPUTE_RESOLVED', 'Dispute #' . $disputeId . ': ' . $label);
                        set_flash('success', 'Dispute marked ' . $label . '.');
                        header('Location: index.php?page=admin-dashboard&dispute_id=' . $disputeId . '#disputesCard');
                        exit;
                    }
                } elseif ($formType === 'delete_dispute') {
                    $disputeId = filter_var($_POST['dispute_id'] ?? '', FILTER_VALIDATE_INT);
                    if ($disputeId) {
                        $this->adminModel->deleteDispute($disputeId);
                        set_flash('success', 'Dispute deleted.');
                        header('Location: index.php?page=admin-dashboard#disputesCard');
                        exit;
                    }
                }
            }
        }

        $commissionRate = $this->adminModel->getCommissionRate();
        $verifications  = $this->adminModel->getAllVerifications();
        $disputes       = $this->adminModel->getAllDisputes();

        $selectedDisputeId = (int) ($_GET['dispute_id'] ?? 0);
        $selectedDispute   = $selectedDisputeId ? $this->adminModel->getDisputeById($selectedDisputeId) : null;
        if (!$selectedDispute && !empty($disputes)) {
            $selectedDispute = $disputes[0];
        }

        $recentLogs = read_recent_activity_logs(5);
        $exampleFee = round((2000 * $commissionRate) / 100, 2);
        $exampleNet = round(2000 - $exampleFee, 2);
        $initials   = user_initials($admin['full_name']);
        $csrfToken  = csrf_token();

        require __DIR__ . '/../views/admin-dashboard.php';
    }
}
