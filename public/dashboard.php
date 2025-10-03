<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'usuario') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../controllers/AlojamientoController.php";

$ctrl = new AlojamientoController();

$alojamientos = $ctrl->listar();
$alojamientosUsuario = $ctrl->obtenerAlojamientosUsuario($_SESSION['usuario_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];
    $aid = $_POST['alojamiento_id'];
    if ($accion === 'agregar') {
        $ctrl->asignarAUusario($_SESSION['usuario_id'], $aid);
    } elseif ($accion === 'eliminar') {
        $ctrl->eliminarDeUsuario($_SESSION['usuario_id'], $aid);
    }
    header("Location: dashboard.php");
    exit;
}

require_once __DIR__ . "/../views/dashboard.php";
