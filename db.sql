-- Criar o banco de dados
CREATE DATABASE IF NOT EXISTS db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Selecionar o banco
USE db;

-- Criar tabela de usuários
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    creado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
