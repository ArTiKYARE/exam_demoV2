<?php
/**
 * Класс подключения к базе данных (Singleton)
 */
class Database {
    private static $instance = null;
    
    private const HOST = 'localhost';
    private const DB_NAME = 'exam_demo';
    private const USER = 'root';
    private const PASS = '';          // Укажите пароль от MySQL
    private const CHARSET = 'utf8mb4';

    public static function getConnection() {
        if (self::$instance === null) {
            self::$instance = new mysqli(self::HOST, self::USER, self::PASS, self::DB_NAME);
            if (self::$instance->connect_error) {
                die("Ошибка подключения к БД: " . self::$instance->connect_error);
            }
            self::$instance->set_charset(self::CHARSET);
        }
        return self::$instance;
    }

    private function __clone() {}
    public function __wakeup() {}
}
