<?php
session_start();
include('../includes/db.php');
if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit();
}
$id = $_SESSION['student_id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>

<head>
  <title>My Profile</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>My Profile</h2>
  <p>Name: <?php echo $data['name']; ?></p>
  <p>Email: <?php echo $data['email']; ?></p>
  <p>Course ID: <?php echo $data['course_id']; ?></p>
  <?php if ($data['photo']): ?>
    <img src="../uploads/<?php echo $data['photo']; ?>" width="150">
  <?php endif; ?>
  <br><a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>