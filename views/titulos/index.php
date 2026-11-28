<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$libros = $tituloModel->getAll();

$claseFondo = 'fondo-titulos';
$titulo = 'Títulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="content-section">
    <div class="container px-4 px-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Títulos</h2>
            <a href="crear.php" class="btn btn-primary">Nuevo título</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th><th>Título</th><th>Tipo</th>
                        <th>Editorial</th><th>Precio</th><th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($libros as $l): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)$l['id_titulo']) ?></td>
                        <td><?= htmlspecialchars((string)$l['titulo']) ?></td>
                        <td><?= htmlspecialchars((string)$l['tipo']) ?></td>
                        <td><?= htmlspecialchars((string)($l['nombre_pub'] ?? 'Sin editorial')) ?></td>
                        <td><?= $l['precio'] === null ? '—' : '$' . number_format((float)$l['precio'], 2) ?></td>
                        <td class="text-nowrap">
                            <a href="editar.php?id=<?= urlencode((string)$l['id_titulo']) ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="eliminar.php?id=<?= urlencode((string)$l['id_titulo']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>