<?PHP
class Tienda
{
    private int $id;
    private Indumentaria $indumentaria;
    private string $img;
    private string $titulo;
    private string $subtitulo;
    private string $descripcion;
    private string $socio;
    private string $pago;
    private float $precio;
    private int $descuento;
    private string $titulares;
    private array $talles;

     private static $crearValores = ['id', 'img', 'titulo', 'subtitulo', 'descripcion', 'socio', 'pago', 'precio', 'descuento', 'titulares'];


/**
     * Devuelve una instancia del objeto Tienda, con sus propiedades configuradas.
     * @return Tienda
     */
    private static function crearTienda($datosTienda): Tienda {
        // echo "<pre>";
        // print_r($datosTienda);
        // echo "</pre>";

        $tienda = new self();
        foreach (self::$crearValores as $valor) {
            $tienda->{$valor} = $datosTienda[$valor];
        }

        $tienda->indumentaria = Indumentaria::get_x_id($datosTienda["indumentaria_id"]);

        
        $tallesIds = !empty($datosTienda["talles_ids"]) ? explode (",", $datosTienda["talles_ids"]) : [];

        $talles = [];
        foreach ($tallesIds as $talleId) {
            $talle = Talles::get_talle_x_id($talleId);
            if ($talle) {
                $talles[] = $talle;
            }
        }

        $tienda->talles = $talles;

        return $tienda;
    }

    /**
     * Devuelve las indumentarias titulares.
     * @param string solamente las titulares.
     * 
     * @return Tienda[] Un Array lleno de instancias de objeto Tienda
     */
    public static function camisetas_titulares(string $titulares): array
    {
        $resultado = [];

        $catalogo = self::productos();

        foreach ($catalogo as $t) {
            if ($t->titulares === $titulares) {
                $resultado[] = $t;
            }
        }

        return $resultado;
    }

    /**
     * Devuelve todos los productos que tenga un precio menor o igual al provisto
     * @param int el precio que quiero utilizar como medida. Si no se provee, se asumirá $1500-
     * 
     * @return Tienda[] Un Array lleno de instancias de objeto Tienda
     */
    public static function productos_oferta(int $precioMinimo = 35000): array
    {
        $resultado = [];

        $catalogo = self::productos();

        foreach ($catalogo as $p) {
            if ($p->precio <= $precioMinimo) {
                $resultado[] = $p;
            }
        }

        return $resultado;
    }

    /**
     * Devuelve el catálgo completo
     * 
     * @return Tienda[] Un array de objetos Tienda
     */
    public static function productos(): array
    {           
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT
        producto.*,
        GROUP_CONCAT(t.id) AS talles_ids
        FROM producto
        LEFT JOIN talle_x_producto AS txp ON producto.id = txp.producto_id
        LEFT JOIN talles AS t ON txp.talle_id = t.id
        GROUP BY producto.id;";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute();

        // echo "<pre>";
        // echo print_r($PDOStatement->fetch());
        // echo "</pre>";

       $catalogo =[];

        while ($result = $PDOStatement->fetch()) {
            $catalogo[] = self::crearTienda($result);
        }
     
        return $catalogo;

    }

    /**
     * Devuelve el catalogo de productos de indumentaria en particular
     * @param int $indumentaria Un integer con el id de la indumentaria a buscar
     * 
     * @return Tienda[] Un Array lleno de instancias de objeto Tienda.
     */
    public static function catalogo_por_indumentaria(int $idIndumentaria): array
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT
        producto.*,
        GROUP_CONCAT(t.id) AS talles_ids
        FROM producto
        LEFT JOIN talle_x_producto AS txp ON producto.id = txp.producto_id
        LEFT JOIN talles AS t ON txp.talle_id = t.id
        WHERE producto.indumentaria_id = ?
        GROUP BY producto.id;";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute([$idIndumentaria]);

        $catalogo =[];

        while ($result = $PDOStatement->fetch()) {
            $catalogo[] = self::crearTienda($result);
        }
     
