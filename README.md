# ITO Hub - Plataforma de IoT e Robótica para Programadores

[![Status](https://img.shields.io/badge/status-pronto-green.svg)](https://github.com/)

## 📋 Descrição Detalhada
**ITO Hub** é a plataforma definitiva para programadores de IoT e robótica, projetada especialmente para desenvolvedores que buscam soluções práticas e códigos prontos para Arduino, Raspberry Pi, ESP32, sensores, MQTT, ROS e muito mais. Nossa missão é democratizar o acesso a tutoriais de alta qualidade, exemplos funcionais e uma assistente IA avançada chamada **ito**, que atua como secretária digital 24/7, respondendo dúvidas técnicas com precisão e fornecendo códigos otimizados instantaneamente.

Diferenciais do ITO Hub:
- **Conteúdo Curado**: Mais de 50 tópicos IoT/robótica testados e atualizados regularmente.
- **Códigos Prontos**: Copie-colar com requisitos, conexões e passos detalhados.
- **IA ito**: Chat inteligente com conhecimento profundo em embedded systems.
- **Design Futurista**: Interface cyberpunk responsiva, otimizada para mobile e desktop.
- **API Aberta**: Backend PHP/MySQL para integrações customizadas.

**Funcionalidades Principais**:
- 🔍 Busca inteligente por tópicos/códigos (Arduino, RPi, sensores...)
- 📚 Detalhes completos com código pronto, diagramas, requisitos e passos
- 🧑‍💼 Chat ito (especialista em arduino, rpi, mqtt, ros...)
- 📱 Totalmente responsivo com Bootstrap 5 e animações 3D Three.js

## 🛠️ Tecnologias
- **Frontend**: HTML5, CSS3 (cyberpunk theme), JS Vanilla + Three.js, Bootstrap 5
- **Backend**: PHP 8+ REST API, PDO/MySQL seguro
- **DB**: MySQL (ito_hub com 10+ tópicos IoT iniciais, expansível)

## 🚀 Instalação (Windows)

### Pré-requisitos
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL)
- PHP 7.4+, MySQL 5.7+

### Setup Rápido
```
cd \"c:/Users/CAIO/site com chat bot\"
setup.bat
```
Cria DB `ito_hub` populada com tópicos essenciais de IoT.

> Script recomendado: `chatbot/database/ito_hub_schema.sql` (compatível com o backend atual).


### Executar
1. **XAMPP**: Inicie Apache + MySQL
2. Abra no browser:
   - `http://localhost/chatbot/frontend/index.html`
   - ou `http://localhost/chatbot/frontend/servicos.html`
3. **Testes Rápidos**:
   - Busque "arduino" → Veja tópicos LED blink, servo...
   - Clique detalhes ID=1 → Código completo + diagrama
   - Chat "oi ito" → Resposta personalizada
   - "rpi gpio python" → Código Raspberry Pi pronto

### Teste de API
- GET: `http://localhost/chatbot/backend/ServicoAPI.php`
- GET com busca: `http://localhost/chatbot/backend/ServicoAPI.php?buscar=arduino`
- GET mensagem: `http://localhost/chatbot/backend/ChatbotAPI.php?mensagem=arduino`
- POST mensagem: `http://localhost/chatbot/backend/ChatbotAPI.php`
  - JSON: `{"mensagem":"arduino led"}`

## 📁 Estrutura do Projeto
```
site com chat bot/
├── backend/          # PHP APIs (ServicoAPI.php lista tópicos, ChatbotAPI.php=ito)
├── database/         # ito_hub_schema.sql (tópicos IoT pré-carregados)

├── frontend/         # Interface futurista (index.html cyberpunk theme)
├── setup.bat         # Setup automático DB
├── README.md         # Você está aqui! 🚀
└── TODO.md           # Roadmap migração/expansões
```

## 🧪 Testar APIs Diretamente
```
GET  localhost/chatbot/backend/ServicoAPI.php → JSON com lista de tópicos
POST localhost/chatbot/backend/ChatbotAPI.php {"mensagem": "arduino led"} → Código blink otimizado
```

## 🤖 ito Chat - Comandos Inteligentes
- **oi / ajuda** → Boas-vindas + menu
- **arduino** → LED blink clássico
- **rpi / raspberry** → GPIO Python/C++
- **dht11 / temperatura** → Sensor + LCD/OLED
- **servo / motor** → Controle PWM
- **mqtt / broker** → Pub/sub ESP32/RPi
- **ros / robot** → ROS2 basics
- **Qualquer dúvida** → ito sugere tópicos + código custom

## 📱 Recursos Testados e Funcionais
- ✅ Busca fuzzy com highlight
- ✅ Detalhes com syntax highlight (Prism.js like)
- ✅ ito chatbot com respostas naturais/contextuais
- ✅ Animações 3D (Arduino orbitando no hero)
- ✅ Matrix rain background + glassmorphism
- ✅ CORS configurado + mobile-first
- ✅ SEO otimizado (IoT Brasil)

## ⚙️ Configuração Avançada
- `backend/config.php`: Edite DB `ito_hub` (root/root padrão)
- `frontend/script.js`: API_BASE ajustável para produção (`/chatbot/backend/`)
- Adicione tópicos: INSERT em `servicos` table

## 🔧 Solução de Problemas Comuns
| Problema | Solução |
|----------|---------|
| MySQL erro | XAMPP → Start services; root/root |
| API 404 | Apache rodando? Path correto `/chatbot/backend/` |
| Sem dados | Execute `setup.bat` |
| Chat não responde | CORS? Teste POST direto |

**ITO Hub: Seu hub central para o futuro da IoT!** 🚀💻🤖

---
*Desenvolvido e retematizado por BLACKBOXAI*

