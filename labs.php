<?php
include 'db.php';
$result = $conn->query("SELECT * FROM labs");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Labs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Labs Availability</h2>
<table>
    <tr><th>Lab Name</th><th>Capacity</th><th>Status</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['lab_name'] ?></td>
        <td><?= $row['capacity'] ?></td>
        <td><?= $row['status'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
