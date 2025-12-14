<?php
$userID = $_SESSION['loggedIn']['id'] ?? FALSE;
?>

<div class="container my-5">

    <h1 class="text-center fs-2 fw-bold text-white mb-4">Panel de Usuario</h1>

    <div class="card bg-dark text-white shadow-lg">
        <div class="card-body p-4">

            <div>
                <?= Alerta::get_alertas(); ?>
            </div>

            <h2 class="fs-4 fw-semibold border-bottom pb-2 mb-4">Historial de Compras</h2>

            <?php
            $compras = Compra::compras_x_id_usuario($userID);
            ?>

            <?php if (count($compras) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" width="10%">ID</th>
                                <th scope="col" width="20%">Fecha</th>
                                <th scope="col">Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($compras as $C): ?>
                                <tr>
                                    <td class="fs-6 fw-semibold"><?= $C['id'] ?></td>
                                    <td class="fs-6"><?= $C['fecha'] ?></td>
                                    <td><?= $C['detalle'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted mt-4">No hay compras registradas aún.</p>
            <?php endif; ?>

        </div>
    </div>

</div>