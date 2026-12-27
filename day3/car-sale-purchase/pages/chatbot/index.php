<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
if (!is_logged_in()) { header('Location: ../../auth/login.php'); exit; }

$pageTitle = 'Chatbot';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/navbar.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<div class="content-wrapper p-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <strong>🤖 Database Assistant</strong>
      <small class="d-block">I only answer from our database.</small>
    </div>

    <div id="chat-box" class="card-body" style="height:500px; overflow-y:auto; background:#f8f9fa;"></div>

    <div class="card-footer">
      <form id="chat-form" class="d-flex gap-2">
        <input id="chat-input" type="text" class="form-control" placeholder="Ask e.g. 'how many cars?'" autocomplete="off" required>
        <button class="btn btn-primary" type="submit">Send</button>
      </form>
      <div class="mt-2 small text-muted">
        Try: <em>how many cars?</em> · <em>total sales?</em> · <em>profit?</em> · <em>available cars</em> · <em>cars by Toyota</em>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
const box   = document.getElementById('chat-box');
const form  = document.getElementById('chat-form');
const input = document.getElementById('chat-input');

function addMsg(text, who) {
  const div = document.createElement('div');
  div.className = 'mb-2 d-flex ' + (who === 'user' ? 'justify-content-end' : 'justify-content-start');
  const bubble = document.createElement('div');
  bubble.className = 'p-2 px-3 rounded ' + (who === 'user' ? 'bg-primary text-white' : 'bg-white border');
  bubble.style.whiteSpace = 'pre-wrap';
  bubble.innerHTML = text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
  div.appendChild(bubble);
  box.appendChild(div);
  box.scrollTop = box.scrollHeight;
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const msg = input.value.trim();
  if (!msg) return;
  addMsg(msg, 'user');
  input.value = '';
  addMsg('…thinking', 'bot');

  try {
    const res = await fetch('api.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({message: msg})
    });
    const data = await res.json();
    box.removeChild(box.lastChild); // remove thinking
    addMsg(data.answer || data.error || 'No answer', 'bot');
  } catch (err) {
    box.removeChild(box.lastChild);
    addMsg('⚠️ Error contacting server.', 'bot');
  }
});

addMsg("Hi! Ask me anything about cars, sales, purchases, or customers in the database.", 'bot');
</script>