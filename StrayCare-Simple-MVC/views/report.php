<!DOCTYPE html>
<html>
<head>
    <title>Animal Report</title>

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

<h1>Animal Report Form</h1>
<hr>


<p><?php echo $message; ?></p>
<form method="post">

    Animal Type:
    <select name="animalType">
        <option value="cow">Cow</option>
        <option value="goat">Goat</option>
        <option value="sheep">Sheep</option>
        <option value="horse">Horse</option>
        <option value="buffalo">Buffalo</option>
        <option value="other">Other</option>
    </select>

    <br><br>

    Other Animal Name (if Other):
    <input type="text" name="otherAnimalType">

    <br><br>

    Number of Animals:
    <input type="number" name="animalCount" min="1" required>

    <br><br>

    Animal Condition:
    <select name="animalCondition">
        <option value="injured">Injured</option>
        <option value="sick">Sick</option>
        <option value="hungry">Hungry</option>
    </select>

    <br><br>

    Area:
    <input type="text" name="area" required>

    <br><br>

    Emergency:
    <input type="checkbox" name="isEmergency" value="1">
    Yes

    <br><br>

    <input type="submit" name="submit" value="Submit Report">

</form>

<hr><p align="center"><a href="home.php"><input type="button" value="Back"></a></p>
</body>
</html>
