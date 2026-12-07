# W07 — CRUD للتسجيلات (PDO + MySQL)

## الميزات
- قائمة تسجيلات مع اسم الورشة (JOIN)
- إضافة تسجيل (تحقق كامل من الخادم)
- تعديل تسجيل
- حذف عبر POST فقط + تأكيد JavaScript
- حماية من SQL Injection (Prepared Statements)
- ترميز العرض (htmlspecialchars) — لا XSS

## المتطلبات
- PHP 8+
- MySQL 5.7+ / MariaDB 10.4+
- Apache (XAMPP / Laragon)

## خطوات التشغيل
1. ثبّت XAMPP وشغّل Apache و MySQL.
2. انسخ المجلد إلى `C:\xampp\htdocs\W07`.
3. أنشئ القاعدة:
   ```bash
   mysql -u root -p < sql/schema.sql