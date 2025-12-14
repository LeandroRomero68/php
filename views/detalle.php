<?PHP

$id = $_GET['id'] ?? 0;
$tienda = Tienda::producto_x_id($id);

    // echo "<pre>";
    // print_r($tienda);
    // echo "</pre>";
?>

<div class="container">

    <div class="row">
        <?PHP if (!empty($tienda)) { ?>
            <div class="col">
                <h1 class="text-center my-5 text-light text-uppercase"> <?= $tienda->getSubtitulo() ?></h1>
                <div class="card mb-5">
                    <div class="row g-0">

                        <div class="d-flex justify-content-start mb-3 p-2">
                            <a href="index.php?sec=productos" class="btn btn-danger"><i class="fa-solid fa-arrow-left"></i></a>
                        </div>

                        <div class="col-md-5">
                            <img src="img/ropa/<?= $tienda->getImg() ?>" class="img-fluid rounded-start border-end" alt="<?= $tienda->getImg() ?><?= $tienda->getTitulo() ?><?= $tienda->getIndumentaria()->$nombre ?>">
                        </div>
                        
                        <div class="col-md-7 d-flex flex-column p-3">
                            <div class="card-body flex-grow-0">
                                <p class="fs-4 m-0 fw-bold text-danger text-uppercase"><?= $tienda->getSubtitulo() ?></p>
                                <h2 class="card-title fs-2 mb-4"><?= $tienda->getTitulo() ?></h2>
                                <p class="card-text"><?= $tienda->getDescripcion() ?></p>
                            </div>

                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><span class="fw-bold">Talles:</span> <?= $tienda->getNombreTalles() ?></li>
                                <li class="list-group-item"><span class="fw-bold">Pago: <i class="fa-brands fa-cc-visa"></i> <i class="fa-brands fa-cc-mastercard"></i> <i class="fa-brands fa-cc-paypal"></i></span> <?= $tienda->getPago() ?></li>
                                <li class="list-group-item"><span class="fw-bold">Publicación:</span> <?= $tienda->getDescripcion() ?></li>
                            </ul>

                            <div class="card-body flex-grow-0 mt-auto">
                                <div class="fs-3 mb-3 fw-bold text-center text-danger"><?= $tienda->precio_formateado() ?></div>
                                <!-- <a href="#" class="btn btn-danger btn-comprar w-100 fw-bold">COMPRAR</a> -->
                                <form action="admin/actions/add_item_acc.php" method="GET" class="row">
                                    <div class="col-6 d-flex align-items-center">
                                        <label for="q" class="fw-bold me-2">Cantidad: </label>
                                        <input type="number" class="form-control" value="1" name="q" id="q">
                                    </div>
                                    <div class="col-6">
                                        <input type="submit" value="AGREGAR A CARRITO" class="btn btn-danger w-100 fw-bold">
                                        <input type="hidden" value="<?= $id ?>" name="id" id="id">

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?PHP } else { ?>
            <div class="col">
                <h1 class="text-center m-5">No se encontró el producto deseado.</h1>
            </div>
        <?PHP } ?>
    </div>

</div>