<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db.php');

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$feedbacks = mysqli_query($conn, "
    SELECT feedback.*, students.name 
    FROM feedback 
    JOIN students ON feedback.student_id = students.id 
    ORDER BY feedback.date_submitted DESC
");
?>

<!DOCTYPE html>
<html>

<head>
  <title>Admin - View Feedback</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>All Student Feedback</h2>
  <?php if (isset($_GET['msg'])) echo "<p style='color: green;'>{$_GET['msg']}</p>"; ?>
  <table border="1" cellpadding="10">
    <tr>
      <th>Student</th>
      <th>Message</th>
      <th>Date</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($feedbacks)): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['message']) ?></td>
        <td><?= $row['date'] ?></td>
        <td>
          <a href="manage_feedback.php?id=<?= $row['id'] ?>">✏️ Edit</a>
          <a href="manage_feedback.php?id=<?= $row['id'] ?>&action=delete" onclick="return confirm('Are you sure you want to delete this feedback?')">🗑️ Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="dashboard.php" class="back">← Back</a>
</body>

</html>