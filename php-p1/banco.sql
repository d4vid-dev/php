CREATE DATABASE IF NOT EXISTS bibliotech;
USE bibliotech;

-- =========================================
-- TABELA DE USUÁRIOS
-- =========================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABELA DE LIVROS
-- =========================================

CREATE TABLE IF NOT EXISTS livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    genero VARCHAR(80),
    imagem_url VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserindo um usuário padrão (senha: 123456 em MD5)
-- UTILIZAÇÃO DE OPERADORES
INSERT IGNORE INTO usuarios (nome, email, senha) VALUES ('Administrador', 'admin@bibliotech.com', 'e10adc3949ba59abbe56e057f20f883e');
