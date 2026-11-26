<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Controllers/VehicleController.php';
require_once __DIR__ . '/_header.php';

$controller = new VehicleController();
$data = $controller->catalog($_GET);
$vehicles = $data['items'];
$brands = $data['brands'];
$filters = $data['filters'];
$pagination = $data['pagination'];

function pageUrl(int $targetPage, array $filters): string
{
    $params = array_filter(array_merge($filters, ['page' => $targetPage]), static fn($v) => $v !== null && $v !== '');
    return 'index.php?' . http_build_query($params);
}
?>

<?php if (!empty($_GET['deleted'])): ?>
    <div class="alert alert-success">Publicación eliminada correctamente.</div>
<?php endif; ?>

<form id="filterForm" method="GET" action="index.php" class="filter-bar">
    <div class="field">
        <label for="q">Buscar</label>
        <input type="text" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Ej. Corolla, Ranger...">
    </div>
    <div class="field">
        <label for="brand">Marca</label>
        <select id="brand" name="brand">
            <option value="">Todas</option>
            <?php foreach ($brands as $brand): ?>
                <option value="<?= e((string) $brand) ?>" <?= $filters['brand'] === $brand ? 'selected' : '' ?>>
                    <?= e((string) $brand) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="year_min">Año desde</label>
        <input type="number" id="year_min" name="year_min" value="<?= e((string) ($filters['year_min'] ?? '')) ?>" placeholder="2015">
    </div>
    <div class="field">
        <label for="year_max">Año hasta</label>
        <input type="number" id="year_max" name="year_max" value="<?= e((string) ($filters['year_max'] ?? '')) ?>" placeholder="2026">
    </div>
    <div class="field">
        <label for="price_min">Precio mín. (USD)</label>
        <input type="number" step="100" id="price_min" name="price_min" value="<?= e((string) ($filters['price_min'] ?? '')) ?>" placeholder="10000">
    </div>
    <div class="field">
        <label for="price_max">Precio máx. (USD)</label>
        <input type="number" step="100" id="price_max" name="price_max" value="<?= e((string) ($filters['price_max'] ?? '')) ?>" placeholder="40000">
    </div>
    <div class="field" style="justify-content: flex-end;">
        <button type="submit" class="btn btn-primary">Filtrar</button>
    </div>
</form>

<div class="meta" style="margin-bottom: 12px;">
    Mostrando <?= count($vehicles) ?> de <?= (int) $pagination['totalItems'] ?> vehículos (Página <?= (int) $pagination['page'] ?> de <?= (int) $pagination['totalPages'] ?>)
</div>

<div class="grid-cards">
    <?php if (empty($vehicles)): ?>
        <div class="panel">No se encontraron vehículos con los filtros seleccionados.</div>
    <?php else: ?>
        <?php foreach ($vehicles as $v): ?>
            <article class="card">
                <img src="<?= e($v['image_url']) ?>" alt="<?= e($v['title']) ?>">
                <div class="card-body">
                    <span class="badge badge-<?= e($v['status']) ?>"><?= e($v['status']) ?></span>
                    <div class="price">USD <?= number_format((float) $v['price'], 0, ',', '.') ?></div>
                    <h3><a href="vehicle.php?id=<?= (int) $v['id'] ?>"><?= e($v['title']) ?></a></h3>
                    <div class="meta"><?= e($v['brand']) ?> · <?= e($v['model']) ?> · <?= (int) $v['year'] ?></div>
                    <div class="meta"><?= number_format((int) $v['mileage'], 0, ',', '.') ?> km · Vendedor: <?= e($v['seller_name']) ?></div>
                    <div style="margin-top: auto; padding-top: 8px;">
                        <a href="vehicle.php?id=<?= (int) $v['id'] ?>" class="btn btn-outline" style="width: 100%;">Ver detalle</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if ($pagination['totalPages'] > 1): ?>
    <nav class="pagination" aria-label="Paginación del catálogo">
        <?php if ($pagination['page'] > 1): ?>
            <a class="page-link" href="<?= e(pageUrl($pagination['page'] - 1, $filters)) ?>">« Anterior</a>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $pagination['totalPages']; $p++): ?>
            <a class="page-link <?= $p === $pagination['page'] ? 'active' : '' ?>" href="<?= e(pageUrl($p, $filters)) ?>">
                <?= $p ?>
            </a>
        <?php endfor; ?>

        <?php if ($pagination['page'] < $pagination['totalPages']): ?>
            <a class="page-link" href="<?= e(pageUrl($pagination['page'] + 1, $filters)) ?>">Siguiente »</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

</main>
<script src="assets/js/app.js"></script>
</body>
</html>
