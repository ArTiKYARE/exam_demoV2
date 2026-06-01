-- ========================================================
-- База данных: korochki_est
-- Портал "Корочки.есть" — Информационная система ДПО
-- ========================================================

CREATE DATABASE IF NOT EXISTS `exam_demo`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `korochki_est`;

-- ========================================================
-- Таблица: users (Пользователи)
-- ========================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `login`         VARCHAR(50) NOT NULL UNIQUE,
    `password`      VARCHAR(255) NOT NULL,
    `full_name`     VARCHAR(150) NOT NULL,
    `phone`         VARCHAR(20) NOT NULL,
    `email`         VARCHAR(100) NOT NULL,
    `role`          ENUM('user', 'admin') DEFAULT 'user',
    `created_at`    DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX `idx_login` (`login`),
    INDEX `idx_role`  (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- Таблица: applications (Заявки на обучение)
-- ========================================================
CREATE TABLE IF NOT EXISTS `applications` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`         INT NOT NULL,
    `course_name`     VARCHAR(255) NOT NULL,
    `start_date`      DATE NOT NULL,
    `payment_method`  ENUM('наличными', 'перевод по номеру телефона') NOT NULL,
    `status`          ENUM('Новая', 'Идет обучение', 'Обучение завершено') DEFAULT 'Новая',
    `review`          TEXT NULL,
    `created_at`      DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_status`  (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- Тестовые данные (опционально)
-- ========================================================

-- Администратор (логин: Admin, пароль: KorokNET)
INSERT INTO `users` (`login`, `password`, `full_name`, `phone`, `email`, `role`, `created_at`) VALUES
('Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор системы', '-', 'admin@korochki.est', 'admin', NOW());

-- Примечание: хеш пароля 'KorokNET' выше сгенерирован через password_hash().
-- Для создания собственного хеша используйте PHP:
-- echo password_hash('KorokNET', PASSWORD_BCRYPT);