        return $catalogo;
    }

    /**
     * Devuelve los datos de un producto en particular
     * @param int $idProducto El ID único del producto a mostrar
     *  
     * @return ?Tienda devuelve un objeto tienda o null     
     */
    public static function producto_x_id(int $idProducto): ?Tienda
    {
        $conexion = (new Conexion())->getConexion();
        $query ="SELECT
            producto.*,
            GROUP_CONCAT(t.id) AS talles_ids 
            FROM producto
            LEFT JOIN talle_x_producto AS txp ON producto.id = txp.producto_id
            LEFT JOIN talles AS t ON txp.talle_id = t.id
            WHERE producto.id = ?   
            GROUP BY producto.id";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute([$idProducto]);

        $result = self::crearTienda($PDOStatement->fetch());

        return $result ?? null;
    }


    /**
     * Devuelve el nombre completo de la edición
     */
    public function nombre_completo(): string
{
    return $this->subtitulo . ' ' . $this->titulo . ' - ' . $this->indumentaria->getTitulo();
}

    /**
     * Esta método devuelve las primeras x palabras de la bajada 
     * 
     * @param int $cantidad Esta es la cantidad de palabras a extraer (Opcional)
     */
    public function descripcion_reducida(int $cantidad = 10): string
    {
        $texto = $this->descripcion;

        $array = explode(" ", $texto);
        if (count($array) <= $cantidad) {
            $resultado = $texto;
        } else {
            array_splice($array, $cantidad);
            $resultado = implode(" ", $array) . "...";
        }

        return $resultado;
    }

    /**
     * Devuelve el precio de la unidad, formateado correctamente
     */
    public function precio_formateado(): string
    {
        return "$" . number_format($this->precio, 2, ",", ".");
    }

    /**
    * Agrega un nuevo producto a la BBDD.
    * @param int $indumentaria_id
    * @param string $img
    * @param string $titulo
    * @param string $descripcion
    * @param int $precio
    * @param int $subtitulo
    * @param int $socio
    * @param int $pago
    * @param int $titulares
    * @param int $descuento
    
    */

    public static function insert($indumentaria_id, $img, $titulo, $descripcion, $precio, $descuento, $subtitulo, $socio, $titulares, $pago): int
    {
        $objetoPDO = Conexion::getConexion();
        $query = "INSERT INTO producto 
    (id, indumentaria_id, img, titulo, subtitulo, descripcion, socio, pago, precio, descuento, titulares)
    VALUES 
    (NULL, :indumentaria_id, :img, :titulo, :subtitulo, :descripcion, :socio, :pago, :precio, :descuento, :titulares)";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute([
            "indumentaria_id" => $indumentaria_id,
            "img" => $img,
            "titulo" => $titulo,
            "descripcion" => $descripcion,
            "precio" => $precio,
            "descuento" => $descuento,
            "subtitulo" => $subtitulo,
            "socio" => $socio,
            "titulares" => $titulares,
            "pago" => $pago

        ]);
        return $objetoPDO->lastInsertId();
    }

