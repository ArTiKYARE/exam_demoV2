<?php
/**
 * Управление сессиями пользователей
 */
class Session {
    
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $key, $value): void {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function destroy(): void {
        self::start();
        session_destroy();
        $_SESSION = [];
    }

    public static function isLoggedIn(): bool {
        return self::has('user_id');
    }

    public static function isAdmin(): bool {
        return self::has('user_role') && self::get('user_role') === 'admin';
    }

    public static function requireAuth(): void {
        if (!self::isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function requireAdmin(): void {
        self::requireAuth();
        if (!self::isAdmin()) {
            header('Location: applications.php');
            exit;
        }
    }

    public static function requireGuest(): void {
        if (self::isLoggedIn()) {
            if (self::isAdmin()) {
                header('Location: admin.php');
            } else {
                header('Location: applications.php');
            }
            exit;
        }
    }
}
