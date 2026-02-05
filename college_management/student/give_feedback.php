<?php
include '../includes/session.php';
include '../includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Give Feedback - Student Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/student.css">
</head>
<body>
    <div class="container mt-5">
        <h3 class="mb-4">Give Feedback</h3>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'sent'): ?>
            <div class="alert alert-success">Thank you for your feedback.</div>
        <?php endif; ?>

        <form action="../process/submit_feedback.php" method="POST">
            <div class="form-group">
                <label for="message">Your Feedback:</label>
                <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>
            <input type="hidden" name="student_id" value="<?php echo $_SESSION['student_id']; ?>">
            <button type="submit" name="submit" class="btn btn-primary mt-3">Submit Feedback</button>
        </form>
    </div>
</body>
</html>
