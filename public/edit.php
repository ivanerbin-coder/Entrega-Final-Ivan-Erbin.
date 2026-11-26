<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/Services/AuthService.php';
require_once __DIR__ . '/../app/Controllers/VehicleController.php';
$uid = (new AuthService())->requireLogin();
$controller = new VehicleController();
$id = (int) ($_GET['id'] ?? 0);
$vehicle = $controller->detail($id);
if ((int) $vehicle['user_id'] !== $uid) {
    http_response_code(403);
    exit('Acceso denegado.');
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = $controller->handleEdit($id, $_POST, $_FILES);
}
require_once __DIR__ . '/_header.php';
?>
<div class="panel" style="max-width: 640px; margin: 0 auto;">
    <h2 style="margin-bottom: 14px;">Editar publicación</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
        <div class="field" style="grid-column: 1 / -1;"><label>Título</label><input type="text" name="title" value="<?= e($vehicle['title']) ?>" required></div>
        <div class="field"><label>Marca</label><input type="text" name="brand" value="<?= e($vehicle['brand']) ?>" required></div>
        <div class="field"><label>Modelo</label><input type="text" name="model" value="<?= e($vehicle['model']) ?>" required></div>
        <div class="field"><label>Año</label><input type="number" name="year" value="<?= (int) $vehicle['year'] ?>" required></div>
        <div class="field"><label>Precio (USD)</label><input type="number" step="0.01" name="price" value="<?= e((string) $vehicle['price']) ?>" required></div>
        <div class="field"><label>Kilometraje</label><input type="number" name="mileage" value="<?= (int) $vehicle['mileage'] ?>" required></div>
        <div class="field"><label>Nueva foto local (opcional)</label><input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"></div>
        <div class="field" style="grid-column: 1 / -1;"><label>URL de imagen</label><input type="url" name="image_url" value="<?= e($vehicle['image_url']) ?>"></div>
        <div class="field" style="grid-column: 1 / -1;"><label>Descripción</label><textarea name="description" rows="4" required><?= e($vehicle['description']) ?></textarea></div>
        <div style="grid-column: 1 / -1;"><button type="submit" class="btn btn-primary">Guardar cambios</button></div>
    </form>
</div>
</main></body></html>
