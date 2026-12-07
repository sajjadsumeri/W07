<?php
// header.php — الهيدر المشترك لكل الصفحات
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'مهرجان ميسان التقني'; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <a href="index.php">الصفحة الرئيسية</a>
            <a href="register.php">صفحة التسجيل</a>
            <a href="workshops.php">الورشات</a>
            <a href="/w07/registrations/list.php">التسجيلات</a>
        </nav>
    </header>
