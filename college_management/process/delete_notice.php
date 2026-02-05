<?php
include('../includes/db.php');
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM notices WHERE id='$id'");
header("Location: ../admin/manage_notices.php?msg=deleted");
?>
