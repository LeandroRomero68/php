<?php
$producto_id = $_POST['producto_id'] ?? null;
$talle_id = $_POST['talle_id'] ?? null;

if ($producto_id && $talle_id) {
    Talle_x_Producto::agregar_talle_a_producto($producto_id, $talle_id);
}

header("Location: ../views/talle_x_producto.php?producto_id=" . $producto_id);
exit;