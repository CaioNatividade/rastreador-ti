# Adequação à LGPD — Rastreio TI (Entrega 2)

Análise prática dos requisitos da **Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018)** aplicados ao **Rastreio TI** (disciplina **Projeto e Implementação de Sistemas para Web III**, ADS — UNIVASF).

---

## 1. Inventário de dados pessoais e bases legais

O Rastreio TI tem como objetivo o controle patrimonial de ativos de tecnologia. Por isso, aplica o princípio da **minimização (Art. 6º, III)**: **não** coleta CPF, RG, endereço residencial, telefone pessoal, data de nascimento, biometria ou dados sensíveis (Art. 5º, II).

| Tabela / Campo | Classificação | Finalidade | Base legal (LGPD) | Quem acessa |
|---|---|---|---|---|
| `usuarios.nome` | Dado pessoal comum | Identificar o usuário autenticado e o responsável pela guarda de ativos. | Execução de vínculo/contrato ou procedimentos preliminares (Art. 7º, V) / legítimo interesse patrimonial (Art. 7º, IX). | Admin e o próprio titular. |
| `usuarios.email` | Dado pessoal comum | Credencial de login e identificação corporativa. | Art. 7º, V e IX. | Admin e o próprio titular (não exibido a outros colaboradores). |
| `usuarios.senha_hash` | Credencial de segurança | Autenticação protegida por hash bcrypt (`password_hash`). | Prevenção à fraude e segurança (Art. 46). | Apenas rotina interna de autenticação; **nunca** retornado em API, CSV ou logs. |
| `emprestimos.*` / `termos_responsabilidade.*` | Vínculo patrimonial | Comprovar entrega, devolução e responsabilidade pelo ativo. | Art. 7º, V e IX; proteção do patrimônio. | Admin (todos) e colaborador (somente os próprios). |
| `logs_auditoria.*` | Registro técnico | Rastreabilidade de operações críticas e resposta a incidentes. | Segurança e prestação de contas (Art. 6º, VII e X; Art. 46). | Apenas administradores (sem senhas, tokens ou payloads sensíveis). |

---

## 2. Princípios e medidas técnicas adotadas

- **Finalidade e necessidade (Art. 6º, I e III):** coleta restrita a nome, e-mail e credencial de acesso.
- **Segurança e prevenção (Art. 6º, VII e VIII; Art. 46):**
  - Consultas parametrizadas via PDO (`ATTR_EMULATE_PREPARES => false`);
  - Hashing de senha com `password_hash()` (mínimo 10 caracteres);
  - Revogação de sessões anteriores ao trocar a senha (`senha_versao`) e ao desativar usuário;
  - Proteção CSRF (`Core\Csrf`) em formulários (e prevista via header `X-CSRF-Token` nos endpoints REST da Entrega 2);
  - Escape de saída (`htmlspecialchars` no servidor; `textContent` no cliente JS, previsto no módulo Fetch) e neutralização de fórmulas no CSV;
  - Remoção de senha fraca fixa em `scripts/seed.php` (senhas via variáveis de ambiente ou geradas aleatoriamente);
  - Credenciais de banco fora do controle de versão (`config/database.local.php` ignorado no `.gitignore` / variáveis de ambiente).
- **Dados de teste:** seeds (`database/seeds/` e `scripts/seed.php`) e a futura coleção do Postman utilizam **exclusivamente dados fictícios** com domínio `.local`.
- **Logs seguros:** a tabela `logs_auditoria` registra apenas `usuario_id`, `acao`, `entidade`, `registro_id`, resumo curto e `criado_em`, **nunca** gravando senha, hash, token CSRF ou e-mail completo desnecessário.

---

## 3. Direitos do titular (Art. 18) e procedimento de anonimização

| Direito | Como o Rastreio TI atende |
|---|---|
| Confirmação e acesso | O colaborador consulta seus dados e empréstimos ativos em `/home/emprestimos` e `/home/equipamentos`. |
| Correção | Administrador atualiza nome/e-mail em `/home/usuarios`. |
| Troca de credencial / encerramento de sessões | Próprio usuário em `/home/conta`. |
| Eliminação / anonimização | Como `emprestimos` possui FK `RESTRICT` para preservar o histórico patrimonial, um usuário desligado **não é apagado fisicamente**: é **desativado** (`ativo = 0`) e, mediante solicitação formal de eliminação após devolução de todos os ativos, **anonimizado**. |

### Procedimento SQL de anonimização (após devolver todos os empréstimos ativos)

```sql
-- Substituir <ID> pelo identificador do colaborador desligado.
-- A trava `perfil <> 'admin'` evita anonimizar o último administrador ativo.
UPDATE usuarios
SET nome = CONCAT('Usuário Anonimizado #', id),
    email = CONCAT('anonimizado+', id, '@inativo.local'),
    senha_hash = '$2y$10$anonimizadoSemLoginValido000000000000000000000000000',
    ativo = 0
WHERE id = <ID>
  AND perfil <> 'admin'
  AND NOT EXISTS (
      SELECT 1 FROM emprestimos e WHERE e.colaborador_id = usuarios.id AND e.status = 'ativo'
  );
```

> **Atenção:** o registro de auditoria (`logs_auditoria`) deve registrar apenas `acao = 'usuario_anonimizado'` e `registro_id = <ID>`, sem copiar o nome/e-mail antigo para `detalhes`. Caso seja necessário anonimizar um ex-administrador, primeiro confirme outro administrador ativo e altere o perfil dele para `colaborador` pela aplicação (regra alinhada a `CadastrosService::saveUser()`).

---

## 4. Aviso de privacidade sugerido (para exibir em `login.php` e `conta.php`)

> **Privacidade e uso de dados (LGPD):** este sistema utiliza apenas seu nome e e-mail corporativos para autenticação e controle de empréstimos de equipamentos de TI. Os dados não são compartilhados com terceiros e são acessíveis somente a você e aos administradores autorizados. Dúvidas ou pedidos de atualização/anonimização devem ser encaminhados ao administrador de TI responsável.

---

## 5. Checklist de conformidade para a Entrega 2

- [x] Mapeamento de dados pessoais, finalidade e base legal documentado.
- [x] Seeds fictícios sem dados reais e sem senha fixa `admin123` (`scripts/seed.php`).
- [x] Tabela `logs_auditoria` definida sem campos sensíveis (`007_create_logs_auditoria.sql`).
- [x] Procedimento de anonimização preservando histórico patrimonial documentado.
- [ ] Integrar aviso de privacidade em `login.php` e `conta.php` (Caio/Vinícius no front/API).
- [ ] Garantir projeção sem `senha_hash` e sem e-mails de terceiros em todos os endpoints `/api/v1/*` (Caio).
- [ ] Garantir ausência de senhas/tokens em `console.log` e na coleção Postman versionada (Vinícius).
