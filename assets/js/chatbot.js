/**
 * St. Francis Day & Boarding Primary School — Ntinda
 * Grounded School Assistant & Navigation Chatbot with Voice Input & Voice Output
 */
(function () {
  'use strict';

  const KNOWLEDGE_BASE = [
    {
      id: 'greeting',
      keywords: ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening', 'greetings'],
      answer: 'Hello and welcome to St. Francis Day & Boarding Primary School, Ntinda! I can help you explore admissions, academics, day and boarding life, campus facilities, our photo gallery, or contact details. What would you like to know?',
      links: [
        { label: 'Explore Admissions', href: 'admissions.html' },
        { label: 'About Our School', href: 'about.html' }
      ]
    },
    {
      id: 'apply',
      keywords: ['apply', 'application', 'enroll', 'enrol', 'register', 'admission form', 'pdf form', 'join', 'how to join', 'how do i apply'],
      answer: 'You can apply online directly through our Admission Application Form or download a clean printable PDF copy to fill by hand. Admissions are open for Nursery (Baby, Middle & Top Class) through Primary Seven across Term 1 (February), Term 2 (May), and Term 3 (September).',
      links: [
        { label: 'Open Application Form', href: 'application-form.html' },
        { label: 'Admissions Guide', href: 'admissions.html' }
      ]
    },
    {
      id: 'admissions',
      keywords: ['admission', 'admissions', 'requirements', 'interview', 'placement', 'transfer', 'report card', 'birth certificate', 'intake', 'term'],
      answer: 'Admission requirements include previous end-of-term report cards (for P.1–P.7), a copy of the birth certificate or immunization card, two recent passport photos with parent/guardian ID, medical records, and a placement assessment. Placement interviews run Monday to Saturday (8:00 AM – 4:00 PM).',
      links: [
        { label: 'Admissions & Requirements', href: 'admissions.html' },
        { label: 'Apply Online', href: 'application-form.html' }
      ]
    },
    {
      id: 'fees',
      keywords: ['fee', 'fees', 'tuition', 'cost', 'how much', 'payment', 'bursar', 'school fees', 'charges'],
      answer: 'Current termly Day and Boarding fee schedules are issued directly by the Bursar’s Office to ensure families receive accurate, up-to-date figures. You can request the latest fees structure via our Admissions inquiry form or by calling +256 752 619 656.',
      links: [
        { label: 'Request Fees Info', href: 'admissions.html' },
        { label: 'Call +256 752 619 656', href: 'tel:+256752619656' }
      ]
    },
    {
      id: 'boarding_day',
      keywords: ['boarding', 'boarder', 'dormitory', 'dormitories', 'day scholar', 'meals', 'food', 'transport', 'shuttle', 'van', 'bus', 'matron', 'nurse', 'uniform'],
      answer: 'St. Francis offers both Day and Boarding sections. Day scholars enjoy nutritious hot meals, co-curricular clubs, and optional school transport routes. Boarders stay in secure dormitories cared for by resident matrons, wardens, supervised evening prep, and on-site nursing care.',
      links: [
        { label: 'Student Life', href: 'students-life.html' },
        { label: 'Campus & Boarding Facilities', href: 'campus-facilities.html' }
      ]
    },
    {
      id: 'academics',
      keywords: ['academic', 'academics', 'curriculum', 'subjects', 'ple', 'uneb', 'primary', 'nursery', 'kindergarten', 'ict', 'computer', 'science', 'library', 'classes', 'p1', 'p7'],
      answer: 'We teach from Nursery (Baby, Middle & Top Class, ages 3–5) through Lower Primary (P.1–P.3) and Upper Primary (P.4–P.7), following the Ugandan national curriculum alongside practical ICT, library reading, and focused UNEB Primary Leaving Examination (PLE) preparation with a 98% pass rate.',
      links: [
        { label: 'Explore Academics', href: 'academics.html' },
        { label: 'Admissions', href: 'admissions.html' }
      ]
    },
    {
      id: 'sports_life',
      keywords: ['sport', 'sports', 'clubs', 'extracurricular', 'co-curricular', 'football', 'netball', 'swimming', 'music', 'dance', 'drama', 'debate', 'prefect', 'activities'],
      answer: 'Pupils participate in football, netball, athletics, swimming, music, dance & drama (MDD), creative arts, debate and writers clubs, scouting, and prefectorial leadership to develop confidence and teamwork alongside academics.',
      links: [
        { label: 'Students Life', href: 'students-life.html' },
        { label: 'Photo Gallery', href: 'gallery.html#sports' }
      ]
    },
    {
      id: 'location_contact',
      keywords: ['location', 'where', 'address', 'directions', 'map', 'contact', 'phone', 'call', 'email', 'hours', 'open', 'visit', 'tour', 'ntinda', 'kiwatule'],
      answer: 'St. Francis Day & Boarding Primary School is located along Kiwatule Road, Ntinda, Kampala, Uganda. Office hours are Monday–Friday (8:00 AM – 5:00 PM) and Saturday (9:00 AM – 2:00 PM). Call +256 752 619 656 or email info@stfrancisntinda.sc.ug.',
      links: [
        { label: 'Contact & Map', href: 'contact.html' },
        { label: 'Virtual Campus Tour', href: 'virtual-tour.html' },
        { label: 'Call School', href: 'tel:+256752619656' }
      ]
    },
    {
      id: 'gallery',
      keywords: ['gallery', 'photo', 'photos', 'pictures', 'images', 'album', 'albums', 'video', 'film'],
      answer: 'Our Photo Gallery showcases 21 authentic school photographs across 6 curated collections: Campus & Facilities, Classroom & Academics, Sports & Co-Curricular, Awards & Celebrations, Pupil Life & Welfare, and School Events.',
      links: [
        { label: 'Open Photo Gallery', href: 'gallery.html' },
        { label: 'Virtual Tour', href: 'virtual-tour.html' }
      ]
    },
    {
      id: 'about_history',
      keywords: ['about', 'history', 'founded', '1989', 'motto', 'mission', 'vision', 'values', 'heritage', 'director', 'headteacher', 'leadership'],
      answer: 'Founded in 1989 in Ntinda, St. Francis has over 36 years of educational heritage guided by our motto "Educate to Build the Nation." Our vision is to produce an all-round learner equipped with knowledge, discipline, and skills for self-reliance.',
      links: [
        { label: 'About & History', href: 'about.html' },
        { label: 'Faculty & Staff', href: 'faculty-staff.html' }
      ]
    },
    {
      id: 'staff_portal',
      keywords: ['staff', 'teacher', 'teachers', 'faculty', 'portal', 'admin', 'login', 'sign in'],
      answer: 'Our dedicated team includes 45+ teaching and welfare staff led by the Head Director, Headteacher, and Heads of Section. Authorised school staff can access the Staff Administration login page directly below.',
      links: [
        { label: 'Faculty & Staff', href: 'faculty-staff.html' },
        { label: 'Staff Portal Sign In', href: 'admin/login.html' }
      ]
    },
    {
      id: 'news_events_alumni',
      keywords: ['news', 'event', 'events', 'calendar', 'visitation', 'alumni', 'old students', 'updates', 'newsletter'],
      answer: 'Stay informed with school announcements, archived term activities, and our growing Alumni community. You can also subscribe to our newsletter in the footer for official term notices.',
      links: [
        { label: 'School News', href: 'news.html' },
        { label: 'Events Calendar', href: 'events.html' },
        { label: 'Alumni', href: 'alumni.html' }
      ]
    },
    {
      id: 'privacy_terms',
      keywords: ['privacy', 'terms', 'policy', 'data protection', 'safeguarding'],
      answer: 'St. Francis is committed to pupil safeguarding and responsible data protection. You can read our Privacy Policy and Terms of Service anytime.',
      links: [
        { label: 'Privacy Policy', href: 'privacy.html' },
        { label: 'Terms of Service', href: 'terms-of-service.html' }
      ]
    }
  ];

  const QUICK_PROMPTS = [
    'How do I apply?',
    'Location & office hours',
    'Day & boarding care',
    'Academics & UNEB PLE',
    'Photo gallery',
    'School fees info'
  ];

  function findBestResponse(query) {
    const clean = String(query || '').toLowerCase().replace(/[^\w\s-]/g, ' ').replace(/\s+/g, ' ').trim();
    if (!clean) return null;

    let bestItem = null;
    let bestScore = 0;

    for (const item of KNOWLEDGE_BASE) {
      let score = 0;
      for (const kw of item.keywords) {
        if (clean === kw) score += 10;
        else if (clean.includes(kw)) score += kw.includes(' ') ? 6 : 3;
        else {
          const words = clean.split(' ');
          if (words.includes(kw)) score += 4;
        }
      }
      if (score > bestScore) {
        bestScore = score;
        bestItem = item;
      }
    }

    if (bestItem && bestScore >= 3) {
      return bestItem;
    }

    return {
      answer: 'I want to make sure I give you accurate information about St. Francis Primary School – Ntinda. For specific questions not listed on our pages, please contact our admissions office at +256 752 619 656 or info@stfrancisntinda.sc.ug, or explore the key pages below.',
      links: [
        { label: 'Admissions', href: 'admissions.html' },
        { label: 'Contact Us', href: 'contact.html' },
        { label: 'Academics', href: 'academics.html' }
      ]
    };
  }

  function initChatbot() {
    if (document.getElementById('sfChatbotRoot')) return;

    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition || null;
    const hasTTS = typeof window.speechSynthesis !== 'undefined';

    const root = document.createElement('div');
    root.id = 'sfChatbotRoot';
    root.className = 'sf-chatbot';
    root.innerHTML = `
      <button type="button" class="sf-chatbot-fab" id="sfChatToggle" aria-expanded="false" aria-controls="sfChatWindow" aria-label="Open St. Francis School Assistant" title="St. Francis School Assistant">
        <svg viewBox="0 0 24 24" width="25" height="25" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
          <line x1="12" y1="3" x2="12" y2="6"></line>
          <circle cx="12" cy="2.5" r="1.1" fill="currentColor" stroke="none"></circle>
          <rect x="4" y="6" width="16" height="12" rx="4"></rect>
          <circle cx="9.25" cy="11.5" r="1.25" fill="currentColor" stroke="none"></circle>
          <circle cx="14.75" cy="11.5" r="1.25" fill="currentColor" stroke="none"></circle>
          <path d="M9.5 14.8c.7.6 1.5.9 2.5.9s1.8-.3 2.5-.9"></path>
          <line x1="2" y1="11" x2="4" y2="11"></line>
          <line x1="20" y1="11" x2="22" y2="11"></line>
        </svg>
      </button>

      <div class="sf-chatbot-window" id="sfChatWindow" role="dialog" aria-modal="false" aria-labelledby="sfChatHeading" hidden>
        <div class="sf-chatbot-header">
          <div class="sf-chatbot-identity">
            <img src="assets/img/bdg.png" width="34" height="34" alt="" aria-hidden="true">
            <div>
              <h2 id="sfChatHeading">St. Francis Assistant</h2>
              <p>Navigation &amp; School Guide</p>
            </div>
          </div>
          <div class="sf-chatbot-header-actions">
            ${hasTTS ? '<button type="button" class="sf-chatbot-icon-btn is-active" id="sfChatVoiceToggle" aria-pressed="true" aria-label="Mute voice replies" title="Spoken replies for voice questions: ON"><i class="bi bi-volume-up-fill" aria-hidden="true"></i></button>' : ''}
            <button type="button" class="sf-chatbot-icon-btn" id="sfChatClose" aria-label="Close assistant" title="Close (Esc)"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
          </div>
        </div>

        <div class="sf-chatbot-messages" id="sfChatMessages" aria-live="polite" aria-atomic="false"></div>

        <div class="sf-chatbot-quick" id="sfChatQuick" aria-label="Suggested questions"></div>

        <form class="sf-chatbot-form" id="sfChatForm" novalidate>
          <button type="button" class="sf-chatbot-mic" id="sfChatMic" aria-pressed="false" aria-label="Ask by voice" title="Speak your question"><i class="bi bi-mic-fill" aria-hidden="true"></i></button>
          <input type="text" id="sfChatInput" class="sf-chatbot-input" placeholder="Ask about admissions, campus, life..." aria-label="Type your question" maxlength="240" autocomplete="off">
          <button type="submit" class="sf-chatbot-send" aria-label="Send question" title="Send"><i class="bi bi-send-fill" aria-hidden="true"></i></button>
        </form>
      </div>
    `;

    document.body.appendChild(root);

    const toggleBtn = document.getElementById('sfChatToggle');
    const win = document.getElementById('sfChatWindow');
    const closeBtn = document.getElementById('sfChatClose');
    const voiceToggleBtn = document.getElementById('sfChatVoiceToggle');
    const micBtn = document.getElementById('sfChatMic');
    const messagesEl = document.getElementById('sfChatMessages');
    const quickEl = document.getElementById('sfChatQuick');
    const form = document.getElementById('sfChatForm');
    const input = document.getElementById('sfChatInput');

    let voiceRepliesEnabled = hasTTS;
    let preferredVoice = null;
    let recognition = null;
    let isListening = false;
    let manualStop = false;
    let greeted = false;

    function loadVoices() {
      if (!hasTTS) return;
      const voices = window.speechSynthesis.getVoices() || [];
      preferredVoice =
        voices.find(v => /^en[-_](GB|UG|KE|US)/i.test(v.lang) && /natural|google|microsoft|samantha|daniel|female/i.test(v.name)) ||
        voices.find(v => /^en/i.test(v.lang)) ||
        voices[0] ||
        null;
    }

    if (hasTTS) {
      loadVoices();
      if (typeof window.speechSynthesis.onvoiceschanged !== 'undefined') {
        window.speechSynthesis.onvoiceschanged = loadVoices;
      }
    }

    function stopSpeaking() {
      if (hasTTS) {
        try { window.speechSynthesis.cancel(); } catch {}
      }
    }

    function speakText(text) {
      if (!hasTTS || !voiceRepliesEnabled || !text) return;
      stopSpeaking();
      try {
        if (!preferredVoice) loadVoices();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = (preferredVoice && preferredVoice.lang) || 'en-GB';
        if (preferredVoice) utterance.voice = preferredVoice;
        utterance.rate = 1.0;
        utterance.pitch = 1.0;
        utterance.volume = 1.0;
        window.speechSynthesis.speak(utterance);
      } catch {
        // Ignore TTS playback errors on restricted devices
      }
    }

    function updateVoiceButton() {
      if (!voiceToggleBtn) return;
      voiceToggleBtn.setAttribute('aria-pressed', String(voiceRepliesEnabled));
      voiceToggleBtn.setAttribute('aria-label', voiceRepliesEnabled ? 'Mute voice replies' : 'Enable voice replies');
      voiceToggleBtn.setAttribute('title', voiceRepliesEnabled ? 'Voice replies ON (click to mute)' : 'Voice replies OFF (click to enable)');
      voiceToggleBtn.classList.toggle('is-active', voiceRepliesEnabled);
      voiceToggleBtn.firstElementChild.className = 'bi ' + (voiceRepliesEnabled ? 'bi-volume-up-fill' : 'bi-volume-mute-fill');
    }

    function appendMessage(role, text, links = []) {
      const bubble = document.createElement('div');
      bubble.className = `sf-chat-msg sf-chat-msg--${role}`;

      const p = document.createElement('p');
      p.textContent = text;
      bubble.appendChild(p);

      if (Array.isArray(links) && links.length) {
        const actions = document.createElement('div');
        actions.className = 'sf-chat-links';
        links.forEach(item => {
          const a = document.createElement('a');
          a.href = item.href;
          a.textContent = item.label;
          actions.appendChild(a);
        });
        bubble.appendChild(actions);
      }

      messagesEl.appendChild(bubble);
      messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    let pendingTypingTimer = null;
    let pendingTypingEl = null;

    function clearTypingIndicator() {
      if (pendingTypingTimer) {
        clearTimeout(pendingTypingTimer);
        pendingTypingTimer = null;
      }
      if (pendingTypingEl && pendingTypingEl.parentNode) {
        pendingTypingEl.parentNode.removeChild(pendingTypingEl);
      }
      pendingTypingEl = null;
    }

    function showTypingIndicator() {
      clearTypingIndicator();
      const bubble = document.createElement('div');
      bubble.className = 'sf-chat-msg sf-chat-msg--bot sf-chat-typing';
      bubble.setAttribute('aria-label', 'Assistant is typing');
      bubble.innerHTML = '<span class="sf-typing-dots" aria-hidden="true"><span></span><span></span><span></span></span>';
      messagesEl.appendChild(bubble);
      messagesEl.scrollTop = messagesEl.scrollHeight;
      pendingTypingEl = bubble;
    }

    function handleQuery(rawText, fromVoice = false) {
      const clean = String(rawText || '').replace(/[\u0000-\u001F\u007F<>]/g, '').trim().slice(0, 240);
      if (!clean) return;

      clearTypingIndicator();
      appendMessage('user', clean);
      const reply = findBestResponse(clean);
      if (!reply) return;

      showTypingIndicator();
      const delayMs = fromVoice ? 420 : 580;
      pendingTypingTimer = setTimeout(() => {
        clearTypingIndicator();
        appendMessage('bot', reply.answer, reply.links || []);
        // Only answer aloud when the user asked by voice (and voice replies aren't muted)
        if (fromVoice && voiceRepliesEnabled) {
          speakText(reply.answer);
        }
      }, delayMs);
    }

    function renderQuickPrompts() {
      quickEl.innerHTML = '';
      QUICK_PROMPTS.forEach(q => {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'sf-chat-chip';
        chip.textContent = q;
        chip.addEventListener('click', () => handleQuery(q, false));
        quickEl.appendChild(chip);
      });
    }

    function setMicState(listening) {
      isListening = listening;
      if (!micBtn) return;
      micBtn.setAttribute('aria-pressed', String(listening));
      micBtn.classList.toggle('is-listening', listening);
      micBtn.setAttribute('aria-label', listening ? 'Stop listening' : 'Ask by voice');
      micBtn.setAttribute('title', listening ? 'Listening… click to stop' : 'Speak your question');
      input.placeholder = listening ? 'Listening… speak now' : 'Ask about admissions, campus, life...';
    }

    function stopListening(cancelTranscript = false) {
      if (cancelTranscript) manualStop = true;
      if (recognition && isListening) {
        try { recognition.stop(); } catch {}
      }
      setMicState(false);
    }

    function startVoiceRecognition() {
      stopSpeaking();

      if (!SpeechRecognition) {
        appendMessage('bot', 'Voice input is not supported in this browser. Please try Chrome or Edge, or type your question below.');
        return;
      }

      if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
        appendMessage('bot', 'Microphone voice input requires a secure HTTPS connection (or localhost). Please open the HTTPS site or type your question below.');
        return;
      }

      manualStop = false;
      let finalTranscript = '';
      let latestInterim = '';

      try {
        recognition = new SpeechRecognition();
        recognition.lang = (navigator.language && /^en/i.test(navigator.language)) ? navigator.language : 'en-US';
        recognition.continuous = false;
        recognition.interimResults = true;
        recognition.maxAlternatives = 1;

        recognition.onstart = () => {
          setMicState(true);
        };

        recognition.onspeechstart = () => {
          input.placeholder = 'Hearing you…';
        };

        recognition.onresult = (event) => {
          latestInterim = '';
          for (let i = event.resultIndex; i < event.results.length; i++) {
            const chunk = event.results[i][0] ? event.results[i][0].transcript : '';
            if (event.results[i].isFinal) {
              finalTranscript += chunk;
            } else {
              latestInterim += chunk;
            }
          }
          const preview = (finalTranscript || latestInterim).trim();
          if (preview) {
            input.value = preview;
          }
        };

        recognition.onerror = (event) => {
          const code = event && event.error ? event.error : 'unknown';
          setMicState(false);
          if (manualStop || code === 'aborted') return;

          if (code === 'not-allowed' || code === 'service-not-allowed') {
            appendMessage('bot', 'Microphone access is blocked. Please allow microphone permission in your browser address bar and try again.');
          } else if (code === 'no-speech') {
            appendMessage('bot', 'No speech was detected. Please check that your active microphone is selected in your browser/Windows audio settings, then tap the mic and speak clearly.');
          } else if (code === 'audio-capture') {
            appendMessage('bot', 'No working microphone was found. Please check your microphone connection or type your question.');
          } else if (code === 'network') {
            appendMessage('bot', 'Voice recognition requires an active internet connection in Chrome or Edge. You can also type your question below.');
          } else {
            appendMessage('bot', 'Voice recognition could not complete. Please tap the mic to try again or type your question below.');
          }
        };

        recognition.onend = () => {
          setMicState(false);
          const spoken = (finalTranscript || latestInterim).trim();
          if (spoken && !manualStop) {
            input.value = '';
            handleQuery(spoken, true);
          }
          recognition = null;
        };

        // Start synchronously inside the click event so the browser keeps the user gesture
        // and does not hit an audio-device lock race from a prior getUserMedia() call
        recognition.start();
      } catch {
        setMicState(false);
        appendMessage('bot', 'Could not start voice input. Please try again or type your question below.');
      }
    }

    function openChat() {
      win.hidden = false;
      toggleBtn.setAttribute('aria-expanded', 'true');
      root.classList.add('is-open');
      if (!greeted) {
        greeted = true;
        const welcome = 'Welcome to St. Francis Day & Boarding Primary School – Ntinda! Ask me anything about admissions, academics, boarding, or campus location.';
        appendMessage(
          'bot',
          welcome,
          [
            { label: 'Admissions', href: 'admissions.html' },
            { label: 'Apply Online', href: 'application-form.html' }
          ]
        );
        renderQuickPrompts();
      }
      // Only auto-focus the text input on desktop so mobile doesn't pop up the keyboard immediately
      const isDesktopPointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches && window.innerWidth >= 768;
      if (isDesktopPointer) {
        setTimeout(() => input.focus(), 60);
      }
    }

    function closeChat() {
      win.hidden = true;
      toggleBtn.setAttribute('aria-expanded', 'false');
      root.classList.remove('is-open');
      clearTypingIndicator();
      stopSpeaking();
      stopListening(true);
      toggleBtn.focus();
    }

    toggleBtn.addEventListener('click', () => {
      if (win.hidden) openChat();
      else closeChat();
    });

    closeBtn.addEventListener('click', closeChat);

    if (voiceToggleBtn) {
      voiceToggleBtn.addEventListener('click', () => {
        voiceRepliesEnabled = !voiceRepliesEnabled;
        if (!voiceRepliesEnabled) {
          stopSpeaking();
        }
        updateVoiceButton();
      });
    }

    if (micBtn) {
      micBtn.addEventListener('click', () => {
        if (isListening) {
          stopListening();
        } else {
          startVoiceRecognition();
        }
      });
    }

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const val = input.value;
      input.value = '';
      handleQuery(val, false);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !win.hidden) {
        closeChat();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initChatbot);
  } else {
    initChatbot();
  }
})();
