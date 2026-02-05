<?php
include('../includes/db.php');
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM teachers WHERE id='$id'");
header("Location: ../admin/manage_teachers.php?msg=deleted");
?>
