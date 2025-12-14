<?PHP
$items = Carrito::get_carrito();
?>

<h1 class="text-center fs-2 my-5 text-white">Carrito de Compras</h1>
<div class="container p-4">
    
    <?PHP if (count($items)) { ?>

        <form action="admin/actions/update_items_acc.php" method="POST">

        <table class="table table-bordered table-striped text-white">
        <thead>
            <tr>
                <th width="15%">Imagen</th>
                <th width="15%">Datos del producto</th>
                <th width="15%">Cantidad</th>
                <th class="text-end" width="15%">Precio Unitario</th>
                <th class="text-end" width="15%">Subtotal</th>
                <th class="text-end" width="10%"></th>
            </tr>
        </thead>
        <tbody>
            <?PHP foreach ($items as $id => $item) { ?>
                <tr>
                    <td><img src="img/ropa/<?= $item['portada'] ?>" 
                    alt="Imagen Ilustrativa de <?= $item['titulo'] ?>"
                    class="img-fluid rounded shadow-sm"></td>

                    <td class="align-middle">
                        
                        <p><?= $item['titulo'] ?></p>
                    </td>
                    <td class="align-middle">
                        <label for="q_<?= $id ?>" class="visually-hidden">Cantidad</label>
                        <input
                            type="number"
                            class="form-control"
                            value="<?= $item['cantidad'] ?>"
                            id="q_<?= $id ?>"
                            name="q[<?= $id ?>]">
                    </td>
                    <td class="text-end align-middle">
                        <p class="h5 py-3">$<?= number_format($item['precio'], 2, ",", ".") ?></p>
                    </td>
                    <td class="text-end align-middle">
                        <p class="h5 py-3">$<?= number_format($item['cantidad'] * $item['precio'], 2, ",", ".") ?></p>
                    </td>
                    <td class="text-end align-middle">
                        <a href="admin/actions/remove_item_acc.php?id=<?= $id ?>" class="btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?PHP } ?>

            <tr>
                <td colspan="4" class="text-end">
                    <h2 class="h5 py-3">Total</h2>
                </td>
                <td class="text-end">
                    <p class="h5 py-3">$<?= number_format(Carrito::precio_total(), 2, ",", ".") ?></p>
                </td>
                <td></td>
            </tr>
        </tbody>
        </table>
            <div class="d-flex justify-content-end gap-2">
                <input type="submit" value="Actualizar Cantidades" class="btn btn-danger">
                <a href="index.php?sec=productos" role="button" class="btn btn-danger">Segui comprando</a>
                <a href="admin/actions/clear_items_acc.php" role="button" class="btn btn-danger">Vaciar Carrito</a>
                <a href="index.php?sec=finalizar_pago" role="button" class="btn btn-danger">Finalizar Compra</a>
            </div>
        </form>

    <?PHP } else { ?>
        <h2 class="text-center mb-3 text-danger">Su carrito está vacío</h2>
    <?PHP } ?>

</div>