<?php
require_once __DIR__ . "/../../functions/autoload.php";

?>

<h1 class="text-center m-5">Actualizar Talles del Producto</h1>

<form action="actions/crear_talle.php" method="POST" enctype="multipart/form-data">
    <h2 class="text-center my-4">Crear nuevo talle</h2>

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre del talle</label>
        <input type="text" class="form-control" name="nombre" required>
    </div>

    <div class="mb-3">
        <label for="img" class="form-label">Imagen del talle</label>
        <input class="form-control" type="file" id="img" name="img">
    </div>

    <button class="btn btn-dark w-100" type="submit">Crear talle</button>
</form>
