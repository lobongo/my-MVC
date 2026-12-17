<?php

session_start();
$error = "";
$username = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    if (empty($username)) {
        $error = "Enter Username";
    } else if (empty($password)) {
        $error = "Enter Password";
    } else if ($username == "manage" && $password === "123") {
        session_regenerate_id(true);
        $_SESSION["role"] = "manage";
        $_SESSION["username"] = $username;
        header("Location: manage.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
require __DIR__ . "/../views/managerLogin.php";
?>
