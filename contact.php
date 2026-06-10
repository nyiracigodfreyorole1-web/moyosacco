<?php
$page = 'contact';
require_once __DIR__ . '/db_init.php';

$submitted = false;
$message_result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name && $email && $subject && $message) {
    // Store contact in database
    $pdo = getPDO();
    $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, subject, message, created_at) VALUES (:name, :email, :phone, :subject, :message, datetime("now"))');
    $stmt->execute([
      ':name' => $name,
      ':email' => $email,
      ':phone' => $phone,
      ':subject' => $subject,
      ':message' => $message
    ]);
    $submitted = true;
    $message_result = 'Thank you! Your message has been received. We will get back to you shortly.';
  } else {
    $message_result = 'Please fill in all required fields.';
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>Contact Us - Moyo Cooperative Savings & Credit Society</title>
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
          <a href="services.php" class="nav-link">Services</a>
          <a href="analytics.php" class="nav-link">Analytics</a>
          <a href="contact.php" class="nav-link active">Contact</a>
          <a href="chat.php" class="nav-link nav-highlight">Chat</a>
        </div>
      </div>
    </nav>

    <header class="page-header">
      <h1>Contact Us</h1>
      <p>We're Here to Help and Answer Any Questions</p>
    </header>

    <main class="content page-content">
      <section class="contact-intro">
        <p>Have questions about our services or want to learn more about joining Moyo Cooperative? Get in touch with us today. We're committed to providing prompt and helpful responses.</p>
      </section>

      <div class="contact-container">
        <section class="contact-info">
          <h2>Contact Information</h2>
          
          <div class="info-card">
            <div class="info-icon">📍</div>
            <h4>Head Office</h4>
            <p>Nairobi, Kenya</p>
            <p>Westlands District, Central Business Area</p>
          </div>

          <div class="info-card">
            <div class="info-icon">📞</div>
            <h4>Phone</h4>
            <p><strong>Main:</strong> +254 20 1234 5678</p>
            <p><strong>Member Services:</strong> +254 701 234 567</p>
            <p><strong>Loan Inquiries:</strong> +254 702 345 678</p>
          </div>

          <div class="info-card">
            <div class="info-icon">✉️</div>
            <h4>Email</h4>
            <p><strong>General:</strong> info@moyosacco.co.ke</p>
            <p><strong>Support:</strong> support@moyosacco.co.ke</p>
            <p><strong>Complaints:</strong> complaints@moyosacco.co.ke</p>
          </div>

          <div class="info-card">
            <div class="info-icon">⏰</div>
            <h4>Business Hours</h4>
            <p><strong>Monday - Friday:</strong> 8:00 AM - 5:00 PM</p>
            <p><strong>Saturday:</strong> 9:00 AM - 2:00 PM</p>
            <p><strong>Sunday & Public Holidays:</strong> Closed</p>
          </div>

          <div class="info-card">
            <div class="info-icon">💬</div>
            <h4>Member Chat Forum</h4>
            <p>Connect with other members in real-time on our chat platform.</p>
            <a href="chat.php" class="btn btn-small">Join Chat</a>
          </div>
        </section>

        <section class="contact-form-section">
          <h2>Send Us a Message</h2>
          <?php if ($submitted && $message_result): ?>
            <div class="alert alert-success">
              ✓ <?php echo htmlspecialchars($message_result); ?>
            </div>
          <?php elseif ($message_result): ?>
            <div class="alert alert-error">
              ✗ <?php echo htmlspecialchars($message_result); ?>
            </div>
          <?php endif; ?>
          
          <form method="POST" class="contact-form">
            <div class="form-group">
              <label for="name">Full Name *</label>
              <input 
                type="text" 
                id="name" 
                name="name" 
                placeholder="Your full name" 
                required
                maxlength="100"
              >
            </div>

            <div class="form-group">
              <label for="email">Email Address *</label>
              <input 
                type="email" 
                id="email" 
                name="email" 
                placeholder="your@email.com" 
                required
                maxlength="100"
              >
            </div>

            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input 
                type="tel" 
                id="phone" 
                name="phone" 
                placeholder="+254 7XX XXX XXX" 
                maxlength="20"
              >
            </div>

            <div class="form-group">
              <label for="subject">Subject *</label>
              <input 
                type="text" 
                id="subject" 
                name="subject" 
                placeholder="What is this about?" 
                required
                maxlength="100"
              >
            </div>

            <div class="form-group">
              <label for="message">Message *</label>
              <textarea 
                id="message" 
                name="message" 
                placeholder="Please enter your message..." 
                required
                rows="6"
                maxlength="1000"
              ></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Send Message</button>
          </form>
        </section>
      </div>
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
