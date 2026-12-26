<?php
// PDO connection to XAMPP MySQL (import sql/localnest.sql in phpMyAdmin first)

$dsn  = 'mysql:host=localhost;dbname=localnest_db;charset=utf8mb4';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Database connection failed. Import sql/localnest.sql in phpMyAdmin and ensure MySQL is running.');
}
