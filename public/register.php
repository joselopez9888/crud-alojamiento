<?php
require_once __DIR__ . "/../controllers/AuthController.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    if ($auth->registrar($_POST)) {
        header("Location: login.php");
        exit;
    } else {
        echo "Error al registrar";
    }
}

require_once __DIR__ . "/../views/register.php";
