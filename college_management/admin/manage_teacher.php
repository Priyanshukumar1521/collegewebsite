<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include('../includes/db.php');
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
$teachers = mysqli_query($conn, "SELECT * FROM teachers");
?>
<!DOCTYPE html>
<html>

<head>
  <title>Manage Teachers</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
    <p style="color: green;">✔ Action completed successfully.</p>
  <?php endif; ?>

  <h2>Teacher List</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Subject</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
    <?php while ($t = mysqli_fetch_assoc($teachers)): ?>
      <tr>
        <td><?= $t['id'] ?></td>
        <td><?= $t['name'] ?></td>
        <td><?= $t['email'] ?></td>
        <td><?= $t['subject'] ?></td>
        <td><?= $t['status'] ?></td>
        <td>
          <?php if ($t['status'] === 'active'): ?>
            <a href="teacher_status.php?id=<?= $t['id'] ?>&action=block">Block</a> |
          <?php else: ?>
            <a href="teacher_status.php?id=<?= $t['id'] ?>&action=unblock">Unblock</a> |
          <?php endif; ?>
          <a href="teacher_status.php?id=<?= $t['id'] ?>&action=delete" onclick="return confirm('Are you sure you want to delete this teacher?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <a href="dashboard.php" class="back">← Back</a>
</body>

</html>