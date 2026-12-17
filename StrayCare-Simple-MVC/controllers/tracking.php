<?php
session_start();
if (($_SESSION["role"] ?? "") != "volunteer") {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/Report.php";

$model = new Report($conn);

$message = "";
$row = null;

if(isset($_POST["search"]))
{
    $id = (int)$_POST["id"];

    if($id > 0)
    {
        
        $result = $model->findById($id);

        if(mysqli_num_rows($result) > 0)
        {
            $row = mysqli_fetch_assoc($result);
        }
        else
        {
            $message = "Report Not Found!";
        }
    }
    else
    {
        $message = "Enter a Valid Report ID!";
    }
}

require __DIR__ . "/../views/tracking.php";
?>
