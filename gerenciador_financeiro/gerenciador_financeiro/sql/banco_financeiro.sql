
CREATE DATABASE IF NOT EXISTS BANCOFINANCEIRO;
USE BANCOFINANCEIRO;

-- Tabela de usuários (com senha para login)
CREATE TABLE IF NOT EXISTS TB_USUARIOS (
    cd_usuario INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nm_usuario VARCHAR(100) NOT NULL,
    ds_cpf VARCHAR(20) NOT NULL UNIQUE,
    ds_telefone VARCHAR(20) NOT NULL,
    ds_email VARCHAR(155) NOT NULL UNIQUE,
    ds_senha VARCHAR(255) NOT NULL,
    dt_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de bancos
CREATE TABLE IF NOT EXISTS TB_BANCOS (
    cd_banco INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nm_banco VARCHAR(50) NOT NULL
);

-- Relação usuário x banco
CREATE TABLE IF NOT EXISTS TB_RELACAO_BANCO_USUARIO (
    cd_relacao_banco_usuario INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_banco INT,
    id_usuario INT,
    FOREIGN KEY (id_banco) REFERENCES TB_BANCOS(cd_banco) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES TB_USUARIOS(cd_usuario) ON DELETE CASCADE
);

-- Categorias (entrada ou saída)
CREATE TABLE IF NOT EXISTS TB_CATEGORIAS (
    cd_categoria INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nm_categoria VARCHAR(100) NOT NULL,
    tp_categoria ENUM('entrada', 'saida') NOT NULL,
    id_usuario INT NULL, -- NULL = categoria padrão do sistema
    FOREIGN KEY (id_usuario) REFERENCES TB_USUARIOS(cd_usuario) ON DELETE CASCADE
);

-- Movimentações (melhorada)
CREATE TABLE IF NOT EXISTS TB_MOVIMENTACOES (
    cd_movimentacao INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_categoria INT,
    ds_descricao VARCHAR(255),
    vl_valor DECIMAL(10,2) NOT NULL,
    tp_movimentacao ENUM('entrada', 'saida') NOT NULL,
    ds_metodo_pagamento ENUM('débito', 'crédito', 'pix', 'boleto', 'dinheiro em espécie') NOT NULL,
    dt_movimentacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES TB_USUARIOS(cd_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_categoria) REFERENCES TB_CATEGORIAS(cd_categoria) ON DELETE SET NULL
);

-- Categorias padrão do sistema
INSERT INTO TB_CATEGORIAS (nm_categoria, tp_categoria, id_usuario) VALUES
('Salário', 'entrada', NULL),
('Freelance', 'entrada', NULL),
('Investimentos', 'entrada', NULL),
('Outros (Entrada)', 'entrada', NULL),
('Alimentação', 'saida', NULL),
('Transporte', 'saida', NULL),
('Moradia', 'saida', NULL),
('Lazer', 'saida', NULL),
('Saúde', 'saida', NULL),
('Educação', 'saida', NULL),
('Contas', 'saida', NULL),
('Outros (Saída)', 'saida', NULL);

-- Bancos de exemplo
INSERT INTO TB_BANCOS (nm_banco) VALUES
('Nubank'),
('Itaú'),
('Bradesco'),
('Banco do Brasil'),
('Caixa'),
('Inter');

-- Usuário de teste (senha: 123456)
INSERT INTO TB_USUARIOS (nm_usuario, ds_cpf, ds_telefone, ds_email, ds_senha)
VALUES (
    'Lucas Cintra',
    '428.819.818-60',
    '11991714429',
    'lcintra2010@gmail.com',
    '$2y$10$NH4TXH5xa6EwbHyqOqfepubY9jHaWgfPqPvJsuk5mHZi.9WVLayb2'
);
