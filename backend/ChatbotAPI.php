<?php

require_once __DIR__ . '/config.php';

// Evita que erros/avisos poluam a saída (o frontend espera JSON)
error_reporting(E_ALL);
ini_set('display_errors', '0');

setHeaders();

$method = $_SERVER['REQUEST_METHOD'];

set_error_handler(function($severity, $message, $file, $line) {
    // Converte warnings/notices em JSON e interrompe
    http_response_code(500);
    $res = [
        'sucesso' => false,
        'mensagem' => 'Erro PHP no backend (capturado): ' . (string)$message,
        'dados' => ['tipo' => 'erro', 'file' => (string)$file, 'line' => (int)$line],
        'timestamp' => date('Y-m-d H:i:s'),
    ];
    echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
});

set_exception_handler(function($e) {
    http_response_code(500);
    $res = [
        'sucesso' => false,
        'mensagem' => 'Exceção no backend: ' . (string)$e->getMessage(),
        'dados' => ['tipo' => 'erro'],
        'timestamp' => date('Y-m-d H:i:s'),
    ];
    echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
});

switch ($method) {
    case 'POST':
        $dados = json_decode(file_get_contents('php://input'), true);
        if (!$dados || !isset($dados['mensagem'])) {
            resposta(false, 'Mensagem não fornecida', ['resposta' => 'Mensagem não fornecida', 'tipo' => 'erro'], 400);
        }

        $mensagem = trim((string)$dados['mensagem']);
        if ($mensagem === '') {
                resposta(false, 'Mensagem vazia', ['resposta' => 'Mensagem vazia', 'tipo' => 'erro'], 400);
        }

        if (mb_strlen($mensagem, 'UTF-8') > 1200) {
            resposta(false, 'Mensagem muito longa (máx. 1200 caracteres)', ['resposta' => 'Mensagem muito longa (máx. 1200 caracteres)', 'tipo' => 'erro'], 413);
        }

        $resposta = processarMensagem($mensagem);

        // processarMensagem sempre retorna array, mas 'texto' pode (por fallback/edge-case) vir como array.
        $respostaTextoRaw = (is_array($resposta) ? ($resposta['texto'] ?? '') : $resposta);

        if (is_array($respostaTextoRaw)) {
            $respostaTexto = json_encode($respostaTextoRaw, JSON_UNESCAPED_UNICODE);
        } else {
            $respostaTexto = (string)$respostaTextoRaw;
        }

        $respostaTipo = (is_array($resposta) ? ($resposta['tipo'] ?? 'texto') : 'texto');
        $respostaTipo = is_array($respostaTipo) ? 'texto' : (string)$respostaTipo;

        try {
            $pdo = conectarBanco();
            if ($pdo) {
                salvarConversa($pdo, $mensagem, $respostaTexto);
            }
        } catch (PDOException $e) {
            error_log('ChatbotAPI DB error: ' . $e->getMessage());
        }

        resposta(true, 'Resposta de ito', ['resposta' => $respostaTexto, 'tipo' => $respostaTipo]);
        break;

    case 'GET':
        if (isset($_GET['mensagem'])) {
            $mensagem = trim((string)$_GET['mensagem']);
            if ($mensagem === '') {
            resposta(false, 'Mensagem vazia', ['resposta' => 'Mensagem vazia', 'tipo' => 'erro'], 400);
            }

            $resposta = processarMensagem($mensagem);
            // processarMensagem sempre retorna array com chaves 'texto' e 'tipo'
            $respostaTexto = (string)($resposta['texto'] ?? '');
            $respostaTipo = (string)($resposta['tipo'] ?? 'texto');


            try {
                $pdo = conectarBanco();
                if ($pdo) {
                    salvarConversa($pdo, $mensagem, $respostaTexto);
                }
            } catch (PDOException $e) {
                error_log('ChatbotAPI DB error: ' . $e->getMessage());
            }

            resposta(true, 'Resposta de ito', ['resposta' => $respostaTexto, 'tipo' => $respostaTipo]);
        }

        // Healthcheck (sem parâmetro 'mensagem')
        resposta(true, 'ito online', ['resposta' => '🟢 ito - Secretária Digital', 'tipo' => 'status']);
        break;


    default:
        resposta(false, 'Método não permitido', ['resposta' => 'Método não permitido', 'tipo' => 'erro'], 405);
}

