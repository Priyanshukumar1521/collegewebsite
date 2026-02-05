<?php
include('../includes/db.php');
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$course_id = $_POST['course_id'];

$photo = $_FILES['photo']['name'];
$tmp = $_FILES['photo']['tmp_name'];
move_uploaded_file($tmp, "../uploads/$photo");

$query = "INSERT INTO students (name, email, password, course_id, photo) VALUES ('$name', '$email', '$password', '$course_id', '$photo')";
mysqli_query($conn, $query);
header("Location: ../student/login.php?msg=added");
?>
