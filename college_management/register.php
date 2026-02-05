<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html>

<head>
  <title>Student Registration - CMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <div class="register">
    <h2>Register as a Student</h2>
    <form action="process/add_student.php" method="POST" enctype="multipart/form-data">
      <label>Full Name:</label><br>
      <input type="text" name="name" required><br><br>

      <label>Email:</label><br>
      <input type="email" name="email" required><br><br>

      <label>Password:</label><br>
      <input type="password" name="password" required><br><br>

      <label>Select Course:</label><br>
      <select name="course_id" required>
        <option value="">--Select Course--</option>
        <option value="1">Computer Science</option>
        <option value="2">Mechanical</option>
        <option value="3">Electrical</option>
        <option value="3">Information techonalgy</option>
      </select><br><br>

      <label>Upload Profile Picture:</label><br>
      <input type="file" name="photo"><br><br>

      <button type="submit">Register</button>
    </form>
  </div>
  <br>
  <a href="https://wa.me/918468082956" class="whatsapp" target="_blank" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
  <a href="index.php" class="back">← Back to Home</a>
</body>

</html>
<?php include('includes/footer.php'); ?>