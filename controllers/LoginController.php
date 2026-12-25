<?php
/**
 * ============================================================================
 * LOGIN CONTROLLER (controllers/LoginController.php)
 * Implements:
 *  - Lecture 08: POST validation, sticky email field, Post/Redirect/Get
 *  - Lecture 09: Sessions, session_regenerate_id(true), "Remember Me" cookie,
 *                and real logout (session_unset + session_destroy)
 *  - Lecture 12: password_verify(), CSRF verification, security audit logging
 * ============================================================================
 */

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
        // If already logged in, redirect straight to the user's dashboard
        if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
            header('Location: index.php?page=' . role_dashboard_page($_SESSION['role']));
            exit;
        }

        $errors  = [];
        $success = get_flash('success');
        $flashErr = get_flash('error');
        if ($flashErr !== '') {
            $errors[] = $flashErr;
        }

        // Lecture 09 (Slide 12 & 38): Pre-fill email from "remember_email" cookie
        $email      = test_input($_COOKIE['remember_email'] ?? '');
        $rememberMe = isset($_COOKIE['remember_email']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf'] ?? null)) {
                $errors[] = 'Invalid or expired security token. Please submit the form again.';
            } else {
                $email      = test_input($_POST['email'] ?? '');
                $password   = $_POST['password'] ?? ''; // Lecture 08: never trim passwords
                $rememberMe = isset($_POST['remember']);

                if ($email === '') {
                    $errors[] = 'Email address is required.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Please enter a valid email address.';
                }

                if ($password === '') {
                    $errors[] = 'Password is required.';
                }

                if (empty($errors)) {
                    $user = $this->userModel->findByEmail($email);

                    // Lecture 12 (Slide 25): Generic error message + password_verify()
                    if (!$user || !password_verify($password, $user['password_hash'])) {
                        write_activity_log('LOGIN_FAILED', 'Failed login attempt for ' . $email);
                        $errors[] = 'Wrong email or password.';
                    } else {
                        // Lecture 09 (Slide 27) & Lecture 12 (Slide 25): Prevent session fixation
                        session_regenerate_id(true);
                        $_SESSION['user_id']    = (int) $user['id'];
                        $_SESSION['user_name']  = $user['full_name'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['role']       = $user['role'];

                        // Lecture 09 (Slides 14, 17, 38): Set or delete "Remember Me" cookie safely
                        if ($rememberMe) {
                            setcookie('remember_email', $user['email'], [
                                'expires'  => time() + (86400 * 30),
                                'path'     => '/',
                                'httponly' => true,
                                'samesite' => 'Lax',
                            ]);
                        } else {
                            setcookie('remember_email', '', [
                                'expires'  => time() - 3600,
                                'path'     => '/',
                                'httponly' => true,
                                'samesite' => 'Lax',
                            ]);
                        }

                        write_activity_log('LOGIN_SUCCESS', $user['full_name'] . ' logged in as ' . $user['role']);
                        header('Location: index.php?page=' . role_dashboard_page($user['role']));
                        exit;
                    }
                }
            }
        }

        $csrfToken = csrf_token();
        require __DIR__ . '/../views/login.php';
    }

    /**
     * Lecture 09 (Slide 23 & 28): Unset session variables and destroy session on logout.
     */
    public function logout(): void
    {
        if (!empty($_SESSION['user_name'])) {
            write_activity_log('LOGOUT', $_SESSION['user_name'] . ' logged out');
        }

        $_SESSION = [];
        session_unset();

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 3600,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: index.php?page=login&logged_out=1');
        exit;
    }
}
