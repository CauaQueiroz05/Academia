CREATE DATABASE IF NOT EXISTS power_gym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE power_gym;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    idade INT NOT NULL,
    objetivo VARCHAR(100) NOT NULL
);

-- Usuario padrao: admin / 123
INSERT INTO usuarios (usuario, senha)
VALUES ('admin', '$2y$10$2riJERxWAGaFAuh5nMhh7eRYYFwxgbYToJlBBJg44M9TJ3fhajNtC')
ON DUPLICATE KEY UPDATE usuario = usuario;
