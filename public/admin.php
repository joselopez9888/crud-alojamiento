<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../controllers/AdminController.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin = new AdminController();
    if ($admin->crearAlojamiento($_POST)) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Error al crear alojamiento";
    }
}

require_once __DIR__ . "/../views/admin_panel.php";
