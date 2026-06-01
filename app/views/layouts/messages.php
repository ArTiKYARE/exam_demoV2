<?php
require_once __DIR__ . '/../../config/Session.php';
Session::start();

$errors  = Session::get('errors', []);
$success = Session::get('success');
Session::remove('errors');
Session::remove('success');
$old     = Session::get('old', []);
Session::remove('old');
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success">
        <p><?= htmlspecialchars($success) ?></p>
    </div>
<?php endif; ?>
