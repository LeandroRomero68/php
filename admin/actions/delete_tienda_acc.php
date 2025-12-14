<?PHP 

require_once "../../functions/autoload.php";

$id = $_GET["id"] ?? false;

try {
    $producto = Tienda::producto_x_id($id);
    $producto->delete();

    Imagen::borrarImagen("../../img/ropa" . $producto->getImg());
    Alerta::add_alerta('danger', "La indumentaria ". $producto->getTitulo(). " se eliminó correctamente");
   


}catch(Exception $e) {
    // if($e->getCode()  == 23000){
    //     Alerta::add_alerta('danger', "La indumentaria no se puede eliminar porque esta en una relación con otra entidad");
    // }else{
    //     Alerta::add_alerta('danger', "La indumentaria no se puede eliminar pongase en contacto con servicio técnico");
    // }

}
header("Location: ../index.php?sec=admin_tienda");
