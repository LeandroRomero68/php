<?PHP
require_once "../../functions/autoload.php";

$postData = $_POST;

// echo "<pre>";
// print_r($_POST);
// echo "</pre>";

$login = Autenticacion::log_in($postData['username'], $postData['pass']);



if ($login) {

    if($login == "usuario"){ 
        header('location: ../../index.php');
    }else{
        header('location: ../index.php?sec=dashboard');
    }
    
} else {
    header('location: ../../index.php?sec=login');
}

