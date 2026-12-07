<?php require __DIR__ . '/../../layouts/header.php'; ?>

<div class="card shadow-sm border-0 p-4">
    <h3 class="mb-4">Registrar Nuevo Usuario</h3>

    <form action="<?= BASE_URL ?>/admin/usuarios/guardar" method="POST">
        <div class="row g-3">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" id="nombre" maxlength="30"
                    value="<?= htmlspecialchars($usuario['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="apellidos" class="form-label">Apellidos</label>
                <input type="text" class="form-control" name="apellidos" id="apellidos" maxlength="30"
                    value="<?= htmlspecialchars($usuario['apellidos'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" name="email" id="email" maxlength="30"
                    value="<?= htmlspecialchars($usuario['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" id="telefono" maxlength="9"
                    value="<?= htmlspecialchars($usuario['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="rol_id" class="form-label">Rol</label>
                <select class="form-control" name="rol_id" id="rol_id" required>
                    <?php
                    $rolSeleccionado = filter_var($usuario['rol_id'] ?? 2, FILTER_VALIDATE_INT);
                    if (!in_array($rolSeleccionado, [1, 2], true)) {
                        $rolSeleccionado = 2;
                    }
                    ?>
                    <option value="1" <?= $rolSeleccionado === 1 ? 'selected' : '' ?>>Administración</option>
                    <option value="2" <?= $rolSeleccionado === 2 ? 'selected' : '' ?>>Cliente</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" name="password" id="password"
                    minlength="8" autocomplete="new-password" required>
                <small class="form-text text-muted">Debe tener al menos 8 caracteres.</small>
            </div>
        </div>

        <div class="mt-3">
            <a href="<?= BASE_URL ?>/admin/usuarios" class="btn btn-danger">
                <i class="fas fa-times"></i> Cancelar
            </a>
            <button class="btn btn-info text-white" type="reset">
                <i class="fas fa-broom"></i> Limpiar
            </button>
            <button class="btn btn-success" type="submit">
                <i class="fas fa-save"></i> Guardar
            </button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>