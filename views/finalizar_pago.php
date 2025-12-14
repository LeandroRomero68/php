<?php
$items = Carrito::get_carrito();
?>

<div class="container my-5">

    <h1 class="text-center mb-4 fw-bold text-white">Finalizar Pago</h1>

    <div class="card bg-dark text-white shadow-lg">
        <div class="card-body p-4">

            <h2 class="fs-5 fw-semibold border-bottom pb-2 mb-4">Datos de Usuario</h2>
            <p class="mb-4">
                <i class="fa-solid fa-user me-2"></i>
                <strong><?= $_SESSION['loggedIn']['username'] ?? 'Invitado' ?></strong>
            </p>

            <h2 class="fs-5 fw-semibold border-bottom pb-2 mb-4">Resumen de Compra</h2>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-4">
                    <thead>
                        <tr>
                            <th>Datos del producto</th>
                            <th class="text-center" width="10%">Cantidad</th>
                            <th class="text-end" width="15%">Precio</th>
                            <th class="text-end" width="15%">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        <?php foreach ($items as $item): ?>
                            <?php
                                $subtotal = $item['precio'] * $item['cantidad'];
                                $total += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= $item['producto'] ?></div>
                                    <small class="text-white"><?= $item['titulo'] ?></small>
                                </td>
                                <td class="text-center"><?= $item['cantidad'] ?></td>
                                <td class="text-end">$<?= number_format($item['precio'], 2, ",", ".") ?></td>
                                <td class="text-end">$<?= number_format($subtotal, 2, ",", ".") ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-secondary text-dark">
                            <td colspan="3" class="text-end fw-bold">Total:</td>
                            <td class="text-end fw-bold">$<?= number_format($total, 2, ",", ".") ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                <form action="admin/actions/checkout_acc.php" method="POST">
                    <input type="hidden" name="importe" value="<?= $total ?>">
                    <button type="submit" class="btn btn-danger btn-lg rounded-pill px-4">
                        <i class="fa-solid fa-credit-card me-2"></i> Pagar
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>