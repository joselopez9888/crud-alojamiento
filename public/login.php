<?php
require_once __DIR__ . "/../controllers/AuthController.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    if ($auth->login($_POST)) {
        // Redirigir según tipo
        session_start();
        if ($_SESSION['tipo'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        echo "Credenciales inválidas";
    }
}

require_once __DIR__ . "/../views/login.php";
