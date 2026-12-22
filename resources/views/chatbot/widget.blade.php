<div id="chatbot-widget" class="chatbot-widget">
    <button type="button" id="chatbot-toggle" class="chatbot-toggle" aria-label="Buka layanan informasi desa" aria-expanded="false">
        <span class="chatbot-toggle-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                <circle cx="9" cy="12" r="0.9" fill="currentColor" stroke="none"></circle>
                <circle cx="12.5" cy="12" r="0.9" fill="currentColor" stroke="none"></circle>
                <circle cx="16" cy="12" r="0.9" fill="currentColor" stroke="none"></circle>
            </svg>
        </span>
        <span class="chatbot-close-icon" style="display: none;" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </span>
    </button>

    <div id="chatbot-container" class="chatbot-container" style="display: none;">
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                </div>
                <div class="chatbot-title">
                    <h4>Layanan Informasi Desa</h4>
                    <span class="chatbot-status">
                        <span class="status-dot" aria-hidden="true"></span>
                        Online 24 Jam
                    </span>
                </div>
            </div>
            <div class="chatbot-actions">
                <button type="button" id="chatbot-clear" class="chatbot-action-btn" title="Reset percakapan" aria-label="Reset percakapan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="23 4 23 10 17 10"></polyline>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                    </svg>
                </button>
                <button type="button" id="chatbot-minimize" class="chatbot-action-btn" title="Tutup chat" aria-label="Tutup chat">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>
        </div>

        <div id="chatbot-messages" class="chatbot-messages" aria-live="polite">
            <div class="chat-message bot-message">
                <div class="message-avatar" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                </div>
                <div class="message-content">
                    <div class="message-text">
                        <p>Selamat datang di layanan informasi Desa Mancagar.</p>
                        <p>Pilih topik cepat di bawah atau ketik pertanyaan Anda.</p>
                    </div>
                    <div class="message-time">{{ now()->format('H:i') }}</div>
                </div>
            </div>

            <div class="chat-suggestions">
                <button type="button" class="suggestion-chip" data-message="Berita terbaru">Berita</button>
                <button type="button" class="suggestion-chip" data-message="Agenda desa">Agenda</button>
                <button type="button" class="suggestion-chip" data-message="Layanan surat">Layanan Surat</button>
                <button type="button" class="suggestion-chip" data-message="Produk UMKM">Produk UMKM</button>
            </div>
        </div>

        <div class="chatbot-input-area">
            <form id="chatbot-form" class="chatbot-form">
                @csrf
                <label for="chatbot-input" class="visually-hidden">Ketik pertanyaan untuk layanan informasi desa</label>
                <input type="text" id="chatbot-input" class="chatbot-input"
                       placeholder="Tulis pertanyaan Anda..." maxlength="500" autocomplete="off">
                <button type="submit" class="chatbot-send" aria-label="Kirim pesan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.chatbot-widget {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
}

