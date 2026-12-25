<?php
/**
 * ============================================================================
 * REGISTER CONTROLLER (controllers/RegisterController.php)
 * Implements:
 *  - Lecture 08: Server-side validation (preg_match, filter_var, sticky values)
 *  - Lecture 12: Role whitelist (never Admin), password_hash(PASSWORD_DEFAULT),
 *                CSRF protection, and session regeneration
 * ============================================================================
 */

require_once __DIR__ . '/../models/UserModel.php';

class RegisterController
{
    private UserModel $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new UserModel($pdo);
    }

    public function handle(): void
    {
        if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
            header('Location: index.php?page=' . role_dashboard_page($_SESSION['role']));
            exit;
        }

        $errors   = [];
        $fullName = '';
        $email    = '';
        $role     = 'Traveler';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf'] ?? null)) {
                $errors[] = 'Invalid security token. Please refresh and submit again.';
            } else {
                $fullName        = test_input($_POST['full_name'] ?? '');
                $email           = test_input($_POST['email'] ?? '');
                $role            = test_input($_POST['role'] ?? 'Traveler');
                $password        = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                // 1. Validate Full Name
                if ($fullName === '') {
                    $errors[] = 'Full name is required.';
                } elseif (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
                    $errors[] = 'Full name must be between 2 and 100 characters.';
                } elseif (!preg_match("/^[a-zA-Z\s.\-']+$/", $fullName)) {
                    $errors[] = 'Full name can only contain letters, spaces, dots, and hyphens.';
                }

                // 2. Validate Email & uniqueness
                if ($email === '') {
                    $errors[] = 'Email address is required.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Please enter a valid email address.';
                } elseif ($this->userModel->findByEmail($email) !== null) {
                    $errors[] = 'An account with this email address already exists.';
                }

                // 3. Validate Role against strict whitelist (never allow Admin)
                $allowedRoles = ['Traveler', 'Host', 'Guide'];
                if (!in_array($role, $allowedRoles, true)) {
                    $errors[] = 'Please select a valid account role.';
                    $role = 'Traveler';
                }

                // 4. Validate Password & Confirmation
                if (strlen($password) < 8) {
                    $errors[] = 'Password must be at least 8 characters long.';
                } elseif ($password !== $confirmPassword) {
                    $errors[] = 'Passwords do not match.';
                }

                // 5. Create user in MySQL and sign in
                if (empty($errors)) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $newUserId = $this->userModel->createUser($fullName, $email, $hash, $role);
                    $this->userModel->seedStarterDataForNewUser($newUserId, $fullName, $role);

                    session_regenerate_id(true);
                    $_SESSION['user_id']    = $newUserId;
                    $_SESSION['user_name']  = $fullName;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['role']       = $role;

                    write_activity_log('REGISTER_USER', $fullName . ' registered as ' . $role);
                    set_flash('success', 'Welcome to Localnest, ' . $fullName . '! Your account has been created.');
                    header('Location: index.php?page=' . role_dashboard_page($role));
                    exit;
                }
            }
        }

        $csrfToken = csrf_token();
        require __DIR__ . '/../views/register.php';
    }
}
