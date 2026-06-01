-- Tabela para “Códigos Populares” extraídos do Chat
-- Ajustar se o seu charset/collation for diferente.

USE ito_hub;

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

