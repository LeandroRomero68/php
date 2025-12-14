<?php

class Talle_x_Producto
{
    private $id;
    private $producto_id;
    private $talle_id;

    /**
     * Devuelve todos los talles asociados a un producto
     * @param int $producto_id
     * @return array
     */
    public static function get_talles_por_producto(int $producto_id): array
    {
        $objetoPDO = Conexion::getConexion();
        $query = "SELECT txp.*, t.nombre AS nombre_talle
                  FROM talle_x_producto txp
                  JOIN talles t ON txp.talle_id = t.id
                  WHERE txp.producto_id = ?";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute([$producto_id]);

        return $PDOStatement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Agrega un talle a un producto
     */
    public static function agregar_talle_a_producto(int $producto_id, int $talle_id)
    {
        $objetoPDO = Conexion::getConexion();
        $query = "INSERT INTO talle_x_producto (producto_id, talle_id) VALUES (?, ?)";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute([$producto_id, $talle_id]);
    }

    /**
     * Elimina un registro por ID
     */
    public static function eliminar(int $id)
    {
        $objetoPDO = Conexion::getConexion();
        $query = "DELETE FROM talle_x_producto WHERE id = ?";

        $PDOStatement = $objetoPDO->prepare($query);
        $PDOStatement->execute([$id]);
    }

    /**
     * Getters y setters (opcional, por si querés usarlos)
     */
    public function getId()
    {
        return $this->id;
    }

    public function getProducto_id()
    {
        return $this->producto_id;
    }

    public function getTalle_id()
    {
        return $this->talle_id;
    }

    public function setProducto_id($producto_id)
    {
        $this->producto_id = $producto_id;
        return $this;
    }

    public function setTalle_id($talle_id)
    {
        $this->talle_id = $talle_id;
        return $this;
    }
}
?>
