<?PHP 

require_once "../../functions/autoload.php";

// require_once "../../clases/Conexion.php";
// require_once "../../clases/Indumentaria.php";
// require_once "../../clases/Imagen.php";


$postData = $_POST;
$fileData = $_FILES;

// echo "<pre>";
// print_r($postData);
// echo "</pre>";


// echo "<pre>";
// print_r($fileData);
// echo "</pre>";

try {
    $imagen = Imagen::subirImagen("../../img/indumentaria", $fileData['img']);
    Indumentaria::insert(
        $postData['nombre'],
        $postData['descripcion'],
        $imagen,
        ''
    );

} catch (Exception $e) {
    // echo "<pre>";
    // print_r($e);
    // echo "</pre>";
    die("No se pudo cargar el personaje =(");
}

// redireccion 
header('Location: ../index.php?sec=admin_indumentaria');
?>