<?php 
$talles = Talles::get_talles();
?>

<h1 class="text-dark text-center m-5">Administrador de Talles</h1>

<?= Alerta::mostrar_alertas() ?>

<div class="row d-flex align-items_center w-75 mx-auto">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col" class="bg-dark text-white text-center">Talles</th>
                <th scope="col" class="bg-dark text-white text-center">Productos Asociados</th>
                <!-- <th scope="col" width="20%" class="bg-primary text-white text-center">Acciones</th> -->
            </tr>
        </thead>

        <tbody class="bg-light">
            <?php foreach ($talles as $t) { 
                $productos = $t->getProductos(); // Suponiendo que este método devuelve un array de productos
            ?>
                <tr>
                    <td><?= $t->getNombre() ?></td>
                    <td>
                        <?php if (!empty($productos)) { ?>
                        <div class="d-flex flex-wrap gap-3">
                            <?php foreach ($productos as $p) { ?>
                            <div class="card w-25">
                                <img src="../img/ropa/<?= $p->img ?: 'sin-imagen.png' ?>" 
                                    class="card-img-top img-fluid mx-auto mt-2 w-100" 
                                    alt="<?= $p->titulo ?>">
                                <div class="card-body p-2">
                                <h2 class="card-title text-center fs-6"><?= $p->titulo ?></h2>
                                <a href="index.php?sec=editar_talles_producto&id=<?= $p->id ?>" class="d-block btn btn-sm btn-dark mb-1">Editar talles</a>
                                <a href="index.php?sec=delete_talle&id=<?= $p->id ?>" class="d-block btn btn-sm btn-danger mb-1">Eliminar talles</a>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <?php } else { ?>
    <div class="card w-25">
        <?php if ($t->getImg()) { ?>
            <img src="../img/talles/<?= $t->getImg() ?>" 
                class="card-img-top img-fluid mx-auto mt-2 w-100" 
                alt="<?= $t->getNombre() ?>">
        <?php } ?>
        <div class="card-body p-2">
            <h2 class="card-title text-center fs-6"><?= $t->getNombre() ?></h2>

            <!-- Este talle NO está asociado a productos,
                 así que solo permitís editar/eliminar el talle en sí -->

            <a href="index.php?sec=editar_talles_producto&id=<?= $p->id ?>" class="d-block btn btn-sm btn-dark mb-1">Editar talles</a>

            <a href="index.php?sec=delete_talle&id=<?= $t->getId() ?>" 
               class="d-block btn btn-sm btn-danger mb-1">Eliminar talle</a>
        </div>
    </div>
<?php } ?>

                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="index.php?sec=actualizar_talles" class="btn btn-danger mb-5 auto w-50 text-uppercase fs-5 mx-auto">Cargar nuevo talle</a>
</div>
