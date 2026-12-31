
<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $festival_name= $_POST["festival_name"];
    $days= $_POST["days"]; 
    $city_id= $_POST["city_id"]; 

    $sql = "INSERT INTO exam_festivals (festival_name, days,city_id) VALUES (?, ?,?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$festival_name, $days,$city_id])) {
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>festival Management System</title>
</head>

<body>

<h2>Add New festival</h2>
<form method="POST">

    <label for="title">Festival name:</label><br>
    <input type="text" id="festival_name" name="festival_name" required><br><br>
    <label for="days">days:</label><br>
    <input type="number" id="days" name="days" required><br><br>
    <label for="city_id">cityID:</label><br>
    <input type="number" id="city_id" name="city_id" required><br><br>

    <button type="submit">Submit</button>

    <a href="index.php">Back</a>

</form>

</body>
</html>
