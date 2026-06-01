// script-simple.js - ITO Hub FUNCIONAL com WhatsApp Chat
// API_BASE será ajustado via window.API_BASE quando disponível
const API_BASE = (window.API_BASE && window.API_BASE.trim()) ? window.API_BASE : '/chatbot/backend/';

let chatMessages = [];

// Japanese Matrix Rain
function initMatrixRain() {
    const canvas = document.getElementById('matrix-bg');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン'.split('');
    const fontSize = 14;
    const columns = canvas.width / fontSize;
    const drops = Array(Math.floor(columns)).fill(1);

    function draw() {
        ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = '#00ff41';
        ctx.font = fontSize + 'px monospace';
        drops.forEach((y, i) => {
            const text = chars[Math.floor(Math.random() * chars.length)];
            ctx.fillText(text, i * fontSize, y * fontSize);
            if (y * fontSize > canvas.height && Math.random() > 0.975) drops[i] = 0;
            drops[i]++;
        });
    }
    setInterval(draw, 50);
    window.addEventListener('resize', () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    });
}

// Search + Services
document.addEventListener('DOMContentLoaded', function() {
    initMatrixRain();
    
    const searchInputs = document.querySelectorAll('#searchInput');
    searchInputs.forEach(input => {
        input.addEventListener('keypress', e => e.key === 'Enter' && buscarServicos());
    });
    
    if (document.getElementById('servicosDestaque')) carregarServicosDestaque();
});

// Services API
async function carregarServicosDestaque() {
    try {
        const response = await fetch(`${API_BASE}ServicoAPI.php`);
        const result = await response.json();
        const container = document.getElementById('servicosDestaque');
        if (result.sucesso && result.dados) {
            container.innerHTML = '';
            result.dados.slice(0, 6).forEach(servico => {
                const div = document.createElement('div');
                div.className = 'col-md-6 col-lg-4 mb-4';
                div.innerHTML = `
                    <div class="card cyber-card">
                        <div class="card-body">
                            <h5 class="card-title">${servico.nome}</h5>
                            <p class="card-text">${servico.descricao.substring(0, 80)}...</p>
                            <a href="servico-detalhes.html?id=${servico.id}" class="btn btn-success">Ver Código</a>
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
        } else {
            container.innerHTML = '<div class="col-12 text-center"><p>Sem códigos. Backend OK?</p></div>';
        }
    } catch (error) {
        console.error('Erro:', error);
        document.getElementById('servicosDestaque').innerHTML = '<div class="col-12"><p class="text-danger">Backend offline.</p></div>';
    }
}

async function buscarServicos() {
    const termo = document.getElementById('searchInput').value.trim();
    const container = document.getElementById('servicosDestaque');
    
    container.innerHTML = '<div class="col-12 text-center"><div class="spinner-border text-success" role="status"></div></div>';
    
    try {
        const response = await fetch(`${API_BASE}ServicoAPI.php?buscar=${encodeURIComponent(termo)}`);
        const result = await response.json();
        container.innerHTML = '';
        
        if (result.sucesso && result.dados?.length) {
            result.dados.forEach(servico => {
                const div = document.createElement('div');
                div.className = 'col-md-6 col-lg-4 mb-4';
                div.innerHTML = `
                    <div class="card cyber-card">
                        <div class="card-body">
                            <h5 class="card-title">${servico.nome}</h5>
                            <p class="card-text">${servico.descricao.substring(0, 80)}...</p>
                            <a href="servico-detalhes.html?id=${servico.id}" class="btn btn-success">Ver Código</a>
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
        } else {
            container.innerHTML = '<div class="col-12 text-center py-5"><h3>Nenhum resultado</h3><p>Tente arduino, mqtt...</p></div>';
        }
    } catch (error) {
        container.innerHTML = '<div class="col-12 text-danger">Erro backend.</div>';
    }
}

// WHATSAPP CHAT FUNCIONAL
function abrirChatbot() {
    const modal = new bootstrap.Modal(document.getElementById('chatbotModal'));
    modal.show();
    if (chatMessages.length === 0) adicionarMensagemChat('bot', '👋 ito AI online! IoT/robótica: arduino, esp32?');
}

async function enviarMensagem() {
    const input = document.getElementById('chatInput');
    const mensagem = input?.value.trim();
    if (!mensagem) return;

    const originalPlaceholder = input.placeholder;
    input.disabled = true;
    input.placeholder = 'Enviando...';

    const chatMessagesEl = document.getElementById('chatMessages');
    adicionarMensagemChat('user', mensagem);
    input.value = '';

    const typingDiv = document.createElement('div');
    typingDiv.className = 'message-bubble message-received';
    typingDiv.innerHTML = '<div class="message-avatar">🤖</div><div class="typing-indicator-wa"><div class="typing-dot-wa"></div><div class="typing-dot-wa"></div><div class="typing-dot-wa"></div></div>';
    chatMessagesEl.appendChild(typingDiv);
    chatMessagesEl.scrollTop = chatMessagesEl.scrollHeight;

    try {
        const response = await fetch(`${API_BASE}ChatbotAPI.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mensagem })
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        typingDiv.remove();

        if (result.sucesso) {
            adicionarMensagemChat('bot', result.dados.resposta || 'Resposta vazia do backend.');
        } else {
            adicionarMensagemChat('bot', '❌ Erro: ' + (result.mensagem || 'Tente novamente.'));
        }
    } catch (error) {
        console.error('Erro no chat:', error);
        typingDiv.remove();
        adicionarMensagemChat('bot', '🌐 Backend offline ou inválido. Verifique /chatbot/backend/ChatbotAPI.php');
    } finally {
        input.disabled = false;
        input.placeholder = originalPlaceholder;
    }
}

function adicionarMensagemChat(remetente, texto) {
    chatMessages.push({ remetente, texto, time: new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) });
    
    const container = document.getElementById('chatMessages');
    const isUser = remetente === 'user';
    const div = document.createElement('div');
    div.className = `message-bubble ${isUser ? 'message-sent' : 'message-received'}`;
    div.innerHTML = `
        <div class="message-avatar">${isUser ? '👤' : '🤖'}</div>
        <div class="message-wrapper">
            <div class="message-content-wa">${texto.replace(/\\n/g, '<br>')}</div>
            <div class="message-time">${chatMessages[chatMessages.length-1].time}</div>
        </div>
    `;
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('chatInput')?.addEventListener('keypress', e => {
        if (e.key === 'Enter') enviarMensagem();
    });
});
