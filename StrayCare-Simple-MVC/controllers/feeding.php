<?php

session_start();
if (($_SESSION["role"] ?? "") != "volunteer") {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Feeding.php";
$feeding = new Feeding($conn);
$result = $feeding->getAll();
$message = "";
require __DIR__ . "/../views/feeding.php";
?>
