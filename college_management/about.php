<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html>

<head>
  <title>About Us - College Management System</title>
  <link rel="stylesheet" href="assets/css/style.css">

  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/css/lightbox.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/js/lightbox-plus-jquery.min.js"></script>

</head>

<body>
  <section class="hero2" data-aos="fade-up">
    <div class="overlay">
      <h1>Welcome to Our College</h1>
      <p>Founded in 2010, we are a leader in technical education.</p>
      <a href="#history" class="btn">Explore Our History</a>
      <a href="#faculty" class="btn">Meet Our Faculty</a>
    </div>
  </section>

  <section class="mission" data-aos="fade-up">
    <h2>Our Mission & Values</h2>
    <p>To inspire innovation, inclusivity, and integrity in every learner.</p>
    <div class="values">
      <div><img src="assets/img/innovation.png" alt="">Innovation</div>
      <div><img src="assets/img/diversity.png" alt="">Diversity</div>
      <div><img src="assets/img/service.png" alt="">Service</div>
      <div><img src="assets/img/innovation.png" alt="">Innovation</div>
      <div><img src="assets/img/diversity.png" alt="">Diversity</div>
      <div><img src="assets/img/service.png" alt="">Service</div>
    </div>
  </section>

  <section id="history" class="timeline" data-aos="fade-up">
    <h2>College History</h2>
    <div class="event">🎓 <strong>2000:</strong> College Established</div>
    <div class="event">🏢 <strong>2020:</strong> New Science Block Built</div>
    <div class="event">🌐 <strong>2025:</strong> Launched Online Portal</div>
  </section>

  <section class="stats" data-aos="fade-up">
    <h2>Fast Facts</h2>
    <div class="counters">
      <div><span class="count" data-count="3000">0</span>
        <p>Students</p>
      </div>
      <div><span class="count" data-count="120">0</span>
        <p>Faculty</p>
      </div>
      <div><span class="count" data-count="95">0</span>
        <p>% Placement Rate</p>
      </div>
    </div>
  </section>

  <section id="faculty" class="faculty-section" data-aos="fade-up">
    <h2>Faculty Members</h2>
    <div class="filter-buttons">
      <button class="filter" data-dept="all">All</button>
      <button class="filter" data-dept="cs">CS</button>
      <button class="filter" data-dept="ee">EE</button>
      <button class="filter" data-dept="me">ME</button>
    </div>
    <div class="faculty-grid">
      <div class="faculty-card cs"><img src="assets/images/deepan.jpeg" alt="">
        <h3>Dr. DEEPANSHU</h3>
        <p>Computer Science</p>
      </div>
      <div class="faculty-card cs"><img src="assets/images/pk.jpeg" alt="">
        <h3>Ms. PRIYANSHU</h3>
        <p>Computer Science</p>
      </div>
      <div class="faculty-card cs"><img src="assets/images/atul.jpeg" alt="">
        <h3>Mr. ATUL KUMAR</h3>
        <p>Computer Science</p>
      </div>
      <div class="faculty-card cs"><img src="assets/images/deepan.jpeg" alt="">
        <h3>Dr. DEEPANSHU</h3>
        <p>Computer Science</p>
      </div>
      <div class="faculty-card cs"><img src="assets/images/pk.jpeg" alt="">
        <h3>Ms. PRIYANSHU</h3>
        <p>Computer Science</p>
      </div>
      <div class="faculty-card cs"><img src="assets/images/atul.jpeg" alt="">
        <h3>Mr. ATUL KUMAR</h3>
        <p>Computer Science</p>
      </div>
    </div>
  </section>

  <section class="gallery" data-aos="fade-up">
    <h2>Campus Life</h2>
    <div class="gallery-grid">
      <?php
      $dir = "assets/images/";
      $images = array_diff(scandir($dir), array('.', '..'));

      foreach ($images as $img) {
        echo '<div class="gallery-item"><img src="' . $dir . $img . '" alt=""></div>';
      }
      ?>
    </div>
  </section>
  
  <section class="contact-info" data-aos="fade-up">
    <h2>Contact & Location</h2>
    <div class="contact-container">
      <div class="map">
        <!-- Embedded Google Map -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3586.0351661768736!2d79.44245887486387!3d25.999665398732258!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399d7f16706958ad%3A0xa0a8dd4a68ae6e5c!2sLahariya%20purwa!5e0!3m2!1sen!2sin!4v1754495068007!5m2!1sen!2sin" referrerpolicy="no-referrer-when-downgrade" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>
      <div class="details">
        <h3>College Address</h3>
        <p>G.I.C College,<br>
          Main Road, Orai, Uttar Pradesh - 285001</p>

        <h3>Contact</h3>
        <p><strong>Phone:</strong> +91 8468082956</p>
        <p><strong>Email:</strong> priyanshukumar1239876@gmail.com</p>

        <h3>Office Hours</h3>
        <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
        <p>Saturday: 9:00 AM - 1:00 PM</p>
      </div>
    </div>
  </section>

  <a href="https://wa.me/918468082956" class="whatsapp" target="_blank" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <a href="index.php" class="back">← Back to Home</a>
  <script>
    AOS.init();

    // Counter Animation
    const counters = document.querySelectorAll('.count');
    counters.forEach(counter => {
      counter.innerText = '0';
      const updateCount = () => {
        const target = +counter.getAttribute('data-count');
        const count = +counter.innerText;
        const speed = 50;
        if (count < target) {
          counter.innerText = Math.ceil(count + target / speed);
          setTimeout(updateCount, 30);
        } else {
          counter.innerText = target;
        }
      };
      updateCount();
    });

    // Filter Faculty
    const buttons = document.querySelectorAll('.filter');
    const cards = document.querySelectorAll('.faculty-card');
    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        const dept = btn.getAttribute('data-dept');
        cards.forEach(card => {
          card.style.display = (dept === 'all' || card.classList.contains(dept)) ? 'block' : 'none';
        });
      });
    });
  </script>
  <script src="assets/js/script.js"></script>
</body>

</html>
<?php include('includes/footer.php'); ?>