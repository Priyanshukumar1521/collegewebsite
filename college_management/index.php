<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- AOS for animation -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

  <!-- Lightbox2 for gallery -->
  <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/css/lightbox.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/js/lightbox-plus-jquery.min.js"></script>

</head>

<body>
  <div id="splash">
    <div class="animated-text">
      <?php foreach (str_split("WELCOME") as $letter): ?>
        <div class="letter" data-letter="<?= $letter ?>"><?= $letter ?></div>
      <?php endforeach; ?>
    </div>

    <div class="animated-text">
      <?php foreach (str_split("GIC COLLEGE") as $letter): ?>
        <div class="letter" data-letter="<?= $letter ?>"><?= $letter ?></div>
      <?php endforeach; ?>
    </div>
  </div>

  <div id="main-content" style="display: none;">
    <div class="home">
      <h1>Welcome to G.I.C College</h1>
      <p>Empowering Students. Empowering Future.</p>

      <div class="part">
        <a href="register.php">Register Now</a>
        <a href="/college_management/student/login.php">Student Login</a>
        <a href="teacher/login.php">Teacher Login</a>
        <a href="admin/login.php">Admin Login</a>
      </div>

      <div class="extra">
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
      </div>
    </div>
  </div>
  <a href="https://wa.me/918468082956" class="whatsapp" target="_blank" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
  <script>
    window.onload = function() {
      setTimeout(function() {
        document.getElementById('splash').style.display = 'none';
        document.getElementById('main-content').style.display = 'block';
      }, 3000);

      AOS.init({
        duration: 1000,
        once: true
      });
    };
  </script>
</body>


<?php include('includes/footer.php');
