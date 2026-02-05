<?php
session_start();
include('../includes/db.php');
if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit();
}
$sid = $_SESSION['student_id'];
$result = mysqli_query($conn, "SELECT * FROM marks WHERE student_id='$sid'");
?>
<!DOCTYPE html>
<html>

<head>
  <title>My Results</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>My Results</h2>
  <table border="1">
    <tr>
      <th>Subject</th>
      <th>Marks</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?php echo $row['subject']; ?></td>
        <td><?php echo $row['marks']; ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>