<?php
$page = 'about';
require_once __DIR__ . '/db_init.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>About Moyo Cooperative - Savings & Credit Society</title>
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
          <a href="home.php" class="nav-link">Home</a>
          <a href="about.php" class="nav-link active">About</a>
          <a href="services.php" class="nav-link">Services</a>
          <a href="analytics.php" class="nav-link">Analytics</a>
          <a href="contact.php" class="nav-link">Contact</a>
          <a href="chat.php" class="nav-link nav-highlight">Chat</a>
        </div>
      </div>
    </nav>

    <header class="page-header">
      <h1>About Moyo Cooperative</h1>
      <p>Our Story, Mission & Commitment to Our Members</p>
    </header>

    <main class="content page-content">
      <section class="about-intro">
        <h2>Who We Are</h2>
        <p>Moyo Cooperative Savings & Credit Society is a member-owned financial institution dedicated to promoting financial inclusion and economic empowerment in our communities. Founded on 1st March 2003, we have built a legacy of 23 years of trust, transparency, and mutual benefit.</p>
        <p>The word "Moyo" means "heart" in Swahili, reflecting our core value: we put our members at the heart of everything we do. Today, we serve over 20,760 individuals and 2,556 groups across 6 branches with KES 7.03 billion in total member savings.</p>
      </section>

      <section class="mission-vision">
        <div class="mission-card">
          <h3>Our Mission</h3>
          <p>To provide accessible, affordable, and reliable financial services that empower individuals and businesses to achieve their economic goals through savings, credit, and collective action.</p>
        </div>
        <div class="vision-card">
          <h3>Our Vision</h3>
          <p>To be the most trusted cooperative financial institution in the region, known for integrity, innovation, and unwavering commitment to member prosperity.</p>
        </div>
        <div class="values-card">
          <h3>Our Core Values</h3>
          <ul>
            <li><strong>Integrity:</strong> Honesty and transparency in all dealings</li>
            <li><strong>Cooperation:</strong> Strength through unity and mutual support</li>
            <li><strong>Empowerment:</strong> Enabling financial independence</li>
            <li><strong>Accountability:</strong> Responsible stewardship of member funds</li>
            <li><strong>Innovation:</strong> Continuously improving our services</li>
          </ul>
        </div>
      </section>

      <section class="timeline">
        <h2>Our History</h2>
        <div class="timeline-items">
          <div class="timeline-item">
            <div class="timeline-year">1st March 2003</div>
            <div class="timeline-content">
              <h4>Foundation</h4>
              <p>Moyo Cooperative was established with a vision to promote financial inclusion and member empowerment through cooperative principles.</p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-year">2010</div>
            <div class="timeline-content">
              <h4>Growth Period</h4>
              <p>Membership expanded significantly as we strengthened our financial services and community presence across multiple areas.</p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-year">2015</div>
            <div class="timeline-content">
              <h4>Multi-Branch Expansion</h4>
              <p>Expanded operations with establishment of multiple branches to serve more communities effectively.</p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-year">2026 (Present)</div>
            <div class="timeline-content">
              <h4>23 Years Strong</h4>
              <p>Serving 20,760 individuals, 2,556 groups across 6 branches with KES 7.03 billion in member savings and KES 5.53 billion in total collaterals.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="membership-stats">
        <h2>By The Numbers</h2>
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-number">20,760</div>
            <div class="stat-label">Individual Members</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">2,556</div>
            <div class="stat-label">Group Members</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">6</div>
            <div class="stat-label">Branches</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">23,290</div>
            <div class="stat-label">Savings Accounts</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">19,026</div>
            <div class="stat-label">Share Holders</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">KES 7.03B</div>
            <div class="stat-label">Total Members Savings</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">KES 5.53B</div>
            <div class="stat-label">Total Collaterals</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">KES 1.36B</div>
            <div class="stat-label">Share Amount</div>
          </div>
        </div>
      </section>

      <section class="team-intro">
        <h2>Leadership</h2>
        <p>Our organization is led by experienced professionals committed to member welfare and financial excellence.</p>
        <div class="team-grid">
          <div class="team-member">
            <div class="member-avatar">👨‍💼</div>
            <h4>John Kariuki</h4>
            <p>Board Chairman</p>
          </div>
          <div class="team-member">
            <div class="member-avatar">👩‍💼</div>
            <h4>Jane Mwangi</h4>
            <p>Executive Director</p>
          </div>
          <div class="team-member">
            <div class="member-avatar">👨‍💼</div>
            <h4>David Okonkwo</h4>
            <p>Finance Manager</p>
          </div>
          <div class="team-member">
            <div class="member-avatar">👩‍💼</div>
            <h4>Sarah Kipchoge</h4>
            <p>Member Services</p>
          </div>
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
