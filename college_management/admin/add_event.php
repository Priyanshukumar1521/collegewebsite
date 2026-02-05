<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db.php');
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $desc = $_POST['description'];
  $date = $_POST['date'];
  mysqli_query($conn, "INSERT INTO events(name, description, date) VALUES('$name', '$desc', '$date')");
  echo "Event Added Successfully!";
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Add Event</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <h2>Add New Event</h2>
  <form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Description:<br>
    <textarea name="description" rows="4" cols="50" required></textarea><br><br>
    Date: <input type="date" name="date" required><br><br>
    <button type="submit">Add Event</button>
  </form>
  <a href="dashboard.php" class="back">← Back</a>
</body>

</html>