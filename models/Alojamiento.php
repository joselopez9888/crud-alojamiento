<?php
require_once __DIR__ . "/../config/database.php";

class Alojamiento {
    private $conn;
    private $table = "alojamientos";

    public $id;
    public $nombre;
    public $descripcion;
    public $imagen;
    public $precio;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear() {
        $sql = "INSERT INTO " . $this->table . " (nombre, descripcion, imagen, precio)
                VALUES (:nombre, :descripcion, :imagen, :precio)";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":descripcion", $this->descripcion);
        $stmt->bindParam(":imagen", $this->imagen);
        $stmt->bindParam(":precio", $this->precio);

        return $stmt->execute();
    }
}
