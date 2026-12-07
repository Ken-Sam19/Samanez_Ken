<?php require __DIR__ . '/../../layouts/header.php'; ?>

<div class="card shadow-sm border-0 p-4">
    <h3>Lista de usuarios</h3>
    <div class="my-3">
        <a href="<?= BASE_URL ?>/admin/usuarios/nuevo" class="btn btn-success">Nuevo Usuario</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nro</th>
                    <th>Nombre</th>
                    <th>Correo electrónico</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $indice => $usuario): ?>
                    <?php $activo = (int)$usuario['activo'] === 1; ?>
                    <tr class="<?= $activo ? '' : 'table-secondary text-muted' ?>">
                        <td><?= $indice + 1 ?></td>
                        <td><?= htmlspecialchars(trim($usuario['nombre'] . ' ' . $usuario['apellidos']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($usuario['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($usuario['nombre_rol'] ?? 'Sin rol', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $activo ? 'Activo' : 'Eliminado' ?></td>
                        <td class="text-nowrap">
                            <?php if ($activo): ?>
                                <a class="btn btn-outline-primary" title="Editar"
                                    href="<?= BASE_URL ?>/admin/usuarios/editar/<?= (int)$usuario['id'] ?>">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ((int)$usuario['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                                    <form class="d-inline" method="POST"
                                        action="<?= BASE_URL ?>/admin/usuarios/eliminar/<?= (int)$usuario['id'] ?>"
                                        onsubmit="return confirm('¿Marcar este usuario como eliminado? Ya no podrá iniciar sesión.')">
                                        <button class="btn btn-outline-danger" type="submit" title="Marcar como eliminado">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <form class="d-inline" method="POST"
                                    action="<?= BASE_URL ?>/admin/usuarios/restaurar/<?= (int)$usuario['id'] ?>"
                                    onsubmit="return confirm('¿Restaurar este usuario y permitirle iniciar sesión nuevamente?')">
                                    <button class="btn btn-outline-success" type="submit" title="Restaurar usuario">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($usuarios)): ?>
                    <tr>
                        <td colspan="7" class="text-center">No hay usuarios registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>