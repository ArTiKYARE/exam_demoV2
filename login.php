<?php
require_once __DIR__ . '/app/config/Session.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

Session::requireGuest();

$auth = new AuthController();
$auth->login();

$pageTitle = 'Авторизация';
require __DIR__ . '/app/views/layouts/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Вход в систему</h2>
        
        <?php require __DIR__ . '/app/views/layouts/messages.php'; ?>
        
        <form method="POST" action="login.php" class="auth-form">
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" required 
                       placeholder="Введите логин">
            </div>
            
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Введите пароль">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Войти</button>
        </form>
        
        <p class="auth-link">
            Еще не зарегистрированы? <a href="register.php">Регистрация</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/app/views/layouts/footer.php'; ?>
