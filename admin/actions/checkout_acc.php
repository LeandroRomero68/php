<?PHP
require_once "../../functions/autoload.php";

$items = Carrito::get_carrito();
$userID = $_SESSION['loggedIn']['id'] ?? FALSE;

    try {

        if ($userID) {

            $datosCompra = [
                "id_usuario" => $userID,
                "fecha" => date("Y-m-d H:i:s"),
                "importe" => Carrito::precio_total()
            ];

            $detalleCompra = [];

            foreach ($items as $key => $value) {
                $detalleCompra[$key] = $value['cantidad'];
            }

            Checkout::insert_checkout_data($datosCompra, $detalleCompra);
            Carrito::clear_items();

            Alerta::add_alerta('success', "Su compra fue realizada con exito.");

        } else {
            Alerta::add_alerta('warning', "Su session expiro. Por favor, ingrese nuevamente");
            header('location: ../../index.php?sec=login');
        }

    } catch (Exception $e) {
        Alerta::add_alerta('warning', "No se pudo finalizar la compra");
    }

    header('location: ../../index.php?sec=panel_usuario');