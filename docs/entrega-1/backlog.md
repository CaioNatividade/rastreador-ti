# Backlog do Produto — Rastreio TI (Web III)

Este documento reúne o planejamento inicial e o backlog priorizado para a evolução do **Rastreio TI** na disciplina **Projeto e Implementação de Sistemas para Web III** (ADS — UNIVASF), dando continuidade ao sistema desenvolvido em Web II.

- **Repositório principal (upstream):** [CaioNatividade/rastreador-ti](https://github.com/CaioNatividade/rastreador-ti)
- **Fork de trabalho:** [afaerla/rastreador-ti](https://github.com/afaerla/rastreador-ti) (`entrega-1-planejamento-interface`)
- **Quadro Kanban (GitHub Projects):** [Rastreio TI - Kanban](https://github.com/users/afaerla/projects/2/views/1)
- **Protótipo no Figma:** [Rastreador TI — Protótipo](https://www.figma.com/design/LnEct3s21tr6HDE43D6jJu/Rastreador-TI?node-id=6-130&t=eYUAFVaObfQmdQJE-1)
- **Issues vinculadas:** [`CaioNatividade/rastreador-ti/issues`](https://github.com/CaioNatividade/rastreador-ti/issues)

---

## Organização do quadro Kanban

O quadro **Rastreio TI - Kanban** utiliza três colunas:

1. **A fazer** — itens planejados e aguardando início;
2. **Em andamento** — itens em desenvolvimento ou revisão;
3. **Concluído** — itens finalizados e validados.

---

## Entregável 1 — Planejamento e Interface

| Issue | Item | Escopo | Labels |
|---|---|---|---|
| [#13](https://github.com/CaioNatividade/rastreador-ti/issues/13) | Backlog do produto | Arquivo `docs/entrega-1/backlog.md` com histórias H1–H16 e sprints S1–S4 | `entrega-1`, `documentacao` |
| [#14](https://github.com/CaioNatividade/rastreador-ti/issues/14) | Relatório de avaliação heurística | Heurísticas de Nielsen, severidade e recomendações | `entrega-1`, `documentacao` |
| [#15](https://github.com/CaioNatividade/rastreador-ti/issues/15) | Protótipo de interface com fluxo clicável | Concluído — [Protótipo no Figma](https://www.figma.com/design/LnEct3s21tr6HDE43D6jJu/Rastreador-TI?node-id=6-130&t=eYUAFVaObfQmdQJE-1) (login, painel, equipamentos e exclusão em desktop e celular) | `entrega-1`, `frontend` |
| [#16](https://github.com/CaioNatividade/rastreador-ti/issues/16) | Telas em HTML, CSS e JavaScript | Telas de login, painel e equipamentos, responsivas | `entrega-1`, `frontend` |
| [#17](https://github.com/CaioNatividade/rastreador-ti/issues/17) | Documento de acessibilidade e testes | Concluído — [`docs/entrega-1/acessibilidade.md`](./acessibilidade.md) (WCAG 2.1 AA, teclado, Lighthouse, axe e leitor de tela) | `entrega-1`, `documentacao`, `acessibilidade` |
| [#18](https://github.com/CaioNatividade/rastreador-ti/issues/18) | Subir arquivos na branch `entrega-1-planejamento-interface` | Versionamento da documentação na branch de entrega | `entrega-1` |
| [#19](https://github.com/CaioNatividade/rastreador-ti/issues/19) | Abrir Pull Request para o Caio avaliar | PR em `CaioNatividade/rastreador-ti` (`main` ← `afaerla:entrega-1-planejamento-interface`), sem merge | `entrega-1` |
| [#20](https://github.com/CaioNatividade/rastreador-ti/issues/20) | Avaliação do front pelo Vinícius | Revisão das telas e CSS/JS no Pull Request | `entrega-1`, `frontend` |

---

## Backlog do Produto (Histórias de Usuário H1–H16)

As histórias estão agrupadas em **4 sprints**, priorizando primeiro responsividade e acessibilidade (S1), seguidas dos fluxos centrais de autenticação e inventário (S2), movimentações e indicadores (S3) e recursos administrativos/complementares (S4).

### Sprint 1 — Interface e Acessibilidade (Base Web III)

| ID | Issue | História | Critérios / Observações |
|---|---|---|---|
| **H15** | [#21](https://github.com/CaioNatividade/rastreador-ti/issues/21) | Interface responsiva até 320 px | Sem rolagem horizontal da página; layout utilizável de 320 px até desktop |
| **H16** | [#22](https://github.com/CaioNatividade/rastreador-ti/issues/22) | Navegação por teclado e leitor de tela | Foco visível, link para pular para o conteúdo e rótulos (`label`) nos campos |

### Sprint 2 — Autenticação e Inventário

| ID | Issue | História | Critérios / Rotas relacionadas |
|---|---|---|---|
| **H1** | [#23](https://github.com/CaioNatividade/rastreador-ti/issues/23) | Login com e-mail e senha | Campos validados, erro claro e sessão criada (`GET /login`, `POST /login/autenticar`) |
| **H2** | [#24](https://github.com/CaioNatividade/rastreador-ti/issues/24) | Logout | Botão de sair em todas as telas (`POST /logout`) |
| **H4** | [#25](https://github.com/CaioNatividade/rastreador-ti/issues/25) | Cadastrar equipamentos | Número de série único, categoria obrigatória, mensagens de validação e sucesso (`GET /home/equipamentos/novo`, `POST /home/equipamentos`) |
| **H5** | [#26](https://github.com/CaioNatividade/rastreador-ti/issues/26) | Listar e filtrar equipamentos | Busca por nome/série/categoria e filtro por status (`GET /home/equipamentos`) |
| **H6** | [#27](https://github.com/CaioNatividade/rastreador-ti/issues/27) | Editar e excluir equipamentos | Edição de dados/status; exclusão com confirmação apenas sem histórico (com histórico, concluir movimentações abertas e marcar `Baixado`) |

### Sprint 3 — Movimentações e Indicadores

| ID | Issue | História | Critérios / Rotas relacionadas |
|---|---|---|---|
| **H8** | [#28](https://github.com/CaioNatividade/rastreador-ti/issues/28) | Registrar empréstimo e devolução | Status atualizado junto na transação; atrasos destacados pela data atual, sem cron (`GET/POST /home/emprestimos`, `POST /home/emprestimos/devolver`) |
| **H10** | [#29](https://github.com/CaioNatividade/rastreador-ti/issues/29) | Abrir e concluir manutenções | Custo e histórico; marcar equipamento como manutenção cria ficha na mesma transação; conclusão devolve para disponível ou dá baixa (`GET/POST /home/manutencoes`, `POST /home/manutencoes/concluir`) |
| **H12** | [#30](https://github.com/CaioNatividade/rastreador-ti/issues/30) | Painel com indicadores | Contagens reais de total, disponíveis, emprestados, manutenção e atrasados (`GET /home`) |

### Sprint 4 — Conta, Cadastros, Relatórios e Perfis

| ID | Issue | História | Critérios / Rotas relacionadas |
|---|---|---|---|
| **H3** | [#31](https://github.com/CaioNatividade/rastreador-ti/issues/31) | Trocar a própria senha | Exige senha atual e encerra as demais sessões (`GET /home/conta`, `POST /home/conta/senha`) |
| **H7** | [#32](https://github.com/CaioNatividade/rastreador-ti/issues/32) | Gerenciar categorias | Criar, editar e excluir categoria apenas sem equipamentos vinculados (`GET /home/categorias`, `POST /home/categorias/salvar`, `POST /home/categorias/excluir`) |
| **H9** | [#33](https://github.com/CaioNatividade/rastreador-ti/issues/33) | Imprimir termo de responsabilidade | Gerado a partir do empréstimo, com impressão/PDF pelo navegador e campos para assinatura manual (`GET /home/emprestimos/termo?id={id}`) |
| **H11** | [#34](https://github.com/CaioNatividade/rastreador-ti/issues/34) | Colaborador ver seus equipamentos | Lista somente os empréstimos e equipamentos ativos do próprio colaborador; rotas administrativas retornam `403` |
| **H13** | [#35](https://github.com/CaioNatividade/rastreador-ti/issues/35) | Exportar inventário em CSV | Respeita os filtros aplicados, além de impressão/PDF pelo navegador (`GET /home/relatorios`, `GET /home/relatorios/csv`) |
| **H14** | [#36](https://github.com/CaioNatividade/rastreador-ti/issues/36) | Gerenciar usuários e perfis | Cadastro, edição, redefinição de senha e desativação; impede remover o próprio acesso administrativo ou deixar o sistema sem administrador (`GET /home/usuarios`, `POST /home/usuarios/salvar`) |

---

## Escopo não incluído na versão acadêmica

Conforme documentado em [`README.md`](../../README.md) e [`docs/ATUALIZACAO_MODULOS.md`](../ATUALIZACAO_MODULOS.md):

- Assinatura eletrônica ou upload de documentos assinados;
- Recuperação de senha por e-mail;
- Notificações automáticas.
