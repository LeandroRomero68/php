<?PHP

class Autenticacion
{

    /**
     * Verifica las credenciales del usuario, y de ser correctas, guarda los datos en la sesión
     * @param string $username El nombre de usuario provisto
     * @param string $password El password provisto
     * @return mixed Devuelve el rol en caso que las credenciales sean correctas, FALSE en caso de que no lo sean y Null en caso que el usuario no se encuentre en la BDD
     */
    public static function log_in(string $usuario, string $password)
    {

        $datosUsuario = Usuario::usuario_x_username($usuario);
        // echo "<pre>";
        // print_r($datosUsuario);
        // echo "</pre>";


        if ($datosUsuario) {

           if ($password === $datosUsuario->getPassword()) {

                // echo "<p>EL PASSWORD ES CORRECTO! LOGUEAR!</p>";

                $datosLogin['username'] = $datosUsuario->getNombre_usuario();
                $datosLogin['nombre_completo'] = $datosUsuario->getNombre_completo();
                $datosLogin['id'] = $datosUsuario->getId();
                $datosLogin['rol'] = $datosUsuario->getRol();

                $_SESSION['loggedIn'] = $datosLogin;

                return $datosLogin['rol'];
            } else {
                Alerta::add_alerta('danger', "El password ingresado no es correcto.");
                return FALSE;
            }
        } else {
            Alerta::add_alerta('warning', "El usuario ingresado no se encontró en nuestra base de datos.");
            return NULL;
        }
    }

    /*LOG OUT */
    public static function log_out()
    {

        if (isset($_SESSION['loggedIn'])) {
            unset($_SESSION['loggedIn']);
        };
    }


   /* VERIFICAR CREDENCIALES*/

    public static function verify($nivel = 0): bool
    {

        if (!$nivel) { //RESTRICCION NIVEL 0 - ACCESO PÚBLICO
            return TRUE; //SIGA PARA ADELANTE!
        }

        if (isset($_SESSION['loggedIn'])) { //RESTRICCION NIVEL 1 o + - ACCESO RESTRINGIDO
           
            if ($nivel > 1) {//RESTRICCION NIVEL 2 - ACCESO ADMINISTRADOR
                
                if (
                    $_SESSION['loggedIn']['rol'] == "admin" 
                    or 
                    $_SESSION['loggedIn']['rol'] == "superadmin"
                    ) {
                    return TRUE;//SIGA PARA ADELANTE!
                } else {
                    Alerta::add_alerta('danger', "No tiene permisos para acceder a esta sección");
                    header('location: /admin/index.php?sec=login');
                }

            } else {
                return TRUE; //SIGA PARA ADELANTE!
            }

        } else {
            $routeMod = $nivel > 1 ? "/admin/" : "";
            header("location: {$routeMod}index.php?sec=login");
        }
    }
}