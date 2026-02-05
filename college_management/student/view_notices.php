<?php
include '../includes/session.php';
include '../includes/db.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Notices - Student Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/student.css">
</head>

<body>
    <div class="container mt-5">
        <h3 class="mb-4">College Notice Board</h3>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM notices ORDER BY date_posted DESC");
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="card mb-3">';
                echo '<div class="card-header"><strong>' . htmlspecialchars($row['title']) . '</strong></div>';
                echo '<div class="card-body"><p>' . nl2br(htmlspecialchars($row['message'])) . '</p></div>';
                echo '<div class="card-footer text-muted">Posted on: ' . $row['date_posted'] . '</div>';
                echo '</div>';
            }
        } else {
            echo '<p>No notices available.</p>';
        }

        mysqli_close($conn);
        ?>
    </div>
    <a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>