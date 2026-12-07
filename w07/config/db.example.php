<?php
// =========================================================
// config/db.example.php
// انسخ هذا الملف إلى db.php وعدّل القيم
// =========================================================

$dbHost    = 'localhost';
$dbName    = 'maysan_festival';
$dbUser    = 'root';
$dbPass    = '';   // غيّرها محلياً
$dbCharset = 'utf8mb4';

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('تعذر الاتصال بقاعدة البيانات. حاول لاحقاً.');
}