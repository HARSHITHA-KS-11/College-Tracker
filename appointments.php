<?php
include 'db.php';

if(isset($_POST['book'])){
    $name = $_POST['student_name'];
    $date = $_POST['date'];
    $conn->query("INSERT INTO appointments (student_name, date) VALUES ('$name','$date')");
}
$result = $conn->query("SELECT * FROM appointments ORDER BY date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Book Appointment with HOD</h2>
<form method="post">
    <input type="text" name="student_name" placeholder="Your Name" required>
    <input type="date" name="date" required>
    <button type="submit" name="book">Book</button>
</form>

<h3>Recent Appointments</h3>
<table>
    <tr><th>Student</th><th>Date</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['student_name'] ?></td>
        <td><?= $row['date'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
