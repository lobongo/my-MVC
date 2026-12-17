<!DOCTYPE html>
<html>
<head><title>Admin Home</title>
    <style>
        body { background-color: #f0f6fb; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #305f85; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #a8c4dc; }
        input, select { padding: 7px; border: 1px solid #a8c4dc; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #305f85; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #305f85; }
        center input[type=button] { width: 220px; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:lightblue; padding:15px;">Admin Home</h1>
<hr>
<center>
<a href="viewVolunteer.php"><input type="button" value="Volunteers Information"></a>
<br><br>
<a href="assignTask.php"><input type="button" value="Assign Task"></a>
</center>
<hr>
<p align="center"><a href="logout.php"><input type="button" value="Back"></a></p>
</body>
</html>
