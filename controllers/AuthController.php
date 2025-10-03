<?php
require_once __DIR__ . "/../models/Usuario.php";

class AuthController {
    public function registrar($data) {
        $usuario = new Usuario();
        $usuario->nombre = $data['nombre'];
        $usuario->email = $data['email'];
        $usuario->password = password_hash($data['password'], PASSWORD_BCRYPT);
        $usuario->tipo = 'usuario';

        return $usuario->crear();
    }

    public function login($data) {
        $usuario = new Usuario();
        $usuario->email = $data['email'];
        $fila = $usuario->obtenerPorEmail();

        if ($fila && password_verify($data['password'], $fila['password'])) {
            // Autenticado correctamente
            session_start();
            $_SESSION['usuario_id'] = $fila['id'];
            $_SESSION['tipo'] = $fila['tipo'];
            $_SESSION['nombre'] = $fila['nombre'];
            return true;
        }
        return false;
    }

    public function logout() {
        session_start();
        session_destroy();
    }
}
