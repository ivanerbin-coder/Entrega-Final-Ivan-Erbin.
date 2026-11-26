<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/Controllers/AuthController.php';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = (new AuthController())->handleLogin($_POST);
}
require_once __DIR__ . '/_header.php';
?>
<div class="panel" style="max-width: 420px; margin: 24px auto;">
    <h2 style="margin-bottom: 14px;">Iniciar sesión en AutoMach</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" style="display: flex; flex-direction: column; gap: 12px;">
        <div class="field"><label>Correo electrónico</label><input type="email" name="email" required></div>
        <div class="field"><label>Contraseña</label><input type="password" name="password" required></div>
        <button type="submit" class="btn btn-primary">Ingresar</button>
    </form>
</div>
</main></body></html>
