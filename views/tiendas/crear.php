<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

// Campos del formulario (además del ID y el nombre): columna => etiqueta
$campos = [
    'direcc_tienda' => 'Dirección',
    'ciudad'        => 'Ciudad',
    'estado'        => 'Estado',
    'pais'          => 'País',
    'cod_postal'    => 'Código postal',
    'terminos'      => 'Términos',
];

// Valores iniciales vacíos
$datos = ['id_tienda' => '', 'nombre_tienda' => ''];
foreach ($campos as $columna => $etiqueta) {
    $datos[$columna] = '';
}
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger y limpiar lo que escribió el usuario
    foreach (array_keys($datos) as $columna) {
        $datos[$columna] = trim($_POST[$columna] ?? '');
    }

    // Validaciones
    if ($datos['id_tienda'] === '') {
        $errores[] = 'El ID es obligatorio.';
    } elseif (mb_strlen($datos['id_tienda']) > 4) {
        $errores[] = 'El ID puede tener máximo 4 caracteres.';
    } elseif ($tiendaModel->getById($datos['id_tienda'])) {
        $errores[] = 'Ya existe una tienda con ese ID.';
    }
    if ($datos['nombre_tienda'] === '') {
        $errores[] = 'El nombre de la tienda no puede estar vacío.';
    }

    // Si todo está bien: guardar y volver al listado
    if (empty($errores)) {
        $tiendaModel->create($datos);
        header('Location: index.php');
        exit;
    }
}

$claseFondo = 'fondo-tiendas';
$titulo = 'Nueva tienda';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="content-section">
    <div class="container px-4 px-lg-5">
        <h2 class="mb-4">Nueva tienda</h2>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errores as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">ID (máx. 4 caracteres)</label>
                <input type="text" name="id_tienda" maxlength="4" class="form-control"
                       value="<?= htmlspecialchars($datos['id_tienda']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre_tienda" class="form-control"
                       value="<?= htmlspecialchars($datos['nombre_tienda']) ?>">
            </div>
            <?php foreach ($campos as $columna => $etiqueta): ?>
                <div class="mb-3">
                    <label class="form-label"><?= $etiqueta ?></label>
                    <input type="text" name="<?= $columna ?>" class="form-control"
                           value="<?= htmlspecialchars($datos[$columna]) ?>">
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>