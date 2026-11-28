<?php
require_once __DIR__ . '/../config/config.php';
$titulo = $titulo ?? 'BookManager';   // cada página puede definir su propio título
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title><?= htmlspecialchars($titulo) ?> - Librería ATG</title>
        <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/assets/favicon.ico" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.5.5/css/simple-line-icons.min.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css" />
        <link href="<?= BASE_URL ?>/assets/css/styles.css" rel="stylesheet" />
        <link href="<?= BASE_URL ?>/assets/css/custom.css" rel="stylesheet" />
    </head>
    <body id="page-top" class="<?= htmlspecialchars($claseFondo ?? '') ?>">
        <a class="menu-toggle rounded" href="#"><i class="fas fa-bars"></i></a>
        <nav id="sidebar-wrapper">
            <ul class="sidebar-nav">
                <li class="sidebar-brand"><a href="<?= BASE_URL ?>/index.php">Librería ATG</a></li>
                <li class="sidebar-nav-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
                <li class="sidebar-nav-item"><a href="<?= BASE_URL ?>/views/tiendas/index.php">Tiendas</a></li>
                <li class="sidebar-nav-item"><a href="<?= BASE_URL ?>/views/titulos/index.php">Títulos</a></li>
            </ul>
        </nav>