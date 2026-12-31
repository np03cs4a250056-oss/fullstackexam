<?php
require "connect.php";
$sql = "SELECT exam_festivals.festival_id,
               exam_festivals.festival_name,
               exam_festivals.days,
               exam_cities.city_name
        FROM exam_festivals
        INNER JOIN exam_cities
        ON exam_festivals.city_id = exam_cities.city_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$exam_festivals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>festivals</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Festivals</h1>

<a href="add.php">Add New festivals</a>
<table border="1" cellpadding="10">

    <tr>
        <th>Festival ID</th>
        <th>Festival Name</th>
        <th>Days</th>
        <th>city name</th>
        
    </tr>
    <?php foreach ($exam_festivals as $exam_festival) { ?>
    <tr>
        <td><?php echo htmlspecialchars($exam_festival["festival_id"]); ?></td>
        <td><?php echo htmlspecialchars($exam_festival["festival_name"]); ?></td>
        <td><?php echo htmlspecialchars($exam_festival["days"]); ?></td>
        <td><?php echo htmlspecialchars($exam_festival["city_name"]); ?></td>
    </tr>
    <?php } ?>

</table>
</body>
</html>
