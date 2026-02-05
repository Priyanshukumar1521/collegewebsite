<?php
session_start();
include('../includes/db.php');
if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit();
}
$sid = $_SESSION['student_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $message = mysqli_real_escape_string($conn, $_POST['message']);
  $date = date('Y-m-d');
  mysqli_query($conn, "INSERT INTO feedback(student_id, message, date) VALUES('$sid', '$message', '$date')");
  echo "<p>Thank you for your feedback.</p>";
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Give Feedback</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>Give Feedback</h2>
  <form method="POST">
    <textarea name="message" rows="5" cols="50" placeholder="Enter your feedback here..." required></textarea><br><br>
    <button type="submit">Submit</button>
  </form>
  <a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>