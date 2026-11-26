<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/Controllers/OrderController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$error = (new OrderController())->handleOrder($_POST);
if ($error) {
    require_once __DIR__ . '/_header.php';
    echo '<div class="alert alert-error">' . e($error) . '</div>';
    echo '<a href="index.php" class="btn btn-outline">Volver al catálogo</a></main></body></html>';
}
