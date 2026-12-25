<?php
/**
 * ============================================================================
 * SHARED INPUT, SESSION, CSRF & FILE-LOGGING HELPERS (config/helpers.php)
 * Implements techniques from:
 *  - Lecture 08: test_input() sanitization & Post/Redirect/Get flash messages
 *  - Lecture 09: Session login & role guards
 *  - Supplement 10: File handling with fopen(), fwrite(), fgets(), feof(), fclose()
 *  - Lecture 12: CSRF token generation & hash_equals() verification
 * ============================================================================
 */

/**
 * Lecture 08 (Slide 28): Clean incoming text values with trim() and stripslashes().
 * Note: htmlspecialchars() is intentionally done on HTML output, NOT here.
 */
function test_input(?string $data): string
{
    if ($data === null) {
        return '';
    }
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

/**
 * Lecture 12 (Slide 21): Generate or return the current session's CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Lecture 12 (Slide 21 & 24): Constant-time CSRF token check using hash_equals().
 */
function verify_csrf(?string $submittedToken): bool
{
    if (empty($_SESSION['csrf']) || empty($submittedToken)) {
        return false;
    }
    return hash_equals($_SESSION['csrf'], $submittedToken);
}

/**
 * Store a one-time flash message in $_SESSION for Post / Redirect / Get (Lecture 08 Slide 39).
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Read and clear a one-time flash message from $_SESSION.
 */
function get_flash(string $type): string
{
    $key = 'flash_' . $type;
    if (!empty($_SESSION[$key])) {
        $msg = (string) $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return '';
}

/**
 * Return the dashboard route name for a given user role.
 */
function role_dashboard_page(string $role): string
{
    switch ($role) {
        case 'Host':
            return 'host-dashboard';
        case 'Guide':
            return 'guide-dashboard';
        case 'Admin':
            return 'admin-dashboard';
        default:
            return 'traveler-dashboard';
    }
}

/**
 * Build two-letter avatar initials from a user's full name.
 */
function user_initials(string $fullName): string
{
    $clean = trim(str_replace(['MD.', 'Md.', 'md.'], '', $fullName));
    if ($clean === '') {
        $clean = trim($fullName);
    }
    $parts = preg_split('/\s+/', $clean);
    $first = isset($parts[0][0]) ? strtoupper($parts[0][0]) : 'U';
    $second = isset($parts[1][0]) ? strtoupper($parts[1][0]) : '';
    return $first . $second;
}

/**
 * Lecture 09 (Slide 28) & Lecture 12 (Slide 66-68):
 * Guard a protected page — check login first, then verify allowed role(s).
 */
function require_role(array $allowedRoles): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        set_flash('error', 'Please log in to access your dashboard.');
        header('Location: index.php?page=login');
        exit;
    }

    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        $targetDashboard = role_dashboard_page($_SESSION['role']);
        set_flash('error', 'Access denied (403): Your account role (' . $_SESSION['role'] . ') cannot access that page.');
        header('Location: index.php?page=' . $targetDashboard);
        exit;
    }
}

/**
 * Supplement 10 (Slides 7, 10) & Lecture 12 (Slide 15 - Security Logging):
 * Append an audit log line using fopen(..., "a"), fwrite(), and fclose().
 */
function write_activity_log(string $event, string $details): void
{
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $logPath = $logDir . '/activity.txt';
    $handle = @fopen($logPath, 'a');
    if ($handle) {
        $timestamp = date('Y-m-d H:i:s');
        $cleanDetails = str_replace(["\r", "\n"], ' ', $details);
        $line = "{$timestamp} | {$event} | {$cleanDetails}\n";
        fwrite($handle, $line);
        fclose($handle);
    }
}

/**
 * Supplement 10 (Slide 8):
 * Read the activity log line by line with fopen(..., "r"), fgets(), feof(), and fclose().
 */
function read_recent_activity_logs(int $limit = 6): array
{
    $logPath = __DIR__ . '/../logs/activity.txt';
    if (!file_exists($logPath)) {
        return [];
    }

    $lines = [];
    $handle = @fopen($logPath, 'r');
    if ($handle) {
        while (!feof($handle)) {
            $line = fgets($handle);
            if ($line !== false && trim($line) !== '') {
                $lines[] = trim($line);
            }
        }
        fclose($handle);
    }

    return array_reverse(array_slice($lines, -$limit));
}

/**
 * Detect real MIME type safely across macOS/Windows XAMPP installations.
 */
function detect_file_mime(string $tmpPath): string
{
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($tmpPath);
        if (is_string($mime) && $mime !== '') {
            return $mime;
        }
    }
    if (function_exists('mime_content_type')) {
        $mime = @mime_content_type($tmpPath);
        if (is_string($mime) && $mime !== '') {
            return $mime;
        }
    }
    $imgInfo = @getimagesize($tmpPath);
    if (is_array($imgInfo) && !empty($imgInfo['mime'])) {
        return (string) $imgInfo['mime'];
    }
    return '';
}

if (!function_exists('mb_strlen')) {
    function mb_strlen(string $str): int
    {
        return strlen($str);
    }
}

if (!function_exists('mb_substr')) {
    function mb_substr(string $str, int $start, ?int $length = null): string
    {
        return $length === null ? substr($str, $start) : substr($str, $start, $length);
    }
}
