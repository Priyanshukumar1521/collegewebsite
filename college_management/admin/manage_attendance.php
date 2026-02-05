<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db.php');
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
$records = mysqli_query($conn, "SELECT students.name, attendance.date, attendance.status 
FROM attendance JOIN students ON attendance.student_id = students.id 
ORDER BY attendance.date DESC");
?>
<!DOCTYPE html>
<html>

<head>
  <title>View Attendance</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>Attendance Records</h2>
  <table border="1">
    <tr>
      <th>Student</th>
      <th>Date</th>
      <th>Status</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($records)): ?>
      <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['date'] ?></td>
        <td><?= $row['status'] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="dashboard.php" class="back">← Back</a>
</body>

</html>