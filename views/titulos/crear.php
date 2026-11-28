<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$libro = [
    'id_titulo' => '', 'titulo' => '', 'tipo' => '',
    'id_pub' => '', 'precio' => '', 'notas' => '', 'contrato' => '1',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($libro) as $campo) {
        $libro[$campo] = trim((string)($_POST[$campo] ?? ''));
    }

    // ID
    if ($libro['id_titulo'] === '') {
        $errores[] = 'El ID es obligatorio.';
    } elseif (mb_strlen($libro['id_titulo']) > 6) {
        $errores[] = 'El ID puede tener máximo 6 caracteres.';
    } elseif ($tituloModel->getById($libro['id_titulo'])) {
        $errores[] = 'Ya existe un título con ese ID.';
    }

    // Resto de campos
    if ($libro['titulo'] === '') {
        $errores[] = 'El título no puede estar vacío.';
    }
    if ($libro['precio'] !== '' && (!is_numeric($libro['precio']) || (float)$libro['precio'] < 0)) {
    $errores[] = 'El precio debe ser un número mayor o igual a cero (o déjalo vacío).';
}
    $idsValidos = array_map('strval', array_column($publicadores, 'id_pub'));
    if (!in_array($libro['id_pub'], $idsValidos, true)) {
        $errores[] = 'Selecciona una editorial válida.';
    }
    if (!in_array($libro['contrato'], ['0', '1'], true)) {
        $errores[] = 'El valor de contrato no es válido.';
    }

    if (empty($errores)) {
        if ($libro['tipo'] === '') {
    $libro['tipo'] = 'UNDECIDED';
    }

       $libro['precio'] = $libro['precio'] === '' ? null : (float)$libro['precio'];
        $libro['fecha_pub'] = date('Y-m-d H:i:s');

        try {
            $tituloModel->create($libro);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo guardar el título. Revisa los datos.';
        }
    }
}
$claseFondo = 'fondo-titulos';
$titulo = 'Nuevo título';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="content-section">
    <div class="container px-4 px-lg-5">
        <h2 class="mb-4">Nuevo título</h2>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errores as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">ID (máx. 6 caracteres)</label>
                <input type="text" name="id_titulo" maxlength="6" class="form-control"
                       value="<?= htmlspecialchars($libro['id_titulo']) ?>">
            </div>

            <?php require __DIR__ . '/_form.php'; ?>

            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>