.chatbot-toggle {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: linear-gradient(145deg, #1b365d 0%, #10233f 100%);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #ffffff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 26px rgba(16, 35, 63, 0.28), 0 2px 6px rgba(16, 35, 63, 0.14);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.chatbot-toggle:hover {
    transform: translateY(-2px);
    background: linear-gradient(145deg, #234678 0%, #163056 100%);
    box-shadow: 0 14px 30px rgba(16, 35, 63, 0.34);
}

.chatbot-toggle:active {
    transform: scale(0.96);
}

.chatbot-container {
    position: absolute;
    bottom: 66px;
    right: 0;
    width: 368px;
    height: 520px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 22px 50px -12px rgba(15, 29, 53, 0.22), 0 4px 14px rgba(15, 29, 53, 0.08);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: slideUp 0.24s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chatbot-header {
    background: linear-gradient(135deg, #10233f 0%, #1b365d 100%);
    color: #ffffff;
    padding: 15px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 11px;
}

.chatbot-avatar {
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chatbot-title h4 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: #ffffff !important;
    line-height: 1.25;
}

.chatbot-status {
    font-size: 11.5px;
    color: #cbd5e1;
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 2px;
}

.status-dot {
    width: 7px;
    height: 7px;
    background: #4ade80;
    border-radius: 50%;
}

.chatbot-actions {
    display: flex;
    gap: 6px;
}

.chatbot-action-btn {
    background: rgba(255, 255, 255, 0.12);
    border: none;
    color: #ffffff;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.18s ease;
}

.chatbot-action-btn:hover {
    background: rgba(255, 255, 255, 0.24);
}

.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 18px;
    background: #f8fafc;
}

.chat-message {
    display: flex;
    gap: 9px;
    margin-bottom: 14px;
    animation: fadeIn 0.22s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.bot-message {
    align-items: flex-start;
}

.user-message {
    align-items: flex-end;
    flex-direction: row-reverse;
}

.message-avatar {
    width: 30px;
    height: 30px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1b365d;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.user-message .message-avatar {
    background: #fef3c7;
    border-color: #fde68a;
    color: #b45309;
}

.message-content {
    max-width: 78%;
}

.message-text {
    padding: 11px 14px;
    border-radius: 15px;
    font-size: 13.5px;
    line-height: 1.55;
}

.bot-message .message-text {
    background: #ffffff;
    color: #1e293b;
    border: 1px solid #e2e8f0;
    border-bottom-left-radius: 4px;
}

.user-message .message-text {
    background: #1b365d;
    color: #ffffff;
    border-bottom-right-radius: 4px;
}

.message-text p {
    margin: 0 0 7px 0;
}

.message-text p:last-child {
    margin-bottom: 0;
}

.message-text p.mt-2 {
    margin-top: 7px;
}

.message-time {
    font-size: 11px;
    color: #475569;
    margin-top: 4px;
    text-align: right;
}

.bot-message .message-time {
    text-align: left;
}

.chat-suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 10px;
    padding-left: 39px;
}

.suggestion-chip {
    background: #ffffff;
    border: 1px solid #dbe3ee;
    color: #1b365d;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
}

.suggestion-chip:hover {
    background: #1b365d;
    color: #ffffff;
    border-color: #1b365d;
}

.chatbot-input-area {
    padding: 12px 16px;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
}

.chatbot-form {
    display: flex;
    align-items: center;
    gap: 8px;
}

.chatbot-input {
    flex: 1;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 9px 13px;
    font-size: 13.5px;
    color: #0f172a;
    background: #f8fafc;
    transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
}

.chatbot-input:focus {
    outline: none;
    background: #ffffff;
    border-color: #1b365d;
    box-shadow: 0 0 0 3px rgba(27, 54, 93, 0.12);
}

.chatbot-send {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    background: #1b365d;
    border: none;
    border-radius: 50%;
    color: #ffffff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.18s ease, transform 0.16s ease;
}

.chatbot-send:hover {
    background: #b45309;
    transform: scale(1.04);
}

.chatbot-send:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.typing-indicator {
    display: flex;
    gap: 4px;
    padding: 11px 14px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    border-bottom-left-radius: 4px;
}

.typing-indicator span {
    width: 7px;
    height: 7px;
    background: #94a3b8;
    border-radius: 50%;
    animation: typing 1.4s infinite;
}

.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-6px); }
}

@media (max-width: 991px) {
    .chatbot-widget {
        bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        right: 12px;
    }

    .chatbot-toggle {
        width: 44px;
        height: 44px;
    }

    .chatbot-toggle svg {
        width: 20px;
        height: 20px;
    }

    .chatbot-container {
        bottom: 58px;
    }
}

@media (max-width: 575px) {
    .chatbot-container {
        width: calc(100vw - 24px);
        height: 72dvh;
        max-height: calc(100dvh - 104px - env(safe-area-inset-bottom, 0px));
        right: -4px;
    }

    .chatbot-input {
        font-size: 16px;
        min-height: 44px;
    }

    .chatbot-send {
        width: 44px;
        height: 44px;
    }

    .chatbot-action-btn {
        width: 40px;
        height: 40px;
    }

    .suggestion-chip {
        min-height: 40px;
        padding: 8px 14px;
    }
}

.chatbot-messages::-webkit-scrollbar {
    width: 5px;
}

.chatbot-messages::-webkit-scrollbar-track {
    background: transparent;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 999px;
}

.chatbot-messages::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const widget = document.getElementById('chatbot-widget');
    const toggle = document.getElementById('chatbot-toggle');
    const container = document.getElementById('chatbot-container');
    const minimize = document.getElementById('chatbot-minimize');
    const clear = document.getElementById('chatbot-clear');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const sendBtn = form.querySelector('.chatbot-send');
    const messages = document.getElementById('chatbot-messages');
    
    let isOpen = false;
    let isSending = false;
    let sessionId = localStorage.getItem('chatbot_session_id');
    
    toggle.addEventListener('click', function() {
        isOpen = !isOpen;
        container.style.display = isOpen ? 'flex' : 'none';
        toggle.querySelector('.chatbot-toggle-icon').style.display = isOpen ? 'none' : 'inline-flex';
        toggle.querySelector('.chatbot-close-icon').style.display = isOpen ? 'inline-flex' : 'none';
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        
        if (isOpen) {
            input.focus();
            loadHistory();
        }
    });
    
    function closeChatbot(restoreFocus) {
        if (!isOpen) return;
        isOpen = false;
        container.style.display = 'none';
        toggle.querySelector('.chatbot-toggle-icon').style.display = 'inline-flex';
        toggle.querySelector('.chatbot-close-icon').style.display = 'none';
        toggle.setAttribute('aria-expanded', 'false');
        if (restoreFocus) toggle.focus();
    }

    minimize.addEventListener('click', function() {
        closeChatbot(true);
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isOpen) {
            closeChatbot(true);
        }
    });
    
    const CHATBOT_CHAT_URL = '/chatbot/chat';
    const CHATBOT_HISTORY_URL = '/chatbot/history';
    const CHATBOT_CLEAR_URL = '/chatbot/clear';
    
    function getCsrfToken() {
        const tokenInput = form.querySelector('input[name="_token"]');
        if (tokenInput && tokenInput.value) {
            return tokenInput.value;
        }
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.content : '';
    }
    
    clear.addEventListener('click', async function() {
        if (confirm('Reset percakapan?')) {
            try {
                await fetch(CHATBOT_CLEAR_URL, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
            } catch (error) {
                console.error('Failed to reset conversation:', error);
            }
            
            localStorage.removeItem('chatbot_session_id');
            sessionId = null;
            messages.innerHTML = `
                <div class="chat-message bot-message">
                    <div class="message-avatar" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                        </svg>
                    </div>
                    <div class="message-content">
                        <div class="message-text">
                            <p>Percakapan telah direset.</p>
                            <p>Ada yang bisa saya bantu?</p>
                        </div>
                        <div class="message-time">${getCurrentTime()}</div>
                    </div>
                </div>
                <div class="chat-suggestions">
                    <button type="button" class="suggestion-chip" data-message="Berita terbaru">Berita</button>
                    <button type="button" class="suggestion-chip" data-message="Agenda desa">Agenda</button>
                    <button type="button" class="suggestion-chip" data-message="Layanan surat">Layanan Surat</button>
                    <button type="button" class="suggestion-chip" data-message="Produk UMKM">Produk UMKM</button>
                </div>
            `;
        }
    });
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        if (isSending) return;

        const message = input.value.trim();
        if (!message) return;

        isSending = true;
        if (sendBtn) sendBtn.disabled = true;
        
        addMessage(message, 'user');
        input.value = '';
        showTyping();
        
        try {
            const response = await fetch(CHATBOT_CHAT_URL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    message: message,
                    session_id: sessionId
                })
            });

            let data = null;
            try {
                data = await response.json();
            } catch (_) {
                data = null;
            }
            
            hideTyping();
            
            if (response.status === 419) {
                addMessage('Sesi halaman telah kedaluwarsa. Silakan muat ulang (refresh) halaman ini lalu coba lagi.', 'bot');
            } else if (response.ok && data && data.success && data.data) {
                sessionId = data.session_id;
                localStorage.setItem('chatbot_session_id', sessionId);
                addMessage(data.data.text, 'bot', data.data.suggestions);
            } else {
                const errMsg = (data && data.message) ? data.message : 'Server tidak dapat memproses pesan saat ini.';
                console.error('Chatbot HTTP error:', response.status, data);
                addMessage('Maaf, terjadi kendala saat memproses pesan: ' + errMsg, 'bot');
            }
        } catch (error) {
            hideTyping();
            console.error('Chatbot error:', error);
            addMessage('Maaf, terjadi kesalahan koneksi. Silakan coba lagi.', 'bot');
        } finally {
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;
            input.focus();
        }
    });
    
    function addMessage(text, role, suggestions = []) {
        const time = getCurrentTime();
        const isBot = role === 'bot';
        
        const messageHtml = `
            <div class="chat-message ${isBot ? 'bot-message' : 'user-message'}">
                <div class="message-avatar" aria-hidden="true">
                    ${isBot ? `
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                        </svg>
                    ` : `
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    `}
                </div>
                <div class="message-content">
                    <div class="message-text">${formatMessage(text)}</div>
                    <div class="message-time">${time}</div>
                </div>
            </div>
        `;
        
        const existingSuggestions = messages.querySelector('.chat-suggestions');
        if (existingSuggestions) {
            existingSuggestions.remove();
        }
        
        messages.insertAdjacentHTML('beforeend', messageHtml);
        
        if (suggestions && suggestions.length > 0) {
            const suggestionsHtml = `
                <div class="chat-suggestions">
                    ${suggestions.map(s => `<button type="button" class="suggestion-chip" data-message="${s}">${s}</button>`).join('')}
                </div>
            `;
            messages.insertAdjacentHTML('beforeend', suggestionsHtml);
        }
        
        scrollToBottom();
    }
    
    function formatMessage(text) {
        const escaped = String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        return escaped
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\[(.*?)\]\((https?:\/\/[^\s)]+|\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer" style="color: #1b365d; font-weight: 600; text-decoration: underline;">$1</a>')
            .replace(/\n/g, '<br>');
    }
    
    function showTyping() {
        const typingHtml = `
            <div class="chat-message bot-message typing-message">
                <div class="message-avatar" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                </div>
                <div class="typing-indicator">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        `;
        messages.insertAdjacentHTML('beforeend', typingHtml);
        scrollToBottom();
    }
    
    function hideTyping() {
        const typing = messages.querySelector('.typing-message');
        if (typing) typing.remove();
    }
    
    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }
    
    function getCurrentTime() {
        return new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }
    
    messages.addEventListener('click', function(e) {
        const chip = e.target.closest('.suggestion-chip');
        if (!chip) return;
        input.value = chip.dataset.message;
        form.dispatchEvent(new Event('submit'));
    });
    
    async function loadHistory() {
        if (!sessionId) return;
        
        try {
            const response = await fetch(`${CHATBOT_HISTORY_URL}?session_id=${encodeURIComponent(sessionId)}`, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                messages.innerHTML = '';
                data.data.forEach(item => {
                    addMessage(item.message, item.role);
                });
            }
        } catch (error) {
            console.error('Failed to load history:', error);
        }
    }
});
</script>
