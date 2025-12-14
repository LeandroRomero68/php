<?PHP
$indumentaria = Indumentaria::get_indumentaria();
$talles = Talles::get_talles();

?>


<h1 class="text-dark text-center m-5">Agregar nuevo producto</h1>
<div class="container">
    <form class="mx-auto bg-whitesmoke p-5 rounded-4 row" action="actions/add_tienda_acc.php" method="POST" enctype="multipart/form-data">


        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="titulo" class="form-label fw-bold">Título del producto</label>
            <input type="text" class="form-control" id="titulo" name="titulo" required>
        </div>

        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="subtitulo" class="form-label fw-bold">Subtitulo del producto</label>
            <input type="text" class="form-control" id="subtitulo" name="subtitulo" required>
        </div>

        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="descripcion" class="form-label fw-bold">Descripcion</label>
            <input type="text" class="form-control" id="descripcion" name="descripcion" required>
        </div>

        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="pago" class="form-label fw-bold">Tipo de pago</label>
            <input type="text" class="form-control" id="pago" name="pago" required>
        </div>

        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="socio" class="form-label fw-bold">Socio</label>
            <input type="text" class="form-control" id="socio" name="socio" required>
        </div>

        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="titulares" class="form-label fw-bold">Titulares</label>
            <input type="text" class="form-control" id="titulares" name="titulares" required>
        </div>


        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="indumentaria_id" class="form-label fw-bold">indumentaria</label>
            <select class="form-select" id="indumentaria_id" name="indumentaria_id" required>
                <option value="" selected disabled>Elija una opción</option>
                <?PHP foreach ($indumentaria as $i) { ?>
                    <option value="<?= $i->getId() ?>"><?= $i->getNombre() ?></option>
                <?PHP } ?>
            </select>
        </div>


        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="imagen" class="form-label fw-bold">Imagen</label>
            <input class="form-control" type="file" id="imagen" name="imagen" required multiple>
        </div>


        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="precio" class="form-label fw-bold">Precio</label>
            <input type="number" class="form-control" id="precio" name="precio" required>
        </div>

        <div class="mb-3 col-lg-6 col-xl-4 mt-3">
            <label for="descuento" class="form-label fw-bold">Descuento</label>
            <input type="number" class="form-control" id="descuento" name="descuento" required>
        </div>

        <div class="my-3 col-12">
            <label class="form-label fw-bold d-block">Talles</label>
            <?PHP foreach ($talles as $t) { ?>
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" name="talles[]" id="talles_<?= $t->getId() ?>" value="<?= $t->getId() ?>">
                    <label for="talles_<?= $t->getId() ?>"><?= $t->getNombre() ?></label>
                </div>
            <?PHP } ?>
        </div>

        <div class="mt-3 col-12">
            <label for="descripcion" class="form-label fw-bold">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required></textarea>
        </div>


        <div class="d-flex flex-column-reverse justify-content-center mt-5 flex-lg-row mx-auto gap">
            <button type="reset" class="btn btn-outline-dark w-btn m-2">Restablecer</button>
            <button type="submit" class="btn btn-danger w-btn m-2">Enviar</button>
        </div>
    </form>