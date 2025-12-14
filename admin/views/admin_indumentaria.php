<?PHP
$indumentaria = Indumentaria::listado_completo();
?>

<h1 class="text-dark text-center m-5">Administración de Indumentaria</h1>

<div>
    <?= Alerta::get_alertas(); ?>
</div>

<div class="row mb-5 d-flex align-items-center">

    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col" width="15%" class="bg-dark text-white">Imagen</th>
                <th scope="col" class="bg-dark text-white">Descripción</th>
                <th scope="col" class="bg-dark text-white">Acciones</th>
            </tr>
        </thead>

        <tbody class="bg-light">
            <?PHP foreach ($indumentaria as $I) { ?>
                <tr>
                    <td class="text-white">
                        <img src="../img/indumentaria/<?= $I->getImg() ?>" alt="Imágen Illustrativa de <?= $I->getNombre() ?>" class="img-fluid rounded shadow-sm">
                    </td>
                    <td><?= $I->getDescripcion() ?></td>
                    <td>
                        <a href="index.php?sec=edit_indumentaria&id=<?= $I->getId() ?>" role="button" class="d-block btn btn-sm btn-dark mb-1">Editar</a>
                        <a href="index.php?sec=delete_indumentaria&id=<?= $I->getId() ?>" role="button" class="d-block btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?PHP } ?>
        </tbody>
    </table>

    <a href="index.php?sec=add_indumentaria" class="btn btn-danger mb-5 auto w-50 text-uppercase fs-5 mx-auto">Cargar Nueva Indumentaria</a>
</div>