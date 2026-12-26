<?php
// ProfileController - update contact details and change password

require_once __DIR__ . '/../models/UserModel.php';

class ProfileController
{
    private UserModel $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new UserModel($pdo);
    }

    public function handle(): void
    {
        require_role(['Traveler', 'Host', 'Guide', 'Admin']);

        $userId = (int) $_SESSION['user_id'];
        $user   = $this->userModel->findById($userId);
        if (!$user) {
            header('Location: index.php?page=logout');
            exit;
        }

        $profileErrors   = [];
        $profileSuccess  = get_flash('profile_success');
        $passwordErrors  = [];
        $passwordSuccess = get_flash('password_success');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formType = $_POST['form_type'] ?? '';

            if (!verify_csrf($_POST['csrf'] ?? null)) {
                $profileErrors[] = 'Invalid form token.';
            } elseif ($formType === 'profile_info') {
                $fullName = test_input($_POST['full_name'] ?? '');
                $email    = test_input($_POST['email'] ?? '');
                $phone    = test_input($_POST['phone'] ?? '');

                if (strlen($fullName) < 2 || strlen($fullName) > 100 || !preg_match("/^[a-zA-Z\s.\-']+$/", $fullName)) {
                    $profileErrors[] = 'Enter a valid full name.';
                }
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $profileErrors[] = 'Enter a valid email address.';
                } elseif ($this->userModel->emailExistsForOtherUser($email, $userId)) {
                    $profileErrors[] = 'Email is already used by another account.';
                }
                if (!preg_match('/^\+?[\d\s\-]{10,18}$/', $phone)) {
                    $profileErrors[] = 'Enter a valid phone number.';
                }

                $user['full_name'] = $fullName;
                $user['email']     = $email;
                $user['phone']     = $phone;

                if (empty($profileErrors)) {
                    $this->userModel->updateProfile($userId, $fullName, $email, $phone);
                    $_SESSION['user_name'] = $fullName;
                    set_flash('profile_success', 'Profile updated.');
                    header('Location: index.php?page=profile-settings');
                    exit;
                }
            } elseif ($formType === 'change_password') {
                $current = $_POST['current_password'] ?? '';
                $newPass = $_POST['new_password'] ?? '';
                $confirm = $_POST['confirm_new_password'] ?? '';

                $storedHash = $this->userModel->getPasswordHashById($userId);
                if ($current === '' || !$storedHash || !password_verify($current, $storedHash)) {
                    $passwordErrors[] = 'Current password is incorrect.';
                } elseif (strlen($newPass) < 8) {
                    $passwordErrors[] = 'New password must be at least 8 characters.';
                } elseif ($newPass !== $confirm) {
                    $passwordErrors[] = 'New passwords do not match.';
                } else {
                    $this->userModel->updatePassword($userId, password_hash($newPass, PASSWORD_DEFAULT));
                    set_flash('password_success', 'Password updated.');
                    header('Location: index.php?page=profile-settings');
                    exit;
                }
            }
        }

        $dashboardPage = role_dashboard_page($user['role']);
        $initials      = user_initials($user['full_name']);
        $csrfToken     = csrf_token();

        require __DIR__ . '/../views/profile-settings.php';
    }
}
