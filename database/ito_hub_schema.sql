-- ITO Hub Database Schema (definitivo) - IoT/Robotics Helper
-- MySQL
--
-- Observação:
-- Este script é o compatível com o backend do projeto (config.php DB_NAME=ito_hub)
-- e com ServicoDAO/Servico (tabela servicos com colunas:
-- id, nome, descricao, requisitos, passos, created_at).

CREATE DATABASE IF NOT EXISTS ito_hub;
USE ito_hub;

DROP TABLE IF EXISTS mensagens_chat;
CREATE TABLE mensagens_chat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    mensagem TEXT NOT NULL,
    resposta TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS contatos;
CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(150),
    mensagem TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS servicos;
CREATE TABLE servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    requisitos TEXT,
    passos TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserts iniciais (tópicos IoT/Robótica)
INSERT INTO servicos (nome, descricao, requisitos, passos) VALUES 
('Arduino LED Blink',
 'Programa básico Arduino para piscar LED. Ideal para iniciantes entenderem setup() e loop().',
 'Hardware: Arduino Uno, LED, resistor 220Ω, fios.\nLibs: Nenhuma (built-in).',
 '```cpp\nvoid setup() {\n  pinMode(13, OUTPUT);\n}\nvoid loop() {\n  digitalWrite(13, HIGH);\n  delay(1000);\n  digitalWrite(13, LOW);\n  delay(1000);\n}\n```\n1. Conecte LED no pino 13.\n2. Abra Arduino IDE.\n3. Cole o código.\n4. Upload → LED pisca!'),

('Raspberry Pi GPIO Output',
 'Controla LED via GPIO no RPi. Usa Python para iniciantes.',
 'Hardware: RPi 4/3, LED, resistor 330Ω.\nLibs: RPi.GPIO (sudo apt install python3-rpi.gpio).',
 '```python\nimport RPi.GPIO as GPIO\nimport time\n\nGPIO.setmode(GPIO.BCM)\nGPIO.setup(18, GPIO.OUT)\n\ntry {\n    while True {\n        GPIO.output(18, True)\n        time.sleep(1)\n        GPIO.output(18, False)\n        time.sleep(1)\n    }\n} except KeyboardInterrupt {\n    GPIO.cleanup()\n}\n```\n1. Ative GPIO: raspi-config.\n2. Execute: sudo python3 led.py.'),

('DHT11 Sensor Temperatura',
 'Leitura de temperatura/umidade com DHT11 no Arduino.',
 'Hardware: DHT11, resistor 10kΩ.\nLibs: DHT sensor library (Adafruit).',
 '```cpp\n#include <DHT.h>\n#define DHTPIN 2\n#define DHTTYPE DHT11\nDHT dht(DHTPIN, DHTTYPE);\n\nvoid setup() {\n  Serial.begin(9600);\n  dht.begin();\n}\n\nvoid loop() {\n  float h = dht.readHumidity();\n  float t = dht.readTemperature();\n  Serial.print("Temp: "); Serial.println(t);\n  Serial.print("Hum: "); Serial.println(h);\n  delay(2000);\n}\n```\n1. Instale lib Adafruit DHT.\n2. Pino dados → 2.'),

('Servo Motor Controle',
 'Controle posição servo com Arduino.',
 'Hardware: Servo SG90.\nLibs: Servo (built-in).',
 '```cpp\n#include <Servo.h>\nServo myservo;\n\nvoid setup() {\n  myservo.attach(9);\n}\n\nvoid loop() {\n  myservo.write(0);\n  delay(1000);\n  myservo.write(90);\n  delay(1000);\n  myservo.write(180);\n  delay(1000);\n}\n```\n1. Sinal servo → pino 9.'),

('Ultrasonic HC-SR04',
 'Medir distância com sensor ultrassônico HC-SR04.',
 'Hardware: HC-SR04.\nLibs: NewPing ou built-in.',
 '```cpp\nconst int trigPin = 9;\nconst int echoPin = 10;\n\nvoid setup() {\n  pinMode(trigPin, OUTPUT);\n  pinMode(echoPin, INPUT);\n  Serial.begin(9600);\n}\n\nvoid loop() {\n  digitalWrite(trigPin, LOW);\n  delayMicroseconds(2);\n  digitalWrite(trigPin, HIGH);\n  delayMicroseconds(10);\n  digitalWrite(trigPin, LOW);\n  \n  long duration = pulseIn(echoPin, HIGH);\n  float distance = duration * 0.034 / 2;\n  Serial.print("Dist: "); Serial.println(distance);\n  delay(500);\n}\n```\n1. Trig→9, Echo→10;'),

