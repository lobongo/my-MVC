<!DOCTYPE html>
<html>
<head>
    <title>See Task</title>
    <style>
        body { background-color: #f1f8f1; font-family: Arial, sans-serif; color: #333; margin: 20px; }
        h1 { background-color: lightgreen; color: #326843; text-align: center; padding: 15px; }
        p { text-align: center; }
        table { background-color: white; border-collapse: collapse; }
        th { background-color: #dcefdc; }
        td, th { border: 1px solid #b5d1b8; }
        input[type=button] { background-color: #326843; color: white; padding: 8px 15px; border: 1px solid #b5d1b8; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<h1>See Task</h1>
<hr>

<p>All Assigned Tasks</p>

<?php
if (!$result)
{
    echo "<p>Unable to load tasks.</p>";
}
else if (mysqli_num_rows($result) == 0)
{
    echo "<p>No task assigned yet.</p>";
}
else
{
?>
<table border="1" align="center" cellpadding="10">
    <tr>
        <th>Volunteer ID</th>
        <th>Volunteer Name</th>
        <th>Report ID</th>
        <th>Animal</th>
        <th>Condition</th>
        <th>Area</th>
        <th>Task</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row["volunteerId"]; ?></td>
        <td><?php echo htmlspecialchars($row["volunteerName"]); ?></td>
        <td><?php echo $row["reportId"]; ?></td>
        <td><?php echo htmlspecialchars($row["animalType"] == "other" ? ($row["otherAnimalType"] ?? "") : $row["animalType"]); ?></td>
        <td><?php echo htmlspecialchars($row["animalCondition"]); ?></td>
        <td><?php echo htmlspecialchars($row["area"]); ?></td>
        <td><?php echo htmlspecialchars($row["task"]); ?></td>
    </tr>
    <?php } ?>
</table>
<?php
}
?>

<hr>
<p><a href="home.php"><input type="button" value="Back"></a></p>

</body>
</html>
