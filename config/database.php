<?php
// config/database.php - Minimal PDO Connection (Supports Render Env Vars & Local XAMPP)
$dbHost = getenv('DB_HOST');
if ($dbHost !== false && $dbHost !== '') {
    $dbPort = getenv('DB_PORT') ?: '3306';
    $dbName = getenv('DB_NAME') ?: 'agricultural_marketplace';
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
    $dbSsl = strtoupper((string) getenv('DB_SSL'));
    $dsn = "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    if ($dbSsl === 'REQUIRED' || $dbSsl === 'TRUE') {
        $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }
    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
    } catch (Exception $e) {
        die("DB Error: " . $e->getMessage());
    }
} else {
    $sock = '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
    $dsn = file_exists($sock) ? "mysql:unix_socket=$sock;dbname=agricultural_marketplace;charset=utf8mb4" : "mysql:host=127.0.0.1;port=3306;dbname=agricultural_marketplace;charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    } catch (Exception $e) {
        try {
            $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname=agricultural_marketplace;charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        } catch (Exception $ex) { die("DB Error: " . $ex->getMessage()); }
    }
}
