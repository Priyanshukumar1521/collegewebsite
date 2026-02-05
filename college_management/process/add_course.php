<?php
include('../includes/db.php');
$name = $_POST['name'];
$duration = $_POST['duration'];

$query = "INSERT INTO courses (name, duration) VALUES ('$name', '$duration')";
mysqli_query($conn, $query);
header("Location: ../admin/manage_courses.php?msg=added");
?>
