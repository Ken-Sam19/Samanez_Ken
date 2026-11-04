<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card">
    <h3>Lista de productos</h3>
    <br>
    <a href="<?= BASE_URL ?>/admin/productos/nuevo" class="btn btn-success col-2">Nuevo Producto</a>
    <table class="table-bordered m-3">
        <thead>
            <tr>
                <th>Nro</th>
                <th>Categoria</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $contador = 0;
            foreach ($productos as $producto) {
                $contador += 1;
                ?>
                <tr>
                    <td> <?= $contador ?></td>
                    <td> <?= $producto['categoria_nombre'] ?></td>
                    <td> <?= $producto['codigo_sku'] ?></td>
                    <td> <?= $producto['nombre'] ?></td>
                    <td><?= htmlspecialchars($producto['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td> <?= $producto['precio_venta'] ?></td>
                    <td> <?= $producto['stock_actual'] ?></td>
                    <td class="p-2">
                        <a class="btn btn-outline-primary" title="editar" href="<?= BASE_URL ?>/admin/productos/editar/<?= $producto['id'] ?>"><i class="fas fa-edit"></i></a>
                        <a class="btn btn-outline-danger" title="eliminar" href="<?= BASE_URL ?>/admin/productos/eliminar/<?= $producto['id'] ?>" onclick="return confirm('¿Estás seguro de eliminar este producto?')" data-sigi-confirm><i class="fas fa-trash"></i></a>

                    </td>
                </tr>
                <?php
            } ?>
        </tbody>
    </table>    

</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>