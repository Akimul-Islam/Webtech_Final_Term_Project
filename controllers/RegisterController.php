<?php
// RegisterController - new Traveler, Host, or Guide registration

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
                $errors[] = 'Invalid form token.';
            } else {
                $fullName        = test_input($_POST['full_name'] ?? '');
                $email           = test_input($_POST['email'] ?? '');
                $role            = test_input($_POST['role'] ?? 'Traveler');
                $password        = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                if (strlen($fullName) < 2 || strlen($fullName) > 100 || !preg_match("/^[a-zA-Z\s.\-']+$/", $fullName)) {
                    $errors[] = 'Enter a valid full name (letters and spaces only).';
                }
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Enter a valid email address.';
                } elseif ($this->userModel->findByEmail($email)) {
                    $errors[] = 'That email address is already registered.';
                }
                if (!in_array($role, ['Traveler', 'Host', 'Guide'], true)) {
                    $errors[] = 'Choose a valid role.';
                    $role = 'Traveler';
                }
                if (strlen($password) < 8) {
                    $errors[] = 'Password must be at least 8 characters.';
                } elseif ($password !== $confirmPassword) {
                    $errors[] = 'Passwords do not match.';
                }

                if (empty($errors)) {
                    $hash   = password_hash($password, PASSWORD_DEFAULT);
                    $userId = $this->userModel->createUser($fullName, $email, $hash, $role);

                    session_regenerate_id(true);
                    $_SESSION['user_id']   = $userId;
                    $_SESSION['user_name'] = $fullName;
                    $_SESSION['role']      = $role;

                    write_activity_log('REGISTER', $fullName . ' (' . $role . ')');
                    set_flash('success', 'Account created. Welcome, ' . $fullName . '!');
                    header('Location: index.php?page=' . role_dashboard_page($role));
                    exit;
                }
            }
        }

        $csrfToken = csrf_token();
        require __DIR__ . '/../views/register.php';
    }
}
