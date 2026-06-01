<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * Модель пользователя
 */
class User {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Регистрация нового пользователя
     */
    public function register(string $login, string $password, string $fullName, string $phone, string $email): bool {
        if ($this->findByLogin($login)) {
            throw new Exception("Пользователь с таким логином уже существует");
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare("
            INSERT INTO users (login, password, full_name, phone, email, role, created_at)
            VALUES (?, ?, ?, ?, ?, 'user', NOW())
        ");
        $stmt->bind_param("sssss", $login, $hashedPassword, $fullName, $phone, $email);

        return $stmt->execute();
    }

    /**
     * Авторизация пользователя
     */
    public function login(string $login, string $password): ?array {
        $user = $this->findByLogin($login);

        if (!$user) {
            return null;
        }

        if (!password_verify($password, $user['password'])) {
            return null;
        }

        return [
            'id'    => $user['id'],
            'login' => $user['login'],
            'full_name' => $user['full_name'],
            'role'  => $user['role'],
        ];
    }

    /**
     * Поиск пользователя по логину
     */
    public function findByLogin(string $login): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE login = ? LIMIT 1");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        return $user ?: null;
    }

    /**
     * Поиск пользователя по ID
     */
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, login, full_name, phone, email, role, created_at FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        return $user ?: null;
    }

    /**
     * Получение всех пользователей (для админа)
     */
    public function getAll(): array {
        $result = $this->db->query("SELECT id, login, full_name, phone, email, role, created_at FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Создание администратора по умолчанию
     */
    public function createDefaultAdmin(): void {
        $existing = $this->findByLogin('Admin');
        if (!$existing) {
            $hashedPassword = password_hash('KorokNET', PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("
                INSERT INTO users (login, password, full_name, phone, email, role, created_at)
                VALUES ('Admin', ?, 'Администратор системы', '-', 'admin@korochki.est', 'admin', NOW())
            ");
            $stmt->bind_param("s", $hashedPassword);
            $stmt->execute();
        }
    }
}
