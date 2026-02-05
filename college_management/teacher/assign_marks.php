<?php
session_start();
include('../includes/db.php');
if (!isset($_SESSION['teacher_id'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $student_id = $_POST['student_id'];
  $subject = $_POST['subject'];
  $marks = $_POST['marks'];

  mysqli_query($conn, "INSERT INTO marks(student_id, subject, marks) VALUES('$student_id', '$subject', '$marks')");
  echo "<p>Marks Assigned Successfully.</p>";
}
$students = mysqli_query($conn, "SELECT * FROM students");
?>
<!DOCTYPE html>
<html>

<head>
  <title>Assign Marks</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
  <h2>Assign Marks</h2>
  <form method="POST">
    Student:
    <select name="student_id">
      <?php while ($row = mysqli_fetch_assoc($students)): ?>
        <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
      <?php endwhile; ?>
    </select><br><br>
    Subject: <input type="text" name="subject" required><br><br>
    Marks: <input type="number" name="marks" required><br><br>
    <button type="submit">Assign</button>
  </form>
  <a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>