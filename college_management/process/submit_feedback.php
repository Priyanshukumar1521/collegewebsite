<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: ../student/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_SESSION['student_id'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $date = date('Y-m-d');

    $query = "INSERT INTO feedback(student_id, message, date) VALUES('$student_id', '$message', '$date')";
    mysqli_query($conn, $query);

    header("Location: ../student/give_feedback.php?msg=sent");
    exit();
} else {
    header("Location: ../student/give_feedback.php");
    exit();
}
