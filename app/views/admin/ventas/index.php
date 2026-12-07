<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card">
    <div class="card-body">
        <h3>Productos vendidos</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nro. de venta</th>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Código</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productosVendidos)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Aún no hay productos vendidos.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productosVendidos as $producto): ?>
                            <tr>
                                <td><?= (int) $producto['venta_id'] ?></td>
                                <td><?= htmlspecialchars((string) $producto['fecha_venta'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $producto['producto_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $producto['codigo_sku'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int) $producto['cantidad'] ?></td>
                                <td><?= number_format((float) $producto['precio_unitario'], 2, '.', ',') ?></td>
                                <td><?= number_format((float) $producto['subtotal'], 2, '.', ',') ?></td>
                                <td><?= htmlspecialchars((string) $producto['estado'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
