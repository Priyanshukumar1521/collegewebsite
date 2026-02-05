<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db.php');

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Get ID and action (if any)
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'edit';

// Delete feedback
if ($action === 'delete' && $id > 0) {
    mysqli_query($conn, "DELETE FROM feedback WHERE id = $id");
    header("Location: view_feedback.php?msg=Feedback deleted successfully");
    exit();
}

// Update feedback (on form submit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "UPDATE feedback SET message='$message' WHERE id=$id");
    header("Location: view_feedback.php?msg=Feedback updated successfully");
    exit();
}

// Fetch feedback data for editing
if ($id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM feedback WHERE id = $id");
    $data = mysqli_fetch_assoc($result);
    if (!$data) {
        header("Location: view_feedback.php?msg=Feedback not found");
        exit();
    }
} else {
    header("Location: view_feedback.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Feedback</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Edit Feedback</h2>
    <form method="POST">
        <textarea name="message" rows="5" cols="50" required><?= htmlspecialchars($data['message']) ?></textarea><br><br>
        <button type="submit">Update Feedback</button>
    </form>
    <br>
    <a href="view_feedback.php">← Back</a>
</body>
</html>
