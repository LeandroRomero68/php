<?PHP

require_once "../../functions/autoload.php";

$id = $_GET['id'] ?? FALSE;

try {
    $indumentaria = indumentaria::get_x_id($id);
    $indumentaria->delete();
    Imagen::borrarImagen("../../img/indumentaria/" . $indumentaria->getImg());

} catch (Exception $e) {
    // echo "<pre>";
    // print_r($e);
    // echo "</pre>";
    die("No se pudo eliminar la indumentaria");
}
header('Location: ../index.php?sec=admin_indumentaria');