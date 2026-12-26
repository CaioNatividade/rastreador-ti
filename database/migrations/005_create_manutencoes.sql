-- Migration 005: Tabela manutencoes (histórico de manutenção por equipamento)
CREATE TABLE IF NOT EXISTS manutencoes (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    equipamento_id  INT UNSIGNED NOT NULL,
    descricao       TEXT NOT NULL,
    data_inicio     DATE NOT NULL,
    data_fim        DATE NULL,
    custo           DECIMAL(10,2) NULL,
    status          ENUM('em_andamento', 'concluida') NOT NULL DEFAULT 'em_andamento',
    criado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_manutencoes_equipamento (equipamento_id),
    INDEX idx_manutencoes_status (status),

    CONSTRAINT fk_manutencoes_equipamento
        FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
