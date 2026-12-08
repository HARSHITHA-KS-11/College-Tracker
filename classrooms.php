<?php
include 'db.php';
$result = $conn->query("SELECT * FROM classrooms");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Classrooms</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Classrooms</h2>
<table>
    <tr><th>Room No</th><th>Capacity</th><th>Status</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['room_no'] ?></td>
        <td><?= $row['capacity'] ?></td>
        <td><?= $row['status'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
