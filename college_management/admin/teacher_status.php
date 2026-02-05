<?php
include '../includes/db.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'block') {
        $query = "UPDATE teachers SET status = 'blocked' WHERE id = $id";
    } elseif ($action === 'unblock') {
        $query = "UPDATE teachers SET status = 'active' WHERE id = $id";
    } elseif ($action === 'delete') {
        $query = "DELETE FROM teachers WHERE id = $id";
    } else {
        die("❌ Invalid action!");
    }

    if (mysqli_query($conn, $query)) {
        header("Location: manage_teacher.php?msg=success");
        exit();
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }

} else {
    echo "❌ Invalid request!";
}
?>
