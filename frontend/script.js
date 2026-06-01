// script.js - ITO Hub Futurista com 3D Arduino
// Enhanced with cyberpunk effects + Three.js 3D

// Existing functionality preserved
/**
 * API base relativa ao diretório frontend/.
 * Funciona em localhost/chatbot/frontend/*.html sem depender de caminho absoluto.
 */
const API_BASE = (function() {
    // Se estiver rodando via file://, use caminho absoluto
    if (window.location.protocol === 'file:') {
        return 'http://localhost/chatbot/backend/';
    }
    return '../backend/';
})();


// Three.js global
let sceneHero, cameraHero, rendererHero, arduinoHero;
let sceneCards = {}; // Per card scenes

// Matrix Rain
document.addEventListener('DOMContentLoaded', () => {
    // Inicializa só 1 vez e evita múltiplas reanimações em navegação SPA/refresh
    if (window.__itoFuturisticInitDone) return;
    window.__itoFuturisticInitDone = true;
    initFuturistic();
});

function initFuturistic() {
    initMatrixRain();
    if (typeof THREE !== 'undefined') {
        init3DArduino();
    }
    // Existing init...
    if (document.getElementById('conteudoServico')) carregarDetalhesServico();
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('buscar')) {
        document.getElementById('searchInput').value = urlParams.get('buscar');
        buscarServicos();
    } else {
        if (document.getElementById('servicosDestaque')) carregarServicosDestaque();
        if (document.getElementById('listaServicos')) carregarServicosDestaque();
    }
    document.querySelectorAll('#searchInput').forEach(input => {
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                buscarServicos();
            }
        });
    });
}

// MATRIX RAIN BACKGROUND
function initMatrixRain() {
    // Evita iniciar múltiplos intervals/canvases se houver re-inicialização
    if (window.__itoMatrixRainStarted) return;
    window.__itoMatrixRainStarted = true;
    const canvas = document.getElementById('matrix-bg');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    // Heurística: em dispositivos com pouca memória, reduz ainda mais custo
    const deviceMemory = navigator.deviceMemory ? Number(navigator.deviceMemory) : 8;
    const lowPower = deviceMemory && deviceMemory <= 4;

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン'.split('');
    const fontSize = lowPower ? 16 : 14;
    const columns = canvas.width / fontSize;
    const drops = Array(Math.floor(columns)).fill(1);

    let intervalId = null;
    let lastTick = 0;

    function draw(now = performance.now()) {
        // Se a aba estiver em background, não renderiza para economizar CPU
        if (document.visibilityState !== 'visible') return;
        if (!lastTick) lastTick = now;

        // Throttle adicional em low power
        if (lowPower && (now - lastTick) < 180) return;
        lastTick = now;

        ctx.fillStyle = 'rgba(0, 0, 0, 0.06)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.fillStyle = '#00ff41';
        ctx.font = fontSize + 'px monospace';

        for (let i = 0; i < drops.length; i++) {
            const y = drops[i];
            const text = chars[(Math.random() * chars.length) | 0];
            ctx.fillText(text, i * fontSize, y * fontSize);
            if (y * fontSize > canvas.height && Math.random() > 0.98) drops[i] = 0;
            drops[i]++;
        }
    }

    const intervalMs = prefersReduced ? 420 : (lowPower ? 280 : 220);
    intervalId = setInterval(draw, intervalMs);

    window.addEventListener('resize', () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    });

    document.addEventListener('visibilitychange', () => {
        // Mantém o intervalo, mas evita draw via checagem em draw()
        // (deixa código simples e estável)
        if (document.visibilityState === 'visible') {
            // dispara um tick imediato
            draw();
        }
    });
}


// 3D ARDUINO (Simple model with Three.js)
function init3DArduino() {
    if (typeof THREE === 'undefined') {
        return;
    }

    // Evita re-criar cenas/canvases e re-registrar loops de animação
    if (window.__ito3DArduinoStarted) return;
    window.__ito3DArduinoStarted = true;

    // Hero Arduino
    const heroContainer = document.getElementById('arduino-hero-canvas');
    if (heroContainer) init3DScene('arduino-hero-canvas', true);

    // Services cards
    document.querySelectorAll('.card-servico-canvas').forEach(canvasEl => {
        init3DScene(canvasEl.id, false);
    });
}

