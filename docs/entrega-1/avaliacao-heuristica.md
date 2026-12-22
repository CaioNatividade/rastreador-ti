# Relatório de Avaliação Heurística — Rastreio TI

Avaliação de usabilidade realizada sobre a versão atual do **Rastreio TI** (implementação de Web II) como insumo para as melhorias de interface da disciplina **Projeto e Implementação de Sistemas para Web III** (ADS — UNIVASF).

- **Issue relacionada:** [#14 — Relatório de avaliação heurística](https://github.com/CaioNatividade/rastreador-ti/issues/14)
- **Repositório avaliado:** [CaioNatividade/rastreador-ti](https://github.com/CaioNatividade/rastreador-ti) (commit base `e97e3a3`)
- **Método:** Inspeção baseada nas **10 Heurísticas de Usabilidade de Jakob Nielsen**
- **Escopo inspecionado:** 15 Views e `public/css/main.css` (listados em [Referências do código analisado](#referências-do-código-analisado)).

> **Nota metodológica:** Esta análise foi feita por inspeção direta do código-fonte das views e estilos atuais. Os testes dinâmicos no navegador (fluxos completos, contraste medido, largura de 320 px, teclado, Lighthouse, axe e Orca) são acompanhados no documento de acessibilidade (Issue [#17](https://github.com/CaioNatividade/rastreador-ti/issues/17)).

---

## Escala de severidade (Nielsen)

| Grau | Classificação | Descrição |
|---|---|---|
| **0** | Não é problema | Não afeta a usabilidade |
| **1** | Cosmético | Pode ser corrigido se houver tempo |
| **2** | Simples (baixo) | Problema de usabilidade de baixa prioridade |
| **3** | Grave (alto) | Importante corrigir — alta prioridade |
| **4** | Catastrófico | Imprescindível corrigir antes de entregar o produto |

---

## Resumo executivo

Foram identificados **34 problemas** distribuídos nas 10 heurísticas de Nielsen:

| Severidade | Quantidade |
|---|---|
| **4 — Catastrófico** | 0 |
| **3 — Grave (alto)** | 4 |
| **2 — Simples (baixo)** | 20 |
| **1 — Cosmético** | 10 |

### Pontos fortes já presentes no sistema atual
- Proteção contra exclusão de categorias em uso (`categorias.php` já desabilita o botão `Excluir` e informa `Categoria em uso`).
- Mensagens contextuais úteis em `manutencoes.php` (explica bloqueio de empréstimo), `termo.php` (esclarece assinatura manual) e `usuarios.php` (informa mínimo de 10 caracteres para senha).
- Uso de `role="alert"` em mensagens de feedback/erro e atributos `autocomplete` adequados em `login.php`, `conta.php` e `usuarios.php`.
- Bloqueio da seleção manual do status `em_uso` em `equipamentos-form.php` com explicação de que é controlado por Empréstimos.

---

## Achados por heurística

### H1 — Visibilidade do status do sistema

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H1.1 | `<title>Rastreador TI</title>` fixo em todas as telas internas; a aba do navegador e leitores de tela não diferenciam qual página está aberta. | `layouts/main.php` | 2 | Tornar o `<title>` dinâmico por tela (ex.: `Equipamentos — Rastreio TI`, `Dashboard — Rastreio TI`). |
| H1.2 | Nenhum item da barra lateral possui destaque de página ativa nem `aria-current="page"`. | `components/sidebar.php` | 2 | Destacar visualmente a rota atual e adicionar `aria-current="page"`. |
| H1.3 | Os totais de *Empréstimos ativos* e *Atrasados* aparecem apenas em texto dentro de um `alert-info` no topo; não há card de `Baixados` nem destaque visual específico para atrasos. | `home.php` | 2 | Transformar *Atrasados* e *Empréstimos ativos* em cards KPI claros (cor de alerta quando `atrasados > 0`) e avaliar exibir `Baixados`. |
| H1.4 | Em `login.php`, alertas de erro e de sessão expirada são exibidos **abaixo** do botão `Entrar`, podendo ficar escondidos atrás do teclado virtual em celulares. | `login.php` | 2 | Posicionar alertas acima do formulário ou logo acima do botão `Entrar`. |
| H1.5 | Formulários não oferecem indicador de envio em andamento (ex.: botão desabilitado/"Salvando...") nem validação instantânea de confirmação de senha. | `conta.php` e demais formulários | 1 | Adicionar estado de carregamento no envio (JS) e comparação imediata entre `senha` e `confirmacao`. |

### H2 — Correspondência entre o sistema e o mundo real

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H2.1 | Jargões técnicos em textos voltados ao usuário final: *"sem precisar acessar o banco de dados"* e *"encerradas na próxima requisição"*. | `conta.php`, `usuarios.php` | 1 | Reescrever em linguagem simples (ex.: *"Você será mantido conectado neste dispositivo; os demais acessos serão desconectados."*). |
| H2.2 | Exibição de marca/modelo ausentes como `- / -`, pouco legível. | `equipamentos.php` | 1 | Padronizar com `—` (ou omitir o separador quando ambos estiverem vazios). |
| H2.3 | Rótulo `Baixado` aparece sem explicação nas listagens/cards (enquanto `manutencoes.php` usa `Baixado (sem recuperação)`). | `equipamentos.php`, `home.php`, `relatorios.php` | 1 | Incluir legenda/tooltip explicando o significado de cada status. |

### H3 — Controle e liberdade do usuário

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H3.1 | A confirmação de exclusão não identifica o equipamento por nome e número de série; o `confirm()` nativo limita a personalização. Sua operação por teclado e leitor de tela precisa ser testada. | `equipamentos.php` | **3** | Identificar o equipamento na confirmação e testar a operação atual. Considerar um modal acessível como alternativa, com aviso da ação, foco inicial em "Cancelar" e retorno de foco. |
| H3.2 | O formulário de busca e filtro não possui botão **Limpar filtros** para retornar rapidamente à lista completa. | `components/filtro-equipamentos.php` | 2 | Adicionar botão/link `Limpar` quando houver `q` ou `status` preenchidos. |
| H3.3 | Formulários internos de devolução e conclusão de manutenção ficam em `<details>`/`<summary>`, sem botão explícito *Cancelar* para recolher/descartar rascunho. | `emprestimos.php`, `manutencoes.php` | 1 | Oferecer botão `Cancelar` que fecha o painel ou redefine o formulário. |

### H4 — Consistência e padrões

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H4.1 | **Nome do sistema divergente:** `README.md` e `termo.php` usam **Rastreio TI**, enquanto `layouts/main.php`, `sidebar.php` e `login.php` usam **Rastreador TI**. | Múltiplos arquivos | 2 | Padronizar a marca como **Rastreio TI** em todas as telas, títulos e documentos. |
| H4.2 | **Versão do Bootstrap divergente:** `login.php` carrega Bootstrap **5.3.3** (sem `integrity`), enquanto `layouts/main.php` carrega Bootstrap **5.3.8** (com `integrity`). | `login.php`, `layouts/main.php` | 2 | Unificar versão do Bootstrap com SRI em todas as páginas (ou compartilhar um `<head>` comum). |
| H4.3 | **Padrão de tabelas inconsistente:** `home.php` e `equipamentos.php` usam `.card` + `<thead class="table-dark">` + `.table-hover`; já `categorias.php`, `usuarios.php` e `relatorios.php` usam `.table-striped bg-white` sem `.card` nem cabeçalho escuro. | Views de listagem | 2 | Criar padrão visual único de tabela (mesmo container, cabeçalho e espaçamento). |
| H4.4 | **Hierarquia de cabeçalhos quebrada:** `login.php` usa `<h3>` sem `<h1>`; `sidebar.php` usa `<h4>` antes do `<h1>` principal; `home.php` pula de `<h1>` para `<h6>` nos KPIs. | `login.php`, `sidebar.php`, `home.php` | 2 | Usar `<p>`/`<a>` para o logo na sidebar, `<h1>` único em cada página e sequência lógica (`h1` → `h2` → `h3`). |
| H4.5 | **Padrão de dados/badges divergente:** `relatorios.php` e `usuarios.php` exibem status/situação em texto simples, enquanto `home.php` e `equipamentos.php` usam badges coloridos; `equipamentos.php` usa `-` para vazios e `relatorios.php` usa `—`. | `relatorios.php`, `usuarios.php`, `equipamentos.php` | 1 | Reutilizar helper/componente de badges de status e padronizar `—` para valores vazios. |

### H5 — Prevenção de erros

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H5.1 | Botão **Excluir** permanece habilitado para equipamentos com histórico ou em uso/manutenção; o usuário só descobre o impedimento após confirmar a exclusão e receber erro do servidor (diferente de `categorias.php`, que já desabilita o botão). | `equipamentos.php` | **3** | Desabilitar ou substituir por ação informativa (*Dar baixa* / *Ver histórico*) quando o equipamento não puder ser excluído. |
| H5.2 | Concluir manutenção com destino **`Baixado (sem recuperação)`** não solicita confirmação, apesar de ser uma operação crítica. | `manutencoes.php` | **3** | Exibir confirmação explícita (modal ou aviso destacado) antes de concluir com baixa. |
| H5.3 | Alterar um usuário para `Desativado` ou remover perfil `Administrador` não exibe aviso/confirmação prévia. | `usuarios.php` | 2 | Exibir alerta de confirmação quando perfil ou situação forem alterados. |
| H5.4 | Botão `Excluir` em `equipamentos.php` não possui `aria-label` identificando o equipamento (diferente do botão `Editar`). | `equipamentos.php` | 2 | Adicionar `aria-label="Excluir {nome}"` em cada linha. |
| H5.5 | Formulários com campos obrigatórios marcados com `*` não trazem legenda explicando `* Campos obrigatórios`, e `novalidate` em `equipamentos-form.php` impede aviso imediato antes do envio. | `equipamentos-form.php` | 1 | Exibir legenda `* Campos obrigatórios` e validar/alertar campos obrigatórios no cliente como complemento à validação no servidor. |

### H6 — Reconhecer em vez de lembrar

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H6.1 | Ao clicar em `Editar` em `categorias.php` ou `usuarios.php`, o formulário reutilizado no topo mantém visual semelhante ao de criação e botão genérico (`Salvar categoria` / `Salvar usuário`). | `categorias.php`, `usuarios.php` | 2 | Destacar visualmente o modo de edição (borda/selo, nome do registro no título e botão `Salvar alterações`). |
| H6.2 | Campo de busca em `filtro-equipamentos.php` não traz `placeholder` com exemplo de pesquisa. | `components/filtro-equipamentos.php` | 1 | Adicionar `placeholder="Ex.: Notebook Dell, SN-123 ou Periféricos"`. |
| H6.3 | Em `equipamentos-form.php`, o texto de ajuda sobre `status` fica **entre** o `<label>` e o `<select>` sem `aria-describedby`. | `equipamentos-form.php` | 1 | Mover o texto para abaixo do `<select>` como `.form-text` e associá-lo via `aria-describedby`. |

### H7 — Flexibilidade e eficiência de uso

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H7.1 | **Navegação móvel sem menu colapsável:** abaixo de `767px`, todos os 8 links do admin ficam expostos no topo (ocupando grande área antes do conteúdo), e `min-width: 260px` não é redefinido no `@media`. | `components/sidebar.php`, `public/css/main.css` | **3** | Implementar menu colapsável/drawer (botão hambúrguer acessível com `aria-expanded`) e redefinir `min-width: 0` no mobile. |
| H7.2 | Os cards KPI do dashboard (`Disponíveis`, `Em uso`, `Em manutenção`) não são clicáveis para filtrar o inventário diretamente. | `home.php` | 2 | Transformar cada KPI em link direto para `/home/equipamentos?status=...`. |
| H7.3 | Listagens não oferecem ordenação por coluna nem paginação (impacta eficiência quando o inventário crescer). | `equipamentos.php`, `relatorios.php` | 2 | Planejar paginação e ordenação para as próximas sprints. |

### H8 — Estética e design minimalista

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H8.1 | Cabeçalho de `equipamentos.php` (`d-flex justify-content-between`) sem `flex-wrap` pode espremer título e botão `Novo equipamento` em 320 px. | `equipamentos.php` | 2 | Adicionar `flex-wrap gap-2` para empilhar bem em telas estreitas. |
| H8.2 | Itens da sidebar usam `fs-4` (muito grandes, competindo visualmente com o `<h1>` da tela) e classe `text-dark` redundante junto a `bg-primary`. | `components/sidebar.php` | 2 | Reduzir tamanho dos links da sidebar (`fs-6`/`1rem`) e limpar classes conflitantes. |
| H8.3 | Tela de login usa `vh-100` em vez de `min-vh-100`, podendo cortar o card em telas baixas ou com teclado móvel aberto; e `home.php` exibe `alert-info` antes do próprio título `Dashboard`. | `login.php`, `home.php` | 2 | Usar `min-vh-100 p-3` no login e posicionar o `<h1>Dashboard</h1>` antes do resumo informativo. |

### H9 — Ajudar os usuários a reconhecer, diagnosticar e recuperar erros

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H9.1 | Mensagem `"Nenhum equipamento cadastrado."` aparece mesmo quando o usuário aplicou um filtro sem resultados (enquanto `relatorios.php` diz `"Nenhum equipamento encontrado."`). | `equipamentos.php` | 2 | Diferenciar estado vazio real vs. busca sem resultados e oferecer CTA (`Limpar filtros` ou `Novo equipamento`). |
| H9.2 | O alerta geral em `equipamentos-form.php` diz apenas `"Revise os campos destacados antes de salvar."`, sem resumir os erros nem focar o primeiro campo inválido. | `equipamentos-form.php` | 2 | Adicionar lista de links para os campos com erro e mover foco para o resumo/primeiro erro. |
| H9.3 | Apenas `equipamentos-form.php` exibe erro por campo (`.is-invalid`); demais formulários dependem de alerta genérico (`flash`) no topo. | `conta.php`, `usuarios.php`, `categorias.php`, `emprestimos.php`, `manutencoes.php` | 2 | Padronizar validação inline por campo em todos os formulários. |

### H10 — Ajuda e documentação

| ID | Problema encontrado | Onde | Sev. | Recomendação |
|---|---|---|---|---|
| H10.1 | Falta ajuda contextual na listagem explicando quando um equipamento pode ser excluído vs. quando deve ser marcado como `Baixado`, além da regra de cálculo de atraso de empréstimos. | `equipamentos.php`, `emprestimos.php` | 1 | Incluir dicas curtas junto aos controles/legendas. |

---

## Observações transversais de acessibilidade (conexão com H15/H16 e Issue #17)

1. **`layouts/main.php`:** adicionar link *"Pular para o conteúdo principal"* (*skip link*) apontando para `<main id="conteudo">`.
2. **`public/css/main.css`:** definir estilo explícito de `:focus-visible` (hoje há apenas `.nav-link:hover`).
3. **Alvos de toque e contraste:** validar em navegador real (320 px, Lighthouse e axe) o contraste de `text-bg-warning`, `text-muted` e links em fundo `bg-primary`.
4. **Teclado e leitores de tela:** testar navegação completa com `Tab`/`Shift+Tab`/`Enter`/`Esc` e leitura com **Orca**.

---

## Priorização recomendada para Web III

| Prioridade | Ações | Histórias / Issues |
|---|---|---|
| **Imediata (Entrega 1 / S1)** | Menu móvel colapsável e layout até 320 px (`H7.1`, `H8.1`, `H8.3`); skip link e foco visível; padronizar marca **Rastreio TI** (`H4.1`), `<title>` dinâmico (`H1.1`) e item ativo na sidebar (`H1.2`). | `#15`, `#16`, `#17`, `#21` (H15), `#22` (H16) |
| **Alta (S2)** | Confirmação de exclusão com identificação do equipamento e operação acessível (`H3.1`), bloqueio/alternativa para excluir equipamento com histórico (`H5.1`), `Limpar filtros` (`H3.2`), estado vazio diferenciado (`H9.1`), resumo de erros (`H9.2`) e unificação do Bootstrap (`H4.2`). | `#23`–`#27` (H1, H2, H4, H5, H6) |
| **Média (S3–S4)** | Cards KPI clicáveis e destaque de atrasos (`H1.3`, `H7.2`), confirmação para dar baixa em manutenção (`H5.2`), padronização de tabelas/badges (`H4.3`, `H4.5`), modo de edição destacado (`H6.1`) e linguagem mais simples (`H2.1`). | `#28`–`#36` (H3, H7–H14) |

---

## Referências do código analisado

Arquivos inspecionados na base [`CaioNatividade/rastreador-ti`](https://github.com/CaioNatividade/rastreador-ti/tree/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052) (commit `e97e3a3`):

- [`app/Views/layouts/main.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/layouts/main.php)
- [`app/Views/components/sidebar.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/components/sidebar.php)
- [`app/Views/components/filtro-equipamentos.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/components/filtro-equipamentos.php)
- [`app/Views/login.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/login.php)
- [`app/Views/home.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/home.php)
- [`app/Views/equipamentos.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/equipamentos.php)
- [`app/Views/equipamentos-form.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/equipamentos-form.php)
- [`app/Views/emprestimos.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/emprestimos.php)
- [`app/Views/manutencoes.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/manutencoes.php)
- [`app/Views/categorias.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/categorias.php)
- [`app/Views/usuarios.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/usuarios.php)
- [`app/Views/conta.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/conta.php)
- [`app/Views/relatorios.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/relatorios.php)
- [`app/Views/termo.php`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/app/Views/termo.php)
- [`public/css/main.css`](https://github.com/CaioNatividade/rastreador-ti/blob/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052/public/css/main.css)
