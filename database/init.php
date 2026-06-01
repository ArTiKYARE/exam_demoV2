<?php
/**
 * Скрипт инициализации базы данных
 * Запустите через браузер: http://ваш-сайт/database/init.php
 * Удалите файл после успешной инициализации!
 */

require_once __DIR__ . '/../app/config/Database.php';

$db = Database::getConnection();

echo "<h2>Инициализация базы данных</h2>";
echo "<pre>";

// Таблица users
$db->query("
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "[OK] Таблица `users` создана\n";

// Таблица applications
$db->query("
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "[OK] Таблица `applications` создана\n";

// Создание администратора
$stmt = $db->prepare("SELECT id FROM users WHERE login = 'Admin' LIMIT 1");
$stmt->execute();
$result = $stmt->get_result();

if (!$result->fetch_assoc()) {
    $hashedPassword = password_hash('KorokNET', PASSWORD_BCRYPT);
    $stmt = $db->prepare("
        INSERT INTO users (login, password, full_name, phone, email, role, created_at)
        VALUES ('Admin', ?, 'Администратор системы', '-', 'admin@korochki.est', 'admin', NOW())
    ");
    $stmt->bind_param("s", $hashedPassword);
    $stmt->execute();
    echo "[OK] Администратор создан (логин: Admin, пароль: KorokNET)\n";
} else {
    echo "[INFO] Администратор уже существует\n";
}

echo "\n=== Инициализация завершена успешно! ===\n";
echo "ВАЖНО: Удалите файл database/init.php!\n";

echo "</pre>";
