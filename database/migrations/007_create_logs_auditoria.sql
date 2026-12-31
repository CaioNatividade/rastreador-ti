-- Migration 007: Tabela logs_auditoria (rastreabilidade e governança LGPD — Art. 46)
-- Importante: nunca registrar senhas, tokens CSRF, hashes ou payloads pessoais sensíveis em detalhes.
CREATE TABLE IF NOT EXISTS logs_auditoria (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT UNSIGNED NULL,
    acao            VARCHAR(80) NOT NULL,
    entidade        VARCHAR(80) NOT NULL,
    registro_id     INT UNSIGNED NULL,
    detalhes        VARCHAR(255) NULL,
    criado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_logs_auditoria_usuario (usuario_id),
    INDEX idx_logs_auditoria_entidade (entidade, registro_id),
    INDEX idx_logs_auditoria_criado_em (criado_em),

    CONSTRAINT fk_logs_auditoria_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
