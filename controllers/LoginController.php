<?php
// LoginController - authentication, Remember Me cookie, and session logout

require_once __DIR__ . '/../models/UserModel.php';

class LoginController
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
        $success  = get_flash('success');
        $flashErr = get_flash('error');
        if ($flashErr !== '') {
            $errors[] = $flashErr;
        }

        $email      = test_input($_COOKIE['remember_email'] ?? '');
        $rememberMe = isset($_COOKIE['remember_email']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf'] ?? null)) {
                $errors[] = 'Invalid form token. Please try again.';
            } else {
                $email      = test_input($_POST['email'] ?? '');
                $password   = $_POST['password'] ?? '';
                $rememberMe = isset($_POST['remember']);

                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Enter a valid email address.';
                }
                if ($password === '') {
                    $errors[] = 'Password is required.';
                }

                if (empty($errors)) {
                    $user = $this->userModel->findByEmail($email);
                    if (!$user || !password_verify($password, $user['password_hash'])) {
                        write_activity_log('LOGIN_FAILED', 'Email: ' . $email);
                        $errors[] = 'Wrong email or password.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['user_id']   = (int) $user['id'];
                        $_SESSION['user_name'] = $user['full_name'];
                        $_SESSION['role']      = $user['role'];

                        setcookie('remember_email', $rememberMe ? $user['email'] : '', [
                            'expires'  => $rememberMe ? time() + 86400 * 30 : time() - 3600,
                            'path'     => '/',
                            'httponly' => true,
                            'samesite' => 'Lax',
                        ]);

                        write_activity_log('LOGIN', $user['full_name'] . ' (' . $user['role'] . ')');
                        header('Location: index.php?page=' . role_dashboard_page($user['role']));
                        exit;
                    }
                }
            }
        }

        $csrfToken = csrf_token();
        require __DIR__ . '/../views/login.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_unset();
        session_destroy();
        header('Location: index.php?page=login&logged_out=1');
        exit;
    }
}
