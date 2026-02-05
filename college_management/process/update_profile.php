<?php
session_start();
include('../includes/db.php');

$id = $_SESSION['student_id']; // or use teacher_id based on role
$name = $_POST['name'];
$email = $_POST['email'];

mysqli_query($conn, "UPDATE students SET name='$name', email='$email' WHERE id='$id'");
header("Location: ../student/profile.php?msg=updated");
?>
