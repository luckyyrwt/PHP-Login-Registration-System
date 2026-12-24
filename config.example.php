<?php
declare(strict_types=1);

$host = 'localhost';
$db   = 'php_auth';
$user = 'phpuser';
$pass = 'YOUR_MYSQL_PASSWORD';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        $options
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed.');
}
