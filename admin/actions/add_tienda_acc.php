<?PHP 
require_once "../../functions/autoload.php";

$datosPOST = $_POST;
$datosFILES = $_FILES["imagen"];

// echo "<pre>";
// print_r($datosPOST);
// echo "</pre>";

// echo "<pre>";
// print_r($datosFILES);
// echo "</pre>";

try {
    $img = Imagen::subirImagen("../../img/ropa", $datosFILES);
    $idTienda = Tienda::insert(
        $datosPOST["indumentaria_id"],
        $img,
        $datosPOST['titulo'],
        $datosPOST['descripcion'],
        $datosPOST['precio'],
        $datosPOST['descuento'],
        $datosPOST['subtitulo'],
        $datosPOST['socio'],
        $datosPOST['titulares'],
        $datosPOST['pago']
    );

     Alerta::add_alerta('success', "La camiseta <strong>". $datosPOST['titulo'] . "</strong>(". $datosPOST['precio'] .") se creo correctamente");
     
        }catch(Exception $e) {
            Alerta::add_alerta('danger', "La camiseta no se puede crear, disculpe las molestias ocasionadas");
        }


header("Location: ../index.php?sec=admin_tienda");

?>
