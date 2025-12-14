<?PHP
class Talles
{

    private $id;
    private $nombre;
    private $img;

    public static function buscarPorId(int $id): ?Talles
{
    return self::get_talle_x_id($id);
}

    public function delete()
{
    $conexion = Conexion::getConexion();
    $query = "DELETE FROM talles WHERE id = :id";

    $stmt = $conexion->prepare($query);
    $stmt->execute([":id" => $this->id]);
}

    public function getTalles(): array
{
    $conexion = Conexion::getConexion();
    $query = "SELECT talle_id FROM talle_x_producto WHERE producto_id = ?";

    $stmt = $conexion->prepare($query);
    $stmt->execute([$this->id]);

    return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
}

/* ============================================================
       CREAR TALLE CON O SIN IMAGEN
       ============================================================ */
    public static function crear(string $nombre, ?string $img = null)
    {
        $db = Conexion::getConexion();
        $query = "INSERT INTO talles (nombre, img) VALUES (:nombre, :img)";

        $stmt = $db->prepare($query);
        $stmt->execute([
            ":nombre" => $nombre,
            ":img" => $img
        ]);
    }

    /**
     * Inserta un nuevo talle con imagen en la base de datos
     * 
     * @param string $nombre El nombre del talle
     * @param ?string $img Nombre del archivo de imagen (o null si no se subió)
     */
    public static function agregarTalleConImagen(string $nombre, ?string $img)
    {
        $objetoPDO = Conexion::getConexion();
        $query = "INSERT INTO talles (nombre, img) VALUES (:nombre, :img)";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute([
            ":nombre" => $nombre,
            ":img" => $img
        ]);
    }

    /**
     * Edita un talle existente (nombre e imagen opcional)
     *
     * @param string $nombre Nuevo nombre del talle
     * @param ?string $img Nuevo nombre de imagen (si es null, no se actualiza)
     */
    public function editarTalle(string $nombre, ?string $img = null)
    {
        $objetoPDO = Conexion::getConexion();

        if ($img) {
            $query = "UPDATE talles SET nombre = :nombre, img = :img WHERE id = :id";
            $params = [
                ":nombre" => $nombre,
                ":img" => $img,
                ":id" => $this->id
            ];
        } else {
            $query = "UPDATE talles SET nombre = :nombre WHERE id = :id";
            $params = [
                ":nombre" => $nombre,
                ":id" => $this->id
            ];
        }

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute($params);
    }

     /**
     * Devuelve todos los productos asociados a este talle
     * @return array Lista de productos (como objetos genéricos)
     */
    public function getProductos(): array
    {
        $conexion = Conexion::getConexion();
        $id = (int) $this->id;

        $sql = "
            SELECT p.*
            FROM producto p
            INNER JOIN talle_x_producto txp ON txp.producto_id = p.id
            WHERE txp.talle_id = $id
        ";

        $resultado = $conexion->query($sql);
        return $resultado->fetchAll(PDO::FETCH_OBJ);
    }



    /**
     * Devuelve todos los talles presentes en la BBDD
     * @return Talles[] devuelve un array con todos los objetos Talle.
     */
    public static function get_talles(): array
    {
        $objetoPDO = Conexion::getConexion();
        $query = "SELECT * FROM talles;";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        $resultadoQuery = $PDOStatement->fetchAll();

        return $resultadoQuery;
    }

// /**
//      * Edita un talle en la base de datos.
//      * 
//      * @param string $nombre El nuevo nombre del talle.
//      */
//     public function editarColor(string $nombre, string $hex)
//     {
//         $objetoPDO = Conexion::getConexion();
//         $query = "UPDATE talles SET nombre = :nombre = WHERE id = :id";

//         $PDOStatement = $objetoPDO->prepare($query);
//         $PDOStatement->execute([
//             "nombre" => $nombre,
//             "id" => $this->id
//         ]);
//     }

        /**
     * Devuelve los datos de un talle
     * @param int $id El ID del talle
     * @return ?Talles Objeto Talle o null si no existe
     */
    public static function get_talle_x_id(int $id): ?Talles
    {
        $objetoPDO = Conexion::getConexion();
        $query = "SELECT * FROM talles WHERE id = ?";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([$id]);

        return $PDOStatement->fetch() ?: null;
    }

        /**
     * Inserta un nuevo talle en la base de datos
     * 
     * @param string $nombre El nombre del talle
     */
    public static function agregarTalle(string $nombre)
    {
        $objetoPDO = Conexion::getConexion();
        $query = "INSERT INTO `talles` (`nombre`) VALUES (:nombre)";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute([
            ":nombre" => $nombre
        ]);
    }

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nombre
     */ 
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set the value of nombre
     *
     * @return  self
     */ 
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get the value of img
     */ 
    public function getImg()
    {
        return $this->img;
    }

    /**
     * Set the value of img
     *
     * @return  self
     */ 
    public function setImg($img)
    {
        $this->img = $img;

        return $this;
    }
}

