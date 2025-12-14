<?php
require_once __DIR__ . "/../../functions/autoload.php";

$id_producto = $_GET['id'] ?? null;
$producto = $id_producto ? Producto::buscarPorId($id_producto) : null;

if (!$producto) {
    echo "<div class='alert alert-danger'>ID de producto inválido o producto no encontrado.</div>";
    // Podés mostrar un botón para volver si querés
} else {
    // Mostrar el formulario normalmente
}

// Todos los talles
$talles_todos = Talles::get_talles();

// Los talles asignados al producto (deben devolver array con IDs)
$talles_actuales = $producto->getTalles(); // Por ejemplo: [1,3,5]

?>

<h1 class="text-center m-5">Editar Talles del producto: <?= htmlspecialchars($producto->getTitulo()) ?></h1>

<form action="actions/actualizar_talles_producto.php" method="POST" class="w-50 mx-auto">
    <input type="hidden" name="id_producto" value="<?= $producto->getId() ?>">

    <?php foreach ($talles_todos as $talle): ?>
        <div class="form-check">
            <input 
                class="form-check-input" 
                type="checkbox" 
                name="talles[]" 
                value="<?= $talle->getId() ?>"
                <?= in_array($talle->getId(), $talles_actuales) ? 'checked' : '' ?>
                id="talle_<?= $talle->getId() ?>"
            >
            <label class="form-check-label" for="talle_<?= $talle->getId() ?>">
                <?= htmlspecialchars($talle->getNombre()) ?>
            </label>
        </div>
    <?php endforeach; ?>


<div class="d-flex justify-content-center mt-5">
        <a href="index.php?sec=admin_talles" class="btn btn-warning w-25 text-uppercase">Volver</a>
        <button type="submit" class="btn btn-danger mb-5 auto text-uppercase fs-6 mx-auto">Guardar cambios</button>
    </div>
</form>