function init3DScene(canvasId, isHero = false) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    sceneCards[canvasId] = { scene: new THREE.Scene(), camera: new THREE.PerspectiveCamera(75, canvas.clientWidth / canvas.clientHeight, 0.1, 1000), renderer: new THREE.WebGLRenderer({ canvas, alpha: true }) };
    const state = sceneCards[canvasId];

    state.camera.position.z = isHero ? 5 : 3;

    // Lights
    const ambientLight = new THREE.AmbientLight(0x404040, 0.6);
    state.scene.add(ambientLight);
    const pointLight = new THREE.PointLight(0x00f5ff, 1, 100);
    pointLight.position.set(5, 5, 5);
    state.scene.add(pointLight);

    // Arduino model (simplified: board + LED + pins)
    const group = new THREE.Group();

    // Main board (green PCB)
    const boardGeometry = new THREE.BoxGeometry(2, 0.1, 1);
    const boardMaterial = new THREE.MeshPhongMaterial({ color: 0x2e7d32, shininess: 100 });
    const board = new THREE.Mesh(boardGeometry, boardMaterial);
    group.add(board);

    // USB port
    const usbGeometry = new THREE.BoxGeometry(0.3, 0.15, 0.4);
    const usbMaterial = new THREE.MeshPhongMaterial({ color: 0x000000 });
    const usb = new THREE.Mesh(usbGeometry, usbMaterial);
    usb.position.set(-1.1, 0.025, 0);
    group.add(usb);

    // LEDs
    for (let i = 0; i < 4; i++) {
        const ledGeometry = new THREE.CylinderGeometry(0.05, 0.05, 0.1);
        const ledMaterial = new THREE.MeshPhongMaterial({ color: Math.random() > 0.5 ? 0xff0000 : 0x00ff00, emissive: 0x222222 });
        const led = new THREE.Mesh(ledGeometry, ledMaterial);
        led.position.set(0.5 + i * 0.3, 0.15, 0.4);
        group.add(led);
    }

    // Pins
    for (let i = 0; i < 8; i++) {
        const pinGeometry = new THREE.CylinderGeometry(0.02, 0.02, 0.2);
        const pinMaterial = new THREE.MeshPhongMaterial({ color: 0xc0c0c0 });
        const pin = new THREE.Mesh(pinGeometry, pinMaterial);
        pin.position.set(-0.8 + i * 0.15, -0.15, 0);
        pin.rotation.x = Math.PI / 2;
        group.add(pin);
    }

    state.scene.add(group);
    state.arduino = group;
    state.group = group;

    let lastPulse = 0;
    function animate(now) {
        // Pausa renderização quando a aba estiver em background
        if (document.visibilityState === 'visible') {
            requestAnimationFrame(animate);

            // Reduzir custo do render para manter fluidez
            const speed = 0.0035;
            state.group.rotation.y += speed * 0.6;
            state.group.rotation.x = Math.sin(Date.now() * 0.001) * 0.1;

            // Neon glow pulse (atualizar menos frequentemente)
            if (!lastPulse || (now - lastPulse) > 220) {
                state.group.children.forEach(child => {
                    if (child.material && child.material.emissive) {
                        child.material.emissiveIntensity = 0.45 + Math.sin(Date.now() * 0.0035) * 0.35;
                    }
                });
                lastPulse = now;
            }

            state.renderer.render(state.scene, state.camera);
            return;
        }

        // Aba em background: não renderiza frames
        requestAnimationFrame(animate);
    }
    animate();


    // Resize
    const resize = () => {
        state.camera.aspect = canvas.clientWidth / canvas.clientHeight;
        state.camera.updateProjectionMatrix();
        state.renderer.setSize(canvas.clientWidth, canvas.clientHeight);
    };
    window.addEventListener('resize', resize);
    resize();
}

// API functions from original script.js (merged)
// Observação: algumas páginas (ex: index.html) possuem chamadas ao chat inline legado.
// Este script.js define funções globais (abrirChatbot/enviarMensagem), substituindo a lógica duplicada.
async function carregarServicosDestaque() {
    const container = document.getElementById('servicosDestaque') || document.getElementById('listaServicos');
    if (!container) return;

    try {
        const response = await fetch(`${API_BASE}ServicoAPI.php`);
        const result = await response.json();

        if (result.sucesso && Array.isArray(result.dados)) {
            container.innerHTML = '';
            result.dados.slice(0, 6).forEach(servico => {
                const card = criarCardServico(servico);
                container.appendChild(card);
            });
            setTimeout(init3DArduino, 100);
            return;
        }

        container.innerHTML = '<div class="col-12 text-center py-4"><p class="text-muted mb-0">Nenhum serviço encontrado.</p></div>';
    } catch (error) {
        console.error('Erro:', error);
        container.innerHTML = '<div class="col-12"><p class="text-muted">Erro ao carregar serviços. Verifique o backend.</p></div>';
    }
}

