<?php
require_once __DIR__ . "/../controllers/AlojamientoController.php";

$ctrl = new AlojamientoController();
$alojamientos = $ctrl->listar();

require_once __DIR__ . "/../views/landing.php";
