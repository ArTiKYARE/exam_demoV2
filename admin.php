<?php
require_once __DIR__ . '/app/config/Session.php';
require_once __DIR__ . '/app/controllers/ApplicationController.php';

Session::requireAdmin();

$controller = new ApplicationController();
$controller->updateStatus();

$applications = $controller->getAllApplications();

$pageTitle = 'Панель администратора';
require __DIR__ . '/app/views/layouts/header.php';
?>

<div class="container">
    <h1>Панель администратора</h1>
    <p class="subtitle">Управление заявками пользователей</p>
    
    <?php require __DIR__ . '/app/views/layouts/messages.php'; ?>
    
    <?php if (empty($applications)): ?>
        <div class="empty-state">
            <p>Пока нет заявок от пользователей.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Контакты</th>
                        <th>Курс</th>
                        <th>Дата начала</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Дата подачи</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?= $app['id'] ?></td>
                            <td><?= htmlspecialchars($app['full_name']) ?></td>
                            <td>
                                <small><?= htmlspecialchars($app['phone']) ?></small><br>
                                <small><?= htmlspecialchars($app['email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($app['course_name']) ?></td>
                            <td><?= date('d.m.Y', strtotime($app['start_date'])) ?></td>
                            <td><?= htmlspecialchars($app['payment_method']) ?></td>
                            <td>
                                <span class="badge badge-<?= $app['status'] === 'Новая' ? 'new' : ($app['status'] === 'Идет обучение' ? 'progress' : 'completed') ?>">
                                    <?= htmlspecialchars($app['status']) ?>
                                </span>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($app['created_at'])) ?></td>
                            <td>
                                <form method="POST" action="admin.php" class="status-form">
                                    <input type="hidden" name="id" value="<?= $app['id'] ?>">
                                    <select name="status" class="form-select">
                                        <option value="Новая" <?= $app['status'] === 'Новая' ? 'selected' : '' ?>>Новая</option>
                                        <option value="Идет обучение" <?= $app['status'] === 'Идет обучение' ? 'selected' : '' ?>>Идет обучение</option>
                                        <option value="Обучение завершено" <?= $app['status'] === 'Обучение завершено' ? 'selected' : '' ?>>Обучение завершено</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">OK</button>
                                </form>
                            </td>
                        </tr>
                        <?php if (!empty($app['review'])): ?>
                            <tr class="review-row">
                                <td colspan="9">
                                    <strong>Отзыв:</strong> <?= nl2br(htmlspecialchars($app['review'])) ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/app/views/layouts/footer.php'; ?>
