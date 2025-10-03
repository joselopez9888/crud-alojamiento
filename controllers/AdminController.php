<?php
require_once __DIR__ . "/../models/Alojamiento.php";

class AdminController {
    public function crearAlojamiento($data) {
        $al = new Alojamiento();
        $al->nombre = $data['nombre'];
        $al->descripcion = $data['descripcion'];
        $al->imagen = $data['imagen'];
        $al->precio = $data['precio'];
        return $al->crear();
    }
}
