<?php
$pageTitle = 'Страница не найдена';
require __DIR__ . '/../layouts/header.php';
?>

<div class="container" style="text-align: center; padding: 80px 20px;">
    <h1 style="font-size: 6rem; color: var(--primary); margin-bottom: 10px;">404</h1>
    <h2 style="margin-bottom: 16px;">Страница не найдена</h2>
    <p style="color: var(--text-muted); margin-bottom: 30px;">
        Запрашиваемая страница не существует или была удалена.
    </p>
    <a href="index.php" class="btn btn-primary">Вернуться на главную</a>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
