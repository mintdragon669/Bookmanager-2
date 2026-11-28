<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = trim($_GET['id'] ?? '');
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php');
    exit;
}

$error = '';

// Solo se borra cuando llega el formulario de confirmación (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = 'No se puede eliminar esta tienda porque tiene registros relacionados (por ejemplo, ventas).';
    }
}

$claseFondo = 'fondo-tiendas';
$titulo = 'Eliminar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="content-section">
    <div class="container px-4 px-lg-5">
        <h2 class="mb-4">Eliminar tienda</h2>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <p>¿Seguro que deseas eliminar la tienda
            <strong><?= htmlspecialchars($tienda['nombre_tienda']) ?></strong>
            (ID <?= htmlspecialchars($tienda['id_tienda']) ?>)?</p>

        <form method="POST">
            <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>