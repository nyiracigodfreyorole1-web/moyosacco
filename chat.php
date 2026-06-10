<?php
// Handle API requests first
if ($_SERVER['REQUEST_METHOD'] === 'POST' || (isset($_GET['api']) && $_GET['api'] === 'true')) {
  header('Content-Type: application/json; charset=utf-8');
  require_once __DIR__ . '/db_init.php';
  $pdo = getPDO();

  $method = $_SERVER['REQUEST_METHOD'];
  if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
      $data = $_POST;
    }
    $name = trim($data['name'] ?? 'Anonymous');
    $message = trim($data['message'] ?? '');
    if ($message === '') {
      http_response_code(400);
      echo json_encode(['error' => 'Message required']);
      exit;
    }
    $stmt = $pdo->prepare('INSERT INTO messages (name, message) VALUES (:name, :message)');
    $stmt->execute([':name' => $name, ':message' => $message]);
    echo json_encode(['ok' => true, 'id' => $pdo->lastInsertId()]);
    exit;
  }

  $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
  $stmt = $pdo->prepare('SELECT id, name, message, created_at FROM messages ORDER BY id DESC LIMIT :limit');
  $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
  $stmt->execute();
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $rows = array_reverse($rows);
  echo json_encode($rows);
  exit;
}

// Otherwise render HTML
require_once __DIR__ . '/db_init.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>Moyo Cooperative Member Chat - Connect with Members</title>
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
          <a href="contact.php" class="nav-link">Contact</a>
          <a href="chat.php" class="nav-link active nav-highlight">Chat</a>
        </div>
      </div>
    </nav>

    <div class="chat-container">
      <header class="chat-header">
        <h1>💬 Member Chat Forum</h1>
        <p>Connect with fellow members and staff — Share ideas and support each other</p>
      </header>

      <main class="chat-main">
        <section id="chat" class="chat-section">
          <div id="messages" aria-label="Chat messages"></div>
          <form id="sendForm" aria-label="Send message form" class="send-form">
            <input 
              type="text" 
              id="name" 
              placeholder="Your name" 
              maxlength="50"
              aria-label="Sender name"
            >
            <textarea 
              id="message" 
              placeholder="Share your message..." 
              required
              aria-label="Message content"
              autocomplete="off"
            ></textarea>
            <button type="submit" id="sendBtn">Send</button>
          </form>
        </section>
      </main>
      <footer class="chat-footer">
        <small>✓ Real-time member messaging | Last updated: <span id="lastUpdate">now</span></small>
      </footer>
    </div>
  </div>

  <script>
  const messagesEl = document.getElementById('messages');
  const form = document.getElementById('sendForm');
  const sendBtn = document.getElementById('sendBtn');
  const nameInput = document.getElementById('name');
  const messageInput = document.getElementById('message');
  const lastUpdateEl = document.getElementById('lastUpdate');
  let isLoading = false;
  let lastCheckTime = null;

  if (localStorage.getItem('memberName')) {
    nameInput.value = localStorage.getItem('memberName');
  }

  nameInput.addEventListener('change', () => {
    localStorage.setItem('memberName', nameInput.value);
  });

  function escapeHtml(s) {
    const div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
  }

  function formatTime(dateStr) {
    const date = new Date(dateStr);
    const now = new Date();
    const diff = now - date;
    
    if (diff < 60000) return 'just now';
    if (diff < 3600000) return Math.floor(diff / 60000) + 'm ago';
    if (diff < 86400000) return Math.floor(diff / 3600000) + 'h ago';
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
  }

  async function loadMessages() {
    if (isLoading) return;
    isLoading = true;
    
    try {
      const res = await fetch('chat.php?limit=200&api=true');
      if (!res.ok) throw new Error('Failed to load messages');
      
      const data = await res.json();
      
      if (data.length === 0) {
        messagesEl.innerHTML = '<div class="empty-state">👋 No messages yet. Be the first to share!</div>';
      } else {
        messagesEl.innerHTML = data.map(m => `
          <div class="msg" data-id="${m.id}">
            <div class="meta">
              <span class="name">${escapeHtml(m.name)}</span>
              <span class="time" title="${m.created_at}">${formatTime(m.created_at)}</span>
            </div>
            <div class="text">${escapeHtml(m.message)}</div>
          </div>
        `).join('');
        
        setTimeout(() => {
          messagesEl.scrollTop = messagesEl.scrollHeight;
        }, 0);
      }
      
      lastCheckTime = new Date();
      updateLastUpdate();
    } catch (e) {
      console.error('Load messages error:', e);
      messagesEl.innerHTML = '<div class="empty-state">❌ Failed to load messages. Retrying...</div>';
    } finally {
      isLoading = false;
    }
  }

  function updateLastUpdate() {
    if (lastCheckTime) {
      const diff = Date.now() - lastCheckTime;
      if (diff < 1000) {
        lastUpdateEl.textContent = 'just now';
      } else {
        lastUpdateEl.textContent = Math.floor(diff / 1000) + 's ago';
      }
    }
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const name = nameInput.value.trim() || 'Anonymous';
    const message = messageInput.value.trim();
    
    if (!message) return;
    
    sendBtn.disabled = true;
    sendBtn.classList.add('loading');
    
    try {
      const res = await fetch('chat.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({name, message})
      });
      
      if (!res.ok) throw new Error('Failed to send message');
      
      const result = await res.json();
      if (result.ok) {
        messageInput.value = '';
        messageInput.focus();
        await loadMessages();
      } else {
        alert('Error: ' + (result.error || 'Unknown error'));
      }
    } catch (e) {
      console.error('Send error:', e);
      alert('Failed to send message. Please try again.');
    } finally {
      sendBtn.disabled = false;
      sendBtn.classList.remove('loading');
    }
  });

  loadMessages();
  setInterval(loadMessages, 2000);
  setInterval(updateLastUpdate, 1000);
  
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      loadMessages();
    }
  });
  </script>
</body>
</html>
