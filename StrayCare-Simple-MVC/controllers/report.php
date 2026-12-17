<?php
session_start();
if (($_SESSION["role"] ?? "") != "volunteer") {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/Report.php";

$model = new Report($conn);

$message = "";

if(isset($_POST["submit"]))
{
    $animalType = mysqli_real_escape_string($conn, $_POST["animalType"]);
    $otherAnimalType = mysqli_real_escape_string($conn, $_POST["otherAnimalType"]);
    $animalCount = (int)$_POST["animalCount"];
    $animalCondition = mysqli_real_escape_string($conn, $_POST["animalCondition"]);
    $area = mysqli_real_escape_string($conn, trim($_POST["area"]));

    $isEmergency = 0;

    if(isset($_POST["isEmergency"]))
    {
        $isEmergency = 1;
    }

    if($animalType != "other")
    {
        $otherAnimalType = "";
    }

    if($animalCount < 1 || $area == "")
    {
        $message = "Please enter valid information";
    }
    else if($animalType == "other" && $otherAnimalType == "")
    {
        $message = "Enter Other Animal Name";
    }
    else
    {
        

        if($model->insert($animalType, $otherAnimalType, $animalCount, $animalCondition, $area, $isEmergency))
        {
            $id = mysqli_insert_id($conn);
            $message = "Report Submitted Successfully! Your Report ID: "
             . $id . ". Save this ID for tracking.";
        }
        else
        {
            $message = "Report Submission Failed";
        }
    }
}

require __DIR__ . "/../views/report.php";
?>
