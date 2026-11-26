<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/Services/AuthService.php';
require_once __DIR__ . '/../app/Controllers/VehicleController.php';
(new AuthService())->requireLogin();
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = (new VehicleController())->handlePublish($_POST, $_FILES);
}
require_once __DIR__ . '/_header.php';
?>
<div class="panel" style="max-width: 640px; margin: 0 auto;">
    <h2 style="margin-bottom: 14px;">Publicar vehículo</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
        <div class="field" style="grid-column: 1 / -1;"><label>Título</label><input type="text" name="title" required></div>
        <div class="field"><label>Marca</label><input type="text" name="brand" required></div>
        <div class="field"><label>Modelo</label><input type="text" name="model" required></div>
        <div class="field"><label>Año</label><input type="number" name="year" value="2023" required></div>
        <div class="field"><label>Precio (USD)</label><input type="number" step="0.01" name="price" required></div>
        <div class="field"><label>Kilometraje</label><input type="number" name="mileage" value="0" required></div>
        <div class="field"><label>Subir foto (JPG, PNG, WEBP · máx. 5 MB)</label><input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"></div>
        <div class="field" style="grid-column: 1 / -1;"><label>O URL externa de imagen (opcional)</label><input type="url" name="image_url" placeholder="https://..."></div>
        <div class="field" style="grid-column: 1 / -1;"><label>Descripción</label><textarea name="description" rows="4" required></textarea></div>
        <div style="grid-column: 1 / -1;"><button type="submit" class="btn btn-primary">Publicar ahora</button></div>
    </form>
</div>
</main></body></html>
