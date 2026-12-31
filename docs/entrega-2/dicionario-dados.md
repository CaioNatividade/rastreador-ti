# Dicionário de Dados e Uso de Migrations / Seeds — Rastreio TI

Documentação técnica das tabelas definidas em `database/migrations/` (compatíveis com **MySQL 8+** e **MariaDB 10.4+** em `utf8mb4_unicode_ci`).

> **Compatibilidade:** o arquivo legado `database/rastreio_ti.sql` permanece intacto para não quebrar testes ou implantações anteriores.

---

## Como executar migrations e seeds (CLI)

1. Certifique-se de ter rodado `composer install` e configurado `config/database.local.php` (ou variáveis `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_CHARSET`).
2. Verifique o status das migrations:
   ```bash
   php scripts/migrate.php --status
   ```
3. Aplique as migrations pendentes (idempotente — seguro executar mais de uma vez):
   ```bash
   php scripts/migrate.php
   ```
4. Popule dados fictícios de demonstração/desenvolvimento (opcional; bloqueado se `APP_ENV=production` sem `--force`):
   ```bash
   # Opcional: defina e-mail e senhas próprias (10 caracteres a 72 bytes) via ambiente
   SEED_ADMIN_EMAIL="admin@rastreio-ti.local" \
   SEED_ADMIN_PASSWORD="sua-senha-forte-aqui" \
   SEED_DEMO_PASSWORD="outra-senha-forte" \
   php scripts/seed.php
   ```
   - Se `SEED_ADMIN_PASSWORD` / `SEED_DEMO_PASSWORD` não forem informadas, o script gera senhas aleatórias seguras e as exibe **uma única vez** no terminal (nenhuma senha fixa fraca é versionada). Se forem informadas com menos de 10 caracteres ou mais de 72 bytes, o script falha explicitamente.
   - Por padrão, `SEED_ADMIN_EMAIL` usa `admin@rastreio-ti.local`. Ao executar sobre um banco criado pelo script legado `database/rastreio_ti.sql` (que cria `admin@rastreadorti.local`), o seed exibe um aviso para evitar manter dois administradores ativos com a senha padrão antiga.
   - Para forçar execução em produção (não recomendado), acrescente `--force` (`php scripts/seed.php --force`).

---

## Tabelas

### 1. `usuarios` (`001_create_usuarios.sql`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador único do usuário. |
| `nome` | `VARCHAR(150)` | Não | — | — | Nome completo (dado pessoal — LGPD). |
| `email` | `VARCHAR(150)` | Não | — | `UNIQUE` | E-mail de login (dado pessoal — LGPD). |
| `senha_hash` | `VARCHAR(255)` | Não | — | — | Hash bcrypt gerado com `password_hash()`. Nunca exposto em API/CSV. |
| `perfil` | `ENUM('admin','colaborador')` | Não | `'colaborador'` | — | Papel de acesso (RBAC). |
| `ativo` | `TINYINT(1)` | Não | `1` | — | `1` = ativo, `0` = desativado (preserva histórico). |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | — | Data/hora de criação. |
| `atualizado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | `ON UPDATE` | Data/hora da última atualização. |

### 2. `categorias` (`002_create_categorias.sql`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador único da categoria. |
| `nome` | `VARCHAR(100)` | Não | — | `UNIQUE` | Nome da categoria (ex.: Notebooks, Monitores). |
| `descricao` | `VARCHAR(255)` | Sim | `NULL` | — | Descrição curta opcional. |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | — | Data/hora de criação. |

### 3. `equipamentos` (`003_create_equipamentos.sql`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador único do ativo. |
| `nome` | `VARCHAR(150)` | Não | — | — | Nome/identificação do equipamento. |
| `marca` | `VARCHAR(100)` | Sim | `NULL` | — | Fabricante do ativo. |
| `modelo` | `VARCHAR(100)` | Sim | `NULL` | — | Modelo específico. |
| `numero_serie` | `VARCHAR(100)` | Não | — | `UNIQUE` | Número de série patrimonial único. |
| `categoria_id` | `INT UNSIGNED` | Não | — | `FK` → `categorias(id)` (`RESTRICT`) | Categoria do ativo. |
| `status` | `ENUM('disponivel','em_uso','manutencao','baixado')` | Não | `'disponivel'` | `INDEX idx_equipamentos_status` | Situação atual do equipamento. |
| `data_aquisicao` | `DATE` | Sim | `NULL` | — | Data de compra/aquisição. |
| `observacoes` | `TEXT` | Sim | `NULL` | — | Anotações técnicas ou patrimoniais. |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | — | Data/hora de cadastro. |
| `atualizado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | `ON UPDATE` | Data/hora da última alteração. |

