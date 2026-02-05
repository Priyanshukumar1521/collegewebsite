<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
  header("Location: login.php");
  exit();
}
include('../includes/db.php');
$tid = $_SESSION['teacher_id'];
$teacher = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teachers WHERE id='$tid'"));
?>
<!DOCTYPE html>
<html>

<head>
  <title>Teacher Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <div class="dashboard">
    <h2>Welcome, <?php echo $teacher['name']; ?></h2>
    <ul>
      <li><a href="manage_attendance.php">Manage Attendance</a></li>
      <li><a href="assign_marks.php">Assign Marks</a></li>
      <li><a href="view_students.php">View Students</a></li>
      <li><a href="view_feedback.php">View Feedback</a></li>
      <li><a href="profile.php">Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>
  <a href="index.php" class="back">← Back to Home</a>
</body>

</html>