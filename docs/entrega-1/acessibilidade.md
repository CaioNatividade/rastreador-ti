# Documento de Acessibilidade e Testes — Rastreio TI

Diagnóstico inicial de acessibilidade da versão atual do **Rastreio TI** frente às diretrizes **WCAG 2.1 nível AA**, complementado pelo roteiro de testes práticos (teclado, responsividade até 320 px, Lighthouse, axe DevTools e leitor de tela Orca) para a disciplina **Projeto e Implementação de Sistemas para Web III** (ADS — UNIVASF).

- **Issue relacionada:** [#17 — Documento de acessibilidade e testes](https://github.com/CaioNatividade/rastreador-ti/issues/17)
- **Histórias diretamente vinculadas:** [#21 — `[S1] H15 Interface responsiva até 320 px`](https://github.com/CaioNatividade/rastreador-ti/issues/21) e [#22 — `[S1] H16 Navegação por teclado e leitor de tela`](https://github.com/CaioNatividade/rastreador-ti/issues/22)
- **Relatório complementar:** [`avaliacao-heuristica.md`](./avaliacao-heuristica.md)
- **Base inspecionada:** [`CaioNatividade/rastreador-ti`](https://github.com/CaioNatividade/rastreador-ti/tree/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052) (commit `e97e3a3`)

> **Nota metodológica:** Os achados da inspeção estática abaixo correspondem ao commit `e97e3a3` e são mantidos como diagnóstico histórico; não representam necessariamente o estado atual da interface. Resultados posteriores, relatados pela equipe na implementação em andamento, estão registrados em [Resultados dos testes posteriores](#resultados-dos-testes-posteriores). Eles são amostrais e não comprovam conformidade integral com WCAG.

---

## Práticas positivas observadas na inspeção estática

As observações abaixo identificam práticas nos arquivos examinados; isoladamente, elas não comprovam conformidade integral com os critérios WCAG 2.1. A avaliação depende da análise de todos os contextos aplicáveis e dos testes práticos pendentes.

| Critério relacionado | Onde foi observado | Situação observada |
|---|---|---|
| **3.1.1 — Idioma da página (A)** | `layouts/main.php`, `login.php` | `lang="pt-BR"` definido no `<html>`. |
| **1.4.4 / Viewport** | `layouts/main.php`, `login.php` | `<meta name="viewport" content="width=device-width, initial-scale=1.0">` sem bloqueio de zoom (`user-scalable=no` ausente). |
| **3.3.2 — Rótulos ou instruções (A)** | Views de formulários | Campos de entrada possuem `<label for="...">` associado por `id`. |
| **1.3.5 — Identificar propósito da entrada (AA)** | `login.php`, `conta.php`, `usuarios.php` | Uso de `autocomplete="username"`, `current-password` e `new-password`. |
| **4.1.3 — Mensagens de status (AA)** | `layouts/main.php`, `login.php`, `equipamentos.php`, `equipamentos-form.php` | Alertas principais usam `role="alert"`. |
| **Landmarks básicos** | `layouts/main.php`, `components/sidebar.php` | Uso de `<nav>` e `<main>` nas páginas autenticadas. |
| **Fechar alertas** | `equipamentos.php` | Botão `.btn-close` inclui `aria-label="Fechar"`. |

---

## Problemas identificados na inspeção estática

### Princípio 1 — Perceptível

| Critério | Problema encontrado | Onde | Ação recomendada |
|---|---|---|---|
| **1.3.1 — Informações e relações (A)** | Hierarquia de títulos inconsistente: `login.php` usa `<h3>` sem `<h1>`; `sidebar.php` usa `<h4>` antes do `<h1>`; `home.php` pula de `<h1>` para `<h6>` nos cards KPI. | `login.php`, `sidebar.php`, `home.php` | Trocar o logo da sidebar para `<p>`/`<a>`, garantir um único `<h1>` por tela e manter ordem sequencial (`h1` → `h2` → `h3`). |
| **1.3.1 — Informações e relações (A)** | Ícones decorativos Bootstrap Icons (`<i class="bi ...">`) não usam `aria-hidden="true"`. | Todas as views | Adicionar `aria-hidden="true"` em ícones decorativos acompanhados de texto. |
| **1.3.1 — Informações e relações (A)** | Tabelas não declaram `scope="col"` nos `<th>` nem `<caption>` descritivo (ainda que visualmente oculto com `visually-hidden`). | `home.php`, `equipamentos.php`, `categorias.php`, `usuarios.php`, `relatorios.php` | Adicionar `scope="col"` nos cabeçalhos e `<caption>` (com `.visually-hidden` quando necessário). |
| **1.4.3 — Contraste mínimo (AA)** | Validar contraste real (mínimo 4,5:1 para texto normal e 3:1 para texto grande) em `text-bg-warning`, `text-muted` e links brancos sobre `bg-primary`. | `home.php`, `equipamentos.php`, `sidebar.php` | Medir com Lighthouse/axe e ajustar cores ou texto escuro/claro onde ficar abaixo de 4,5:1. |
| **1.4.10 — Reflow / 320 px (AA)** | `public/css/main.css` mantém `min-width: 260px` no `.sidebar` sem reset para `0` em `@media (max-width: 767px)`; `equipamentos.php` usa cabeçalho `d-flex justify-content-between` sem `flex-wrap`; `login.php` usa `vh-100` em vez de `min-vh-100`. | `public/css/main.css`, `equipamentos.php`, `login.php` | Garantir reflow sem rolagem horizontal da página em 320 px (`min-width: 0`, `flex-wrap gap-2`, `min-vh-100` e menu móvel colapsável). |

### Princípio 2 — Operável

| Critério | Problema encontrado | Onde | Ação recomendada |
|---|---|---|---|
| **2.4.1 — Ignorar blocos (A)** | Não há link *"Pular para o conteúdo principal"* (*skip link*) antes da barra lateral. | `layouts/main.php` | Inserir `<a class="visually-hidden-focusable" href="#conteudo">Pular para o conteúdo principal</a>` e `id="conteudo"` no `<main>`. |
| **2.4.2 — Página com título (A)** | `<title>Rastreador TI</title>` fixo em todas as telas autenticadas. | `layouts/main.php` | Tornar o `<title>` específico para cada página (ex.: `Equipamentos — Rastreio TI`). |
| **2.4.7 — Foco visível (AA)** | `public/css/main.css` estiliza apenas `.nav-link:hover` (fundo branco, texto preto), sem regra explícita para `:focus-visible`. | `public/css/main.css` | Definir `:focus-visible` com alto contraste (ex.: `outline: 3px solid ...; outline-offset: 2px;`) em links, botões e campos. |
| **2.1.1 — Teclado (A), a verificar** | A exclusão usa `confirm()` nativo; sua operação por teclado e com leitor de tela ainda não foi testada. A confirmação não identifica o equipamento e oferece personalização limitada. O uso de `confirm()` por si só não comprova uma falha neste critério. | `equipamentos.php` | Testar confirmação e cancelamento por teclado e leitor de tela; identificar o equipamento na mensagem. Um modal acessível é uma alternativa, com foco inicial apropriado, fechamento por `Esc` e retorno do foco. |

### Princípio 3 — Compreensível

| Critério | Problema encontrado | Onde | Ação recomendada |
|---|---|---|---|
| **3.3.1 — Identificação de erros (A)** | `equipamentos-form.php` exibe alerta genérico (`Revise os campos destacados`) sem listar os campos com erro nem mover foco para o primeiro campo inválido; outros formulários dependem só do `flash` no topo. | `equipamentos-form.php`, `conta.php`, `usuarios.php`, `categorias.php`, `emprestimos.php`, `manutencoes.php` | Adicionar resumo de erros com links para cada campo inválido, `aria-invalid="true"` e `aria-describedby` apontando para o `.invalid-feedback`. |
| **3.3.2 — Rótulos ou instruções (A)** | Em `equipamentos-form.php`, o texto de ajuda do `status` está entre `<label>` e `<select>` sem `aria-describedby`; falta legenda para `*` (campos obrigatórios). | `equipamentos-form.php` | Mover ajuda para abaixo do campo, associar por `aria-describedby` e exibir legenda `* Campos obrigatórios`. |

### Princípio 4 — Robusto

| Critério | Problema encontrado | Onde | Ação recomendada |
|---|---|---|---|
| **4.1.2 — Nome, função, valor (A)** | Botões `Excluir` em `equipamentos.php` não têm `aria-label` identificando o ativo; `<nav>` da sidebar não tem `aria-label` nem `aria-current="page"` no link ativo. | `equipamentos.php`, `components/sidebar.php` | Adicionar `aria-label="Excluir {nome}"`, `aria-label="Navegação principal"` no `<nav>` e `aria-current="page"` no item atual. |
| **4.1.2 — Nome, função, valor (A)** | Em `login.php`, falta `<main>` envolvendo o cartão de login (apenas `<div>`). | `login.php` | Envolver o conteúdo principal do login em `<main>`. |

---

## Roteiro de testes práticos (preencher na execução)

Os itens abaixo abrangem testes completos; verificações pontuais concluídas estão detalhadas na seção de resultados posteriores. Um item permanece pendente quando o relato não confirma toda a sua abrangência.

### 1. Navegação por teclado
- [ ] Em **Login**, percorrer `E-mail` → `Senha` → `Entrar` com `Tab` e submeter com `Enter`.
- [ ] Nas páginas internas, confirmar que o primeiro `Tab` aciona o link **Pular para o conteúdo principal** (após implementação).
- [ ] Confirmar foco visível em todos os links, botões, campos, `<select>`, `<summary>` e modais.
- [ ] Abrir e cancelar a confirmação de exclusão usando apenas teclado; verificar a identificação do equipamento e o retorno de foco. Se houver modal personalizado, testar foco inicial, contenção de foco e fechamento por `Esc`.

### 2. Responsividade e Reflow (320 px)
- [ ] Testar `login`, `dashboard` e `equipamentos` em **320 × 568 px**, **375 × 667 px**, **768 px** e **1280 px**.
- [ ] Confirmar ausência de rolagem horizontal na página (`document.documentElement.scrollWidth <= window.innerWidth`).
- [ ] Testar zoom de **200%** e **400%** no navegador sem corte de texto nem sobreposição.

### 3. Ferramentas automatizadas e leitor de tela

| Ferramenta | Tela avaliada | Resultado / Nota | Problemas críticos encontrados | Status |
|---|---|---|---|---|
| **Lighthouse (Acessibilidade)** | Login | 100, conforme relato | Detalhes da execução não informados | Parcial |
| **Lighthouse (Acessibilidade)** | Dashboard | 93 mobile / 94 desktop, conforme relato | Detalhes da execução não informados | Parcial |
| **Lighthouse (Acessibilidade)** | Listagem e formulário inicial de equipamentos | 100, conforme relato | Detalhes da execução não informados | Parcial |
| **axe DevTools — WCAG 2.1 AA** | Dashboard e formulário de equipamento com erros | Nenhum problema apontado nas duas telas, conforme relato; Best Practices desativado | Quatro links antes apontados não foram listados novamente | Parcial |
| **Narrador do Windows** | Fluxos do roteiro | Usuário relatou que tudo funcionou | Detalhamento por tela e versão não informados | Relatado; documentação detalhada pendente |
| **Orca (leitor de tela)** | Fluxo completo (login → painel → equipamentos → exclusão) | _Pendente_ | _Pendente_ | `[ ]` |

## Resultados dos testes posteriores

**Ambiente:** aplicação local `127.0.0.1:18087`, banco local de testes e perfil administrador, salvo indicação em contrário. O navegador utilizado foi o Chrome; a versão não foi informada. O relatório inicial dos testes manuais identifica a data **22/12/2026**; as datas exatas dos testes de regressão posteriores não foram informadas.

| Tela / fluxo | Verificação relatada | Resultado |
|---|---|---|
| Equipamentos | Cadastro, edição de marca, filtro sem resultado e limpeza do filtro | Passaram no teste manual parcial de 22/12/2026. |
| Formulário inválido | Resumo e mensagens para nome, número de série e categoria | Passaram no teste manual; os três links foram retestados com sucesso. |
| Formulário | Categoria e data em larguras de 768 px e 320 px; edição e seletor de data | Completos e utilizáveis, conforme reteste relatado. |
| Formulário | Texto de Status truncado em 768 px | Encontrado no reteste; após ajuste de largura, o usuário confirmou que funcionou. |
| Modal de exclusão | Foco inicial, `Tab`, `Shift+Tab`, `Esc`, Cancelar e retorno ao botão Excluir | Passaram no reteste relatado; a exclusão não foi confirmada e o equipamento foi preservado. |
| Menu móvel | Menu testado | Relatado como testado; detalhes de largura e sequência não informados. |
| Empréstimos | Empréstimo e devolução com colaborador fictício | Usuário confirmou funcionamento no banco local. |
| Leitor de tela | Fluxos orientados para o Narrador do Windows | Usuário informou que tudo funcionou; resultados específicos por tela, versão do Windows e navegador não foram detalhados. |

Na primeira análise relatada, o axe apontou três links do resumo de erros e um link do alerta do dashboard com contraste insuficiente; após as correções, o reteste WCAG 2.1 AA não os listou e não apresentou problemas nas duas telas. A opção **Best Practices** estava desativada. Os números do Lighthouse acima são do relatório inicial e não equivalem a uma certificação de acessibilidade.

**Pendências:** registrar o detalhamento dos testes com Narrador e versões utilizadas; testar Orca se exigido pela disciplina; verificar sistematicamente perfil colaborador, contraste de bordas e foco, zoom de 200% e 400% e demais larguras/telas do roteiro. Os relatos disponíveis não confirmam uma avaliação abrangente de todas as páginas ou de todos os critérios WCAG.
