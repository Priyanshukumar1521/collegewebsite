<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Contact Us - College Management System</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <div class="contact">
    <h2>Contact Us</h2>

    <?php
    if (isset($_GET['msg'])) {
      echo '<div class="alert alert-success">' . htmlspecialchars($_GET['msg']) . '</div>';
    }
    ?>

    <form action="process/contact_process.php" method="POST">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>

      <label for="subject">Subject</label>
      <input type="text" id="subject" name="subject" required>

      <label for="message">Message</label>
      <textarea id="message" rows="5" name="message" required></textarea>

      <button type="submit" name="send">Send Message</button>
    </form>
  </div>
  <a href="https://wa.me/918468082956" class="whatsapp" target="_blank" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
  <a href="index.php" class="back">← Back to Home</a>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php include 'includes/footer.php'; ?>