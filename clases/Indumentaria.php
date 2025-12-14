<?PHP
class Indumentaria
{

    private $id;
    private $nombre;
    private $descripcion;
    private $img;

   /**
     * Devuelve toda la indumentaria presentes en la BBDD
     * @return Indumentaria[] devuelve un array con todos los objetos indumentaria.
     */
    public static function get_indumentaria(): array {
        $objetoPDO = Conexion::getConexion();
        $query = "SELECT * FROM indumentaria;";
        
        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        $resultadoQuery = $PDOStatement->fetchAll();

        return $resultadoQuery;
    }

    /**
     * Devuelve el titulo del indumentaria
     * @param bool $temporadaPrimero define si se usa principalmente la temporada en vez de el nombre real. De no proveerse se asume false
     * 
     * @return string El titulo compuesto por el nombre de civil y la temporada de la indumentaria
     */
    public function getTitulo(bool $temporadaPrimero = FALSE): string
    {

        if ($temporadaPrimero) {
            $resultado = $this->descripcion . " (" . $this->nombre . ")";
        } else {
            $resultado = $this->nombre . " (" . $this->descripcion . ")";
        }

        return $resultado;
    }

    /**
     * Devuelve el listado completo de indumentaria disponibles
     * 
     * @return Indumentaria[] Un array de objetos indumentaria
     */
    public static function listado_completo(): array
    {


        $ObjetoConexion = new Conexion();
        $conexion = $ObjetoConexion->getConexion();
        $query = "SELECT * FROM indumentaria";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        $lista = $PDOStatement->fetchAll();
        return $lista;

    }


    /**
     * Devuelve los datos de un indumentaria en particular
     * @param int $idIndumentaria El ID único del indumentaria a mostrar
     *  
     * @return ?Indumentaria devuelve un objeto indumentaria o null     
     */
    public static function indumentaria_x_id(int $idIndumentaria): ?Indumentaria
    {
        $listado = self::listado_completo();

        foreach ($listado as $i) {
            if ($i->id == $idIndumentaria) {
                return $i;
            }
        }

        return null;
    }


        /**
     * Devuelve los datos de un indumentaria en particular
     * @param int $id El ID único del indumentaria 
     */
    public static function get_x_id(int $id): ?Indumentaria
    {

        $conexion = Conexion::getConexion();
        $query = "SELECT * FROM indumentaria WHERE id = ?";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);

        $PDOStatement->execute([$id]);

        $result = $PDOStatement->fetch();

        return $result ?? null;
    }


        /**
     * Inserta una nueva indumentaria a la base de datos
     * @param string $nombre
     * @param string $descripcion
     * @param int $primera_aparicion El año en el que la indumentaria hizo su primera aparición (4 dígitos)
     * @param string $img ruta a un archivo .jpg o .png 
     */
    public static function insert(string $nombre, string $descripcion, string $img)
    {
        $conexion = Conexion::getConexion();
        $query = "INSERT INTO indumentaria (`nombre`, `descripcion`, `img`) VALUES (:nombre, :descripcion, :img)";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute(
            [
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'img' => $img
                
            ]
        );

    }


       /**
     * Edita los datos de un indumentaria en la base de datos
     * @param string $nombre
     * @param string $descripcion
     * @param int $primera_aparicion El año en el que el indumentaria hizo su primera aparición (4 dígitos)
     * @param string $imagen ruta a un archivo .jpg o .png 
     */
    public function edit($nombre, $descripcion, $img)
    {
        $conexion = Conexion::getConexion();
        $query = "
        UPDATE indumentaria 
        SET nombre = :nombre, descripcion = :descripcion, img = :img 
        WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'img' => $img,
            'id' => $this->id
        ]);
    }

        /**
     * Elimina esta instancia de la base de datos
     */
    public function delete()
    {
        $conexion = Conexion::getConexion();
        $query = "DELETE FROM indumentaria WHERE id = ?";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([$this->id]);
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
     * Get the value of descripcion
     */ 
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set the value of descripcion
     *
     * @return  self
     */ 
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;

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
