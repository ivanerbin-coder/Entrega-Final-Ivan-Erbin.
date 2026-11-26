<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

$currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
$currentUserName = $_SESSION['user_name'] ?? null;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMach — Marketplace de Vehículos</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a href="index.php" class="brand-logo">Auto<span>Mach</span></a>
        <nav class="nav-links">
            <a href="index.php">Explorar</a>
            <?php if ($currentUserId !== null): ?>
                <a href="publish.php" class="btn btn-primary">+ Publicar vehículo</a>
                <a href="chat.php">Mensajes</a>
                <span class="nav-user">Hola, <?= e((string) $currentUserName) ?></span>
                <a href="logout.php">Salir</a>
            <?php else: ?>
                <a href="login.php">Ingresar</a>
                <a href="register.php" class="btn btn-primary">Crear cuenta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
