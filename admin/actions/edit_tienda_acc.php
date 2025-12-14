<?PHP

require_once "../../functions/autoload.php";

$postData = $_POST;
$fileData = $_FILES["imagenNueva"] ?? false;
$id = $_GET["id"] ?? false;


// echo "<pre>";
// print_r($postData);
// echo "</pre>";

// echo "<pre>";
// print_r($fileData);
// echo "</pre>";

// echo "<pre>";
// print_r($id);
// echo "</pre>";


try {
    $producto = Tienda::producto_x_id($id);

    $producto->borrarTalle();

    if (isset($postData["indumentaria"])) {
        foreach ($postData["indumentaria"] as $producto_id) {
            $producto->addTallesProducto($id, $producto_id);
        }
    }
    
    if (!empty($fileData["tmp_name"])) {
        $img = Imagen::subirImagen("../../img/ropa", $fileData);
        if (isset($postData["imagen_og"]) && !empty($postData["imagen_og"])) {
            Imagen::borrarImagen("../../img/ropa/" . $postData["imagen_og"]);
        }
    } else {
        $img = $postData["imagen_og"] ?? null;
    }

    $producto->editarProducto(
        $postData["indumentaria_id"],
        $img,
        $postData['titulo'],
        $postData['subtitulo'],
        $postData['descripcion'],
        $postData['socio'],
        $postData['pago'],
        $postData['precio'],
        $postData['descuento'], 
        $postData['titulares']
    );

    Alerta::add_alerta('success', "La camiseta se editó correctamente");

} catch (Exception $e) {
    Alerta::add_alerta('danger', "La camiseta no se puede editar, disculpe las molestias ocasionadas");
}

header("Location: ../index.php?sec=admin_tienda");
