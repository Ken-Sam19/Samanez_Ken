<?php

namespace App\Models\Admin;

use Core\Model;
use PDO;

class Productos extends Model
{
    protected $table = 'productos';

    public function registrar($data)
    {
        if (
            empty($data['categoria']) ||
            empty($data['codigo']) ||
            empty($data['nombre']) ||
            !isset($data['precio']) ||
            !isset($data['stock'])
        ) {
            return false;
        }

        $sql = "INSERT INTO {$this->table} (categoria_id, codigo_sku, nombre, descripcion, precio_venta, stock_actual)
                VALUES (:categoria_id, :codigo_sku, :nombre, :descripcion, :precio_venta, :stock_actual)";

        $params = [
            ':categoria_id' => (int)$data['categoria'],
            ':codigo_sku' => trim($data['codigo']),
            ':nombre' => trim($data['nombre']),
            ':descripcion' => trim($data['descripcion'] ?? ''),
            ':precio_venta' => (float)$data['precio'],
            ':stock_actual' => (int)$data['stock']
        ];

        $stmt = self::$db->prepare($sql);
        return $stmt->execute($params);
    }

    public function buscar() {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre FROM {$this->table} p INNER JOIN categorias c ON p.categoria_id = c.id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver(Int $id)
    {
        $params = [':id' => $id];
        $sql = "SELECT * FROM {$this->table} WHERE id=:id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($data)
    {
        if (
            empty($data['id']) ||
            empty($data['categoria']) ||
            empty($data['codigo']) ||
            empty($data['nombre']) ||
            !isset($data['precio']) ||
            !isset($data['stock']) ||
            !isset($data['estado'])
        ) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET categoria_id = :categoria_id,
                    codigo_sku = :codigo_sku,
                    nombre = :nombre,
                    descripcion = :descripcion,
                    precio_venta = :precio_venta,
                    stock_actual = :stock_actual,
                    activo = :activo
                WHERE id = :id";

        $params = [
            ':categoria_id' => (int)$data['categoria'],
            ':codigo_sku' => trim($data['codigo']),
            ':nombre' => trim($data['nombre']),
            ':descripcion' => trim($data['descripcion'] ?? ''),
            ':precio_venta' => (float)$data['precio'],
            ':stock_actual' => (int)$data['stock'],
            ':activo' => (int)$data['estado'],
            ':id' => (int)$data['id']
        ];

        $stmt = self::$db->prepare($sql);
        return $stmt->execute($params);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);

    }
}
