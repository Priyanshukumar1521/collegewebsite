<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db.php');
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = $_POST['title'];
  $message = $_POST['message'];
  $date = date('Y-m-d');
  mysqli_query($conn, "INSERT INTO notices(title, message, date) VALUES('$title', '$message', '$date')");
}
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY date DESC");
?>
<!DOCTYPE html>
<html>

<head>
  <title>Notice Board</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>Add Notice</h2>
  <form method="POST">
    Title: <input type="text" name="title" required><br><br>
    Message:<br>
    <textarea name="message" rows="4" cols="50" required></textarea><br><br>
    <button type="submit">Post Notice</button>
  </form>
  <h3>Existing Notices</h3>
  <ul>
    <?php while ($n = mysqli_fetch_assoc($notices)): ?>
      <li><b><?= $n['title'] ?></b> - <?= $n['message'] ?> (<?= $n['date'] ?>)</li>
    <?php endwhile; ?>
  </ul>
  <a href="dashboard.php" class="back">← Back</a>
</body>

</html>