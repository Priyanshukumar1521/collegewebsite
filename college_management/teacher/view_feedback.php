<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}

$feedbacks = mysqli_query($conn, "
    SELECT feedback.*, students.name 
    FROM feedback 
    JOIN students ON feedback.student_id = students.id 
    ORDER BY feedback.date_submitted DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Feedback - Teacher Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="container">
        <h2>Student Feedback</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Student Name</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($feedbacks)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['message']); ?></td>
                <td><?php echo $row['date']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php" class="back">← Back to Dashboard</a>
    </div>
</body>
</html>
