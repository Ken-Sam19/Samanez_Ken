<?php

namespace App\Models\Admin;

use Core\Model;
use PDO;

class Usuarios extends Model
{
    protected $table = 'usuarios';

    public function buscar()
    {
        $sql = "SELECT u.id, u.rol_id, u.nombre, u.apellidos, u.email, u.telefono,
                       u.fecha_registro, u.activo, r.nombre AS nombre_rol
                FROM {$this->table} u
                LEFT JOIN roles r ON r.id = u.rol_id
                ORDER BY u.id DESC";
        $stmt = self::$db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function roles()
    {
        $stmt = self::$db->prepare('SELECT id, nombre FROM roles ORDER BY id');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function rolExiste(int $rolId)
    {
        $stmt = self::$db->prepare('SELECT 1 FROM roles WHERE id = :id');
        $stmt->execute([':id' => $rolId]);
        return (bool)$stmt->fetchColumn();
    }

    public function ver(int $id)
    {
        $sql = "SELECT id, rol_id, nombre, apellidos, email, telefono, activo
                FROM {$this->table}
                WHERE id = :id";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function registrar(array $data)
    {
        $sql = "INSERT INTO {$this->table}
                    (rol_id, nombre, apellidos, email, password_hash, telefono, activo, reset_password, token_password)
                VALUES
                    (:rol_id, :nombre, :apellidos, :email, :password_hash, :telefono, 1, 0, '')";
        $stmt = self::$db->prepare($sql);
        return $stmt->execute([
            ':rol_id' => (int)$data['rol_id'],
            ':nombre' => trim($data['nombre']),
            ':apellidos' => trim($data['apellidos']),
            ':email' => strtolower(trim($data['email'])),
            ':password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':telefono' => trim($data['telefono']) !== '' ? trim($data['telefono']) : null
        ]);
    }

    public function actualizar(array $data)
    {
        $sql = "UPDATE {$this->table}
                SET rol_id = :rol_id,
                    nombre = :nombre,
                    apellidos = :apellidos,
                    email = :email,
                    telefono = :telefono";
        $params = [
            ':rol_id' => (int)$data['rol_id'],
            ':nombre' => trim($data['nombre']),
            ':apellidos' => trim($data['apellidos']),
            ':email' => strtolower(trim($data['email'])),
            ':telefono' => trim($data['telefono']) !== '' ? trim($data['telefono']) : null,
            ':id' => (int)$data['id']
        ];

        if ($data['password'] !== '') {
            $sql .= ", password_hash = :password_hash, reset_password = 0, token_password = ''";
            $params[':password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE id = :id';

        $stmt = self::$db->prepare($sql);
        return $stmt->execute($params);
    }

    public function eliminar(int $id)
    {
        self::$db->beginTransaction();
        try {
            $stmt = self::$db->prepare("UPDATE {$this->table} SET activo = 0 WHERE id = :id AND activo = 1");
            $stmt->execute([':id' => $id]);
            if ($stmt->rowCount() === 0) {
                self::$db->rollBack();
                return false;
            }

            $stmt = self::$db->prepare("UPDATE sesiones SET activa = 0 WHERE usuario_id = :id AND activa = 1");
            $stmt->execute([':id' => $id]);
            self::$db->commit();
            return true;
        } catch (\Throwable $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            throw $e;
        }
    }

    public function restaurar(int $id): bool
    {
        $stmt = self::$db->prepare("UPDATE {$this->table} SET activo = 1 WHERE id = :id AND activo = 0");
        return $stmt->execute([':id' => $id]) && $stmt->rowCount() > 0;
    }

    public function buscarActivoPorEmail(string $email): ?array
    {
        $sql = "SELECT id, nombre, apellidos, email
                FROM {$this->table}
                WHERE email = :email AND activo = 1
                LIMIT 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        return $usuario ?: null;
    }

    public function guardarTokenRecuperacion(int $id, string $token): bool
    {
        $sql = "UPDATE {$this->table}
                SET reset_password = 1, token_password = :token
                WHERE id = :id AND activo = 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':token' => $token, ':id' => $id]);

        return $stmt->rowCount() === 1;
    }

    public function buscarUsuarioConTokenRecuperacion(int $id): ?array
    {
        $sql = "SELECT id, nombre, apellidos, email, token_password
                FROM {$this->table}
                WHERE id = :id AND activo = 1 AND reset_password = 1
                LIMIT 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        return $usuario ?: null;
    }

    public function limpiarTokenRecuperacion(int $id, string $token): bool
    {
        $sql = "UPDATE {$this->table}
                SET reset_password = 0, token_password = ''
                WHERE id = :id AND reset_password = 1 AND token_password = :token";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':id' => $id, ':token' => $token]);

        return $stmt->rowCount() === 1;
    }

    public function actualizarPasswordConToken(int $id, string $token, string $passwordHash): bool
    {
        $sql = "UPDATE {$this->table}
                SET password_hash = :password_hash,
                    reset_password = 0,
                    token_password = ''
                WHERE id = :id
                    AND activo = 1
                    AND reset_password = 1
                    AND token_password = :token";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([
            ':password_hash' => $passwordHash,
            ':id' => $id,
            ':token' => $token
        ]);

        return $stmt->rowCount() === 1;
    }
}