<!DOCTYPE html>
<html>
<head><title>Assign Task</title>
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
        table { background-color: white; border-collapse: collapse; border-color: #a8c4dc; }
        th { background-color: #dbeaf7; color: #305f85; }
        td, th { border: 1px solid #a8c4dc; }
        tr:nth-child(even) { background-color: #fafafa; }
    </style>
</head>
<body>
<h1 align="center" style="background-color:lightblue; padding:15px;">Assign Task</h1>
<hr>
<fieldset><legend>Assign Task to Volunteer</legend>
<form method="post">
Volunteer<br><select name="volunteerId" required><option value="">Select Volunteer</option>
<?php while ($row = mysqli_fetch_assoc($volunteers)) { ?>
<option value="<?php echo $row["id"]; ?>"><?php echo $row["id"] . " - " . htmlspecialchars($row["name"]); ?></option>
<?php } ?>
</select><br><br>
Animal Report<br><select name="reportId" required><option value="">Select Report</option>
<?php while ($row = mysqli_fetch_assoc($reports)) { ?>
<option value="<?php echo $row["id"]; ?>"><?php echo $row["id"] . " - " . htmlspecialchars($row["animalType"] == "other" ? $row["otherAnimalType"] : $row["animalType"]) . " - " . htmlspecialchars($row["animalCondition"]); ?></option>
<?php } ?>
</select><br><br>
Task<br><input type="text" name="task" maxlength="50" required><br><br>
<input type="submit" name="assign" value="Assign Task">
<p><?php echo $message; ?></p>
</form></fieldset>
<h3 align="center">Assigned Tasks</h3>
<table border="1" align="center" cellpadding="10">
<tr><th>Report ID</th><th>Volunteer ID</th><th>Task</th></tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr><td><?php echo $row["reportId"]; ?></td><td><?php echo $row["volunteerId"]; ?></td><td><?php echo htmlspecialchars($row["task"]); ?></td></tr>
<?php } ?>
</table>
<hr>
<p align="center"><a href="dashboard.php"><input type="button" value="Back"></a></p>
</body>
</html>
