<?php
/**
 * ============================================================================
 * PDO DATABASE CONNECTION (config/database.php)
 * Lecture 10 (PHP Data Access with MySQL) & Lecture 12 (Prepared Statements)
 *
 * - Connects to XAMPP's built-in MySQL/MariaDB server using PDO.
 * - Automatically creates and seeds `localnest_db` from sql/localnest.sql on
 *   the very first run if the database or tables do not exist yet.
 * ============================================================================
 */

$dbHost = 'localhost';
$dbName = 'localnest_db';
$dbUser = 'root'; // XAMPP default user
$dbPass = '';     // XAMPP default empty password

$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // 1. Connect to MySQL server (try localhost first; fall back to XAMPP macOS socket / 127.0.0.1)
    try {
        $serverPdo = new PDO("mysql:host={$dbHost};charset=utf8mb4", $dbUser, $dbPass, $pdoOptions);
    } catch (PDOException $firstErr) {
        $macSocket = '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
        if (file_exists($macSocket)) {
            $serverPdo = new PDO("mysql:unix_socket={$macSocket};charset=utf8mb4", $dbUser, $dbPass, $pdoOptions);
        } else {
            $serverPdo = new PDO("mysql:host=127.0.0.1;charset=utf8mb4", $dbUser, $dbPass, $pdoOptions);
        }
    }

    // 2. Ensure the database exists
    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $serverPdo->exec("USE `{$dbName}`");

    // 3. Check if tables are already initialized; if not, run sql/localnest.sql once
    $tableCheck = $serverPdo->query("SHOW TABLES LIKE 'users'")->fetch();
    if (!$tableCheck) {
        $sqlFile = __DIR__ . '/../sql/localnest.sql';
        if (file_exists($sqlFile)) {
            $rawSql = file_get_contents($sqlFile);
            // Strip full-line SQL comments before splitting statements
            $lines = explode("\n", $rawSql);
            $cleanLines = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || strpos($trimmed, '--') === 0) {
                    continue;
                }
                $cleanLines[] = $line;
            }
            $statements = preg_split('/;\s*(?:[\r\n]+|$)/', implode("\n", $cleanLines));
            foreach ($statements as $stmtSql) {
                $stmtSql = trim($stmtSql);
                if ($stmtSql !== '') {
                    $serverPdo->exec($stmtSql);
                }
            }
        }
    }

    // 4. Auto-migrate existing databases to support two-way Host/Guide negotiation & price settlement
    $partnerColCheck = $serverPdo->query("SHOW COLUMNS FROM negotiation_conversations LIKE 'partner_id'")->fetch();
    if (!$partnerColCheck) {
        $serverPdo->exec("
            ALTER TABLE negotiation_conversations
              ADD COLUMN partner_id INT NOT NULL DEFAULT 2 AFTER traveler_id,
              ADD COLUMN offered_by ENUM('traveler', 'partner') DEFAULT NULL AFTER latest_offer,
              ADD COLUMN offer_status ENUM('Open', 'Pending Offer', 'Settled') NOT NULL DEFAULT 'Open' AFTER offered_by,
              ADD COLUMN settled_price DECIMAL(10,2) DEFAULT NULL AFTER offer_status
        ");
        $serverPdo->exec("
            UPDATE negotiation_conversations nc
            JOIN users u ON u.full_name = nc.partner_name
            SET nc.partner_id = u.id
        ");
        $serverPdo->exec("
            UPDATE negotiation_conversations
            SET offered_by = 'traveler', offer_status = 'Pending Offer'
            WHERE latest_offer IS NOT NULL AND settled_price IS NULL
        ");
        $serverPdo->exec("
            UPDATE negotiation_messages nm
            JOIN negotiation_conversations nc ON nc.id = nm.conversation_id
            JOIN users u ON u.id = nc.traveler_id
            SET nm.sender_label = u.full_name
            WHERE nm.sender_type = 'traveler' AND nm.sender_label = 'You'
        ");
    }

    // Expose $pdo to controllers and API endpoints (Lecture 10 Slide 10 & 12)
    $pdo = $serverPdo;
} catch (PDOException $e) {
    // Lecture 12 Slide 38: Log technical details privately and show a safe message
    error_log('Database connection error: ' . $e->getMessage());
    http_response_code(500);
    die('Database connection failed. Please make sure MySQL Database is started in XAMPP Control Panel.');
}
