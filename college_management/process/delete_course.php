<?php
include('../includes/db.php');
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM courses WHERE id='$id'");
header("Location: ../admin/manage_courses.php?msg=deleted");
?>
