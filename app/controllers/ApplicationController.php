<?php
require_once __DIR__ . '/../config/Session.php';
require_once __DIR__ . '/../models/Application.php';

/**
 * Контроллер заявок
 */
class ApplicationController {
    private Application $appModel;

    public function __construct() {
        $this->appModel = new Application();
    }

    /**
     * Создание заявки
     */
    public function create(): void {
        Session::requireAuth();
        Session::start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $courseName     = trim($_POST['course_name'] ?? '');
            $startDate      = $_POST['start_date'] ?? '';
            $paymentMethod  = $_POST['payment_method'] ?? '';

            $errors = [];

            if (empty($courseName)) {
                $errors[] = 'Укажите наименование курса';
            }
            if (empty($startDate)) {
                $errors[] = 'Укажите желаемую дату начала обучения';
            }
            if (!in_array($paymentMethod, ['наличными', 'перевод по номеру телефона'], true)) {
                $errors[] = 'Выберите способ оплаты';
            }

            if (empty($errors)) {
                $userId = Session::get('user_id');
                $this->appModel->create($userId, $courseName, $startDate, $paymentMethod);
                Session::set('success', 'Заявка успешно отправлена на рассмотрение!');
                header('Location: applications.php');
                exit;
            }

            Session::set('errors', $errors);
            header('Location: new-application.php');
            exit;
        }
    }

    /**
     * Получение заявок текущего пользователя
     */
    public function getUserApplications(): array {
        Session::requireAuth();
        $userId = Session::get('user_id');
        return $this->appModel->getByUserId($userId);
    }

    /**
     * Получение всех заявок (для админа)
     */
    public function getAllApplications(): array {
        Session::requireAdmin();
        return $this->appModel->getAll();
    }

    /**
     * Обновление статуса заявки (для админа)
     */
    public function updateStatus(): void {
        Session::requireAdmin();
        Session::start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = (int)($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';

            try {
                $this->appModel->updateStatus($id, $status);
                Session::set('success', 'Статус заявки обновлен');
            } catch (Exception $e) {
                Session::set('errors', [$e->getMessage()]);
            }

            header('Location: admin.php');
            exit;
        }
    }

    /**
     * Добавление отзыва
     */
    public function addReview(): void {
        Session::requireAuth();
        Session::start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = (int)($_POST['id'] ?? 0);
            $review = trim($_POST['review'] ?? '');

            if (!empty($review)) {
                $this->appModel->addReview($id, $review);
                Session::set('success', 'Отзыв добавлен');
            }

            header('Location: applications.php');
            exit;
        }
    }
}
