<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$campos = [
    'direcc_tienda' => 'Dirección',
    'ciudad'        => 'Ciudad',
    'estado'        => 'Estado',
    'pais'          => 'País',
    'cod_postal'    => 'Código postal',
    'terminos'      => 'Términos',
];

$id = trim($_GET['id'] ?? '');
$tienda = $tiendaModel->getById($id);

// Si no existe esa tienda, volver al listado
if (!$tienda) {
    header('Location: index.php');
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sobrescribir los datos cargados con lo que envió el usuario (el ID no se toca)
    $tienda['nombre_tienda'] = trim($_POST['nombre_tienda'] ?? '');
    foreach (array_keys($campos) as $columna) {
        $tienda[$columna] = trim($_POST[$columna] ?? '');
    }

    if ($tienda['nombre_tienda'] === '') {
        $errores[] = 'El nombre de la tienda no puede estar vacío.';
    }

    if (empty($errores)) {
        $tiendaModel->update($id, $tienda);
        header('Location: index.php');
        exit;
    }
}

$claseFondo = 'fondo-tiendas';
$titulo = 'Editar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="content-section">
    <div class="container px-4 px-lg-5">
        <h2 class="mb-4">Editar tienda</h2>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errores as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">ID (no se puede cambiar)</label>
                <input type="text" class="form-control" readonly
                       value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre_tienda" class="form-control"
                       value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>">
            </div>
            <?php foreach ($campos as $columna => $etiqueta): ?>
                <div class="mb-3">
                    <label class="form-label"><?= $etiqueta ?></label>
                    <input type="text" name="<?= $columna ?>" class="form-control"
                           value="<?= htmlspecialchars($tienda[$columna]) ?>">
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>