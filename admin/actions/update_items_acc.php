<?PHP 

require_once "../../functions/autoload.php";

// echo "<pre>";
// print_r($_POST);
// echo "</pre>";

$postData = $_POST;

if(!empty($postData)){
    Carrito::actualizar_cantidades($postData['q']);
    header('location: ../../index.php?sec=carrito');
}