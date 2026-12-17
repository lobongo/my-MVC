<!DOCTYPE html>
<html>
<head><title>Volunteer Registration</title>
    <style>
        body { background-color: #f1f8f1; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #326843; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #b5d1b8; }
        input, select { padding: 7px; border: 1px solid #b5d1b8; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #326843; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #326843; }
        fieldset { max-width: 450px; margin: 20px auto; padding: 20px; background-color: white; border: 1px solid #b5d1b8; }
        legend { color: #326843; font-weight: bold; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:lightgreen; padding:15px;">Volunteer Registration</h1>
<hr>
<h3 align="center" style="color:green;">
<?php echo htmlspecialchars($_COOKIE["welcome"] ?? "Thank you for joining StrayCare"); ?>
</h3>
<fieldset><legend>Register as Volunteer</legend>
<form method="post">
Name<br><input type="text" name="name" required><br><br>
Phone<br><input type="tel" name="phone" pattern="[0-9]{11}" maxlength="11" required><br><br>
Area<br><input type="text" name="area" required><br><br>
Availability<br><select name="status"><option>Available</option><option>Unavailable</option></select><br><br>
<input type="submit" name="register" value="Submit">
<span style="color:red;"><?php echo $message; ?></span>
</form></fieldset>
<hr>
<p align="center"><a href="login.php"><input type="button" value="Back"></a></p>
</body>
</html>
