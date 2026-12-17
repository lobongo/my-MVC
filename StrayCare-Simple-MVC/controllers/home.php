<?php

session_start();
if (($_SESSION["role"] ?? "") != "volunteer") {
    header("Location: login.php");
    exit();
}

require __DIR__ . "/../views/home.php";
?>