async function buscarServicos() {
    const input = document.getElementById('searchInput');
    const termo = input ? input.value.trim() : '';
    const container = document.getElementById('listaServicos') || document.getElementById('servicosDestaque');

    if (!container) return;

    container.innerHTML = '<div class="col-12 text-center py-4"><div class="spinner-border" role="status" aria-label="Carregando"></div></div>';

    try {
        const url = termo
            ? `${API_BASE}ServicoAPI.php?buscar=${encodeURIComponent(termo)}`
            : `${API_BASE}ServicoAPI.php`;

        const response = await fetch(url);
        const result = await response.json();

        container.innerHTML = '';

        if (result.sucesso && Array.isArray(result.dados) && result.dados.length > 0) {
            result.dados.forEach(servico => {
                const card = criarCardServico(servico);
                container.appendChild(card);
            });
            setTimeout(init3DArduino, 100);
            return;
        }

        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="bi bi-search display-1 text-muted"></i>
                <h3 class="mt-3">Nenhum resultado</h3>
                <p class="mb-0">Tente termos como arduino, rpi, mqtt ou esp32.</p>
            </div>
        `;
    } catch (error) {
        console.error('Erro na busca:', error);
        container.innerHTML = '<div class="col-12 text-center py-4"><p class="text-danger mb-0">Erro na busca. Verifique o backend.</p></div>';
    }
}

function criarCardServico(servico) {
    const col = document.createElement('div');
    col.className = 'col-md-6 col-lg-4 mb-4';

    const nome = String(servico?.nome ?? 'Código');
    const descricao = String(servico?.descricao ?? '').trim();
    const resumo = descricao.length > 100 ? `${descricao.slice(0, 100).trim()}...` : descricao || 'Conteúdo pronto para copiar e colar.';
    const id = encodeURIComponent(String(servico?.id ?? ''));
    const cover = getServicoCover(nome);
    const mediaHtml = cover
        ? `<img class="card-servico-cover" src="${cover.src}" alt="${cover.alt}" loading="lazy">`
        : `<canvas class="card-servico-canvas" width="250" height="150" style="border-radius: 12px 12px 0 0;"></canvas>`;

    col.innerHTML = `
        <div class="card-servico h-100">
            ${mediaHtml}
            <div class="p-4">
                <h5 class="fw-bold">${nome}</h5>
                <p class="text-light opacity-75">${resumo}</p>
                <a href="servico-detalhes.html?id=${id}" class="btn btn-primary w-100">
                    <i class="bi bi-code-slash"></i> CODE READY
                </a>
            </div>
        </div>
    `;

    return col;
}

function getServicoCover(nome) {
    if (/arduino\s+led\s+blink|led\s+blink|blink\s+led/i.test(nome)) {
        return {
            src: 'assets/blink-led-cover-new.png',
            alt: 'Arduino com LEDs coloridos para o codigo LED Blink'
        };
    }

    if (/dht11|temperatura|umidade/i.test(nome)) {
        return {
            src: 'assets/sensor-de-umidade-e-temperatura-dht11-new.png',
            alt: 'Sensor DHT11 de umidade e temperatura'
        };
    }

    if (/raspberry|rpi|gpio/i.test(nome)) {
        return {
            src: 'assets/raspberry-pi-gpio-output-new.png',
            alt: 'Raspberry Pi controlando LED por GPIO'
        };
    }

    if (/ultrasonic|hc-?sr04|ultrassonico|ultrassônico|distancia|distância/i.test(nome)) {
        return {
            src: 'assets/ultrasonic-hc-sr04.png',
            alt: 'Sensor ultrassonico HC-SR04'
        };
    }

    if (/servo|motor/i.test(nome)) {
        return {
            src: 'assets/servo-motor-controle.png',
            alt: 'Diagrama interno de um servo motor'
        };
    }

    return null;
}

async function carregarDetalhesServico() {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');
    if (!id) {
        document.getElementById('mensagemErro').classList.remove('d-none');
        return;
    }

    // Utilitário: não quebra HTML (previne XSS) e mantém "texto" literal.
    const escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;',
        '<': '<',
        '>': '>',
        '"': '"',
        "'": '&#039;'
    })[c]);


    // Render estilo ChatGPT: aceita blocos ```lang ... ```; se não houver, mostra tudo como 1 bloco.
    const renderChatGPTLikeCode = (raw) => {
        const text = String(raw ?? '').trim();
        if (!text) {
            return `
              <div class="code-block-wrap">
                <pre class="code-block no-code"><code>N/A</code></pre>
              </div>
            `;
        }

        const parts = text.split(/```/g);
        // Padrão esperado: [textoAntes, 'lang\ncode', 'resto...']
        // Só renderiza múltiplos blocos se houver marcador triplo (```).
        if (parts.length < 3) {
            const escaped = escapeHtml(text);
            return `
              <div class="code-block-wrap">
                <div class="code-toolbar">
                  <span class="code-lang">CODE</span>
                  <button type="button" class="btn-copy" data-copy="${escaped.replace(/\n/g,'\\n')}">
                    <i class="bi bi-clipboard"></i>
                    <span>Copiar</span>
                  </button>
                </div>
                <pre class="bg-dark p-4 rounded code-block overflow-auto"><code>${escaped}</code></pre>
              </div>
            `;
        }

        // Reconstrói blocos
        let html = '';
        for (let i = 0; i < parts.length; i++) {
            const chunk = parts[i];
            // Ímpares: conteúdo de bloco de código
            if (i % 2 === 1) {
                const firstNewline = chunk.indexOf('\n');
                const lang = firstNewline >= 0 ? chunk.slice(0, firstNewline).trim() : '';
                const code = firstNewline >= 0 ? chunk.slice(firstNewline + 1) : '';

                const escaped = escapeHtml(code.trimEnd());
                const displayLang = lang ? lang.toUpperCase() : 'CODE';
                html += `
                  <div class="code-block-wrap">
                    <div class="code-toolbar">
                      <span class="code-lang">${escapeHtml(displayLang)}</span>
                      <button type="button" class="btn-copy" data-copy="${escaped.replace(/\n/g,'\\n')}">
                        <i class="bi bi-clipboard"></i>
                        <span>Copiar</span>
                      </button>
                    </div>
                    <pre class="bg-dark p-4 rounded code-block overflow-auto"><code>${escaped}</code></pre>
                  </div>
                `;
            } else {
                // texto fora do bloco: ignora na seção de código (mantém simples)
            }
        }
        return html;
    };

    try {
        const response = await fetch(`${API_BASE}ServicoAPI.php?id=${id}`);
        const result = await response.json();

        if (result.sucesso && result.dados) {
            const servico = result.dados;
            document.getElementById('breadcrumbTitle').textContent = servico.nome;

            const requisitosHtml = renderChatGPTLikeCode(servico.requisitos || 'N/A');
            const passosHtml = renderChatGPTLikeCode(servico.passos || 'N/A');

            document.getElementById('conteudoServico').innerHTML = `
                <div class="service-detail-card">
                    <div class="service-detail-header">
                        <h1><i class="bi bi-circuit-board"></i> ${escapeHtml(servico.nome)}</h1>
                    </div>
                    <div class="service-detail-body p-5">
                        <h2><i class="bi bi-card-text"></i> Descrição</h2>
                        <p class="lead">${escapeHtml(servico.descricao)}</p>

                        <h2><i class="bi bi-plug"></i> Requisitos</h2>
                        <div class="code-block-stack">${requisitosHtml}</div>

                        <h2><i class="bi bi-play-circle-fill"></i> Código / Passos</h2>
                        <div class="code-block-stack">${passosHtml}</div>
                    </div>
                </div>
            `;

            // Delegação de eventos para botões copiar (funciona mesmo após innerHTML)
            // Só registra uma vez.
            if (!window.__itoCopyBound) {
                window.__itoCopyBound = true;
                document.addEventListener('click', async (e) => {
                    const btn = e.target.closest && e.target.closest('.btn-copy');
                    if (!btn) return;

                    const raw = btn.getAttribute('data-copy') || '';
                    const text = raw.replace(/\\n/g, '\n');

                    try {
                        await navigator.clipboard.writeText(text);
                        const old = btn.innerHTML;
                        btn.innerHTML = '<i class="bi bi-check2"></i><span>Copiado!</span>';
                        setTimeout(() => (btn.innerHTML = old), 1100);
                    } catch (err) {
                        // fallback simples
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                        const old = btn.innerHTML;
                        btn.innerHTML = '<i class="bi bi-check2"></i><span>Copiado!</span>';
                        setTimeout(() => (btn.innerHTML = old), 1100);
                    }
                });
            }
        } else {
            document.getElementById('mensagemErro').classList.remove('d-none');
        }
    } catch (error) {
        console.error('Erro:', error);
        document.getElementById('mensagemErro').classList.remove('d-none');
    }
}


