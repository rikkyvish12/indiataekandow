{{-- India Taekwondo Gemini AI Assistant Widget --}}
<div id="tkdAiWidget"
     class="tkd-ai-widget"
     data-chat-url="{{ route('ai.agent.chat') }}"
     data-reset-url="{{ route('ai.agent.reset') }}"
     data-csrf="{{ csrf_token() }}">

  <button type="button"
          id="tkdAiToggle"
          class="tkd-ai-launcher"
          aria-expanded="false"
          aria-controls="tkdAiPanel"
          aria-label="Open India Taekwondo AI Assistant">
    <span class="tkd-ai-launcher-icon" aria-hidden="true">
      <i class="fas fa-sparkles"></i>
      <i class="fas fa-robot"></i>
    </span>
    <span class="tkd-ai-launcher-label">UID Registration Help</span>
    <span class="tkd-ai-launcher-dot" aria-hidden="true"></span>
  </button>

  <section id="tkdAiPanel"
           class="tkd-ai-panel"
           role="dialog"
           aria-label="India Taekwondo AI Assistant"
           hidden>
    <header class="tkd-ai-header">
      <div class="tkd-ai-header-brand">
        <span class="tkd-ai-avatar" aria-hidden="true"><i class="fas fa-robot"></i></span>
        <div>
          <h2 class="tkd-ai-title">India Taekwondo AI</h2>
          <p class="tkd-ai-subtitle">UID Registration Assistant &middot; Powered by Gemini</p>
        </div>
      </div>
      <div class="tkd-ai-header-actions">
        <button type="button" id="tkdAiReset" class="tkd-ai-icon-btn" title="Start new conversation" aria-label="Start new conversation">
          <i class="fas fa-redo-alt"></i>
        </button>
        <button type="button" id="tkdAiClose" class="tkd-ai-icon-btn" title="Close assistant" aria-label="Close assistant">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </header>

    <div id="tkdAiMessages" class="tkd-ai-messages" aria-live="polite"></div>

    <div id="tkdAiChips" class="tkd-ai-chips" aria-label="Suggested questions">
      <button type="button" class="tkd-ai-chip" data-prompt="How do I complete India Taekwondo UID Registration?">How to Register for UID</button>
      <button type="button" class="tkd-ai-chip" data-prompt="What documents are required for India Taekwondo UID Registration?">Documents Required</button>
      <button type="button" class="tkd-ai-chip" data-prompt="Who needs to register for an India Taekwondo UID?">Who Needs UID?</button>
      <button type="button" class="tkd-ai-chip" data-prompt="How do I check my National Athlete ID Card / UID status?">UID &amp; Athlete ID Card</button>
      {{-- FUTURE USE: Uncomment when enabling full-site AI Assistant
      <button type="button" class="tkd-ai-chip" data-prompt="Show Election 2027 - 2031 notices and SOM application form">Election 2027–2031 &amp; SOM</button>
      <button type="button" class="tkd-ai-chip" data-prompt="What are the latest national and international Taekwondo championships?">Championships</button>
      <button type="button" class="tkd-ai-chip" data-prompt="How can I verify certificate authenticity?">Certificate Check</button>
      <button type="button" class="tkd-ai-chip" data-prompt="Show official rules, regulations, and downloadable documents">Rules &amp; Downloads</button>
      --}}
    </div>

    <form id="tkdAiForm" class="tkd-ai-form" autocomplete="off">
      <input type="text"
             id="tkdAiInput"
             class="tkd-ai-input"
             placeholder="Ask about India Taekwondo UID Registration..."
             maxlength="1000"
             aria-label="Type your UID Registration question for India Taekwondo AI">
      <button type="submit" id="tkdAiSend" class="tkd-ai-send" aria-label="Send message">
        <i class="fas fa-paper-plane"></i>
      </button>
    </form>
  </section>
</div>

