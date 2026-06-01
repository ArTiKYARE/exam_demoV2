<?php
require_once __DIR__ . '/app/config/Session.php';
Session::start();

if (Session::isLoggedIn()) {
    if (Session::isAdmin()) {
        header('Location: admin.php');
    } else {
        header('Location: applications.php');
    }
    exit;
}

$pageTitle = 'Главная';
require __DIR__ . '/app/views/layouts/header.php';
?>

<div class="hero">
    <div class="container">
        <h1>Портал «Корочки.есть»</h1>
        <p class="hero-description">
            Информационная система для записи на онлайн-курсы дополнительного профессионального образования.
            Создайте заявку на обучение по программе ДПО — выберите курс, удобную дату и способ оплаты.
        </p>
        <div class="hero-actions">
            <a href="register.php" class="btn btn-primary btn-lg">Зарегистрироваться</a>
            <a href="login.php" class="btn btn-outline btn-lg">Войти</a>
        </div>
    </div>
</div>

<div class="features container">
    <div class="feature-card">
        <h3>Курсы ДПО</h3>
        <p>Широкий выбор программ дополнительного профессионального образования для повышения квалификации.</p>
    </div>
    <div class="feature-card">
        <h3>Онлайн-заявки</h3>
        <p>Подайте заявку на обучение в несколько кликов — укажите курс, дату и способ оплаты.</p>
    </div>
    <div class="feature-card">
        <h3>Отслеживание статуса</h3>
        <p>Следите за статусом вашей заявки в личном кабинете: от подачи до завершения обучения.</p>
    </div>
</div>

<?php require __DIR__ . '/app/views/layouts/footer.php'; ?>