// ===== ITO NEURAL INTERFACE =====
let chatMessages = [];
let neuralUptimeTimer = null;
let neuralPingTimer = null;
let neuralBootDone = false;

function neuralFormatTime(sec) {
    const m = String(Math.floor(sec / 60)).padStart(2, '0');
    const s = String(sec % 60).padStart(2, '0');
    return `${m}:${s}`;
}

function neuralBoot() {
    if (neuralBootDone) return;
    neuralBootDone = true;

    const sid = document.getElementById('neuralSessionId');
    if (sid) sid.textContent = Math.floor(1000 + Math.random() * 8999);

    let sec = 0;
    const upEl = document.getElementById('neuralUptime');
    neuralUptimeTimer = setInterval(() => {
        sec++;
        if (upEl) upEl.textContent = neuralFormatTime(sec);
    }, 1000);

    const pingEl = document.getElementById('neuralPing');
    neuralPingTimer = setInterval(() => {
        if (pingEl) pingEl.innerHTML = (8 + Math.floor(Math.random() * 30)) + '<span>ms</span>';
    }, 1800);

    // Mensagem de boas-vindas
    adicionarMensagemBot('Neural link estabelecido. Pronto pra te ajudar com IoT, Arduino, ESP32, MQTT... O que vamos hackear hoje?', true);
}

