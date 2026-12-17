<!DOCTYPE html>
<html>
<head><title>Volunteer Home</title>
    <style>
        body { background-color: #f1f8f1; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #326843; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #b5d1b8; }
        input, select { padding: 7px; border: 1px solid #b5d1b8; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #326843; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #326843; }
        center input[type=button] { width: 220px; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:lightgreen; padding:15px;">Volunteer Home</h1>
<hr>
<h3 align="center">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></h3>
<p align="center">Volunteer ID: <?php echo (int)$_SESSION["id"]; ?></p>
<center>
<a href="report.php"><input type="button" value="Animal Report"></a>
<br><br>
<a href="feeding.php"><input type="button" value="Feeding"></a>
<br><br>
<a href="tracking.php"><input type="button" value="Tracking"></a>
<br><br>
<a href="seeTask.php"><input type="button" value="See Task"></a>
</center>
<hr>
<p align="center"><a href="logout.php"><input type="button" value="Back"></a></p>
</body>
</html>
