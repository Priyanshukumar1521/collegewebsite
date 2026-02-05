<?php
session_start();
if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit();
}
include('../includes/db.php');
$sid = $_SESSION['student_id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$sid'"));
?>
<!DOCTYPE html>
<html>

<head>
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="stylesheet" href="../assets/css/student.css">
</head>

<body>
  <div class="dashboard">
    <h2>Welcome, <?php echo $student['name']; ?></h2>
    <ul>
      <li><a href="view_courses.php">My Courses</a></li>
      <li><a href="view_attendance.php">Attendance</a></li>
      <li><a href="view_results.php">Results</a></li>
      <li><a href="view_notices.php">Notices</a></li>
      <li><a href="give_feedback.php">Give Feedback</a></li>
      <li><a href="profile.php">My Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>
  <a href="index.php" class="back">← Back to Home</a>
</body>

</html>