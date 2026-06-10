<?php
// Redirect to home.php
header('Location: home.php', true, 301);
exit;
?>

  <script>
  const messagesEl = document.getElementById('messages');
  const form = document.getElementById('sendForm');
  const sendBtn = document.getElementById('sendBtn');
  const nameInput = document.getElementById('name');
  const messageInput = document.getElementById('message');
  const lastUpdateEl = document.getElementById('lastUpdate');
  let isLoading = false;
  let lastCheckTime = null;

  // Persist name in localStorage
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
      const res = await fetch('chat.php?limit=200');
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
        
        // Auto-scroll to bottom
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

  // Load messages on page load
  loadMessages();
  
  // Poll for updates every 2 seconds
  setInterval(loadMessages, 2000);
  
  // Update timestamp display
  setInterval(updateLastUpdate, 1000);
  
  // Optional: reload on page visibility change
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      loadMessages();
    }
  });
  </script>
</body>
</html>
