CREATE TABLE mensagens_chat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    mensagem TEXT NOT NULL,
    resposta TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    codigo TEXT,
    categoria VARCHAR(100)
);

CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(150),
    mensagem TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO servicos (titulo, descricao, codigo, categoria)
VALUES
(
'LED Piscando',
'Código básico para piscar LED no Arduino',
'void setup(){ pinMode(13, OUTPUT);} void loop(){ digitalWrite(13,HIGH); delay(1000); digitalWrite(13,LOW); delay(1000);}',
'Arduino Básico'
),

(
'Sensor Ultrassônico',
'Leitura de distância usando HC-SR04',
'long duracao; int distancia;',
'Sensores'
),

(
'Servo Motor',
'Movimentação usando servo motor',
'#include <Servo.h>',
'Automação'
);