-- ==============================
-- Lote extra de Códigos Arduino (exemplos práticos)
-- ==============================

('Arduino Button Pull-down (LED)',
 'Acende/apaga LED com botão (pulldown).',
 'Hardware: Arduino Uno, botão, LED, resistor 220Ω.\nLibs: Nenhuma (built-in).',
 '```cpp\nconst int ledPin = 13;\nconst int buttonPin = 2;\n\nvoid setup() {\n  pinMode(ledPin, OUTPUT);\n  pinMode(buttonPin, INPUT);\n}\n\nvoid loop() {\n  int estado = digitalRead(buttonPin);\n  digitalWrite(ledPin, estado);\n}\n```\n1. Ligue botão no pino 2.\n2. Use pulldown (resistor 10k entre pino 2 e GND) se necessário.\n3. Upload e teste.'),

('Arduino Buzzer (Ativar tom)',
 'Toca um tom usando buzzer com `tone()`.',
 'Hardware: Arduino Uno, buzzer.\nLibs: Nenhuma (built-in).',
 '```cpp\nconst int buzzerPin = 8;\n\nvoid setup() {\n  pinMode(buzzerPin, OUTPUT);\n}\n\nvoid loop() {\n  tone(buzzerPin, 1000);\n  delay(500);\n  noTone(buzzerPin);\n  delay(500);\n}\n```\n1. Conecte buzzer ao pino 8.\n2. Upload.'),

('PWM Fade LED (Brightness)',
 'Fade do LED usando PWM.',
 'Hardware: Arduino Uno, LED, resistor 220Ω.\nLibs: Nenhuma (built-in).',
 '```cpp\nconst int ledPin = 9; // PWM\n\nvoid setup() {\n  pinMode(ledPin, OUTPUT);\n}\n\nvoid loop() {\n  for (int i = 0; i <= 255; i++) {\n    analogWrite(ledPin, i);\n    delay(5);\n  }\n  for (int i = 255; i >= 0; i--) {\n    analogWrite(ledPin, i);\n    delay(5);\n  }\n}\n```\n1. Use pino PWM.\n2. Upload e observe.'),

('DHT11 (com validação NaN)',
 'Leitura de temperatura/umidade com validação de falhas.',
 'Hardware: DHT11, resistor 10kΩ.\nLibs: DHT sensor library (Adafruit).',
 '```cpp\n#include <DHT.h>\n\n#define DHTPIN 2\n#define DHTTYPE DHT11\n\nDHT dht(DHTPIN, DHTTYPE);\n\nvoid setup() {\n  Serial.begin(9600);\n  dht.begin();\n}\n\nvoid loop() {\n  float h = dht.readHumidity();\n  float t = dht.readTemperature();\n\n  if (isnan(h) || isnan(t)) {\n    Serial.println("Falha ao ler DHT11 (NaN)");\n    delay(2000);\n    return;\n  }\n\n  Serial.print("Temp: ");\n  Serial.print(t);\n  Serial.print(" C | Hum: ");\n  Serial.print(h);\n  Serial.println(" %");\n\n  delay(2000);\n}\n```\n1. Instale a lib DHT.\n2. Pino dados 2.'),

('LDR Fotoresistor (Leitura analógica)',
 'Divisor com LDR para leitura analógica (A0).',
 'Hardware: LDR, resistor 10kΩ.\nLibs: Nenhuma (built-in).',
 '```cpp\nconst int ldrPin = A0;\n\nvoid setup() {\n  Serial.begin(9600);\n}\n\nvoid loop() {\n  int valor = analogRead(ldrPin);\n  Serial.print("LDR: ");\n  Serial.println(valor);\n  delay(200);\n}\n```\n1. Monte divisor LDR + resistor 10k.\n2. Sinal para A0.\n3. Upload.'),

('PIR Motion Sensor (LED/Serial)',
 'Detecta movimento e acende LED.',
 'Hardware: sensor PIR, LED.\nLibs: Nenhuma (built-in).',
 '```cpp\nconst int pirPin = 2;\nconst int ledPin = 13;\n\nvoid setup() {\n  pinMode(pirPin, INPUT);\n  pinMode(ledPin, OUTPUT);\n  Serial.begin(9600);\n}\n\nvoid loop() {\n  int movimento = digitalRead(pirPin);\n  if (movimento == HIGH) {\n    digitalWrite(ledPin, HIGH);\n    Serial.println("Movimento detectado!");\n  } else {\n    digitalWrite(ledPin, LOW);\n  }\n  delay(100);\n}\n```\n1. PIR OUT no pino 2.\n2. Aguarde estabilizar.'
);

