<?php require __DIR__ . '/../../layouts/header.php'; ?>
<?php if (\Core\Auth::esAdmin()): ?>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card p-3 shadow-sm">
                <h4 class="mb-3">Crear Nueva Categoría</h4>
                <form action="<?= BASE_URL ?>/admin/categorias/guardar" method="POST">
                    <?php include __DIR__ . '/forms.php'; ?>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="<?= BASE_URL ?>/admin/categorias" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card p-3 shadow-sm">
                <h4 class="mb-3">Categorías Registradas</h4>

                <?php if (!empty($categorias)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categorias as $categoria): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($categoria['id'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($categoria['nombre'] ?? '') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info mb-0" role="alert">
                        No hay categorías registradas en la base de datos.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-danger" role="alert">
        No tienes permisos para acceder a esta página.
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>