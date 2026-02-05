<?php
session_start();
include('../includes/db.php');

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();

  
    if (password_verify($password, $student['password'])) {
      
      if ($student['is_approved']) {
        $_SESSION['student_id'] = $student['id'];
        header("Location: dashboard.php");
        exit();
      } else {
        $error = "Your account is not approved yet. Please wait for admin approval.";
      }
    } else {
      $error = "Invalid email or password.";
    }
  } else {
    $error = "Invalid email or password.";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Student Login</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <div class="hero">
    <h2>Student Login</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      Email: <input type="email" name="email" required><br><br>
      Password: <input type="password" name="password" required><br><br>
      <button type="submit" name="login">Login</button>
    </form>
  </div>
  <a href="../index.php" class="back">← Back to Home</a>
</body>

</html>