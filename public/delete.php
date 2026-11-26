<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/Controllers/VehicleController.php';
$error = (new VehicleController())->handleDelete((int) ($_GET['id'] ?? 0));
if ($error) {
    require_once __DIR__ . '/_header.php';
    echo '<div class="alert alert-error">' . e($error) . '</div></main></body></html>';
}
