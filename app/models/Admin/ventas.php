<?php
namespace App\Models\Admin;
use Core\Model;
use PDO;

class Ventas extends Model{
    protected $table = 'ventas';
    protected $table_detalle = 'detalle_ventas';

    public function ver_detalle_ventas_Id_producto(Int $id){
        $sql ="SELECT * FROM {$this->table_detalle} WHERE producto_id = :id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarProductosVendidos()
    {
        $sql = "SELECT
                    v.id AS venta_id,
                    v.fecha_venta,
                    v.estado,
                    p.nombre AS producto_nombre,
                    p.codigo_sku,
                    dv.cantidad,
                    dv.precio_unitario,
                    dv.subtotal
                FROM {$this->table_detalle} dv
                INNER JOIN {$this->table} v ON v.id = dv.venta_id
                INNER JOIN productos p ON p.id = dv.producto_id
                ORDER BY v.fecha_venta DESC, v.id DESC, dv.id DESC";

        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }
    
}