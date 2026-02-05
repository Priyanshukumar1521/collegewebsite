<?php
session_start();
include('../includes/db.php');

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

if ($role == 'admin') {
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['admin'] = true;
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php?error=invalid");
    }
} elseif ($role == 'teacher') {
    $query = mysqli_query($conn, "SELECT * FROM teachers WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['teacher_id'] = $data['id'];
        header("Location: ../teacher/dashboard.php");
    } else {
        header("Location: ../index.php?error=invalid");
    }
} elseif ($role == 'student') {
    $query = mysqli_query($conn, "SELECT * FROM students WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['student_id'] = $data['id'];
        header("Location: ../student/dashboard.php");
    } else {
        header("Location: ../index.php?error=invalid");
    }
}
?>