function salvarConversa(PDO $pdo, string $mensagem, $resposta): void {
    try {
        // Algumas rotas podem passar array/objetos. Garantimos string.
        $respostaStr = is_array($resposta) ? json_encode($resposta, JSON_UNESCAPED_UNICODE) : (string)$resposta;

        $sql = 'INSERT INTO mensagens_chat (usuario, mensagem, resposta, data_envio) VALUES (:usuario, :mensagem, :resposta, NOW())';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':usuario' => 'usuario_teste',
            ':mensagem' => $mensagem,
            ':resposta' => $respostaStr,
        ]);
    } catch (PDOException $e) {
        // Se tabela/coluna não existir, o site não deve quebrar.
        error_log('ChatbotAPI salvarConversa error: ' . $e->getMessage());
    }
}

function chamarOpenAI(string $mensagem): ?string {

$apiKey = OPENAI_API_KEY;
    $model = defined('OPENAI_MODEL') ? OPENAI_MODEL : 'gpt-4o-mini';

    if (!$apiKey || trim($apiKey) === '') {
        error_log('ChatbotAPI: OPENAI_API_KEY ausente');
        return null;
    }

    // Ajuste: sempre tratar retorno como string (evita incompatibilidades com tipagem/IDE)
    $mensagem = (string)$mensagem;


    $systemPrompt = "Você é ito da ITO Hub (site com códigos IoT/robótica prontos). Responda em português brasileiro sobre Arduino, ESP32, RPi, sensores DHT11/HC-SR04, MQTT, ROS, WiFi/Bluetooth, PID, servos/motores. Mencione códigos disponíveis em 'Códigos' do site. Inclua trechos de código em cpp/python quando relevante. Seja conciso e prático. Exemplo: 'Veja código Arduino LED Blink em Códigos > Arduino'.";

    $data = [
        'model' => $model,
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $mensagem],
        ],
        'max_tokens' => 2000,
        'temperature' => 0.3,
    ];

    $baseUrl = defined('OPENAI_BASE_URL') ? OPENAI_BASE_URL : 'https://api.openai.com/v1';
    $ch = curl_init(rtrim($baseUrl, '/') . '/chat/completions');

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],

        CURLOPT_TIMEOUT => 25,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $err = curl_error($ch);
        error_log('ChatbotAPI: curl_exec falhou: ' . $err);
        curl_close($ch);
        return null;
    }

    curl_close($ch);

    if ($httpCode !== 200) {
        $body = is_string($response) ? $response : '';
        error_log('ChatbotAPI: OpenAI falhou httpCode=' . $httpCode . ' body=' . substr($body, 0, 1000));
        return null;
    }

    $result = json_decode($response, true);

    if (!is_array($result)) {
        error_log('ChatbotAPI: json_decode OpenAI falhou ou retornou não-array');
        return null;
    }

    $content = $result['choices'][0]['message']['content'] ?? null;
    if (is_string($content) && trim($content) !== '') {
        return trim($content);
    }

    error_log('ChatbotAPI: estrutura inesperada no retorno OpenAI');
    return null;
}


function tentarDetectarGoogleEmbed(string $mensagem): ?array {
    $mensagemLower = mb_strtolower(trim($mensagem), 'UTF-8');

    if (preg_match('/^(pesquisar\s+no\s+google)\s*[:\-]?\s*(.+)$/u', $mensagemLower, $m)) {
        $termo = trim($m[2] ?? '');
        if ($termo !== '') {
            return [
                'texto' => "🔎 Pesquisando no Google: {$termo}",
                'tipo' => 'google_embed',
                'termo' => $termo,
            ];
        }
    }

    return null;
}

function processarMensagem(string $mensagem): array {
    if ($mensagem === '') {
        return saudacaoIto();
    }

    $mensagemLower = mb_strtolower(trim($mensagem), 'UTF-8');

    $respostaGoogle = tentarDetectarGoogleEmbed($mensagem);
    if ($respostaGoogle !== null) {
        return $respostaGoogle;
    }

    $respostaOpenAI = chamarOpenAI($mensagem);
    if ($respostaOpenAI !== null) {
        return ['texto' => $respostaOpenAI, 'tipo' => 'openai'];
    }

    // OpenAI falhou: faz fallback para respostas fixas para o site continuar funcional.
    // (Evita comportamento “morto” quando a API externa não está respondendo.)
    $respostas = [
        'arduino' => respostaArduino(),
        'rpi' => respostaRpi(),
        'raspberry' => respostaRpi(),
        'dht' => respostaDht11(),
        'sensor' => respostaSensor(),
        'servo' => respostaServo(),
        'motor' => respostaMotor(),
        'hc-sr04' => respostaUltrasonic(),
        'ultrasonic' => respostaUltrasonic(),
        'mqtt' => respostaMqtt(),
        'ros' => respostaRos(),
        'bluetooth' => respostaBluetooth(),
        'pid' => respostaPid(),
        'wifi' => respostaWifi(),
    ];

    foreach ($respostas as $key => $resp) {
        if (strpos($mensagemLower, $key) !== false) {
            return ['texto' => $resp, 'tipo' => 'sucesso'];
        }
    }

    if (preg_match('/(temperatura|umidade)/u', $mensagemLower)) {
        return respostaDht11();
    }
    if (preg_match('/(dist[aâ]ncia|distancia)/u', $mensagemLower)) {
        return respostaUltrasonic();
    }
    if (preg_match('/(blink|piscar)/u', $mensagemLower)) {
        return respostaArduino();
    }

    return fallback();
}

