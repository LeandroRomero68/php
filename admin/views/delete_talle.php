<?php
$id = $_GET["id"] ?? false;

if(!$id){
    echo "<div class='alert alert-danger'>ID de talle inválido.</div>";
    exit;
}

$talle = Talles::buscarPorId($id);

if(!$talle){
    echo "<div class='alert alert-danger'>El talle no existe.</div>";
    exit;
}
?>

<div class="row my-5 text-center text-dark">
    <h1>¿Estás seguro que querés eliminar este talle?</h1>
</div>

<div class="container">
    <div class="row d-flex flex-column justify-content-center align-items-center">
        
        <div class="col-12 col-md-6 col-lg-4 fs-3 text-dark fw-bold text-center text-uppercase">
            <p><?= $talle->getNombre() ?></p>
        </div>

        <?php if ($talle->getImg()) { ?>
        <div class="col-12 col-md-6 col-lg-4 mb-3 rounded-4 p-3 bg-whitesmoke">
            <img src="../img/talles/<?= $talle->getImg() ?>" 
                 alt="<?= $talle->getNombre() ?>" 
                 class="d-block mx-auto rounded-4 w-100">
        </div>
        <?php } ?>

        <div class="d-flex justify-content-center gap-2">
            <a href="actions/delete_talles_acc.php?id=<?= $talle->getId() ?>" 
               class="d-block btn btn-sm btn-danger mt-4">Eliminar</a>
        </div>

    </div>
</div>