### 4. `emprestimos` (`004_create_emprestimos.sql`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador do empréstimo. |
| `equipamento_id` | `INT UNSIGNED` | Não | — | `FK` → `equipamentos(id)` (`RESTRICT`) | Equipamento entregue. |
| `colaborador_id` | `INT UNSIGNED` | Não | — | `FK` → `usuarios(id)` (`RESTRICT`), `INDEX idx_emprestimos_colaborador` | Colaborador responsável pela guarda. |
| `responsavel_entrega_id` | `INT UNSIGNED` | Sim | `NULL` | `FK` → `usuarios(id)` (`SET NULL`) | Administrador/técnico que realizou a entrega. |
| `data_entrega` | `DATETIME` | Não | — | — | Data/hora da retirada. |
| `data_devolucao_prevista` | `DATE` | Sim | `NULL` | — | Prazo previsto de devolução (base para cálculo de atraso). |
| `data_devolucao` | `DATETIME` | Sim | `NULL` | — | Data/hora efetiva da devolução. |
| `observacoes_entrega` | `TEXT` | Sim | `NULL` | — | Condições físicas no momento da entrega. |
| `observacoes_devolucao` | `TEXT` | Sim | `NULL` | — | Condições físicas na devolução. |
| `status` | `ENUM('ativo','devolvido')` | Não | `'ativo'` | `INDEX idx_emprestimos_status` | Situação do empréstimo. |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | — | Data/hora do registro. |

### 5. `manutencoes` (`005_create_manutencoes.sql`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador da ficha de manutenção. |
| `equipamento_id` | `INT UNSIGNED` | Não | — | `FK` → `equipamentos(id)` (`CASCADE`), `INDEX` | Equipamento em manutenção. |
| `descricao` | `TEXT` | Não | — | — | Problema relatado e/ou serviço executado. |
| `data_inicio` | `DATE` | Não | — | — | Data de abertura da manutenção. |
| `data_fim` | `DATE` | Sim | `NULL` | — | Data de conclusão. |
| `custo` | `DECIMAL(10,2)` | Sim | `NULL` | — | Custo do serviço (em reais). |
| `status` | `ENUM('em_andamento','concluida')` | Não | `'em_andamento'` | `INDEX` | Situação da ficha. |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | — | Data/hora do registro. |

### 6. `termos_responsabilidade` (`006_create_termos_responsabilidade.sql`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador do termo. |
| `emprestimo_id` | `INT UNSIGNED` | Não | — | `FK` → `emprestimos(id)` (`CASCADE`) | Empréstimo vinculado. |
| `caminho_arquivo` | `VARCHAR(255)` | Sim | `NULL` | — | Reservado para futuro upload de termo assinado. |
| `assinado` | `TINYINT(1)` | Não | `0` | — | `0` = pendente, `1` = assinado. |
| `assinado_em` | `DATETIME` | Sim | `NULL` | — | Data/hora de assinatura futura. |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | — | Data/hora de criação. |

### 7. `logs_auditoria` (`007_create_logs_auditoria.sql`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador do evento. |
| `usuario_id` | `INT UNSIGNED` | Sim | `NULL` | `FK` → `usuarios(id)` (`SET NULL`), `INDEX` | Usuário que realizou a ação (ou `NULL` em login inválido). |
| `acao` | `VARCHAR(80)` | Não | — | — | Ex.: `login_sucesso`, `login_falha`, `equipamento_excluido`, `usuario_desativado`. |
| `entidade` | `VARCHAR(80)` | Não | — | `INDEX (entidade, registro_id)` | Tabela/recurso afetado. |
| `registro_id` | `INT UNSIGNED` | Sim | `NULL` | `INDEX (entidade, registro_id)` | ID do registro afetado. |
| `detalhes` | `VARCHAR(255)` | Sim | `NULL` | — | Contexto curto **sem** senhas, tokens ou dados sensíveis. |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | `INDEX idx_logs_auditoria_criado_em` | Data/hora do evento. |

### 8. `schema_migrations` (criada por `scripts/migrate.php`)

| Coluna | Tipo | Nulo | Padrão | Restrições / Índices | Descrição |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | `AUTO_INCREMENT` | `PK` | Identificador sequencial. |
| `migration` | `VARCHAR(191)` | Não | — | `UNIQUE` | Nome do arquivo `.sql` executado. |
| `executada_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | — | Data/hora da aplicação. |
