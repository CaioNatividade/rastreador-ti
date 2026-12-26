-- Migration 003: Tabela equipamentos (ativos rastreados por número de série)
CREATE TABLE IF NOT EXISTS equipamentos (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome                VARCHAR(150) NOT NULL,
    marca               VARCHAR(100) NULL,
    modelo              VARCHAR(100) NULL,
    numero_serie        VARCHAR(100) NOT NULL UNIQUE,
    categoria_id        INT UNSIGNED NOT NULL,
    status              ENUM('disponivel', 'em_uso', 'manutencao', 'baixado') NOT NULL DEFAULT 'disponivel',
    data_aquisicao      DATE NULL,
    observacoes         TEXT NULL,
    criado_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_equipamentos_status (status),

    CONSTRAINT fk_equipamentos_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