function saudacaoIto(): array {
    return [
        'texto' => "👋 Olá! Eu sou **ito**, sua secretária digital especializada em IoT e Robótica! 😊\n\n" .
            "Posso ajudar com:\n" .
            "🔹 Arduino (LED, sensores)\n" .
            "🔹 Raspberry Pi GPIO\n" .
            "🔹 DHT11, HC-SR04\n" .
            "🔹 Servo/motores\n" .
            "🔹 MQTT, ROS, WiFi, Bluetooth\n\n" .
            "**Exemplos**: 'arduino led', 'rpi gpio', 'dht11', 'mqtt esp32'\n\n" .
            "Qual sua dúvida? 💻",
        'tipo' => 'boasvindas',
    ];
}

function respostaArduino(): array {
    return [
        'texto' => "🚀 **Arduino LED Blink** (iniciante perfeito!)\n\n" .
            "```cpp\n" .
            "void setup() {\n" .
            "  pinMode(13, OUTPUT);\n" .
            "}\n" .
            "void loop() {\n" .
            "  digitalWrite(13, HIGH); delay(1000);\n" .
            "  digitalWrite(13, LOW);  delay(1000);\n" .
            "}\n" .
            "```\n\n" .
            "**Passos**:\n" .
            "1. LED no pino 13 (built-in OK)\n" .
            "2. Arduino IDE → Upload\n" .
            "3. Pronto! ✨\n\n" .
            "Veja mais em **Tópicos > Arduino LED Blink**.",
        'tipo' => 'sucesso',
    ];
}

function respostaRpi(): array {
    return [
        'texto' => "🥧 **Raspberry Pi GPIO** (Python)\n\n" .
            "```python\n" .
            "import RPi.GPIO as GPIO\nimport time\n" .
            "GPIO.setmode(GPIO.BCM)\nGPIO.setup(18, GPIO.OUT)\n" .
            "while True:\n" .
            "    GPIO.output(18, True)\n" .
            "    time.sleep(1)\n" .
            "    GPIO.output(18, False)\n" .
            "    time.sleep(1)\n" .
            "```\n\n" .
            "**Dicas**:\n" .
            "- `sudo apt install python3-rpi.gpio`\n" .
            "- raspi-config → GPIO Interface\n\n" .
            "Mais em **Raspberry Pi GPIO Output**.",
        'tipo' => 'sucesso',
    ];
}

function respostaDht11(): array {
    return [
        'texto' => "🌡️ **DHT11 Temperatura/Umidade**\n\n" .
            "Libs: Adafruit DHT\n\n" .
            "```cpp\n" .
            "#include <DHT.h>\n" .
            "#define DHTPIN 2\n" .
            "#define DHTTYPE DHT11\n" .
            "DHT dht(DHTPIN, DHTTYPE);\n" .
            "void setup() {\n" .
            "  Serial.begin(9600);\n" .
            "  dht.begin();\n" .
            "}\n" .
            "void loop() {\n" .
            "  float h = dht.readHumidity();\n" .
            "  float t = dht.readTemperature();\n" .
            "  Serial.print(\"Temp: \" ); Serial.println(t);\n" .
            "  Serial.print(\"Hum: \" ); Serial.println(h);\n" .
            "  delay(2000);\n" .
            "}\n" .
            "```\n\n" .
            "Pino dados: 2 (10k pull-up).",
        'tipo' => 'sucesso',
    ];
}

function respostaSensor(): array {
    return [
        'texto' => "📡 **Sensores comuns**:\n\n" .
            "- DHT11: Temp/umidade\n" .
            "- HC-SR04: Distância\n" .
            "- PIR: Movimento\n\n" .
            "Qual sensor? Digite 'dht11' ou 'hc-sr04'! 🔍",
        'tipo' => 'sucesso',
    ];
}

