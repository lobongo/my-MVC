<?php

session_start();
if (($_SESSION["role"] ?? "") != "manage") {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Report.php";
$report = new Report($conn);
$message = "";
if (isset($_POST["delete"])) {
    $id = (int)$_POST["id"];
    if ($report->delete($id)) {
        $message = "Animal Report Deleted Successfully";
    } else {
        $message = "Delete Failed";
    }
}
$result = $report->getAll();
require __DIR__ . "/../views/manage.php";
?>
