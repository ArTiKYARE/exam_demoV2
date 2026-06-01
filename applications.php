<?php
require_once __DIR__ . '/app/config/Session.php';
require_once __DIR__ . '/app/controllers/ApplicationController.php';

Session::requireAuth();

$controller = new ApplicationController();
$controller->addReview();

$applications = $controller->getUserApplications();

$pageTitle = 'Мои заявки';
require __DIR__ . '/app/views/layouts/header.php';
?>

<div class="container">
    <h1>Мои заявки</h1>
    
    <?php require __DIR__ . '/app/views/layouts/messages.php'; ?>
    
    <div class="actions-bar">
        <a href="new-application.php" class="btn btn-primary">+ Подать новую заявку</a>
    </div>
    
    <?php if (empty($applications)): ?>
        <div class="empty-state">
            <p>У вас пока нет заявок.</p>
            <a href="new-application.php" class="btn btn-primary">Подать заявку</a>
        </div>
    <?php else: ?>
        <div class="applications-list">
            <?php foreach ($applications as $app): ?>
                <div class="application-card status-<?= $app['status'] === 'Новая' ? 'new' : ($app['status'] === 'Идет обучение' ? 'progress' : 'completed') ?>">
                    <div class="application-header">
                        <h3><?= htmlspecialchars($app['course_name']) ?></h3>
                        <span class="badge badge-<?= $app['status'] === 'Новая' ? 'new' : ($app['status'] === 'Идет обучение' ? 'progress' : 'completed') ?>">
                            <?= htmlspecialchars($app['status']) ?>
                        </span>
                    </div>
                    <div class="application-body">
                        <p><strong>Дата начала:</strong> <?= date('d.m.Y', strtotime($app['start_date'])) ?></p>
                        <p><strong>Способ оплаты:</strong> <?= htmlspecialchars($app['payment_method']) ?></p>
                        <p><strong>Дата подачи:</strong> <?= date('d.m.Y H:i', strtotime($app['created_at'])) ?></p>
                    </div>
                    
                    <?php if ($app['status'] === 'Обучение завершено'): ?>
                        <div class="review-section">
                            <?php if (!empty($app['review'])): ?>
                                <p class="review-text"><strong>Ваш отзыв:</strong> <?= nl2br(htmlspecialchars($app['review'])) ?></p>
                            <?php else: ?>
                                <form method="POST" action="applications.php" class="review-form">
                                    <input type="hidden" name="id" value="<?= $app['id'] ?>">
                                    <div class="form-group">
                                        <label>Оставьте отзыв о качестве образовательных услуг</label>
                                        <textarea name="review" rows="3" required placeholder="Напишите ваш отзыв..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-secondary btn-sm">Отправить отзыв</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/app/views/layouts/footer.php'; ?>
