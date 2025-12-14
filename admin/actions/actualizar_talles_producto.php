<?php
require_once __DIR__ . '/../../functions/autoload.php';

$id_producto = $_POST['id_producto'];
$talles = $_POST['talles'] ?? [];      // Talles seleccionados del checkbox
$talle_nuevo = trim($_POST['talle_nuevo']);   // Nuevo talle ingresado

$db = Conexion::getConexion();

/* ------------------------------------------------------------
   1) Si cargaron un talle nuevo -> lo creamos en la DB
------------------------------------------------------------ */
if ($talle_nuevo !== "") {
    // Ver si ya existe
    $consulta = $db->prepare("SELECT id FROM talles WHERE nombre = ?");
    $consulta->execute([$talle_nuevo]);
    $talle_existente = $consulta->fetchColumn();

    if ($talle_existente) {
        // Ya existía en la DB
        $id_talle_nuevo = $talle_existente;
    } else {
        // Insertarlo
        $insert = $db->prepare("INSERT INTO talles (nombre) VALUES (?)");
        $insert->execute([$talle_nuevo]);
        $id_talle_nuevo = $db->lastInsertId();
    }

    // Lo agregamos a la lista de talles del producto
    $talles[] = $id_talle_nuevo;
}

/* ------------------------------------------------------------
   2) Eliminamos todas las relaciones actuales del producto
------------------------------------------------------------ */
$del = $db->prepare("DELETE FROM talle_x_producto WHERE producto_id = ?");
$del->execute([$id_producto]);

/* ------------------------------------------------------------
   3) Insertamos las nuevas relaciones
------------------------------------------------------------ */
$insertRelacion = $db->prepare("INSERT INTO talle_x_producto (producto_id, talle_id) VALUES (?, ?)");

foreach ($talles as $talle_id) {
    $insertRelacion->execute([$id_producto, $talle_id]);
}

/* ------------------------------------------------------------
   4) Redirección
------------------------------------------------------------ */
header("Location: ../index.php?sec=admin_talles&msg=Cambios guardados");
exit;
