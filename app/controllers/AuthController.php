<?php
require_once __DIR__ . '/../config/Session.php';
require_once __DIR__ . '/../models/User.php';

/**
 * Контроллер аутентификации
 */
class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Обработка регистрации
     */
    public function register(): void {
        Session::start();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login    = trim($_POST['login'] ?? '');
            $password = $_POST['password'] ?? '';
            $fullName = trim($_POST['full_name'] ?? '');
            $phone    = trim($_POST['phone'] ?? '');
            $email    = trim($_POST['email'] ?? '');

            $errors = $this->validateRegistration($login, $password, $fullName, $phone, $email);

            if (empty($errors)) {
                try {
                    $this->userModel->register($login, $password, $fullName, $phone, $email);
                    Session::set('success', 'Регистрация прошла успешно! Теперь вы можете войти.');
                    header('Location: login.php');
                    exit;
                } catch (Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }

            Session::set('errors', $errors);
            Session::set('old', $_POST);
            header('Location: register.php');
            exit;
        }
    }

    /**
     * Обработка авторизации
     */
    public function login(): void {
        Session::start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login    = trim($_POST['login'] ?? '');
            $password = $_POST['password'] ?? '';

            $errors = [];

            if (empty($login)) {
                $errors[] = 'Введите логин';
            }
            if (empty($password)) {
                $errors[] = 'Введите пароль';
            }

            if (empty($errors)) {
                $user = $this->userModel->login($login, $password);

                if ($user) {
                    Session::set('user_id', $user['id']);
                    Session::set('user_login', $user['login']);
                    Session::set('user_name', $user['full_name']);
                    Session::set('user_role', $user['role']);

                    if ($user['role'] === 'admin') {
                        header('Location: admin.php');
                    } else {
                        header('Location: applications.php');
                    }
                    exit;
                } else {
                    $errors[] = 'Неверный логин или пароль';
                }
            }

            Session::set('errors', $errors);
            header('Location: login.php');
            exit;
        }
    }

    /**
     * Выход из системы
     */
    public function logout(): void {
        Session::destroy();
        header('Location: login.php');
        exit;
    }

    /**
     * Валидация данных регистрации
     */
    private function validateRegistration(string $login, string $password, string $fullName, string $phone, string $email): array {
        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
            $errors[] = 'Логин должен содержать минимум 6 символов (латиница и цифры)';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен содержать минимум 8 символов';
        }

        if (!preg_match('/^[А-Яа-яЁё\s]+$/u', $fullName)) {
            $errors[] = 'ФИО должно содержать только кириллицу и пробелы';
        }

        if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
            $errors[] = 'Телефон должен быть в формате: 8(XXX)XXX-XX-XX';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Введите корректный адрес электронной почты';
        }

        return $errors;
    }
}
