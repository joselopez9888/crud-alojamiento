<?php
require_once __DIR__ . "/../models/Alojamiento.php";
require_once __DIR__ . "/../config/database.php";

class AlojamientoController {
    public function listar() {
        $a = new Alojamiento();
        return $a->obtenerTodos();
    }

    public function asignarAUusario($usuario_id, $alojamiento_id) {
        $db = (new Database())->getConnection();
        $sql = "INSERT INTO usuario_alojamientos (usuario_id, alojamiento_id)
                VALUES (:uid, :aid)";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":uid", $usuario_id);
        $stmt->bindParam(":aid", $alojamiento_id);
        return $stmt->execute();
    }

    public function eliminarDeUsuario($usuario_id, $alojamiento_id) {
        $db = (new Database())->getConnection();
        $sql = "DELETE FROM usuario_alojamientos
                WHERE usuario_id = :uid AND alojamiento_id = :aid";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":uid", $usuario_id);
        $stmt->bindParam(":aid", $alojamiento_id);
        return $stmt->execute();
    }

    public function obtenerAlojamientosUsuario($usuario_id) {
        $db = (new Database())->getConnection();
        $sql = "SELECT a.* FROM alojamientos a
                JOIN usuario_alojamientos ua ON a.id = ua.alojamiento_id
                WHERE ua.usuario_id = :uid";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":uid", $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
