<!DOCTYPE html>
<html>
<head><title>Manage Information</title>
    <style>
        body { background-color: #fdf8ef; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #79552d; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #d8c0a0; }
        input, select { padding: 7px; border: 1px solid #d8c0a0; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #79552d; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #79552d; }
        fieldset { max-width: 450px; margin: 20px auto; padding: 20px; background-color: white; border: 1px solid #d8c0a0; }
        legend { color: #79552d; font-weight: bold; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:wheat; padding:15px;">Manage Information</h1>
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