function respostaServo(): array {
    return [
        'texto' => "⚙️ **Servo SG90**\n\n" .
            "```cpp\n" .
            "#include <Servo.h>\n" .
            "Servo myservo;\n" .
            "void setup() { myservo.attach(9); }\n" .
            "void loop() {\n" .
            "  myservo.write(0);  delay(1000);\n" .
            "  myservo.write(90); delay(1000);\n" .
            "}\n" .
            "```\n\n" .
            "Sinal: Pino 9, 5V, GND.",
        'tipo' => 'sucesso',
    ];
}

function respostaMotor(): array {
    return [
        'texto' => "🔄 **Motores**:\n" .
            "- Servo: posição exata\n" .
            "- DC: L298N driver\n" .
            "- Stepper: 28BYJ-48\n\n" .
            "Ex: Servo acima. Digite 'pid' para controle!",
        'tipo' => 'sucesso',
    ];
}

function respostaUltrasonic(): array {
    return [
        'texto' => "📏 **HC-SR04 Distância**\n\n" .
            "Trig:9, Echo:10\n\n" .
            "```cpp\n" .
            "digitalWrite(trigPin, HIGH); delayMicroseconds(10);\n" .
            "long duration = pulseIn(echoPin, HIGH);\n" .
            "float distance = duration * 0.034 / 2;\n" .
            "```\n\n" .
            "Vitesse son: 340m/s!",
        'tipo' => 'sucesso',
    ];
}

function respostaMqtt(): array {
    return [
        'texto' => "📶 **MQTT ESP32**\n\nBroker: broker.emqx.io:1883\n\n" .
            "```cpp\n" .
            "client.publish(\"temp\", \"25.5\");\n" .
            "```\n" .
            "Libs: PubSubClient, WiFi\n\nTeste: MQTT Explorer!",
        'tipo' => 'sucesso',
    ];
}

function respostaRos(): array {
    return [
        'texto' => "🤖 **ROS2 Humble** (Ubuntu 22.04)\n\n" .
            "```bash\n" .
            "sudo apt install ros-humble-desktop\n" .
            "source /opt/ros/humble/setup.bash\n" .
            "colcon build\n" .
            "ros2 run pkg nodo\n" .
            "```\n\n" .
            "Publisher simples acima. Docs: docs.ros.org!",
        'tipo' => 'sucesso',
    ];
}

function respostaBluetooth(): array {
    return [
        'texto' => "🔵 **HC-05 Bluetooth**\n\n" .
            "SoftwareSerial BT(10,11);\n" .
            "BT.begin(9600);\n" .
            "App: Serial Bluetooth Terminal.",
        'tipo' => 'sucesso',
    ];
}

function respostaPid(): array {
    return [
        'texto' => "📊 **PID Controller**\n\n" .
            "Libs: PID_v1\nKp=2, Ki=5, Kd=1\n" .
            "```cpp\n" .
            "PID myPID(&Input, &Output, &Setpoint,2,5,1,DIRECT);\n" .
            "myPID.Compute();\n" .
            "```\n\n" .
            "Ideal para motores!",
        'tipo' => 'sucesso',
    ];
}

function respostaWifi(): array {
    return [
        'texto' => "📡 **ESP8266 WiFi AP**\n\n" .
            "```cpp\n" .
            "WiFi.softAP(\"MeuAP\", \"12345678\");\n" .
            "Serial.println(WiFi.softAPIP());\n" .
            "```\n\n" .
            "Conecte ao AP!",
        'tipo' => 'sucesso',
    ];
}

function fallback(): array {
    return [
        'texto' => "🤔 Não achei exatamente, mas posso ajudar com:\n\n" .
            "🔹 **arduino** - LED blink\n" .
            "🔹 **rpi** - GPIO\n" .
            "🔹 **dht11** - Sensor\n" .
            "🔹 **servo** - Motor\n" .
            "🔹 **mqtt/ros**\n\n" .
            "Ou busque nos **Tópicos**! Qualquer coisa, é só chamar 😄",
        'tipo' => 'ajuda',
    ];
}

function resposta($sucesso, $mensagem, $dados = null, $codigo = 200) {
    http_response_code($codigo);
    $res = [
        'sucesso' => $sucesso,
        'mensagem' => $mensagem,
        'dados' => $dados,
        'timestamp' => date('Y-m-d H:i:s'),
    ];
    echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
