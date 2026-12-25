<?php
/**
 * ============================================================================
 * PROFILE CONTROLLER (controllers/ProfileController.php)
 * Handles:
 *  - Form 4: Manage Profile Information + Profile Photo Upload ($_FILES)
 *  - Form 5: Change / Reset Password (password_verify + password_hash)
 * ============================================================================
 */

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
                if ($formType === 'change_password') {
                    $passwordErrors[] = 'Invalid security token. Please try again.';
                } else {
                    $profileErrors[] = 'Invalid security token. Please try again.';
                }
            } elseif ($formType === 'profile_info') {
                $fullName = test_input($_POST['full_name'] ?? '');
                $email    = test_input($_POST['email'] ?? '');
                $phone    = test_input($_POST['phone'] ?? '');

                if ($fullName === '' || mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
                    $profileErrors[] = 'Full Name must be between 2 and 100 characters.';
                } elseif (!preg_match("/^[a-zA-Z\s.\-']+$/", $fullName)) {
                    $profileErrors[] = 'Full Name can only contain letters, spaces, dots, and hyphens.';
                }

                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $profileErrors[] = 'Please enter a valid email address.';
                } elseif ($this->userModel->emailExistsForOtherUser($email, $userId)) {
                    $profileErrors[] = 'That email address is already used by another account.';
                }

                if ($phone === '' || !preg_match('/^\+?[\d\s\-]{10,18}$/', $phone)) {
                    $profileErrors[] = 'Please enter a valid phone number (10–18 digits).';
                }

                // Lecture 08 (Slide 20): Validate optional uploaded profile photo
                $uploadedPhotoPath = null;
                if (!empty($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $file = $_FILES['profile_photo'];
                    if ($file['error'] !== UPLOAD_ERR_OK) {
                        $profileErrors[] = 'Photo upload failed. Please choose a valid JPG or PNG image.';
                    } elseif ($file['size'] > 2 * 1024 * 1024) {
                        $profileErrors[] = 'Profile photo must be 2 MB or smaller.';
                    } else {
                        $mime = detect_file_mime($file['tmp_name']);
                        $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

                        if (!isset($allowedMimes[$mime])) {
                            $profileErrors[] = 'Only JPG and PNG images are allowed for profile photos.';
                        } else {
                            $uploadDir = __DIR__ . '/../uploads/profiles';
                            if (!is_dir($uploadDir)) {
                                mkdir($uploadDir, 0755, true);
                            }
                            $fileName = 'profile_' . $userId . '_' . time() . '.' . $allowedMimes[$mime];
                            $destPath = $uploadDir . '/' . $fileName;
                            if (move_uploaded_file($file['tmp_name'], $destPath)) {
                                $uploadedPhotoPath = 'uploads/profiles/' . $fileName;
                            } else {
                                $profileErrors[] = 'Could not save the uploaded profile photo on the server.';
                            }
                        }
                    }
                }

                // Keep typed values sticky if there were validation errors
                $user['full_name'] = $fullName;
                $user['email']     = $email;
                $user['phone']     = $phone;

                if (empty($profileErrors)) {
                    $this->userModel->updateProfile($userId, $fullName, $email, $phone, $uploadedPhotoPath);
                    $_SESSION['user_name']  = $fullName;
                    $_SESSION['user_email'] = $email;

                    write_activity_log('PROFILE_UPDATED', $fullName . ' updated profile details');
                    set_flash('profile_success', 'Your profile changes have been saved.');
                    header('Location: index.php?page=profile-settings');
                    exit;
                }
            } elseif ($formType === 'change_password') {
                $currentPass = $_POST['current_password'] ?? '';
                $newPass     = $_POST['new_password'] ?? '';
                $confirmPass = $_POST['confirm_new_password'] ?? '';

                if ($currentPass === '' || $newPass === '' || $confirmPass === '') {
                    $passwordErrors[] = 'All three password fields are required.';
                } elseif (strlen($newPass) < 8) {
                    $passwordErrors[] = 'New password must be at least 8 characters long.';
                } elseif ($newPass !== $confirmPass) {
                    $passwordErrors[] = 'New password and confirmation do not match.';
                } elseif ($newPass === $currentPass) {
                    $passwordErrors[] = 'New password must be different from your current password.';
                } else {
                    $storedHash = $this->userModel->getPasswordHashById($userId);
                    if (!$storedHash || !password_verify($currentPass, $storedHash)) {
                        $passwordErrors[] = 'Your current password is incorrect.';
                    } else {
                        $newHash = password_hash($newPass, PASSWORD_DEFAULT);
                        $this->userModel->updatePassword($userId, $newHash);

                        write_activity_log('PASSWORD_CHANGED', $user['full_name'] . ' changed account password');
                        set_flash('password_success', 'Your password has been updated.');
                        header('Location: index.php?page=profile-settings');
                        exit;
                    }
                }
            }
        }

        $dashboardPage = role_dashboard_page($user['role']);
        $initials      = user_initials($user['full_name']);
        $csrfToken     = csrf_token();

        require __DIR__ . '/../views/profile-settings.php';
    }
}
