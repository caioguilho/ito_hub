
-- ITO Hub Database Schema - IoT/Robotics Helper
-- MySQL - Schema Completo

CREATE DATABASE IF NOT EXISTS ito_hub
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ito_hub;

DROP TABLE IF EXISTS mensagens_chat;
CREATE TABLE mensagens_chat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    mensagem TEXT NOT NULL,
    resposta TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS contatos;
CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(150),
    mensagem TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS servicos;
CREATE TABLE servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    requisitos TEXT,
    passos TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS codigos_populares;
CREATE TABLE codigos_populares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(180) NOT NULL,
    tema VARCHAR(180) NOT NULL,
    codigo MEDIUMTEXT NOT NULL,
    hash CHAR(64) NOT NULL,
    usos INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_hash (hash),
    INDEX idx_titulo (titulo),
    INDEX idx_tema (tema)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- IoT/Robotics Topics
INSERT INTO servicos (nome, descricao, requisitos, passos) VALUES
('Arduino LED Blink',
 'Programa basico Arduino para piscar LED. Ideal para iniciantes entenderem setup() e loop().',
 'Hardware: Arduino Uno, LED, resistor 220 ohm, fios.
Libs: Nenhuma (built-in).',
 '```cpp
void setup() {
  pinMode(13, OUTPUT);
}
void loop() {
  digitalWrite(13, HIGH);
  delay(1000);
  digitalWrite(13, LOW);
  delay(1000);
}
```
1. Conecte LED no pino 13.
2. Abra Arduino IDE.
3. Cole o codigo.
4. Upload -> LED pisca!'),

('Raspberry Pi GPIO Output',
 'Controla LED via GPIO no RPi. Usa Python para iniciantes.',
 'Hardware: RPi 4/3, LED, resistor 330 ohm.
Libs: RPi.GPIO (sudo apt install python3-rpi.gpio).',
 '```python
import RPi.GPIO as GPIO
import time

GPIO.setmode(GPIO.BCM)
GPIO.setup(18, GPIO.OUT)

try:
    while True:
        GPIO.output(18, True)
        time.sleep(1)
        GPIO.output(18, False)
        time.sleep(1)
except KeyboardInterrupt:
    GPIO.cleanup()
```
1. Ative GPIO: raspi-config.
2. Execute: sudo python3 led.py.'),

('DHT11 Sensor Temperatura',
 'Leitura de temperatura/umidade com DHT11 no Arduino.',
 'Hardware: DHT11, resistor 10k ohm.
Libs: DHT sensor library (Adafruit).',
 '```cpp
#include <DHT.h>
#define DHTPIN 2
#define DHTTYPE DHT11
DHT dht(DHTPIN, DHTTYPE);

void setup() {
  Serial.begin(9600);
  dht.begin();
}

void loop() {
  float h = dht.readHumidity();
  float t = dht.readTemperature();
  Serial.print("Temp: "); Serial.println(t);
  Serial.print("Hum: "); Serial.println(h);
  delay(2000);
}
```
1. Instale lib Adafruit DHT.
2. Pino dados -> 2.'),

('Servo Motor Controle',
 'Controle posicao servo com Arduino.',
 'Hardware: Servo SG90.
Libs: Servo (built-in).',
 '```cpp
#include <Servo.h>
Servo myservo;

void setup() {
  myservo.attach(9);
}

void loop() {
  myservo.write(0);
  delay(1000);
  myservo.write(90);
  delay(1000);
  myservo.write(180);
  delay(1000);
}
```
1. Sinal servo -> pino 9.'),

('Ultrasonic HC-SR04',
 'Medir distancia com sensor ultrassonico HC-SR04.',
 'Hardware: HC-SR04.
Libs: NewPing ou built-in.',
 '```cpp
const int trigPin = 9;
const int echoPin = 10;

void setup() {
  pinMode(trigPin, OUTPUT);
  pinMode(echoPin, INPUT);
  Serial.begin(9600);
}

void loop() {
  digitalWrite(trigPin, LOW);
  delayMicroseconds(2);
  digitalWrite(trigPin, HIGH);
  delayMicroseconds(10);
  digitalWrite(trigPin, LOW);
  
  long duration = pulseIn(echoPin, HIGH);
  float distance = duration * 0.034 / 2;
  Serial.print("Dist: "); Serial.println(distance);
  delay(500);
}
```
1. Trig->9, Echo->10.'),

('MQTT ESP32 Publicar',
 'Publicar dados via MQTT com ESP32.',
 'Hardware: ESP32.
Libs: PubSubClient, WiFi.',
 '```cpp
#include <WiFi.h>
#include <PubSubClient.h>

const char* ssid = "SuaRede";
const char* pass = "SuaSenha";
const char* broker = "broker.emqx.io";

WiFiClient espClient;
PubSubClient client(espClient);

void setup() {
  Serial.begin(115200);
  WiFi.begin(ssid, pass);
  while (WiFi.status() != WL_CONNECTED) delay(500);
  client.setServer(broker, 1883);
  client.connect("ito_client");
  client.publish("ito/temp", "25.5");
}

void loop() {
  if (!client.connected()) client.connect("ito_client");
  client.loop();
}
```
1. Altere SSID/senha.
2. Upload para ESP32.
3. Monitore via MQTT Explorer.'),

('ESP32 WiFi Access Point',
 'Criar ponto de acesso WiFi com ESP8266/ESP32.',
 'Hardware: ESP8266 ou ESP32.
Libs: WiFi (built-in).',
 '```cpp
#include <WiFi.h>

void setup() {
  Serial.begin(115200);
  WiFi.softAP("ITO_AP", "12345678");
  Serial.println("AP iniciado!");
  Serial.println(WiFi.softAPIP());
}

void loop() {
  Serial.printf("Stations: %d\n", WiFi.softAPgetStationNum());
  delay(3000);
}
```
1. Conecte ao AP ITO_AP.
2. Senha: 12345678.'),

('PID Controller Arduino',
 'Controlador PID para motores com Arduino.',
 'Hardware: Arduino, motor, encoder.
Libs: PID_v1.',
 '```cpp
#include <PID_v1.h>

double Setpoint, Input, Output;
double Kp=2, Ki=5, Kd=1;

PID myPID(&Input, &Output, &Setpoint, Kp, Ki, Kd, DIRECT);

void setup() {
  Setpoint = 100;
  myPID.SetMode(AUTOMATIC);
}

void loop() {
  Input = analogRead(0);
  myPID.Compute();
  analogWrite(9, Output);
}
```
1. Ajuste Kp, Ki, Kd.
2. Motor no pino 9.');
