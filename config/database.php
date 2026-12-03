<?php
// config/database.php - Minimal PDO Connection
$sock = '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$dsn = file_exists($sock) ? "mysql:unix_socket=$sock;dbname=agricultural_marketplace;charset=utf8mb4" : "mysql:host=127.0.0.1;port=3306;dbname=agricultural_marketplace;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (Exception $e) {
    try {
        $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname=agricultural_marketplace;charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    } catch (Exception $ex) { die("DB Error: " . $ex->getMessage()); }
}
