<?php require __DIR__ . '/../../layouts/header.php'; ?>

<div class="card shadow-sm border-0 p-4">
    <h3 class="mb-4">Registrar Nuevo Producto</h3>

    <form action="<?= BASE_URL ?>/admin/productos/guardar" method="POST">
        <div class="row g-3">
            <!-- Categoría -->
            <div class="col-md-6 mb-3">
                <label for="categoria" class="form-label">Categoría</label>
                
                <select class="form-control" name="categoria" id="categoria" required>
                    <option value="">Seleccione una categoría</option>

                    <?php if (!empty($categorias)): ?>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= htmlspecialchars($categoria['id']) ?>">
                                <?= htmlspecialchars($categoria['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>No hay categorías registradas</option>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Nombre -->
            <div class="col-md-4 mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" id="nombre" maxlength="100"
                    placeholder="Ej. Camisa blanca" required>
            </div>

            <!-- Código SKU -->
            <div class="col-md-2 mb-3">
                <label for="codigo" class="form-label">Código</label>
                <input type="text" class="form-control" name="codigo" id="codigo" maxlength="50"
                    placeholder="Ej. CAM-001" required>
            </div>

            <!-- Precio de venta -->
            <div class="col-md-3 mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" class="form-control" name="precio" id="precio" min="0" step="0.10"
                    placeholder="0.00" required>
            </div>

            <!-- Stock actual -->
            <div class="col-md-3 mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" name="stock" id="stock" min="1" step="1"
                    value="1" required>
            </div>

            <!-- Descripción -->
            <div class="col-md-6 mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" name="descripcion" id="descripcion" rows="2"
                    placeholder="Describe el producto..."></textarea>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="mt-3">
            <a href="<?= BASE_URL ?>/admin/productos" class="btn btn-danger" type="button">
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