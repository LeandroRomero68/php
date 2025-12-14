<?php
class Compra
{
    /**
     * Devuelve las compras de un usuario en particular
     * @param int $idUsuario el ID del usuario a mostrar
     */
    public static function compras_x_id_usuario(int $idUsuario): array
    {
        $conexion = Conexion::getConexion();

        $query = "SELECT 
                    compras.id, 
                    compras.fecha, 
                    GROUP_CONCAT(CONCAT(item_x_compra.cantidad, 'x ', producto.titulo) SEPARATOR ', ') AS detalle 
                  FROM compras 
                  JOIN item_x_compra ON compras.id = item_x_compra.compra_id 
                  JOIN producto ON item_x_compra.item_id = producto.id 
                  WHERE compras.id_usuario = ? 
                  GROUP BY (compras.id);";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute([$idUsuario]);

        $result =  $PDOStatement->fetchAll() ?? [];

        return $result ?? [];
    }
}