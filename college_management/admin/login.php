<?php
session_start();
include('../includes/db.php');

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $check = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username' AND password='$password'");
  if (mysqli_num_rows($check) > 0) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
  } else {
    $error = "Invalid Credentials";
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Admin Login</title>
</head>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">

<body>
  <div class="register">
    <h2>Admin Login</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      Username: <input type="text" name="username" required><br><br>
      Password: <input type="password" name="password" required><br><br>
      <button type="submit" name="login">Login</button>
    </form>
  </div>
  <a href="../index.php" class="back">← Back to Home</a>
</body>

</html>