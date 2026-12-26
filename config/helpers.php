<?php
// Shared input, session, CSRF, and file-logging helpers

function test_input(?string $data): string
{
    return $data === null ? '' : stripslashes(trim($data));
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(?string $token): bool
{
    return !empty($_SESSION['csrf']) && !empty($token) && hash_equals($_SESSION['csrf'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash_' . $type] = $message;
}

function get_flash(string $type): string
{
    $key = 'flash_' . $type;
    $msg = $_SESSION[$key] ?? '';
    unset($_SESSION[$key]);
    return (string) $msg;
}

function role_dashboard_page(string $role): string
{
    $map = [
        'Host'  => 'host-dashboard',
        'Guide' => 'guide-dashboard',
        'Admin' => 'admin-dashboard',
    ];
    return $map[$role] ?? 'traveler-dashboard';
}

function user_initials(string $fullName): string
{
    $clean = trim(str_replace(['MD.', 'Md.', 'md.'], '', $fullName)) ?: trim($fullName);
    $parts = preg_split('/\s+/', $clean);
    return strtoupper(($parts[0][0] ?? 'U') . ($parts[1][0] ?? ''));
}

function require_role(array $allowedRoles): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        set_flash('error', 'Please log in first.');
        header('Location: index.php?page=login');
        exit;
    }
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        set_flash('error', 'Access denied for your account role.');
        header('Location: index.php?page=' . role_dashboard_page($_SESSION['role']));
        exit;
    }
}

function write_activity_log(string $event, string $details): void
{
    $dir = __DIR__ . '/../logs';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $fh = @fopen($dir . '/activity.txt', 'a');
    if ($fh) {
        fwrite($fh, date('Y-m-d H:i:s') . " | {$event} | " . str_replace(["\r", "\n"], ' ', $details) . "\n");
        fclose($fh);
    }
}

function read_recent_activity_logs(int $limit = 5): array
{
    $path = __DIR__ . '/../logs/activity.txt';
    if (!file_exists($path)) {
        return [];
    }
    $lines = [];
    $fh = @fopen($path, 'r');
    if ($fh) {
        while (!feof($fh)) {
            $line = fgets($fh);
            if ($line !== false && trim($line) !== '') {
                $lines[] = trim($line);
            }
        }
        fclose($fh);
    }
    return array_reverse(array_slice($lines, -$limit));
}