function abrirChatbot() {
    const modalEl = document.getElementById('chatbotModal');
    if (!modalEl) return;
    const modal = new bootstrap.Modal(modalEl);
    modalEl.addEventListener('shown.bs.modal', () => {
        neuralBoot();
        const input = document.getElementById('chatInput');
        if (input) input.focus();
    }, { once: true });
    modal.show();
}

// Suggestions chips → preenchem input e disparam envio
document.addEventListener('click', (e) => {
    const chip = e.target.closest('.neural-chip');
    if (!chip) return;
    const prompt = chip.dataset.prompt || chip.textContent.replace(/^\/\/\s*/, '');
    const input = document.getElementById('chatInput');
    if (!input) return;
    input.value = prompt;
    enviarMensagem();
});

// Typewriter effect
function typewriter(element, text, speed = 12) {
    return new Promise(resolve => {
        let i = 0;
        element.textContent = '';
        const tick = () => {
            if (i >= text.length) { resolve(); return; }
            element.textContent += text.charAt(i++);
            const parent = element.closest('.neural-stream');
            if (parent) parent.scrollTop = parent.scrollHeight;
            setTimeout(tick, speed + Math.random() * 10);
        };
        tick();
    });
}

function adicionarMensagemBot(text, instant = false) {
    const messagesContainer = document.getElementById('chatMessages');
    if (!messagesContainer) return Promise.resolve();

    const divBot = document.createElement('div');
    divBot.className = 'message-bubble message-received is-typing';
    divBot.innerHTML = `
        <div class="message-wrapper">
            <div class="message-content-wa"></div>
            <div class="message-time"></div>
        </div>
    `;
    const content = divBot.querySelector('.message-content-wa');
    const time = divBot.querySelector('.message-time');
    time.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    messagesContainer.appendChild(divBot);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;

    chatMessages.push({ remetente: 'bot', texto: text });

    if (instant) {
        content.textContent = text;
        divBot.classList.remove('is-typing');
        return Promise.resolve();
    }
    return typewriter(content, text, 12).then(() => {
        divBot.classList.remove('is-typing');
    });
}

function adicionarMensagemUser(text) {

    const messagesContainer = document.getElementById('chatMessages');
    if (!messagesContainer) return;

    const divUser = document.createElement('div');
    divUser.className = 'message-bubble message-sent';
    divUser.innerHTML = `
        <div class="message-wrapper">
            <div class="message-content-wa"></div>
            <div class="message-time"></div>
        </div>
    `;
    divUser.querySelector('.message-content-wa').textContent = text;
    divUser.querySelector('.message-time').textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    messagesContainer.appendChild(divUser);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;

    chatMessages.push({ remetente: 'user', texto: text });
}

