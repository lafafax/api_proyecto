<?php
require_once __DIR__ . '/../core/Model.php';

class Favorito extends Model {

    public function obtener(int $idUsuario): array {
        $sql = "SELECT f.id_favorito, p.id AS id_producto, p.nombre, p.descripcion, p.imagen, p.precio
                FROM favoritos f
                INNER JOIN products p ON p.id = f.id_producto
                WHERE f.id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function agregar(int $idUsuario, int $idProducto): bool {
        if ($this->existe($idUsuario, $idProducto)) return true;
        $sql = "INSERT INTO favoritos (id_usuario, id_producto) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$idUsuario, $idProducto]);
    }

    public function existe(int $idUsuario, int $idProducto): bool {
        $sql = "SELECT 1 FROM favoritos WHERE id_usuario = ? AND id_producto = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idUsuario, $idProducto]);
        return (bool)$stmt->fetch();
    }

    public function eliminar(int $idUsuario, int $idProducto): bool {
        $sql = "DELETE FROM favoritos WHERE id_usuario = ? AND id_producto = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$idUsuario, $idProducto]);
    }

    public function vaciar(int $idUsuario): bool {
        $sql = "DELETE FROM favoritos WHERE id_usuario = ?";
        $stmt = $this->db->prepare([$idUsuario]);
        return $stmt->execute([$idUsuario]);
    }
}
