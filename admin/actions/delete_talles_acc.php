<?php

require_once "../../functions/autoload.php";

$id = $_GET["id"] ?? false;

if (!$id) {
    Alerta::add_alerta('danger', "ID de talle inválido.");
    header("Location: ../index.php?sec=admin_talles");
    exit;
}

try {
    $talle = Talles::get_talle_x_id($id);

    if (!$talle) {
        Alerta::add_alerta('danger', "El talle no existe.");
        header("Location: ../index.php?sec=admin_talles");
        exit;
    }

    // Verificar si tiene productos asociados
    $productos = $talle->getProductos();
    if (!empty($productos)) {
        Alerta::add_alerta('danger', "No se puede eliminar el talle porque está asociado a productos.");
        header("Location: ../index.php?sec=admin_talles");
        exit;
    }

    // Borrar imagen si existe
    if ($talle->getImg()) {
        Imagen::borrarImagen("../../img/talles/" . $talle->getImg());
    }

    // Eliminar el talle
    $talle->delete();

    Alerta::add_alerta('success', "El talle '" . $talle->getNombre() . "' se eliminó correctamente.");

} catch (Exception $e) {
    Alerta::add_alerta('danger', "El talle no se pudo eliminar.");
}

header("Location: ../index.php?sec=admin_talles");
exit;