-- Migration 004: Tabela emprestimos (entregas e devoluções de ativos)
CREATE TABLE IF NOT EXISTS emprestimos (
    id                          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    equipamento_id              INT UNSIGNED NOT NULL,
    colaborador_id              INT UNSIGNED NOT NULL,
    responsavel_entrega_id      INT UNSIGNED NULL,
    data_entrega                DATETIME NOT NULL,
    data_devolucao_prevista     DATE NULL,
    data_devolucao              DATETIME NULL,
    observacoes_entrega         TEXT NULL,
    observacoes_devolucao       TEXT NULL,
    status                      ENUM('ativo', 'devolvido') NOT NULL DEFAULT 'ativo',
    criado_em                   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_emprestimos_status (status),
    INDEX idx_emprestimos_colaborador (colaborador_id),

    CONSTRAINT fk_emprestimos_equipamento
        FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_emprestimos_colaborador
        FOREIGN KEY (colaborador_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_emprestimos_responsavel
        FOREIGN KEY (responsavel_entrega_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
