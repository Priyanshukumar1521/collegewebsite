<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db.php');
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
$courses = mysqli_query($conn, "SELECT * FROM courses");
?>
<!DOCTYPE html>
<html>

<head>
  <title>Manage Courses</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>Course List</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Duration</th>
    </tr>
    <?php while ($c = mysqli_fetch_assoc($courses)): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= $c['name'] ?></td>
        <td><?= $c['duration'] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="dashboard.php" class="back">← Back</a>
</body>

</html>