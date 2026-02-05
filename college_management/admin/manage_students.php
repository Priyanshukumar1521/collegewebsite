<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include('../includes/db.php');
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
$students = mysqli_query($conn, "SELECT * FROM students");
?>
<!DOCTYPE html>
<html>

<head>
  <title>Manage Students</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>Student List</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Course</th>
      <th>Action</th>
    </tr>
    <?php while ($s = mysqli_fetch_assoc($students)): ?>
      <tr>
        <td><?= $s['id'] ?></td>
        <td><?= $s['name'] ?></td>
        <td><?= $s['email'] ?></td>
        <td><?= $s['course_id'] ?></td>
        <td>
          <form method="POST" action="approve_student.php">
            <input type="hidden" name="student_id" value="<?= $s['id'] ?>">
            <button type="submit">Approve</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <a href="dashboard.php" class="back">← Back</a>
</body>

</html>