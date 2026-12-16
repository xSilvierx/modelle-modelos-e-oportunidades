CREATE DATABASE IF NOT EXISTS modelle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE modelle;
CREATE TABLE IF NOT EXISTS usuarios (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 senha VARCHAR(255) NOT NULL,
 tipo ENUM('modelo','marca','admin') NOT NULL,
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS modelos (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 usuario_id BIGINT UNSIGNED NOT NULL UNIQUE,
 cidade VARCHAR(100) NOT NULL,
 idade TINYINT UNSIGNED NOT NULL,
 altura DECIMAL(3,2) NOT NULL,
 bio TEXT,
 experiencia VARCHAR(120) DEFAULT 'Iniciante',
 categoria VARCHAR(80) DEFAULT 'Moda',
 foto VARCHAR(255) NULL,
 aprovado TINYINT(1) NOT NULL DEFAULT 1,
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_modelo_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
 INDEX idx_modelo_busca(cidade, altura, idade)
);
CREATE TABLE IF NOT EXISTS marcas (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 usuario_id BIGINT UNSIGNED NOT NULL UNIQUE,
 empresa VARCHAR(150) NOT NULL,
 site VARCHAR(190) NULL,
 descricao TEXT,
 CONSTRAINT fk_marca_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS oportunidades (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 marca_id BIGINT UNSIGNED NOT NULL,
 titulo VARCHAR(150) NOT NULL,
 tipo VARCHAR(80) NOT NULL,
 descricao TEXT NOT NULL,
 cidade VARCHAR(100) NOT NULL,
 data_trabalho DATE NULL,
 status ENUM('aberta','encerrada') NOT NULL DEFAULT 'aberta',
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_oportunidade_marca FOREIGN KEY(marca_id) REFERENCES marcas(id) ON DELETE CASCADE,
 INDEX idx_oportunidade(status,cidade)
);
CREATE TABLE IF NOT EXISTS candidaturas (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 oportunidade_id BIGINT UNSIGNED NOT NULL,
 modelo_id BIGINT UNSIGNED NOT NULL,
 mensagem TEXT,
 status ENUM('pendente','aceita','recusada') NOT NULL DEFAULT 'pendente',
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_candidatura(oportunidade_id,modelo_id),
 FOREIGN KEY(oportunidade_id) REFERENCES oportunidades(id) ON DELETE CASCADE,
 FOREIGN KEY(modelo_id) REFERENCES modelos(id) ON DELETE CASCADE
);
-- Conta administrativa demonstrativa: admin@modelle.test / Admin@123
INSERT INTO usuarios(nome,email,senha,tipo) VALUES
('Admin MODÉLLE','admin@modelle.test','$2y$12$B9cKSISuNwi4LgZ1WslXJOkcD4ELEGq1ts0.CXcvP4Ci0wkV.eMNm','admin')
ON DUPLICATE KEY UPDATE email=email;
