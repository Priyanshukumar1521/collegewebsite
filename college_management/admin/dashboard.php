<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <div class="container">
    <div class="sidebar">
      <h2>Welcome, Admin</h2>
      <ul>
        <li><a href="dashboard.php?page=manage_students">Manage Students</a></li>
        <li><a href="dashboard.php?page=manage_teacher">Manage Teachers</a></li>
        <li><a href="dashboard.php?page=manage_courses">Manage Courses</a></li>
        <li><a href="dashboard.php?page=view_feedback">View Feedback</a></li>
        <li><a href="dashboard.php?page=notice_board">Manage Notices</a></li>
        <li><a href="dashboard.php?page=add_event">Add Event</a></li>
        <li><a href="dashboard.php?page=add_photo">Add Photo</a></li>
        <li><a href="dashboard.php?page=manage_attendance">View Attendance</a></li>
        <li><a href="dashboard.php?page=add_teacher">Add Teacher</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
    <div class="content">
      <?php
      $page = isset($_GET['page']) ? $_GET['page'] : 'manage_students';
      $allowed_pages = [
        'manage_students',
        'manage_teacher',
        'manage_courses',
        'view_feedback',
        'notice_board',
        'add_event',
        'add_photo',
        'manage_attendance',
        'add_teacher'
      ];

      if (in_array($page, $allowed_pages)) {
        include("$page.php");
      } else {
        echo "<p>Invalid page requested.</p>";
      }
      ?>
    </div>
  </div>
  <a href="index.php" class="back">← Back to Home</a>
</body>

</html>