<?PHP
$id = $_GET['id'] ?? false;
$producto = Tienda::producto_x_id($id);
$coloresSeleccionados = $producto->getTalles();

$indumentaria = Indumentaria::get_indumentaria();

?>


<h1 class="text-dark text-center m-5 text-uppercase">Editar producto: <?= $producto->getTitulo() ?></h1>
<div class="container">
    <div class="row d-flex justify-content-center align-content-center">
        <div class=" col-12 col-md-6 col-lg-4 mb-3 rounded-4 p-3 bg-whitesmoke">
            <img src="../img/ropa/<?= $producto->getImg() ?>" alt="<?= $producto->getTitulo() ?>" class="d-block mx-auto rounded-4 w-100">
        </div>

    </div>
        <form class="mx-auto bg-whitesmoke p-5 rounded-4 row" action="actions/edit_tienda_acc.php?id=<?= $producto->getId() ?>" method="POST" enctype="multipart/form-data">


            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="titulo" class="form-label fw-bold">Título del producto</label>
                <input type="text" class="form-control" id="titulo" name="titulo" required value="<?= $producto->getTitulo() ?>">
            </div>

            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="subtitulo" class="form-label fw-bold">Subtitulo</label>
                <input type="text" class="form-control" id="subtitulo" name="subtitulo" required value="<?= $producto->getSubtitulo() ?>">
            </div>

            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="socio" class="form-label fw-bold">Socio</label>
                <input type="text" class="form-control" id="socio" name="socio" required value="<?= $producto->getSocio() ?>">
            </div>

            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="pago" class="form-label fw-bold">Tipo de pago</label>
                <input type="text" class="form-control" id="pago" name="pago" required value="<?= $producto->getPago() ?>">
            </div>

            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="titulares" class="form-label fw-bold">Pago</label>
                <input type="text" class="form-control" id="titulares" name="titulares" required value="<?= $producto->getTitulares() ?>">
            </div>

            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="indumentaria_id" class="form-label fw-bold">Indumentaria</label>
                <select class="form-select" id="indumentaria_id" name="indumentaria_id" required>
                    <option value="">Elija una opción</option>
                    <?PHP foreach ($indumentaria as $i) { ?>
                        <option value="<?= $i->getId() ?>" <?= $i->getId() == $producto->getIndumentaria()->getId() ? "selected" : "" ?>> <?= $i->getNombre() ?> </option>
                    <?PHP } ?>
                </select>
            </div>


            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="imagenNueva" class="form-label fw-bold">Reemplazar imagen</label>
                <input class="form-control" type="file" id="imagenNueva" name="imagenNueva" multiple>
            </div>
            
            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="precio" class="form-label fw-bold">Precio</label>
                <input type="number" class="form-control" id="precio" name="precio" required value="<?= $producto->getPrecio() ?>">
            </div>

            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <label for="descuento" class="form-label fw-bold">Descuento</label>
                <input type="number" class="form-control" id="descuento" name="descuento" value="<?= $producto->getDescuento() ?>" required>
            </div>

            <div class="mb-3 col-lg-6 col-xl-4 mt-3">
                <input class="form-control" type="hidden" id="imagenOriginal" required value="<?= $producto->getImg() ?>" name="imagenOriginal" multiple>
            </div>

            <div class="mt-3 col-12">
                <label for="descripcion" class="form-label fw-bold">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?= $producto->getDescripcion() ?></textarea>
            </div>

            <div class="d-flex flex-column-reverse justify-content-center mt-5 flex-lg-row mx-auto gap">
                <!-- <button type="reset" class="btn btn-outline-dark w-btn m-2">Restablecer</button> -->
                <button type="submit" class="btn btn-danger w-btn m-2">Editar</button>
            </div>
        </form>
            <div class="d-flex justify-content-center mt-5">
                <a href="index.php?views=admin_tienda" class="btn btn-danger w-25 text-uppercase">Volver</a>
            </div>
    