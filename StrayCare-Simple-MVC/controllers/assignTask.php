<?php

session_start();
if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Volunteer.php";
require_once __DIR__ . "/../models/Report.php";
require_once __DIR__ . "/../models/Assignment.php";
$volunteer = new Volunteer($conn);
$report = new Report($conn);
$assignment = new Assignment($conn);
$message = "";
if (isset($_POST["assign"])) {
    $reportId = (int)$_POST["reportId"];
    $volunteerId = (int)$_POST["volunteerId"];
    $task = mysqli_real_escape_string($conn, trim($_POST["task"]));
    if ($reportId < 1 || $volunteerId < 1 || empty($task)) {
        $message = "Fill All Fields";
    } else if ($assignment->find($reportId, $volunteerId)) {
        $message = "Task Already Assigned to This Volunteer for This Report";
    } else if ($assignment->insert($reportId, $volunteerId, $task)) {
        $report->assign($reportId);
        $message = "Task Assigned Successfully";
    } else {
        $message = "Task Assignment Failed";
    }
}
$volunteers = $volunteer->getAll();
$reports = $report->getAll();
$result = $assignment->getAll();
require __DIR__ . "/../views/assignTask.php";
?>
