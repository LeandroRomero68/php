<?PHP 
     $catalogo = Tienda::productos();

    // echo "<pre>";
    // print_r($catalogo);
    // echo "</pre>";

?>

<div class=" d-flex justify-content-center p-5">
    <div>
        <h1 class="text-center mb-5 fw-bold fw-bold text-light text-uppercase">Tienda River Plate</h1>
        <div class="container">
            <div class="row">

            <?PHP foreach ($catalogo as $tienda) { ?>
                <div class="col-12 col-md-4">
                <div class="card mb-3">
                <!-- <div class="position-relative">
                                <article class="rounded-4 text-center">
                                    <span class="position-absolute top-0 start-0 ms-5 translate-middle badge rounded-pill fs-6 bg-success text-uppercase">10% off</span>
                                </article>
                            </div> -->
                    <img src="img/ropa/<?= $tienda->getImg()?>" class="card-img-top" alt="<?= $tienda->getImg() ?>">
                    <div class="card-body">
                        <p class="fs-6 m-0 fw-bold text-danger"><?= $tienda->getsubtitulo() ?></p>
                        <h2 class="card-title"><?= $tienda->getTitulo() ?></h2>
                        <p class="card-text"><?= $tienda->descripcion_reducida() ?></p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><span class="fw-bold">Talles:</span> <?= $tienda->getNombreTalles() ?></li>
                        <li class="list-group-item"><span class="fw-bold">Pago: <i class="fa-brands fa-cc-visa"></i> <i class="fa-brands fa-cc-mastercard"></i> <i class="fa-brands fa-cc-paypal"></i></span> <?= $tienda->getPago() ?></li>
                        <li class="list-group-item"><span class="fw-bold">Socios:</span> <?= $tienda->getsocio() ?></li>
                    </ul>
                    <div class="card-body">
                    <p class="text-center fs-3 fw-bold"><span class="text-danger fs-3"></span><del><?= $tienda->precio_formateado() ?></del><span class="ms-2 fs-1"><span class="text-danger fs-1">$</span><?= $tienda->getDescuento() ?></span></p>
                        <div class="p-3 d-flex justify-content-around">   
                                            <a href="index.php?sec=detalle&id=<?= $tienda->getId() ?>" class="btn btn-danger pe-3 ps-3 text-uppercase fw-bold">VER MÁS

                                            <a href="#" class="btn btn-dark pe-4 ps-4 text-uppercase"><i class="fa-regular fa-heart"></i></a>

                                            <button type="button" class="btn btn-dark position-relative">
                                                <i class="fa-solid fa-cart-shopping pe-2 ps-2"></i>
                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                        99+
                                                    <span class="visually-hidden">unread messages</span></span>
                                            </button>
                                            </div>

                        
                    </div>
                </div>
                </div>

                <?PHP } ?>
                        </div>
                    </div>
                </div>
                </div>