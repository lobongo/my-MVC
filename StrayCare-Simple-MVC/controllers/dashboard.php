<?php

session_start();
if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit();
}

require __DIR__ . "/../views/dashboard.php";
?>
