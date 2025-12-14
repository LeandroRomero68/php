<?PHP
$id = $_GET['id'] ?? FALSE;
$indumentaria = Indumentaria::get_x_id($id);


//  echo "<pre>";
//  print_r($indumentaria);
//  echo "</pre>";
?>

<div class="row my-5">
    <div class="col">
        <h1 class="text-center mb-5 fw-bold">Editar los datos de un indumentaria</h1>
        <div class="row mb-5 d-flex align-items-center">
            <form class="row g-3" action="actions/edit_indumentaria_acc.php?id=<?= $indumentaria->getId() ?>" method="POST" enctype="multipart/form-data">

                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $indumentaria->getNombre() ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="descripcion" class="form-label">Descripcion</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?= $indumentaria->getDescripcion() ?>" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label for="imagen" class="form-label">Imágen actual</label>
                    <img src="../img/indumentaria/<?= $indumentaria->getImg() ?>" alt="Imágen Illustrativa de <?= $indumentaria->getNombre() ?>" class="img-fluid rounded shadow-sm d-block">
                    <input class="form-control" type="hidden" id="imagen_og" name="imagen_og" value="<?= $indumentaria->getImg() ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="imagen" class="form-label">Reemplazar Imagen</label>
                    <input class="form-control" type="file" id="imagen" name="imagen">
                </div>

                <button type="submit" class="btn btn-danger">Editar</button>

            </form>
        </div>
    </div>
</div>