<script>
(function () {
  var root = document.getElementById('tkdAiWidget');
  if (!root) return;

  var toggleBtn = document.getElementById('tkdAiToggle');
  var panel = document.getElementById('tkdAiPanel');
  var closeBtn = document.getElementById('tkdAiClose');
  var resetBtn = document.getElementById('tkdAiReset');
  var messagesEl = document.getElementById('tkdAiMessages');
  var chipsEl = document.getElementById('tkdAiChips');
  var formEl = document.getElementById('tkdAiForm');
  var inputEl = document.getElementById('tkdAiInput');
  var sendBtn = document.getElementById('tkdAiSend');

  var chatUrl = root.getAttribute('data-chat-url');
  var resetUrl = root.getAttribute('data-reset-url');
  var csrfToken = root.getAttribute('data-csrf');
  var storageKey = 'tkd_ai_chat_history_v2';
  var busy = false;

  var welcomeMessage = 'Hello! I am the **India Taekwondo UID Registration Assistant**. Ask me how to register on the UID portal, required documents, eligibility, National Athlete ID Cards, or UID registration support.';
  // FUTURE USE: Full-site welcome message
  // var welcomeMessage = 'Hello! I am the **India Taekwondo AI Assistant**. Ask me about Election 2027 - 2031 notices & SOM forms, championships, competition rules, state associations, results, UID registration, or certificate authenticity.';

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function isSafeHref(href) {
    return /^(https?:\/\/|\/|mailto:)/i.test(href);
  }

  function formatInline(text) {
    var safe = escapeHtml(text);
    // Markdown links: [label](url)
    safe = safe.replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, function (_, label, url) {
      var cleanUrl = url.replace(/&amp;/g, '&');
      if (!isSafeHref(cleanUrl)) return label;
      var target = /^https?:\/\//i.test(cleanUrl) ? ' target="_blank" rel="noopener noreferrer"' : '';
      return '<a href="' + escapeHtml(cleanUrl) + '"' + target + '>' + label + '</a>';
    });
    // Inline code
    safe = safe.replace(/`([^`]+)`/g, '<code>$1</code>');
    // Bold
    safe = safe.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    return safe;
  }

  function renderMarkdown(md) {
    var lines = String(md || '').replace(/\r\n/g, '\n').split('\n');
    var html = [];
    var inList = false;

    for (var i = 0; i < lines.length; i++) {
      var line = lines[i].trim();
      if (!line) {
        if (inList) { html.push('</ul>'); inList = false; }
        continue;
      }
      var headingMatch = line.match(/^#{1,4}\s+(.*)$/);
      var bulletMatch = line.match(/^[-*•]\s+(.*)$/);
      if (headingMatch) {
        if (inList) { html.push('</ul>'); inList = false; }
        html.push('<p class="tkd-ai-heading"><strong>' + formatInline(headingMatch[1]) + '</strong></p>');
      } else if (bulletMatch) {
        if (!inList) { html.push('<ul>'); inList = true; }
        html.push('<li>' + formatInline(bulletMatch[1]) + '</li>');
      } else {
        if (inList) { html.push('</ul>'); inList = false; }
        html.push('<p>' + formatInline(line) + '</p>');
      }
    }
    if (inList) html.push('</ul>');
    return html.join('');
  }

  function loadHistory() {
    try {
      var raw = sessionStorage.getItem(storageKey);
      var parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function saveHistory(items) {
    try {
      sessionStorage.setItem(storageKey, JSON.stringify(items.slice(-24)));
    } catch (e) {}
  }

  function appendMessage(role, text, persist) {
    var row = document.createElement('div');
    row.className = 'tkd-ai-msg is-' + role;

    var bubble = document.createElement('div');
    bubble.className = 'tkd-ai-bubble';
    if (role === 'user') {
      bubble.textContent = text;
    } else {
      bubble.innerHTML = renderMarkdown(text);
    }

    row.appendChild(bubble);
    messagesEl.appendChild(row);
    messagesEl.scrollTop = messagesEl.scrollHeight;

    if (persist) {
      var items = loadHistory();
      items.push({ role: role, text: text });
      saveHistory(items);
    }
    return row;
  }

  function showTyping() {
    var row = document.createElement('div');
    row.className = 'tkd-ai-msg is-bot is-typing';
    row.id = 'tkdAiTyping';
    row.innerHTML = '<div class="tkd-ai-bubble"><span class="tkd-ai-dots"><span></span><span></span><span></span></span> Checking India Taekwondo records&hellip;</div>';
    messagesEl.appendChild(row);
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  function hideTyping() {
    var el = document.getElementById('tkdAiTyping');
    if (el && el.parentNode) el.parentNode.removeChild(el);
  }

  function initMessages() {
    messagesEl.innerHTML = '';
    var history = loadHistory();
    if (history.length === 0) {
      appendMessage('bot', welcomeMessage, false);
      chipsEl.style.display = '';
    } else {
      history.forEach(function (item) {
        appendMessage(item.role === 'user' ? 'user' : 'bot', item.text, false);
      });
      chipsEl.style.display = 'none';
    }
  }

  function openPanel() {
    panel.hidden = false;
    root.classList.add('is-open');
    toggleBtn.setAttribute('aria-expanded', 'true');
    setTimeout(function () {
      messagesEl.scrollTop = messagesEl.scrollHeight;
      inputEl.focus();
    }, 60);
  }

  function closePanel() {
    panel.hidden = true;
    root.classList.remove('is-open');
    toggleBtn.setAttribute('aria-expanded', 'false');
  }

  function sendMessage(text) {
    var clean = String(text || '').trim();
    if (!clean || busy) return;

    busy = true;
    sendBtn.disabled = true;
    inputEl.value = '';
    chipsEl.style.display = 'none';
    appendMessage('user', clean, true);
    showTyping();

    fetch(chatUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({ message: clean })
    })
      .then(function (res) {
        return res.json().catch(function () {
          return { ok: false, reply: 'Received an unexpected response from the server.' };
        });
      })
      .then(function (data) {
        hideTyping();
        var reply = (data && data.reply) ? data.reply : 'Sorry, I could not process that request right now.';
        appendMessage('bot', reply, true);
      })
      .catch(function () {
        hideTyping();
        appendMessage('bot', 'Network error while reaching India Taekwondo AI. Please try again in a moment.', true);
      })
      .finally(function () {
        busy = false;
        sendBtn.disabled = false;
        inputEl.focus();
      });
  }

  toggleBtn.addEventListener('click', function () {
    if (panel.hidden) {
      openPanel();
    } else {
      closePanel();
    }
  });

  closeBtn.addEventListener('click', closePanel);

  resetBtn.addEventListener('click', function () {
    try { sessionStorage.removeItem(storageKey); } catch (e) {}
    fetch(resetUrl, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).catch(function () {});
    initMessages();
    inputEl.focus();
  });

  formEl.addEventListener('submit', function (e) {
    e.preventDefault();
    sendMessage(inputEl.value);
  });

  chipsEl.addEventListener('click', function (e) {
    var btn = e.target.closest('.tkd-ai-chip');
    if (!btn) return;
    sendMessage(btn.getAttribute('data-prompt') || btn.textContent);
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !panel.hidden) {
      closePanel();
    }
  });

  initMessages();
})();
</script>
