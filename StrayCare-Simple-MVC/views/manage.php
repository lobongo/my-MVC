<!DOCTYPE html>
<html>
<head><title>Manage Animal Information</title>
    <style>
        body { background-color: #fdf8ef; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #79552d; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #d8c0a0; }
        input, select { padding: 7px; border: 1px solid #d8c0a0; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #79552d; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #79552d; }
        table { background-color: white; border-collapse: collapse; border-color: #d8c0a0; }
        th { background-color: #f2e3c7; color: #79552d; }
        td, th { border: 1px solid #d8c0a0; }
        tr:nth-child(even) { background-color: #fafafa; }
        input[name=delete] { background-color: #a33e36; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:wheat; padding:15px;">Manage Animal Information</h1>
<hr>
<p align="center"><?php echo $message; ?></p>
<center><a href="addAnimal.php"><input type="button" value="Add Animal"></a></center><br>
<table border="1" align="center" cellpadding="10">
<tr><th>Report ID</th><th>Animal</th><th>Condition</th><th>Count</th><th>Area</th><th>Emergency</th><th>Status</th><th>Action</th></tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row["id"]; ?></td>
<td><?php echo htmlspecialchars($row["animalType"] == "other" ? $row["otherAnimalType"] : $row["animalType"]); ?></td>
<td><?php echo htmlspecialchars($row["animalCondition"]); ?></td>
<td><?php echo $row["animalCount"]; ?></td>
<td><?php echo htmlspecialchars($row["area"]); ?></td>
<td><?php echo $row["isEmergency"] ? "Yes" : "No"; ?></td>
<td><?php echo htmlspecialchars($row["status"]); ?></td>
<td><form method="post"><input type="hidden" name="id" value="<?php echo $row["id"]; ?>"><input type="submit" name="delete" value="Delete"></form></td>
</tr>
<?php } ?>
</table>
<hr>
<p align="center"><a href="logout.php"><input type="button" value="Back"></a></p>
</body>
</html>
