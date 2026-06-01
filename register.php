<?php
require_once __DIR__ . '/app/config/Session.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

Session::requireGuest();

$auth = new AuthController();
$auth->register();

$pageTitle = 'Регистрация';
require __DIR__ . '/app/views/layouts/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Регистрация</h2>
        
        <?php require __DIR__ . '/app/views/layouts/messages.php'; ?>
        
        <form method="POST" action="register.php" class="auth-form" id="registerForm">
            <div class="form-group">
                <label for="login">Логин <span class="hint">(латиница и цифры, мин. 6 символов)</span></label>
                <input type="text" id="login" name="login" required 
                       value="<?= htmlspecialchars($old['login'] ?? '') ?>"
                       placeholder="ivanov2024">
            </div>
            
            <div class="form-group">
                <label for="password">Пароль <span class="hint">(мин. 8 символов)</span></label>
                <input type="password" id="password" name="password" required 
                       placeholder="••••••••">
            </div>
            
            <div class="form-group">
                <label for="full_name">ФИО <span class="hint">(только кириллица)</span></label>
                <input type="text" id="full_name" name="full_name" required 
                       value="<?= htmlspecialchars($old['full_name'] ?? '') ?>"
                       placeholder="Иванов Иван Иванович">
            </div>
            
            <div class="form-group">
                <label for="phone">Телефон <span class="hint">(8(XXX)XXX-XX-XX)</span></label>
                <input type="text" id="phone" name="phone" required 
                       value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                       placeholder="8(999)123-45-67">
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required 
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                       placeholder="example@mail.ru">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Создать пользователя</button>
        </form>
        
        <p class="auth-link">
            Уже есть аккаунт? <a href="login.php">Войти</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/app/views/layouts/footer.php'; ?>
