<?php
declare(strict_types=1);

/*
 * Update these values for your local MySQL setup.
 * XAMPP defaults are usually host=localhost, user=root, password="".
 */
$dbHost = 'localhost';
$dbName = 'raw_php_todo';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Log details on the server; do not expose database credentials/errors to visitors.
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check config/db.php and MySQL.');
}
