<!DOCTYPE html>
<html>
<head><title>Admin Registration</title>
    <style>
        body { background-color: #f0f6fb; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #305f85; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #a8c4dc; }
        input, select { padding: 7px; border: 1px solid #a8c4dc; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #305f85; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #305f85; }
        fieldset { max-width: 450px; margin: 20px auto; padding: 20px; background-color: white; border: 1px solid #a8c4dc; }
        legend { color: #305f85; font-weight: bold; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:lightblue; padding:15px;">Admin Registration</h1>
<hr>
<fieldset><legend>Login</legend>
<form method="post">
Username<br><input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>"><br><br>
Password<br><input type="password" name="password"><br><br>
<input type="submit" value="Submit">
<span style="color:red;"><?php echo $error; ?></span>
</form></fieldset>
<hr>
<p align="center"><a href="login.php"><input type="button" value="Back"></a></p>
</body>
</html>
