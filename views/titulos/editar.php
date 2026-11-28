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

$publicadores = $tituloModel->getPublicadores();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['titulo', 'tipo', 'id_pub', 'precio', 'notas', 'contrato'] as $campo) {
        $libro[$campo] = trim((string)($_POST[$campo] ?? ''));
    }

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
            $libro['tipo'] = 'general';
        }
        $libro['precio'] = $libro['precio'] === '' ? null : (float)$libro['precio'];

        try {
            $tituloModel->update($id, $libro);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar el título. Revisa los datos.';
        }
    }
}
$claseFondo = 'fondo-titulos';
$titulo = 'Editar título';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="content-section">
    <div class="container px-4 px-lg-5">
        <h2 class="mb-4">Editar título</h2>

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
                       value="<?= htmlspecialchars($id) ?>">
            </div>

            <?php require __DIR__ . '/_form.php'; ?>

            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>