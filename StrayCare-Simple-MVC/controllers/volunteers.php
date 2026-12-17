<?php
session_start();
setcookie("welcome", "Thank you for joining StrayCare", time() + 86400, "/");
require_once __DIR__ . "/../models/Volunteer.php";

$model = new Volunteer($conn);

$message = "";

if(isset($_POST["register"]))
{
    $name = mysqli_real_escape_string($conn, trim($_POST["name"]));
    $phone = mysqli_real_escape_string($conn, trim($_POST["phone"]));
    $area = mysqli_real_escape_string($conn, trim($_POST["area"]));
    $status = $_POST["status"];

    if(empty($name) || empty($phone) || empty($area))
    {
        $message = "Please Fill All Fields";
    }
    else if(!preg_match("/^[0-9]{11}$/", $phone))
    {
        $message = "Enter a valid 11 digit phone number";
    }
    else if($status != "Available" && $status != "Unavailable")
    {
        $message = "Invalid Availability";
    }
    else
    {
        

        if($model->insert($name, $phone, $area, $status))
        {
            $id = mysqli_insert_id($conn);
            $_SESSION["role"] = "volunteer";
            $_SESSION["id"] = $id;
            $_SESSION["username"] = $_POST["name"];
            header("Location: home.php");
            exit();
        }
        else
        {
            $message = "Registration Failed" . mysqli_error($conn);
        }
    }
}

require __DIR__ . "/../views/volunteers.php";
?>
