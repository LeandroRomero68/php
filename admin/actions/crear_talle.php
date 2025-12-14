<?php
require_once __DIR__ . "/../../functions/autoload.php";

$nombre = $_POST['nombre'] ?? null;
$img = $_FILES['img'] ?? null;

if (!$nombre) {
    header("Location: ../index.php?sec=actualizar_talles&error=1");
    exit;
}

$nombreImagen = null;

if ($img && $img['tmp_name']) {
    $nombreImagen = time() . "_" . $img['name'];
    $rutaDestino = __DIR__ . "/../../img/talles/" . $nombreImagen;
    move_uploaded_file($img['tmp_name'], $rutaDestino);
}

Talles::crear($nombre, $nombreImagen);

// 🔥 REDIRECCIÓN CORRECTA
header("Location: ../index.php?sec=admin_talles&ok=1");
exit;
