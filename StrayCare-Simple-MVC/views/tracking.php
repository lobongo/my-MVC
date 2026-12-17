<!DOCTYPE html>
<html>
<head>
    <title>Rescue Tracking</title>

    <style>
        body { background-color: #f1f8f1; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #326843; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #b5d1b8; }
        input, select { padding: 7px; border: 1px solid #b5d1b8; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #326843; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #326843; }
        form { max-width: 450px; margin: 20px auto; padding: 20px; background-color: white; border: 1px solid #b5d1b8; }
        p { text-align: center; }
    </style>
</head>
<body>

<h2 align="center" style="background-color:lightgreen;">StrayCare</h2>

<br>

<h1>Rescue Tracking</h1>
<hr>

<form method="post">

    Report ID:
    <input type="number" name="id" min="1" required>

    <input type="submit" name="search" value="Search">

</form>

<p><?php echo $message; ?></p>

<?php
if($row != null)
{
?>

    <h3>Report Details</h3>

    <p>Report ID: <?php echo htmlspecialchars((string)$row["id"]); ?></p>

    <p>Animal: <?php echo htmlspecialchars((string)$row["animalType"]); ?></p>

    <p>Condition: <?php echo htmlspecialchars((string)$row["animalCondition"]); ?></p>

    <p>Area: <?php echo htmlspecialchars((string)$row["area"]); ?></p>

    <p>Status: <b><?php echo htmlspecialchars((string)$row["status"]); ?></b></p>

<?php
}
?>

<hr><p align="center"><a href="home.php"><input type="button" value="Back"></a></p>
</body>
</html>
