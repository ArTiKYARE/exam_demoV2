<?php
require_once __DIR__ . '/../../config/Session.php';
Session::start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Корочки.есть') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo">Корочки.есть</a>
        <div class="nav-links">
            <?php if (Session::isLoggedIn()): ?>
                <?php if (Session::isAdmin()): ?>
                    <a href="admin.php">Панель администратора</a>
                <?php else: ?>
                    <a href="applications.php">Мои заявки</a>
                    <a href="new-application.php">Подать заявку</a>
                <?php endif; ?>
                <span class="user-name"><?= htmlspecialchars(Session::get('user_name')) ?></span>
                <a href="logout.php" class="btn btn-secondary">Выход</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php" class="btn btn-primary">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="main-content">
