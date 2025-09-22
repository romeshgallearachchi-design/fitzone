<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../html/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fitzone Gym - Customer Portal</title>
  <link rel="stylesheet" href="../css/style.css">

  <style>
/* BLOG SECTION STYLE */
.blog {
  background: rgba(0, 0, 0, 0.85);
  padding: 60px 20px;
  color: #fff;
}

.blog h2 {
  text-align: center;
  font-size: 32px;
  color: #ffcc00;
  margin-bottom: 40px;
  text-shadow: 1px 1px 3px #000;
}

.blog-cards {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
}

.blog-card {
  background: #1e1e1e;
  border: 2px solid #ffcc00;
  border-radius: 8px;
  padding: 20px;
  width: 300px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.6);
  transition: transform 0.3s ease;
}

.blog-card:hover {
  transform: scale(1.03);
}

.blog-card h3 {
  color: #ffcc00;
  margin-bottom: 10px;
  font-size: 20px;
}

.blog-card .date {
  font-size: 13px;
  color: #aaa;
  margin-bottom: 10px;
}

.blog-card .content {
  font-size: 15px;
  color: #e0e0e0;
}

.no-blogs {
  text-align: center;
  color: #bbb;
  font-size: 18px;
}
</style>

</head>
<body>

  <!-- Navbar -->
  <header>
    <div class="container">
      <div class="logo">Fitzone - Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</div>
      <nav>
        <ul>
          <li><a href="#programs">Programs</a></li>
          <li><a href="#trainers">Trainers</a></li>
          <li><a href="../php/view_membership.php">Memberships</a></li>
          <li><a href="#blog">Blog</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="../php/appointment.php">Appointment</a></li>
          <li> <a href="../php/customer_queries.php">View Queries</a></li>
          <li><a href="../html/login.html">Login</a></li>
          <li><a href="../php/logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to log out?');">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="hero">
    <div class="hero-text">
      <h1>Elevate Your Fitness, Ignite Your Passion</h1>
      <p>State-of-the-art facilities, expert trainers, and community support</p>
      <a href="#memberships" class="btn">Join Now</a>
    </div>
  </section>

  <!-- About -->
  <section class="about">
    <div class="container">
      <h2>Why Choose Fitzone?</h2>
      <p>FitZone Gym is your ultimate destination for achieving fitness goals with confidence.
         We offer cutting-edge equipment, a wide variety of fitness classes, personalized training programs, expert nutrition counseling,
          and a welcoming environment for all fitness levels.
          Whether you're looking to build strength, improve endurance, lose weight,
          or simply live a healthier lifestyle,
           our experienced trainers and comprehensive support services are here to help you every step of the way. At FitZone,
         your transformation is our mission.</p>
    </div>
  </section>

  <!-- Programs -->
  <section id="programs" class="programs">
    <div class="container">
      <h2>Fitness Programs</h2>
      <div class="grid">
        <div class="card">Cardio Classes</div>
        <div class="card">Strength Training</div>
        <div class="card">Yoga</div>
        <div class="card">Group Classes</div>
        <div class="card">Nutrition Counseling</div>
      </div>
    </div>
  </section>

  <!-- Trainers -->
  <section id="trainers" class="trainers">
    <div class="container">
      <h2>Meet Our Trainers</h2>
      <div class="grid">
        <div class="trainer-card">
          <img src="../img/trainer1.jpg" alt="Trainer 1">
          <h3>Alex</h3>
          <p>Strength Specialist</p>
        </div>
        <div class="trainer-card">
          <img src="../img/trainer2.jpg" alt="Trainer 2">
          <h3>Jenny</h3>
          <p>Yoga & Flexibility Coach</p>
        </div>
        <div class="trainer-card">
          <img src="../img/trainer3.jpg" alt="Trainer 3">
          <h3>Mike</h3>
          <p>Cardio Expert</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Memberships -->
  <section id="memberships" class="memberships">
    <div class="container">
      <h2>Membership Packages</h2>
      <div class="grid">
        <div class="membership-card">
          <h3>FitBasic</h3>
          <p>$29/month</p>
          <ul>
            <li>Gym Access</li>
            <li>Group Classes</li>
          </ul>
          <a href="../php/confirm_membership.php?plan=basic" class="btn">Confirm Membership</a>
        </div>
        <div class="membership-card">
          <h3>FitPro</h3>
          <p>$49/month</p>
          <ul>
            <li>Includes FitBasic</li>
            <li>Personal Trainer</li>
          </ul>
          <a href="../php/confirm_membership.php?plan=pro" class="btn">Confirm Membership</a>
        </div>
        <div class="membership-card">
          <h3>FitElite</h3>
          <p>$69/month</p>
          <ul>
            <li>All Features</li>
            <li>Nutrition Guide</li>
          </ul>
          <a href="../php/confirm_membership.php?plan=elite" class="btn">Confirm Membership</a>
        </div>
      </div>
    </div>
  </section>

<!-- Blog -->
<section id="blog" class="blog">
  <div class="container">
    <h2>From Our Blog</h2>
    <div class="blog-cards">
      <?php
      include 'db.php';

      $sql = "SELECT title, content, created_at FROM blog_posts ORDER BY created_at DESC LIMIT 4";
      $result = mysqli_query($conn, $sql);

      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $title = htmlspecialchars($row['title']);
              $content = htmlspecialchars(substr($row['content'], 0, 100)) . '...';
              $date = date("F j, Y", strtotime($row['created_at']));

              echo "
              <div class='blog-card'>
                <h3>$title</h3>
                <p class='date'>$date</p>
                <p class='content'>$content</p>
              </div>";
          }
      } else {
          echo "<p class='no-blogs'>No blog posts available yet.</p>";
      }

      mysqli_close($conn);
      ?>
    </div>
  </div>
</section>

  <!-- Contact Form -->
  <section id="contact" class="contact">
    <div class="container">
      <h2>Send Us a Message</h2>
      <form action="../php/send_query.php" method="POST">
      <input type="text" name="subject" placeholder="Subject">
      <textarea name="message" rows="5" placeholder="Your Message"></textarea>
        <button type="submit">Send Query</button>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; 2025 Fitzone Gym. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>