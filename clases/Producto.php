<?php

class Producto
{
    private $id;
    private $titulo;
    private $descripcion;
    private $precio;
    private $stock;
    private $imagen;
    private $categoria_id;

    /**
     * Buscar un producto por su ID (devuelve un objeto)
     *
     * @param int $id
     * @return ?Producto
     */
    public static function buscarPorId(int $id): ?Producto
    {
        $db = Conexion::getConexion();
        $id = (int)$id;

        $query = "SELECT * FROM producto WHERE id = $id LIMIT 1";
        $res = $db->query($query);

        if ($res === false) return null;

        return $res->fetchObject(self::class);
    }

    /**
     * Obtener todos los productos como objetos
     *
     * @return Producto[]
     */
    public static function get_productos(): array
    {
        $db = Conexion::getConexion();
        $query = "SELECT * FROM producto";

        $stmt = $db->prepare($query);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtener todos los IDs de los talles asignados a este producto
     *
     * @return int[]
     */
    public function getTalles(): array
    {
        $db = Conexion::getConexion();
        $query = "SELECT talle_id FROM talle_x_producto WHERE producto_id = $this->id";

        $res = $db->query($query);
        return $res->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }

    // --------- Getters ---------

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getStock()
    {
        return $this->stock;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    public function getCategoriaId()
    {
        return $this->categoria_id;
    }
}