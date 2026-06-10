<?php
$page = 'services';
require_once __DIR__ . '/db_init.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>Services - Moyo Cooperative Savings & Credit Society</title>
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
          <a href="about.php" class="nav-link">About</a>
          <a href="services.php" class="nav-link active">Services</a>
          <a href="analytics.php" class="nav-link">Analytics</a>
          <a href="contact.php" class="nav-link">Contact</a>
          <a href="chat.php" class="nav-link nav-highlight">Chat</a>
        </div>
      </div>
    </nav>

    <header class="page-header">
      <h1>Our Services</h1>
      <p>Comprehensive Financial Solutions for Our Members</p>
    </header>

    <main class="content page-content">
      <section class="services-intro">
        <p>At Moyo Cooperative, we offer a comprehensive range of financial services designed to meet the diverse needs of our members at every life stage.</p>
      </section>

      <section class="services-grid">
        <div class="service-card">
          <div class="service-icon">💳</div>
          <h3>Savings Accounts</h3>
          <p>Build your financial future with our competitive savings accounts. Earn attractive interest rates while keeping your money secure.</p>
          <ul>
            <li>Flexible deposit amounts</li>
            <li>Competitive interest rates</li>
            <li>Easy withdrawals</li>
            <li>Annual statement reports</li>
          </ul>
        </div>

        <div class="service-card">
          <div class="service-icon">💰</div>
          <h3>Emergency Loans</h3>
          <p>Fast access to funds when you need them most. Our emergency loans are processed quickly with minimal documentation.</p>
          <ul>
            <li>Quick processing (24-48 hours)</li>
            <li>Flexible repayment terms</li>
            <li>Competitive loan rates</li>
            <li>Minimal documentation</li>
          </ul>
        </div>

        <div class="service-card">
          <div class="service-icon">🏠</div>
          <h3>Home Loans</h3>
          <p>Own your dream home with our affordable home loan packages. We support long-term investment in property.</p>
          <ul>
            <li>Long-term financing up to 15 years</li>
            <li>Competitive mortgage rates</li>
            <li>Flexible down payment options</li>
            <li>Professional guidance throughout</li>
          </ul>
        </div>

        <div class="service-card">
          <div class="service-icon">🎓</div>
          <h3>Education Loans</h3>
          <p>Invest in education for yourself or your family. Our education loans make quality learning accessible and affordable.</p>
          <ul>
            <li>Covers tuition and related expenses</li>
            <li>Grace periods available</li>
            <li>Income-based repayment options</li>
            <li>Deferment options for students</li>
          </ul>
        </div>

        <div class="service-card">
          <div class="service-icon">🏢</div>
          <h3>Business Loans</h3>
          <p>Grow your business with adequate financing. We support entrepreneurs and small businesses at every stage.</p>
          <ul>
            <li>Start-up financing available</li>
            <li>Working capital loans</li>
            <li>Equipment financing</li>
            <li>Business mentorship programs</li>
          </ul>
        </div>

        <div class="service-card">
          <div class="service-icon">📈</div>
          <h3>Investment Products</h3>
          <p>Grow your wealth through diversified investment opportunities with attractive returns and low risk.</p>
          <ul>
            <li>Fixed deposit schemes</li>
            <li>Dividend-bearing shares</li>
            <li>Group investment programs</li>
            <li>Financial advisory services</li>
          </ul>
        </div>
      </section>

      <section class="membership">
        <h2>Membership Benefits</h2>
        <div class="benefits-list">
          <div class="benefit-item">
            <span class="benefit-check">✓</span>
            <div>
              <h4>Democratic Governance</h4>
              <p>Each member has an equal vote in cooperative decisions, ensuring your voice is heard.</p>
            </div>
          </div>
          <div class="benefit-item">
            <span class="benefit-check">✓</span>
            <div>
              <h4>Annual Dividends</h4>
              <p>Share in the profits of the cooperative through annual dividend distributions.</p>
            </div>
          </div>
          <div class="benefit-item">
            <span class="benefit-check">✓</span>
            <div>
              <h4>Preferential Rates</h4>
              <p>Enjoy members-only rates and special offers not available to non-members.</p>
            </div>
          </div>
          <div class="benefit-item">
            <span class="benefit-check">✓</span>
            <div>
              <h4>Financial Education</h4>
              <p>Access free financial literacy workshops and training programs.</p>
            </div>
          </div>
          <div class="benefit-item">
            <span class="benefit-check">✓</span>
            <div>
              <h4>Community Support</h4>
              <p>Connect with other members and benefit from mutual support programs.</p>
            </div>
          </div>
          <div class="benefit-item">
            <span class="benefit-check">✓</span>
            <div>
              <h4>Member Forum</h4>
              <p>Access our online chat platform to discuss ideas and share experiences.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="promotions-gallery">
        <h2>Why Join Moyo SACCO?</h2>
        <p class="gallery-intro">Discover how we empower our members across various life areas</p>
        <div class="gallery-grid">
          <div class="gallery-item">
            <img src="assets/promo-skills.jpg" alt="Skills Development - Become a member of Moyo SACCO" class="gallery-img">
          </div>
          <div class="gallery-item">
            <img src="assets/promo-health.jpg" alt="Health Loan - Good Health Isn't Optional" class="gallery-img">
          </div>
          <div class="gallery-item">
            <img src="assets/promo-records.jpg" alt="Business Records - Keep Your Business Records Smart" class="gallery-img">
          </div>
        </div>
      </section>

      <section class="faq">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-items">
          <div class="faq-item">
            <h4>Who can join Moyo Cooperative?</h4>
            <p>Anyone aged 18 and above with valid identification can join. We welcome individuals from all backgrounds and professions.</p>
          </div>
          <div class="faq-item">
            <h4>What is the minimum savings to open an account?</h4>
            <p>The minimum opening balance is KES 1,000. You can add to your savings at any time with no upper limit.</p>
          </div>
          <div class="faq-item">
            <h4>How long does loan approval take?</h4>
            <p>Emergency loans are typically approved within 24-48 hours. Larger loans may take 5-7 business days depending on documentation and verification.</p>
          </div>
          <div class="faq-item">
            <h4>Are there early withdrawal penalties?</h4>
            <p>Savings can be withdrawn at any time. However, early withdrawal from fixed deposits may incur reduced interest. Check with staff for specific terms.</p>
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
