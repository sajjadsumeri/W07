CREATE DATABASE IF NOT EXISTS maysan_festival
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE maysan_festival;

CREATE TABLE IF NOT EXISTS workshops (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    capacity    SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS registrations (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    workshop_id  INT UNSIGNED NOT NULL,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_registrations_workshop
        FOREIGN KEY (workshop_id)
        REFERENCES workshops(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    -- قاعدة العمل: لا يمكن تسجيل نفس البريد مرتين بنفس الورشة
    CONSTRAINT uq_workshop_email UNIQUE (workshop_id, email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- بيانات تجريبية
INSERT INTO workshops (title, description, capacity) VALUES
('تطوير الويب',        'ورشة عن HTML و CSS و JavaScript و PHP.', 30),
('تطوير التطبيقات',    'ورشة عن بناء تطبيقات الموبايل.',         25),
('الذكاء الاصطناعي',   'مقدمة في تعلم الآلة والشبكات العصبية.',  20);

INSERT INTO registrations (workshop_id, name, email) VALUES
(1, 'علي حسن',    'ali@example.com'),
(1, 'سارة محمد',  'sara@example.com'),
(2, 'حسين كريم',  'hussein@example.com'),
(2, 'زينب أحمد',  'zainab@example.com'),
(3, 'محمد جاسم',  'mohammed@example.com');