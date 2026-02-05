<?php
include('../includes/db.php');
$title = $_POST['title'];
$message = $_POST['message'];
$date = date('Y-m-d');

$query = "INSERT INTO notices (title, message, date) VALUES ('$title', '$message', '$date')";
mysqli_query($conn, $query);
header("Location: ../admin/manage_notices.php?msg=added");
?>
