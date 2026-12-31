-- Migration 006: Tabela termos_responsabilidade (reserva para armazenamento futuro de termos)
CREATE TABLE IF NOT EXISTS termos_responsabilidade (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    emprestimo_id   INT UNSIGNED NOT NULL,
    caminho_arquivo VARCHAR(255) NULL,
    assinado        TINYINT(1) NOT NULL DEFAULT 0,
    assinado_em     DATETIME NULL,
    criado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_termos_emprestimo
        FOREIGN KEY (emprestimo_id) REFERENCES emprestimos(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
