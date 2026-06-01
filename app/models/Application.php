<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * Модель заявки на обучение
 */
class Application {
    private $db;

    // Статусы заявок
    public const STATUS_NEW       = 'Новая';
    public const STATUS_PROGRESS  = 'Идет обучение';
    public const STATUS_COMPLETED = 'Обучение завершено';

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Создание новой заявки
     */
    public function create(int $userId, string $courseName, string $startDate, string $paymentMethod): bool {
        $stmt = $this->db->prepare("
            INSERT INTO applications (user_id, course_name, start_date, payment_method, status, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $status = self::STATUS_NEW;
        $stmt->bind_param("issss", $userId, $courseName, $startDate, $paymentMethod, $status);

        return $stmt->execute();
    }

    /**
     * Получение всех заявок пользователя
     */
    public function getByUserId(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT a.*, u.full_name 
            FROM applications a
            JOIN users u ON a.user_id = u.id
            WHERE a.user_id = ?
            ORDER BY a.created_at DESC
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Получение всех заявок (для администратора)
     */
    public function getAll(): array {
        $result = $this->db->query("
            SELECT a.*, u.full_name, u.phone, u.email
            FROM applications a
            JOIN users u ON a.user_id = u.id
            ORDER BY a.created_at DESC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Получение заявки по ID
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT a.*, u.full_name, u.phone, u.email
            FROM applications a
            JOIN users u ON a.user_id = u.id
            WHERE a.id = ?
            LIMIT 1
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $app = $result->fetch_assoc();
        return $app ?: null;
    }

    /**
     * Обновление статуса заявки
     */
    public function updateStatus(int $id, string $status): bool {
        $allowedStatuses = [self::STATUS_NEW, self::STATUS_PROGRESS, self::STATUS_COMPLETED];
        if (!in_array($status, $allowedStatuses, true)) {
            throw new Exception("Недопустимый статус");
        }

        $stmt = $this->db->prepare("
            UPDATE applications SET status = ? WHERE id = ?
        ");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    /**
     * Добавление отзыва к заявке
     */
    public function addReview(int $id, string $review): bool {
        $stmt = $this->db->prepare("
            UPDATE applications SET review = ? WHERE id = ?
        ");
        $stmt->bind_param("si", $review, $id);
        return $stmt->execute();
    }
}
