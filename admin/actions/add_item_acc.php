<?PHP 

require_once "../../functions/autoload.php";

// echo "<pre>";
// print_r($_GET);
// echo "</pre>";

$id = $_GET['id'] ?? FALSE;
$q = $_GET['q'] ?? 1;

if($id) {
    Carrito::add_item($id, $q);
    header('location: ../../index.php?sec=carrito');
}