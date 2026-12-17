<!DOCTYPE html>
<html>
<head><title>Volunteers Information</title>
    <style>
        body { background-color: #f0f6fb; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1, h2, h3 { text-align: center; color: #305f85; }
        h2 { padding: 10px; }
        hr { border: 0; border-top: 1px solid #a8c4dc; }
        input, select { padding: 7px; border: 1px solid #a8c4dc; border-radius: 4px; }
        input[type=submit], input[type=button] { background-color: #305f85; color: white; padding: 8px 15px; cursor: pointer; }
        a input[type=button] { background-color: #305f85; }
        table { background-color: white; border-collapse: collapse; border-color: #a8c4dc; }
        th { background-color: #dbeaf7; color: #305f85; }
        td, th { border: 1px solid #a8c4dc; }
        tr:nth-child(even) { background-color: #fafafa; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:lightblue; padding:15px;">Volunteers Information</h1>
<hr>
<table border="1" align="center" cellpadding="10">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Area</th><th>Availability</th></tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row["id"]; ?></td>
<td><?php echo htmlspecialchars($row["name"]); ?></td>
<td><?php echo htmlspecialchars($row["phone"] ?? ""); ?></td>
<td><?php echo htmlspecialchars($row["area"]); ?></td>
<td><?php echo htmlspecialchars($row["status"]); ?></td>
</tr>
<?php } ?>
</table>
<hr>
<p align="center"><a href="dashboard.php"><input type="button" value="Back"></a></p>
</body>
</html>
