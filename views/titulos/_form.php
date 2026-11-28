<?php
// Campos comunes de crear.php y editar.php.
// Necesita estas variables: $libro (array con los valores) y $publicadores (editoriales).
?>
<div class="mb-3">
    <label class="form-label">Título</label>
    <input type="text" name="titulo" maxlength="60" class="form-control"
           value="<?= htmlspecialchars((string)$libro['titulo']) ?>">
</div>

<div class="mb-3">
    <label class="form-label">Tipo</label>
    <input type="text" name="tipo" maxlength="15" class="form-control"
           value="<?= htmlspecialchars((string)$libro['tipo']) ?>">
</div>

<div class="mb-3">
    <label class="form-label">Editorial</label>
    <select name="id_pub" class="form-select">
        <option value="">Selecciona una editorial</option>
        <?php foreach ($publicadores as $p): ?>
            <option value="<?= htmlspecialchars((string)$p['id_pub']) ?>"
                <?= (string)$libro['id_pub'] === (string)$p['id_pub'] ? 'selected' : '' ?>>
                <?= htmlspecialchars((string)$p['nombre_pub']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" name="precio" min="0" step="0.01" class="form-control"
           value="<?= htmlspecialchars((string)$libro['precio']) ?>">
</div>

<div class="mb-3">
    <label class="form-label">Contrato</label>
    <select name="contrato" class="form-select">
        <option value="1" <?= (string)$libro['contrato'] === '1' ? 'selected' : '' ?>>Sí</option>
        <option value="0" <?= (string)$libro['contrato'] === '0' ? 'selected' : '' ?>>No</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Notas</label>
    <textarea name="notas" maxlength="255" class="form-control"><?= htmlspecialchars((string)$libro['notas']) ?></textarea>
</div>