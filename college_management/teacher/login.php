<?php
session_start();
include('../includes/db.php');

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM teachers WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();

  if ($row) {
    if ($row['status'] === 'blocked') {
      $error = "Your account is blocked by admin.";
    } elseif (password_verify($password, $row['password'])) {
      $_SESSION['teacher_id'] = $row['id'];
      header("Location: dashboard.php");
      exit();
    } else {
      $error = "Invalid Email or Password!";
    }
  } else {
    $error = "Invalid Email or Password!";
  }
}
?>


<!DOCTYPE html>
<html>

<head>
  <title>Teacher Login</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
  <div class="hero">
    <h2>Teacher Login</h2>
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