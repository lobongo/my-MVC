<?php

session_start();
if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Volunteer.php";
$volunteer = new Volunteer($conn);
$result = $volunteer->getAll();
require __DIR__ . "/../views/viewVolunteer.php";
?>
