<?php

// config/db.php
// اتصال PDO بقاعدة البيانات — إعدادات وهمية

<?php
// config/db.php — اتصال PDO بقاعدة البيانات

// تعريف BASE_URL لاستخدامه في header.php و footer.php
defined('BASE_URL') || define('BASE_URL', '/w07');
$dbHost    = 'localhost';
$dbName    = 'maysan_festival';
$dbUser    = 'root';
$dbPass    = '';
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
// إعدادات الاتصال (وهمية — عدّلها على سيرفرك الحقيقي)
$dbHost = 'localhost';
$dbName = 'maysan_festival';
$dbUser = 'root';
$dbPass = ''; 
$dbCharset = 'utf8mb4';

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset";

$options = [
    // إظهار الأخطاء كاستثناءات (أسهل للتصحيح)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // جلب النتائج كمصفوفات ترابطية افتراضياً
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // تعطيل المحاكاة — نستخدم معاملات محضرة حقيقية
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    // لا تكشف تفاصيل حساسة للمستخدم
    // سجّل الخطأ بالخادم فقط واعرض رسالة عامة
    error_log('DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('تعذر الاتصال بقاعدة البيانات. حاول لاحقاً.');
}
