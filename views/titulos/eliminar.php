<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = trim((string)($_GET['id'] ?? ''));
$libro = $tituloModel->getById($id);

if (!$libro) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $error = 'No se puede eliminar este título porque tiene registros relacionados (por ejemplo, ventas o autores).';
        } else {
            $error = 'No se pudo eliminar el título.';
        }
    }
}
$claseFondo = 'fondo-titulos';
$titulo = 'Eliminar título';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="content-section">
    <div class="container px-4 px-lg-5">
        <h2 class="mb-4">Eliminar título</h2>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <p>¿Seguro que deseas eliminar
            <strong><?= htmlspecialchars((string)$libro['titulo']) ?></strong>
            (ID <?= htmlspecialchars($id) ?>)?</p>

        <form method="POST">
            <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>