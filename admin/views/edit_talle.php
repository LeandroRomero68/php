<!-- <?PHP

$id = $_GET["id"] ?? false;
$talle = Talles::get_talle_x_id($id);


?>

<h1 class="text-warning text-center m-5">Editar los datos del talle: <?= $talle->getNombre() ?></h1>
<div class="container">
    <div class="row">
        <form class="mx-auto bg-whitesmoke p-5 rounded-4 col-12 col-md-9 col-lg-6" action="actions/edit_talle_acc.php?id=<?= $talle->getId() ?>" method="POST">

            <div class="mb-3 row">
                <label for="nombre" class="form-label fw-bold">Tipo de talle</label>
                <input type="text" class="form-control col-6" id="nombre" name="nombre" value="<?= $talle->getNombre() ?>" required>
            </div>
            <div class="mb-3 row">
                <label for="hex" class="form-label fw-bold">Código hexadecimal del color (con # y minúsculas).</label>
                <input type="text" class="form-control" id="hex" name="hex" value="<?= $color->getHex() ?>" required>
            </div>

            <div class="d-flex flex-column-reverse justify-content-center mt-5 flex-lg-row mx-auto gap">
                <button type="reset" class="btn btn-outline-secondary w-btn">Restablecer</button>
                <button type="submit" class="btn btn-primary w-btn">Enviar</button>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-center mt-5">
        <a href="index.php?views=admin_talle" class="btn btn-warning w-25 text-uppercase">Volver</a>
    </div>

</div> -->