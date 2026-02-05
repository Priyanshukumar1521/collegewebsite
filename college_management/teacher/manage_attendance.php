<?php
session_start();
include('../includes/db.php');
if (!isset($_SESSION['teacher_id'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  foreach ($_POST['status'] as $student_id => $status) {
    $date = date('Y-m-d');
    mysqli_query($conn, "INSERT INTO attendance(student_id, date, status) VALUES('$student_id', '$date', '$status')");
  }
  echo "<p>Attendance Submitted.</p>";
}
$students = mysqli_query($conn, "SELECT * FROM students");
?>
<!DOCTYPE html>
<html>

<head>
  <title>Mark Attendance</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
  <h2>Mark Attendance</h2>
  <form method="POST">
    <table border="1">
      <tr>
        <th>Student Name</th>
        <th>Status</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($students)): ?>
        <tr>
          <td><?php echo $row['name']; ?></td>
          <td>
            <select name="status[<?php echo $row['id']; ?>]">
              <option value="Present">Present</option>
              <option value="Absent">Absent</option>
            </select>
          </td>
        </tr>
      <?php endwhile; ?>
    </table><br>
    <button type="submit">Submit Attendance</button>
  </form>
  <a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>