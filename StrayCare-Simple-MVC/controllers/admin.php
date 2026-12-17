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
    } else if ($username == "admin" && $password === "111") {
        session_regenerate_id(true);
        $_SESSION["role"] = "admin";
        $_SESSION["username"] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
require __DIR__ . "/../views/admin.php";
?>
