/*
  Carro Seguidor de Linha (Arduino)
  - Sensor refletivo analógico (2 a 3 sensores) com módulo LM393 (saída analógica) ou sensor analógico direto.
  - Controle PID simples (ajuste fino via constantes).

  Hardware sugerido:
  - Arduino UNO/Nano
  - Sensor(s): 1D (analógico) ou 3D (frontal) com ADC
  - Controladores de motor: L298N / ponte H
  - Motores DC com encoder é opcional

  Ligação (exemplo 1 sensor analógico no meio):
  - Sinal do sensor -> A0
  - Motores:
    - Motor A: IN1/IN2 + ENA
    - Motor B: IN3/IN4 + ENB

  Ajustes:
  - PIN_SENSOR
  - SPEED_BASE
  - Kp, Ki, Kd
*/

#include <Arduino.h>

// ----------- CONFIGURAÇÃO DE PINOS -----------
const int PIN_SENSOR = A0; // Sensor de linha (analógico)

// Motor A (esquerdo)
const int IN1 = 5;
const int IN2 = 6;
const int ENA = 9;

// Motor B (direito)
const int IN3 = 7;
const int IN4 = 8;
const int ENB = 10;

// ----------- CONTROLE -----------
// Velocidade base (0..255)
int SPEED_BASE = 140;

// Limites dos motores
const int SPEED_MIN = 0;
const int SPEED_MAX = 255;

// PID (ajuste fino)
float Kp = 25.0;
float Ki = 0.0;
float Kd = 12.0;

// Leitura/ calibração
int baseline = 512; // valor médio na inicialização

// PID state
float integral = 0;
float lastError = 0;
unsigned long lastTime = 0;

// ----------- FUNÇÕES MOTORES -----------
void setMotorLeft(int pwm) {
  pwm = constrain(pwm, -255, 255);
  if (pwm >= 0) {
    digitalWrite(IN1, HIGH);
    digitalWrite(IN2, LOW);
    analogWrite(ENA, pwm);
  } else {
    digitalWrite(IN1, LOW);
    digitalWrite(IN2, HIGH);
    analogWrite(ENA, -pwm);
  }
}

void setMotorRight(int pwm) {
  pwm = constrain(pwm, -255, 255);
  if (pwm >= 0) {
    digitalWrite(IN3, HIGH);
    digitalWrite(IN4, LOW);
    analogWrite(ENB, pwm);
  } else {
    digitalWrite(IN3, LOW);
    digitalWrite(IN4, HIGH);
    analogWrite(ENB, -pwm);
  }
}

// ----------- SETUP / CALIBRAÇÃO -----------
void calibrateBaseline() {
  // Supõe que o carro inicia alinhado (sensor vendo a linha no meio)
  long sum = 0;
  const int samples = 200;
  for (int i = 0; i < samples; i++) {
    sum += analogRead(PIN_SENSOR);
    delay(5);
  }
  baseline = sum / samples;
}

// ----------- LOOP PID -----------
void setup() {
  pinMode(PIN_SENSOR, INPUT);

  pinMode(IN1, OUTPUT);
  pinMode(IN2, OUTPUT);
  pinMode(ENA, OUTPUT);

  pinMode(IN3, OUTPUT);
  pinMode(IN4, OUTPUT);
  pinMode(ENB, OUTPUT);

  Serial.begin(9600);
  Serial.println(F("[LinhaSeguidora] Calibrando baseline..."));
  calibrateBaseline();
  Serial.print(F("Baseline A0: "));
  Serial.println(baseline);

  lastTime = millis();
  lastError = 0;
}

void loop() {
  unsigned long now = millis();
  float dt = (now - lastTime) / 1000.0;
  if (dt <= 0) dt = 0.001;

  int raw = analogRead(PIN_SENSOR);

  // Erro: queremos 0 quando está “no baseline”.
  // Para linhas pretas/brancas, pode inverter sinal.
  float error = (float)(baseline - raw);

  // PID
  integral += error * dt;
  float derivative = (error - lastError) / dt;

  float control = Kp * error + Ki * integral + Kd * derivative;

  // Aplicar controle diferencial: control > 0 -> corrigir para um lado
  int leftPWM  = (int)(SPEED_BASE + control);
  int rightPWM = (int)(SPEED_BASE - control);

  leftPWM = constrain(leftPWM, SPEED_MIN, SPEED_MAX);
  rightPWM = constrain(rightPWM, SPEED_MIN, SPEED_MAX);

  setMotorLeft(leftPWM);
  setMotorRight(rightPWM);

  lastError = error;
  lastTime = now;

  // Debug
  static unsigned long lastPrint = 0;
  if (now - lastPrint > 100) {
    lastPrint = now;
    Serial.print(F("raw:")); Serial.print(raw);
    Serial.print(F(" err:")); Serial.print(error);
    Serial.print(F(" ctrl:")); Serial.print(control);
    Serial.print(F(" L:")); Serial.print(leftPWM);
    Serial.print(F(" R:")); Serial.println(rightPWM);
  }
}

