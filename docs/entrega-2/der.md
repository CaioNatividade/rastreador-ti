# Diagrama Entidade-Relacionamento (DER) — Rastreio TI

Modelo relacional atualizado para a **Entrega 2 (Banco de Dados, API e Segurança)** da disciplina **Projeto e Implementação de Sistemas para Web III** (ADS — UNIVASF).

O esquema preserva integralmente as **6 tabelas** já utilizadas na versão de Web II (`database/rastreio_ti.sql`) e adiciona:
- **`logs_auditoria`** (Migration `007`): rastreabilidade mínima de ações críticas para governança e segurança (**LGPD — Art. 46**), sem armazenar senhas, tokens ou payloads sensíveis;
- **`schema_migrations`**: tabela de controle técnico criada automaticamente por `scripts/migrate.php`.

```mermaid
erDiagram
    usuarios {
        INT_UNSIGNED id PK
        VARCHAR_150 nome
        VARCHAR_150 email UK
        VARCHAR_255 senha_hash
        ENUM perfil "admin | colaborador"
        TINYINT_1 ativo "1 | 0"
        DATETIME criado_em
        DATETIME atualizado_em
    }

    categorias {
        INT_UNSIGNED id PK
        VARCHAR_100 nome UK
        VARCHAR_255 descricao "NULL"
        DATETIME criado_em
    }

    equipamentos {
        INT_UNSIGNED id PK
        VARCHAR_150 nome
        VARCHAR_100 marca "NULL"
        VARCHAR_100 modelo "NULL"
        VARCHAR_100 numero_serie UK
        INT_UNSIGNED categoria_id FK
        ENUM status "disponivel | em_uso | manutencao | baixado"
        DATE data_aquisicao "NULL"
        TEXT observacoes "NULL"
        DATETIME criado_em
        DATETIME atualizado_em
    }

    emprestimos {
        INT_UNSIGNED id PK
        INT_UNSIGNED equipamento_id FK
        INT_UNSIGNED colaborador_id FK
        INT_UNSIGNED responsavel_entrega_id FK "NULL"
        DATETIME data_entrega
        DATE data_devolucao_prevista "NULL"
        DATETIME data_devolucao "NULL"
        TEXT observacoes_entrega "NULL"
        TEXT observacoes_devolucao "NULL"
        ENUM status "ativo | devolvido"
        DATETIME criado_em
    }

    manutencoes {
        INT_UNSIGNED id PK
        INT_UNSIGNED equipamento_id FK
        TEXT descricao
        DATE data_inicio
        DATE data_fim "NULL"
        DECIMAL_10_2 custo "NULL"
        ENUM status "em_andamento | concluida"
        DATETIME criado_em
    }

    termos_responsabilidade {
        INT_UNSIGNED id PK
        INT_UNSIGNED emprestimo_id FK
        VARCHAR_255 caminho_arquivo "NULL"
        TINYINT_1 assinado "0 | 1"
        DATETIME assinado_em "NULL"
        DATETIME criado_em
    }

    logs_auditoria {
        INT_UNSIGNED id PK
        INT_UNSIGNED usuario_id FK "NULL"
        VARCHAR_80 acao
        VARCHAR_80 entidade
        INT_UNSIGNED registro_id "NULL"
        VARCHAR_255 detalhes "NULL"
        DATETIME criado_em
    }

    schema_migrations {
        INT_UNSIGNED id PK
        VARCHAR_191 migration UK
        DATETIME executada_em
    }

    categorias ||--o{ equipamentos : "classifica (RESTRICT)"
    equipamentos ||--o{ emprestimos : "é emprestado em (RESTRICT)"
    usuarios ||--o{ emprestimos : "recebe como colaborador (RESTRICT)"
    usuarios o|--o{ emprestimos : "entrega como responsável (SET NULL)"
    equipamentos ||--o{ manutencoes : "passa por (CASCADE)"
    emprestimos ||--o{ termos_responsabilidade : "origina (CASCADE)"
    usuarios o|--o{ logs_auditoria : "executa ação (SET NULL)"
```

## Cardinalidades e integridade referencial

| Relacionamento | Cardinalidade | `ON UPDATE` | `ON DELETE` | Motivo |
|---|---|---|---|---|
| `categorias` → `equipamentos` | 1 : N (0..*) | `CASCADE` | `RESTRICT` | Impede excluir categoria com ativos vinculados. |
| `equipamentos` → `emprestimos` | 1 : N (0..*) | `CASCADE` | `RESTRICT` | Preserva histórico de empréstimos do ativo. |
| `usuarios` (colaborador) → `emprestimos` | 1 : N (0..*) | `CASCADE` | `RESTRICT` | Impede remover usuário com histórico patrimonial; usa-se desativação/anonimização. |
| `usuarios` (responsável) → `emprestimos` | 0..1 : N (0..*) | `CASCADE` | `SET NULL` | Mantém o registro histórico mesmo se o responsável for desligado. |
| `equipamentos` → `manutencoes` | 1 : N (0..*) | `CASCADE` | `CASCADE` | Regra herdada do esquema de Web II (na aplicação, ativos com histórico não são excluídos). |
| `emprestimos` → `termos_responsabilidade` | 1 : N (0..*) | `CASCADE` | `CASCADE` | Tabela reservada para futuro armazenamento de termos assinados. |
| `usuarios` → `logs_auditoria` | 0..1 : N (0..*) | `CASCADE` | `SET NULL` | Preserva trilha de auditoria após eventual anonimização/remoção do usuário. |

Consulte os detalhes de cada coluna em [`dicionario-dados.md`](./dicionario-dados.md) e o tratamento de dados pessoais em [`lgpd.md`](./lgpd.md).
