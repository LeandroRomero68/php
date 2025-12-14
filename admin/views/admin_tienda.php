<?PHP
$productos = Tienda::productos();

?>

<h1 class="text-dark text-center m-5">Administrador de Productos</h1>

<div>
    <?= Alerta::get_alertas(); ?>
</div>

<div class="row d-flex align-items_center">

    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col" width="15%" class="bg-dark text-white">Imagen</th>
                <th scope="col" width="15%" class="bg-dark text-white">Titulo</th>
                <th scope="col" width="45%" class="bg-dark text-white">Descripcion</th>
                <th scope="col" class="bg-dark text-white">Precio</th>
                <th scope="col" class="bg-dark text-white">Descuento</th>
                <th scope="col" class="bg-dark text-white">Acciones</th>
            </tr>
        </thead>

        <tbody class="bg-light">
            <?PHP foreach ($productos as $p) { ?>
                <tr>
                    <td class="text-white"><img src="../img/ropa/<?= $p->getImg() ?>" alt="Imagen de <?= $p->getTitulo() ?>" class="img-fluid rounded shadow-sm"></td>
                    <td><?= $p->getTitulo() ?></td>
                    <td><?= $p->getDescripcion() ?></td>
                    <td>$<?= $p->getPrecio() ?></td>
                    <td><?= $p->getDescuento() ?></td>

                    <td>
                        <a href="index.php?sec=edit_tienda&id=<?= $p->getId() ?>" role="button" class="d-block btn btn-sm btn-dark mb-1">Editar</a>

                        <a href="index.php?sec=delete_tienda&id=<?= $p->getId() ?>" role="button" class="d-block btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?PHP } ?>
    </table>
    </tbody>
        <a href="index.php?sec=add_tienda" class="btn btn-danger mb-5 auto w-50 text-uppercase fs-5 mx-auto">Agregar nuevo producto</a>
</div>