async function enviarMensagem() {
    const input = document.getElementById('chatInput');
    if (!input) return;
    const msg = input.value.trim();
    if (!msg) return;

    const sendButton = document.querySelector('.neural-send');
    const originalPlaceholder = input.placeholder;
    input.disabled = true;
    if (sendButton) sendButton.disabled = true;
    input.placeholder = 'Transmissão...';

    const messagesContainer = document.getElementById('chatMessages');
    adicionarMensagemUser(msg);
    input.value = '';

    const typing = document.createElement('div');
    typing.className = 'message-bubble message-received';
    typing.innerHTML = `
        <div class="typing-indicator-wa">
            <div class="typing-dot-wa"></div>
            <div class="typing-dot-wa"></div>
            <div class="typing-dot-wa"></div>
        </div>
    `;
    messagesContainer.appendChild(typing);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;

    try {
        const response = await fetch(`${API_BASE}ChatbotAPI.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mensagem: msg })
        });

        const apiUrl = `${API_BASE}ChatbotAPI.php`;
        if (!response.ok) {
            const rawText = await response.text().catch(() => '');
            console.error('Chat HTTP error:', response.status, rawText.slice(0, 1200));
            typing.remove();
            await adicionarMensagemBot(
                `[ERR] HTTP ${response.status}\nURL: ${apiUrl}\n\n${rawText ? rawText.slice(0, 1200) : ''}`.trim(),
                true
            );
            return;
        }

        let result;
        try {
            result = await response.json();
        } catch (e) {
            const rawText = await response.text().catch(() => '');
            console.error('Chat non-JSON response:', rawText.slice(0, 1200));
            typing.remove();
            await adicionarMensagemBot(
                `[ERR] Backend não retornou JSON.\nURL: ${apiUrl}\n\n${rawText ? rawText.slice(0, 1200) : ''}`.trim(),
                true
            );
            return;
        }

        typing.remove();

        const botText = result?.sucesso ? result?.dados?.resposta : (`[ERR] ${result?.mensagem || 'Falha no backend.'}`);

        if (result?.sucesso && result?.dados?.tipo === 'google_embed') {
            const termo = result?.dados?.termo || '';
            await adicionarMensagemBot(result?.dados?.texto || 'Pesquisando no Google...');
            mostrarGoogleEmbed(termo);
        } else {
            await adicionarMensagemBot(botText);
        }
    } catch (error) {
        console.error('Chat error:', error);
        typing.remove();
        await adicionarMensagemBot('[ERR] Backend offline ou inválido. Verifique /chatbot/backend/ChatbotAPI.php', true);
    } finally {
        input.disabled = false;
        if (sendButton) sendButton.disabled = false;
        input.placeholder = originalPlaceholder;
    }

    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function mostrarGoogleEmbed(termo) {
    const messagesContainer = document.getElementById('chatMessages');
    if (!messagesContainer) return;

    const safeTermo = String(termo || '').trim();
    const url = `https://www.google.com/search?q=${encodeURIComponent(safeTermo)}`;

    const wrap = document.createElement('div');
    wrap.className = 'message-bubble message-received';
    wrap.innerHTML = `
        <div class="message-wrapper">
            <div class="message-content-wa">
                <div style="margin-bottom:8px;font-weight:700;opacity:0.9;">Google (embed)</div>
                <iframe
                    src="${url}"
                    style="width:100%;height:420px;border:0;border-radius:10px;background:#0b0b12;"
                    sandbox="allow-scripts allow-same-origin allow-popups allow-forms"
                    referrerpolicy="no-referrer"
                ></iframe>
            </div>
        </div>
        <div class="message-time">${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
    `;

    messagesContainer.appendChild(wrap);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function handleChatKeyPress(event) {
    // Suporte consistente: Enter envia mensagem
    if (event.key === 'Enter') {
        event.preventDefault();
        enviarMensagem();
    }
}

// Suporte ao Enter no input (usar keydown ao invés de keypress por compatibilidade)
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('chatInput');
    if (input) {
        input.addEventListener('keydown', (e) => {
            // Enter sem Shift envia
            if (e.key === 'Enter' && !e.shiftKey) {
                handleChatKeyPress(e);
            }
        });
    }
});
