<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Controllers/VehicleController.php';
require_once __DIR__ . '/_header.php';

$controller = new VehicleController();
$id = (int) ($_GET['id'] ?? 0);

try {
    $vehicle = $controller->detail($id);
} catch (Throwable $e) {
    echo '<div class="alert alert-error">' . e($e->getMessage()) . '</div>';
    echo '</main></body></html>';
    exit;
}

$isOwner = ($currentUserId !== null && $currentUserId === (int) $vehicle['user_id']);
$deposit = round((float) $vehicle['price'] * 0.10, 2);
?>

<?php if (!empty($_GET['created'])): ?>
    <div class="alert alert-success">Vehículo publicado con éxito.</div>
<?php endif; ?>
<?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert-success">Publicación actualizada.</div>
<?php endif; ?>
<?php if (!empty($_GET['order_id'])): ?>
    <div class="alert alert-success">Operación registrada con éxito (Orden #<?= (int) $_GET['order_id'] ?>).</div>
<?php endif; ?>

<div class="panel" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
    <div>
        <img src="<?= e($vehicle['image_url']) ?>" alt="<?= e($vehicle['title']) ?>" style="width: 100%; border-radius: 8px; max-height: 360px; object-fit: cover;">
    </div>
    <div style="display: flex; flex-direction: column; gap: 12px;">
        <span class="badge badge-<?= e($vehicle['status']) ?>"><?= e($vehicle['status']) ?></span>
        <h1><?= e($vehicle['title']) ?></h1>
        <div class="price">USD <?= number_format((float) $vehicle['price'], 2, ',', '.') ?></div>
        <div class="meta">
            <strong>Marca:</strong> <?= e($vehicle['brand']) ?> |
            <strong>Modelo:</strong> <?= e($vehicle['model']) ?> |
            <strong>Año:</strong> <?= (int) $vehicle['year'] ?> |
            <strong>Kilometraje:</strong> <?= number_format((int) $vehicle['mileage'], 0, ',', '.') ?> km
        </div>
        <p><?= nl2br(e($vehicle['description'])) ?></p>
        <div class="meta"><strong>Vendedor:</strong> <?= e($vehicle['seller_name']) ?></div>

        <?php if ($isOwner): ?>
            <div style="display: flex; gap: 10px; margin-top: 10px;">
                <a href="edit.php?id=<?= (int) $vehicle['id'] ?>" class="btn btn-primary">Editar publicación</a>
                <a href="delete.php?id=<?= (int) $vehicle['id'] ?>" class="btn btn-danger" data-confirm-delete="1">Eliminar</a>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                <a href="chat.php?vehicle_id=<?= (int) $vehicle['id'] ?>&other_id=<?= (int) $vehicle['user_id'] ?>" class="btn btn-outline">
                    Chatear con el vendedor
                </a>

                <?php if ($vehicle['status'] === 'disponible'): ?>
                    <form method="POST" action="reserve.php" style="display: inline;">
                        <input type="hidden" name="vehicle_id" value="<?= (int) $vehicle['id'] ?>">
                        <input type="hidden" name="order_type" value="reserva">
                        <button type="submit" class="btn btn-dark">
                            Reservar (10%: USD <?= number_format($deposit, 0, ',', '.') ?>)
                        </button>
                    </form>

                    <form method="POST" action="reserve.php" style="display: inline;">
                        <input type="hidden" name="vehicle_id" value="<?= (int) $vehicle['id'] ?>">
                        <input type="hidden" name="order_type" value="compra">
                        <button type="submit" class="btn btn-primary">Comprar vehículo</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</main>
<script src="assets/js/app.js"></script>
</body>
</html>
