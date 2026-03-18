<!-- Contact Buttons Container -->
<div class="contact-buttons-container">
  <!-- WhatsApp Button -->
  <a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$_settings->info('whatsapp')) ?>" 
     class="whatsapp-toggle mb-2" target="_blank" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- Chatbot Toggle Button -->
  <button class="chatbot-toggle" id="chatbotToggle" title="Chat with us">
    <i class="fas fa-comments"></i>
    <span class="badge-dot"></span>
  </button>
</div>

<!-- Chatbot Window -->
<div class="chatbot-window" id="chatbotWindow">
  <div class="chatbot-header">
    <div class="d-flex align-items-center gap-3">
      <div class="chatbot-avatar"><i class="fas fa-robot"></i></div>
      <div>
        <div class="fw-700">BCPS Support Bot</div>
        <div style="font-size:11px;opacity:.8"><span class="me-1">●</span>Online — Ready to help</div>
      </div>
    </div>
    <button class="btn btn-sm text-white border-0 p-1" onclick="toggleChatbot()"><i class="fas fa-times"></i></button>
  </div>

  <div class="chatbot-body" id="chatbotBody">
    <div class="chat-bubble bot">
      👋 Hello! I'm the BCPS virtual assistant. I can help you with questions about our savings, loans, membership, and more.<br><br>
      How can I help you today?
    </div>
    <!-- Quick reply chips -->
    <div>
      <div class="quick-replies" id="quickReplies">
        <span class="quick-chip" onclick="sendQuick('How do I join the Sacco?')">How to join?</span>
        <span class="quick-chip" onclick="sendQuick('What are the loan requirements?')">Loan requirements</span>
        <span class="quick-chip" onclick="sendQuick('What is the interest rate?')">Interest rate</span>
        <span class="quick-chip" onclick="sendQuick('How do I check my balance?')">Check balance</span>
        <span class="quick-chip" onclick="sendQuick('How do I contact the Sacco?')">Contact info</span>
      </div>
    </div>
  </div>

  <div class="chatbot-footer">
    <div class="chatbot-input-group">
      <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Type your question..." autocomplete="off">
      <button class="chatbot-send" id="chatbotSend" onclick="sendChatMessage()"><i class="fas fa-paper-plane"></i></button>
    </div>
    <div class="text-center mt-2" style="font-size:10px;color:#aaa">Powered by BCPS Knowledge Base</div>
  </div>
</div>

<script>
(function(){
  var _csrfToken = '<?= Security::generateToken() ?>';
  var _baseUrl   = '<?= base_url ?>';
  var isOpen     = false;

  window.toggleChatbot = function() {
    isOpen = !isOpen;
    document.getElementById('chatbotWindow').classList.toggle('active', isOpen);
    document.getElementById('chatbotToggle').querySelector('i').className = isOpen ? 'fas fa-times' : 'fas fa-comments';
    if (isOpen) document.getElementById('chatbotInput').focus();
  };

  document.getElementById('chatbotToggle').addEventListener('click', toggleChatbot);

  document.getElementById('chatbotInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') sendChatMessage();
  });

  window.sendQuick = function(text) {
    document.getElementById('chatbotInput').value = text;
    sendChatMessage();
  };

  window.sendChatMessage = function() {
    var input = document.getElementById('chatbotInput');
    var msg   = input.value.trim();
    if (!msg) return;
    input.value = '';
    document.getElementById('quickReplies') && (document.getElementById('quickReplies').style.display = 'none');

    appendBubble(msg, 'user');
    showTyping();

    fetch(_baseUrl + '?action=chatbot_ask', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'message=' + encodeURIComponent(msg) + '&csrf_token=' + encodeURIComponent(_csrfToken)
    })
    .then(function(r){ return r.json(); })
    .then(function(d){
      hideTyping();
      if (d.status === 'success') {
        appendBubble(d.response, 'bot');
        // Refresh CSRF token from response header or re-fetch if needed
      } else {
        appendBubble('Sorry, something went wrong. Please try again or call +(256) 708 882 921.', 'bot');
      }
    })
    .catch(function(){
      hideTyping();
      appendBubble("I'm unable to connect right now. Please call us at +(256) 708 882 921.", 'bot');
    });
  };

  function appendBubble(text, type) {
    var body = document.getElementById('chatbotBody');
    var div  = document.createElement('div');
    div.className = 'chat-bubble ' + type;
    div.textContent = text;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
  }

  function showTyping() {
    var body = document.getElementById('chatbotBody');
    var typing = document.createElement('div');
    typing.id = 'chatTyping';
    typing.className = 'chat-typing';
    typing.innerHTML = '<span></span><span></span><span></span>';
    body.appendChild(typing);
    body.scrollTop = body.scrollHeight;
  }

  function hideTyping() {
    var t = document.getElementById('chatTyping');
    if (t) t.remove();
  }
})();
</script>
