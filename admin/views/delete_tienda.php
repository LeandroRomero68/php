<?PHP
$id = $_GET["id"] ?? false;
$producto = Tienda::producto_x_id($id);

?>

<div class="row my-5 text-center text-dark">
    <h1>¿Estás seguro que vas a eliminar este producto?</h1>
</div>


<div class="container">
    <div class="row d-flex flex-column justify-content-center align-items-center">
        <div class="col-12 col-md-6 col-lg-4 fs-3 text-dark fw-bold text-center text-uppercase">
            <p>
                <?= $producto->getTitulo() ?>
            </p>
        </div>
        <div class=" col-12 col-md-6 col-lg-4 mb-3 rounded-4 p-3 bg-whitesmoke">
            <img src="../img/ropa/<?= $producto->getImg() ?>" alt="<?= $producto->getTitulo() ?>" class="d-block mx-auto rounded-4 w-100">
        </div>

        <div class="d-flex justify-content-center gap-2">
            <a href="actions/delete_tienda_acc.php?id=<?= $producto->getId() ?>" role="button" class="d-block btn btn-sm btn-danger mt-4">Eliminar</a>
        </div>
    </div>
</div>