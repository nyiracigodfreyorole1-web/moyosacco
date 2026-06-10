<?php
$page = 'home';
require_once __DIR__ . '/db_init.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>Moyo Cooperative Savings & Credit Society Ltd</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="site-wrapper">
    <nav class="navbar">
      <div class="nav-container">
        <a href="home.php" class="logo">
          <img src="assets/logo.png" alt="Moyo Cooperative logo" class="logo-img">
          <span class="logo-text">Moyo Cooperative</span>
        </a>
        <div class="nav-menu">
          <a href="home.php" class="nav-link active">Home</a>
          <a href="about.php" class="nav-link">About</a>
          <a href="services.php" class="nav-link">Services</a>
          <a href="analytics.php" class="nav-link">Analytics</a>
          <a href="contact.php" class="nav-link">Contact</a>
          <a href="chat.php" class="nav-link nav-highlight">Chat</a>
        </div>
      </div>
    </nav>

    <header class="hero">
      <div class="hero-content">
        <h1>Welcome to Moyo Cooperative</h1>
        <p class="tagline">Your Trusted Partner in Financial Growth</p>
        <p class="hero-desc">Moyo Cooperative Savings & Credit Society is dedicated to empowering our members through trusted financial services and community support.</p>
        <div class="hero-buttons">
          <a href="about.php" class="btn btn-primary">Learn More</a>
          <a href="contact.php" class="btn btn-secondary">Join Us</a>
        </div>
      </div>
    </header>

    <main class="content">
      <section class="features">
        <h2>Why Choose Moyo?</h2>
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Competitive Rates</h3>
            <p>We offer competitive interest rates on savings and loans, ensuring your money works hard for you.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">🤝</div>
            <h3>Community Focused</h3>
            <p>Built by members, for members. We prioritize community welfare and mutual support.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <h3>Secure & Regulated</h3>
            <p>Your funds are safe with us. We comply with all financial regulations and best practices.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">📱</div>
            <h3>Easy Communication</h3>
            <p>Stay connected with our members' chat platform. Ask questions and share experiences.</p>
          </div>
        </div>
      </section>

      <section class="stats">
        <div class="stats-container">
          <div class="stat-item">
            <div class="stat-number">20,760</div>
            <div class="stat-label">Individual Members</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">KES 7.03B</div>
            <div class="stat-label">Total Members Savings</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">6</div>
            <div class="stat-label">Branches</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">23</div>
            <div class="stat-label">Years in Service</div>
          </div>
        </div>
      </section>

      <section class="cta-section">
        <h2>Ready to Join Moyo?</h2>
        <p>Start your journey toward financial empowerment today.</p>
        <div class="cta-buttons">
          <a href="contact.php" class="btn btn-primary">Get Started</a>
          <a href="chat.php" class="btn btn-secondary">Connect with Members</a>
        </div>
      </section>
    </main>
  </div>

  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h4>Moyo Cooperative</h4>
        <p>Savings & Credit Society Ltd</p>
        <p>Empowering Communities Through Finance</p>
      </div>
      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="home.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="analytics.php">Analytics</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h4>Contact Info</h4>
        <p>📍 Nairobi, Kenya</p>
        <p>📞 +254 20 1234 5678</p>
        <p>✉️ info@moyosacco.co.ke</p>
      </div>
      <div class="footer-section">
        <h4>Follow Us</h4>
        <p>Facebook | Twitter | LinkedIn</p>
      </div>
    </div>
    <div class="footer-bottom">
      <small>&copy; 2026 Moyo Cooperative Savings & Credit Society. All rights reserved.</small>
    </div>
  </footer>
</body>
</html>
