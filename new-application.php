<?php
require_once __DIR__ . '/app/config/Session.php';
require_once __DIR__ . '/app/controllers/ApplicationController.php';

Session::requireAuth();

$controller = new ApplicationController();
$controller->create();

$pageTitle = 'Подать заявку';
require __DIR__ . '/app/views/layouts/header.php';
?>

<div class="container">
    <h1>Подача заявки на обучение</h1>
    
    <?php require __DIR__ . '/app/views/layouts/messages.php'; ?>
    
    <div class="form-container">
        <form method="POST" action="new-application.php" class="application-form">
            <div class="form-group">
                <label for="course_name">Наименование курса</label>
                <input type="text" id="course_name" name="course_name" required 
                       placeholder="Введите название курса">
            </div>
            
            <div class="form-group">
                <label for="start_date">Желаемая дата начала обучения</label>
                <input type="date" id="start_date" name="start_date" required 
                       min="<?= date('Y-m-d') ?>">
            </div>
            
            <div class="form-group">
                <label>Способ оплаты</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="payment_method" value="наличными" required>
                        <span>Наличными</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="payment_method" value="перевод по номеру телефона" required>
                        <span>Перевод по номеру телефона</span>
                    </label>
                </div>
            </div>
            
            <div class="form-actions">
                <a href="applications.php" class="btn btn-secondary">Отмена</a>
                <button type="submit" class="btn btn-primary">Отправить заявку</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/app/views/layouts/footer.php'; ?>
