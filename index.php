<?php
$titulo = 'Inicio';
require_once __DIR__ . '/includes/header.php';
?>
<header class="masthead d-flex align-items-center">
    <div class="container px-4 px-lg-5 text-center">
        <h1 class="mb-1">Librería ATG</h1>
        <h3 class="mb-5"><em>Tu librería de confianza</em></h3>
    <a class="btn btn-primary btn-xl" href="<?= BASE_URL ?>/views/tiendas/index.php">Ver tiendas</a>
    </div>
</header>

<?php require_once __DIR__. '/includes/footer.php'; ?>