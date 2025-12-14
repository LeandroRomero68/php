<?PHP

class Alerta
{

    /**
     * Registra una alerta en el sitema, guardandola en la sesión
     * @param string $tipo el tipo de alerta danger/warning/success
     * @param string $mensaje El contenido de la alerta
     */
    public static function add_alerta(string $tipo, string $mensaje) {

        $_SESSION['alertas'][] = [
            'tipo' => $tipo,
            'mensaje' => $mensaje
        ];

    }

    /**
     * Vacia la lista de alertas
     */
    public static function clear_alertas() {
        $_SESSION['alertas'] = [];
    }

    /**
     * Devuelve todas las alertas acumuladas en el sistema, y vacia la lista
     * @return string 
     */
    public static function get_alertas() {

        if (!empty($_SESSION['alertas'])) {

            $alertasActuales = "";
            foreach ($_SESSION['alertas'] as $alerta) {
                $alertasActuales .= self::print_alerta($alerta);
            }
            self::clear_alertas();
            return $alertasActuales;
            
        }else {
            return null;
        }

    }


    private static function print_alerta($alerta): string
    {
        $html = "<div class='alert alert-{$alerta['tipo']} alert-dismissible fade show' role='alert'>";
        $html .= $alerta['mensaje'];
        $html .= "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
        $html .= "</div>";    

        return $html;
    }


    /**
     * Devuelve todas las alertas cuando no hay talles.
     * @return string 
     */
    public static function mostrar_alertas(): string {
        if (!isset($_SESSION)) session_start();
        if (empty($_SESSION['alertas'])) return '';

        $html = '';
        foreach ($_SESSION['alertas'] as $alerta) {
            $html .= "<div class='alert alert-{$alerta['tipo']} alert-dismissible fade show text-center' role='alert'>";
            $html .= $alerta['mensaje'];
            $html .= "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
            $html .= "</div>";
        }

        unset($_SESSION['alertas']); // Limpiar después de mostrar
        return $html;
    }
}
