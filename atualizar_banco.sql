-- Rode este arquivo UMA vez se o banco tres16 ja existia (phpMyAdmin > aba SQL ou Importar).
-- Nao apaga nenhum dado. Em banco novo, importe apenas o banco.sql.
USE tres16;

ALTER TABLE acesso
    ADD COLUMN IF NOT EXISTS email             VARCHAR(150) NULL UNIQUE,
    ADD COLUMN IF NOT EXISTS email_verificado  TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS codigo_hash       VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS codigo_expira     DATETIME NULL,
    ADD COLUMN IF NOT EXISTS codigo_enviado    DATETIME NULL,
    ADD COLUMN IF NOT EXISTS codigo_tentativas INT NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS comprovantes (
    Id         INT AUTO_INCREMENT PRIMARY KEY,
    usuario    VARCHAR(50) NOT NULL,
    numero     VARCHAR(20) NOT NULL,
    arquivo    VARCHAR(60) NOT NULL UNIQUE,
    tipo       VARCHAR(40) NOT NULL,
    tamanho    INT NOT NULL,
    data_envio DATETIME NOT NULL,
    FOREIGN KEY (usuario) REFERENCES acesso(usuario)
) ENGINE=InnoDB;
