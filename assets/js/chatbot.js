// Init AOS
AOS.init({ once: true, offset: 60, duration: 700, easing: 'ease-out-cubic' });

// Scroll to top visibility
window.addEventListener('scroll', () => {
  const st = document.getElementById('scrollTop');
  if (window.scrollY > 400) st.classList.add('visible');
  else st.classList.remove('visible');
});

// AI Chat toggle
function toggleChat() {
  const panel = document.getElementById('aiChatPanel');
  const toggle = document.getElementById('chatToggle');
  panel.classList.toggle('open');
  if (panel.classList.contains('open')) {
    toggle.innerHTML = '<i class="bi bi-x-lg"></i>';
  } else {
    toggle.innerHTML = '<i class="bi bi-robot"></i>';
  }
}

// Send quick message
function sendQuick(msg) {
  document.getElementById('aiInput').value = msg;
  sendMsg();
}

// Send message (connects to backend AI API in production)
function sendMsg() {
  const input = document.getElementById('aiInput');
  const msgs = document.getElementById('aiMessages');
  const text = input.value.trim();
  if (!text) return;

  // Add user message
  msgs.innerHTML += `<div class="ai-msg-user">${text}</div>`;
  input.value = '';
  msgs.scrollTop = msgs.scrollHeight;

  // Simulate AI typing (replace with actual API call in production)
  setTimeout(() => {
    const responses = {
      'cancer': 'We work with China\'s top oncology centers including Beijing 301 Hospital and Guangzhou Cancer Center. Would you like me to arrange a consultation? Please share your diagnosis report.',
      'visa': 'The Chinese medical visa (F-type) takes 7-14 days. We prepare all documents: hospital invitation letter, medical certificate, and submit on your behalf. Shall I start the process?',
      'telemedicine': 'Our telemedicine service connects you with Chinese specialists via video call. Sessions can be in Bengali, English or through our interpreter. When would you like to consult?',
      'cost': 'Treatment in China typically costs 40-70% less than US/UK prices. For example, liver transplant in China costs ~$30,000 vs ~$150,000 in the US. Would you like a detailed cost comparison for your specific treatment?'
    };

    let reply = 'Thank you for your query. Our medical coordinators are available 24/7. Could you share more details about your condition so I can connect you with the right specialist?';
    const lower = text.toLowerCase();
    if (lower.includes('cancer') || lower.includes('oncology') || lower.includes('tumor')) reply = responses.cancer;
    else if (lower.includes('visa')) reply = responses.visa;
    else if (lower.includes('telemedicine') || lower.includes('video')) reply = responses.telemedicine;
    else if (lower.includes('cost') || lower.includes('price') || lower.includes('fee')) reply = responses.cost;

    msgs.innerHTML += `<div class="ai-msg-bot">${reply}</div>`;
    msgs.scrollTop = msgs.scrollHeight;
  }, 900);
}