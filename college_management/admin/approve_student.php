<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include('../includes/db.php');

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['student_id'])) {
  $id = intval($_POST['student_id']);
  $query = "UPDATE students SET is_approved = 1 WHERE id = $id";
  if (mysqli_query($conn, $query)) {
    header("Location: manage_students.php?msg=Student approved successfully");
  } else {
    header("Location: manage_students.php?msg=Error approving student");
  }
  exit();
}

header("Location: manage_students.php");
exit();
