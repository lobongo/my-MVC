<!DOCTYPE html>
<html>
<head>
    <title>Feeding Information</title>

    <style>
        body { background-color: #f1f8f1; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #326843; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #b5d1b8; }
        input, select { padding: 7px; border: 1px solid #b5d1b8; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #326843; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #326843; }
        table { background-color: white; border-collapse: collapse; border-color: #b5d1b8; }
        th { background-color: #dcefdc; color: #326843; }
        td, th { border: 1px solid #b5d1b8; }
        tr:nth-child(even) { background-color: #fafafa; }
    </style>
</head>
<body>
<h2 align="center" style="background-color:lightgreen;">StrayCare</h2>

<h2>Feeding Information</h2>

<?php
if($message != "")
{
    echo "<p>" . $message . "</p>";
}
?>

<table border="1" align="center" cellpadding="10">

<tr>
    <th>Area</th>
    <th>Location</th>
    <th>Day</th>
    <th>Time</th>
    <th>Food</th>
    <th>Caretaker</th>
</tr>

<?php

if($result)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>
    <td><?php echo htmlspecialchars((string)($row["area"])); ?></td>

    <td>
        <?php echo htmlspecialchars((string)($row["landmark"] ?? "-")); ?>
    </td>

    <td><?php echo htmlspecialchars((string)($row["day"])); ?></td>

    <td><?php echo htmlspecialchars((string)($row["time"])); ?></td>

    <td><?php echo htmlspecialchars((string)($row["food"])); ?></td>

    <td>
        <?php echo htmlspecialchars((string)($row["caretakerName"] ?? "-")); ?>
    </td>
</tr>

<?php
    }
}
?>

</table>

<hr><p align="center"><a href="home.php"><input type="button" value="Back"></a></p>
</body>
</html>
