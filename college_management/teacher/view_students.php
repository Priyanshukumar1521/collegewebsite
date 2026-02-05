<?php
session_start();
include('../includes/db.php');
if (!isset($_SESSION['teacher_id'])) {
  header("Location: login.php");
  exit();
}
$students = mysqli_query($conn, "SELECT * FROM students");
?>
<!DOCTYPE html>
<html>

<head>
  <title>View Students</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>Students List</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Course</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($students)): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['course_id']; ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>