/**
    * Actualiza los datos de un producto en la BBDD
    * @param int $indumentaria_id
    * @param string $img
    * @param string $titulo
    * @param int $subtitulo
    * @param string $descripcion
    * @param int $socio
    * @param int $pago
    * @param int $precio
    * @param int $descuento
    * @param int $titulares
    */
    public function editarProducto($indumentaria_id, $img, $titulo, $subtitulo, $descripcion, $socio, $pago, $precio, $descuento, $titulares)
    {
        $objetoPDO = Conexion::getConexion();
        $query = "UPDATE producto SET
        indumentaria_id = :indumentaria_id, 
        img = :img, 
        titulo = :titulo,
        subtitulo = :subtitulo,
        descripcion = :descripcion,
        socio = :socio,
        pago = :pago,
        precio = :precio,
        descuento = :descuento,
        titulares = :titulares  
        WHERE id = :id";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute([
            "id" => $this->id,
            "indumentaria_id" => $indumentaria_id,
            "img" => $img,
            "titulo" => $titulo,
            "subtitulo" => $subtitulo,
            "descripcion" => $descripcion,
            "socio" => $socio,
            "pago" => $pago,
            "precio" => $precio,
            "descuento" => $descuento,
            "titulares" => $titulares
        ]);
    }

     /**
     * Agrega los talles de un producto nuevo a la BBDD.
     * @param int $indumentaria_id
     * @param int $talle_id
     */
    public static function addTallesProducto(int $indumentaria_id, int $talle_id)
    {
        $conexion = Conexion::getConexion();
        $query = "INSERT INTO talle_x_producto VALUES (NULL, :indumentaria_id, :talle_id)";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            "indumentaria_id" => $indumentaria_id,
            "talle_id" => $talle_id
        ]);
    }

      /**
     * Vacía la lista de Ropa de un producto
     */
    public function borrarTalle()
    {
        $conexion = Conexion::getConexion();
        $query = "DELETE FROM talle_x_producto WHERE producto_id = :producto_id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            "producto_id" => $this->id
        ]);
    }

        /**
     * Elimina un producto de la base de datos.
     */

     public function delete()
     {
         $objetoPDO = Conexion::getConexion();
         $query = "DELETE FROM producto WHERE id = ?";
 
         $PDOStatement = $objetoPDO->prepare($query);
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
     * Get the value of titulo
     */ 
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set the value of titulo
     *
     * @return  self
     */ 
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;

        return $this;
    }

    /**
     * Get the value of subtitulo
     */ 
    public function getSubtitulo()
    {
        return $this->subtitulo;
    }

    /**
     * Set the value of subtitulo
     *
     * @return  self
     */ 
    public function setSubtitulo($subtitulo)
    {
        $this->subtitulo = $subtitulo;

        return $this;
    }

    /**
     * Get the value of socio
     */ 
    public function getSocio()
    {
        return $this->socio;
    }

    /**
     * Set the value of socio
     *
     * @return  self
     */ 
    public function setSocio($socio)
    {
        $this->socio = $socio;

        return $this;
    }

    /**
     * Get the value of pago
     */ 
    public function getPago()
    {
        return $this->pago;
    }

    /**
     * Set the value of pago
     *
     * @return  self
     */ 
    public function setPago($pago)
    {
        $this->pago = $pago;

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
     * Get the value of precio
     */ 
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * Set the value of precio
     *
     * @return  self
     */ 
    public function setPrecio($precio)
    {
        $this->precio = $precio;

        return $this;
    }

    /**
     * Get the value of descuento
     */ 
    public function getDescuento()
    {
        return $this->descuento;
    }

    /**
     * Set the value of descuento
     *
     * @return  self
     */ 
    public function setDescuento($descuento)
    {
        $this->descuento = $descuento;

        return $this;
    }

    /**
     * Get the value of titulares
     */ 
    public function getTitulares()
    {
        return $this->titulares;
    }

    /**
     * Set the value of titulares
     *
     * @return  self
     */ 
    public function setTitulares($titulares)
    {
        $this->titulares = $titulares;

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

    /**
     * Get the value of indumentaria
     */ 
    public function getIndumentaria()
    {
        return $this->indumentaria;
    }

    /**
     * Set the value of indumentaria
     *
     * @return  self
     */ 
    public function setIndumentaria($indumentaria)
    {
        $this->indumentaria = $indumentaria;

        return $this;
    }

    /**
     * Get the value of talles
     */ 
    public function getTalles()
    {
        return $this->talles;
    }

    public function getNombreTalles()
    {
        // $talles = "";
        // foreach ($this->talles as $talle) {
        //     $talles = $talles . $talle->nombre . "|";
        // }

        // return $talles;

        $talles = "";
        foreach ($this->talles as $talle){
            $talles .= $talle->getNombre();
            $talles .= " | ";
        }
        return $talles;
    }
    /**
     * Set the value of talles
     *
     * @return  self
     */ 
    public function setTalles($talles)
    {
        $this->talles = $talles;

        return $this;
    }
}