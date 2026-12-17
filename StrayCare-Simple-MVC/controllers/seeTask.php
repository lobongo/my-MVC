<?php
session_start();

if (($_SESSION["role"] ?? "") != "volunteer" || !isset($_SESSION["id"]))
{
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/Assignment.php";

$assignment = new Assignment($conn);
$result = $assignment->getAllTasks();

require __DIR__ . "/../views/seeTask.php";
?>
