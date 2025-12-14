<?PHP

require_once "../../functions/autoload.php";

$id = $_GET['id'] ?? FALSE;

$postData = $_POST;
$fileData = $_FILES['imagen'];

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

    $indumentaria = Indumentaria::get_x_id($id);

    if (!empty($fileData['tmp_name'])) {
        //EL USUARIO DECIDIÓ REEMPLAZAR LA IMÁGEN
        $imagen = Imagen::subirImagen("../../img/indumentaria", $fileData);
        Imagen::borrarImagen("../../img/indumentaria/".$indumentaria->getImg());
    }else{
        $imagen = $postData['imagen_og'];
    }

    
    $indumentaria->edit(
        $postData['nombre'],
        $postData['descripcion'],
        $imagen);



} catch (Exception $e) {
    // echo "<pre>";
    // print_r($e);
    // echo "</pre>";
    die("No se pudo editar el indumentaria =(");
}

header('Location: ../index.php?sec=admin_indumentaria');