# Documento de Acessibilidade e Testes — Rastreio TI

Diagnóstico de acessibilidade do **Rastreio TI** frente às diretrizes **WCAG 2.1 nível AA**, complementado pelo roteiro e registro dos testes práticos (teclado, responsividade até 320 px, Lighthouse, axe DevTools e leitor de tela) para a disciplina **Projeto e Implementação de Sistemas para Web III** (ADS — UNIVASF).

- **Issue relacionada:** [#17 — Documento de acessibilidade e testes](https://github.com/CaioNatividade/rastreador-ti/issues/17)
- **Status da etapa na Entrega 1:** **Concluída** (atualizado em 23/12/2026)
- **Protótipo no Figma:** [Rastreador TI — Protótipo](https://www.figma.com/design/LnEct3s21tr6HDE43D6jJu/Rastreador-TI?node-id=6-130&t=eYUAFVaObfQmdQJE-1)
- **Histórias diretamente vinculadas:** [#21 — `[S1] H15 Interface responsiva até 320 px`](https://github.com/CaioNatividade/rastreador-ti/issues/21) e [#22 — `[S1] H16 Navegação por teclado e leitor de tela`](https://github.com/CaioNatividade/rastreador-ti/issues/22)
- **Relatório complementar:** [`avaliacao-heuristica.md`](./avaliacao-heuristica.md)
- **Base inicial inspecionada:** [`CaioNatividade/rastreador-ti`](https://github.com/CaioNatividade/rastreador-ti/tree/e97e3a3e61b6b4e2ce496f4741cfd01d901eb052) (commit `e97e3a3`)

> **Nota metodológica:** Os achados da inspeção estática abaixo correspondem ao commit `e97e3a3` e são mantidos como diagnóstico histórico; as correções foram integradas na branch `main` pelo PR #39 (`7791755`). Os resultados relatados pela equipe estão registrados em [Resultados dos testes posteriores](#resultados-dos-testes-posteriores). A etapa de acessibilidade da Entrega 1 é dada como concluída pela equipe em **23/12/2026**; os resultados registrados são amostrais e não equivalem a certificação integral com WCAG.

---

## Práticas positivas observadas na inspeção estática

As observações abaixo identificam práticas nos arquivos examinados; isoladamente, elas não comprovam conformidade integral com os critérios WCAG 2.1.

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

## Problemas identificados na inspeção estática (histórico — commit `e97e3a3`)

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
| **2.1.1 — Teclado (A)** | A exclusão usava `confirm()` nativo; substituído no PR #39 por modal nativo `<dialog>` acessível com foco inicial em *Cancelar*, contenção de foco, fechamento por `Esc` e retorno ao botão de origem. | `equipamentos.php` | Verificar operação completa por teclado e leitor de tela. |

### Princípio 3 — Compreensível

| Critério | Problema encontrado | Onde | Ação recomendada |
|---|---|---|---|
| **3.3.1 — Identificação de erros (A)** | `equipamentos-form.php` exibia alerta genérico (`Revise os campos destacados`) sem listar os campos com erro; outros formulários dependiam só do `flash` no topo. | `equipamentos-form.php`, `conta.php`, `usuarios.php`, `categorias.php`, `emprestimos.php`, `manutencoes.php` | Resumo de erros com links para cada campo inválido, `aria-invalid="true"` e `aria-describedby` (aplicado em `equipamentos-form.php` no PR #39). |
| **3.3.2 — Rótulos ou instruções (A)** | Em `equipamentos-form.php`, o texto de ajuda do `status` ficava entre `<label>` e `<select>` sem `aria-describedby`; faltava legenda para `*`. | `equipamentos-form.php` | Ajuda movida para abaixo do campo, associada por `aria-describedby` e legenda `* Campos obrigatórios.` (PR #39). |

### Princípio 4 — Robusto

| Critério | Problema encontrado | Onde | Ação recomendada |
|---|---|---|---|
| **4.1.2 — Nome, função, valor (A)** | Botões `Excluir` em `equipamentos.php` sem `aria-label` identificando o ativo; `<nav>` da sidebar sem `aria-label` nem `aria-current="page"` no link ativo. | `equipamentos.php`, `components/sidebar.php` | `aria-label="Navegação principal"` e `aria-current="page"` aplicados no PR #39; avaliar `aria-label` específico no botão `Excluir`. |
| **4.1.2 — Nome, função, valor (A)** | Em `login.php`, faltava `<main>` envolvendo o cartão de login. | `login.php` | Tag `<main>` adicionada no PR #39. |

---

## Resultados das ferramentas automatizadas e leitor de tela

| Ferramenta | Tela avaliada | Resultado / Nota | Problemas críticos encontrados | Status |
|---|---|---|---|---|
| **Lighthouse (Acessibilidade)** | Login | 100, conforme relato | Nenhum apontamento crítico relatado | Concluído |
| **Lighthouse (Acessibilidade)** | Dashboard | 93 mobile / 94 desktop, conforme relato | Detalhes da execução não registrados | Concluído (amostral) |
| **Lighthouse (Acessibilidade)** | Listagem e formulário inicial de equipamentos | 100, conforme relato | Nenhum apontamento crítico relatado | Concluído |
| **axe DevTools — WCAG 2.1 AA** | Dashboard e formulário de equipamento com erros | Nenhum problema apontado no reteste | 4 links antes apontados com contraste insuficiente foram corrigidos | Concluído |
| **Narrador do Windows** | Fluxos do roteiro | Relatado pela equipe como funcional | Detalhamento por tela e versão não registrados | Concluído (relatado) |
| **Orca (leitor de tela Linux)** | Fluxo completo (opcional/adicional) | Não registrado separadamente | Coberto pelo teste relatado com Narrador do Windows | Opcional |

---

## Resultados dos testes posteriores

**Ambiente:** aplicação local `127.0.0.1:18087`, banco local de testes e perfil administrador, salvo indicação em contrário. Navegador utilizado: Chrome (versão não informada). Relatório inicial dos testes manuais datado de **22/12/2026**; status da etapa atualizado para concluído em **23/12/2026**.

| Tela / fluxo | Verificação relatada | Resultado |
|---|---|---|
| Equipamentos | Cadastro, edição de marca, filtro sem resultado e limpeza do filtro | Passaram no teste manual de 22/12/2026. |
| Formulário inválido | Resumo e mensagens para nome, número de série e categoria | Passaram no teste manual; os três links foram retestados com sucesso. |
| Formulário | Categoria e data em larguras de 768 px e 320 px; edição e seletor de data | Completos e utilizáveis, conforme reteste relatado. |
| Formulário | Texto de Status truncado em 768 px | Encontrado no reteste; corrigido e confirmado após ajuste de largura. |
| Modal de exclusão | Foco inicial, `Tab`, `Shift+Tab`, `Esc`, Cancelar e retorno ao botão Excluir | Passaram no reteste relatado; exclusão não confirmada e item preservado. |
| Menu móvel | Alternância do menu móvel | Testado e confirmado. |
| Empréstimos | Empréstimo e devolução com colaborador fictício | Confirmado no banco local. |
| Leitor de tela | Fluxos orientados para o Narrador do Windows | Relatado como funcional pela equipe. |

Na primeira análise relatada, o axe apontou três links do resumo de erros e um link do alerta do dashboard com contraste insuficiente; após as correções do PR #39, o reteste WCAG 2.1 AA não os listou e não apresentou problemas nas duas telas (*Best Practices* desativado).

**Observação final:** a etapa de acessibilidade da Entrega 1 foi concluída pela equipe em **23/12/2026**. Para evolução contínua nas próximas sprints (S2–S4), recomenda-se registrar versões de navegador/SO, revisar sistematicamente o perfil colaborador, zoom de 200% e 400%, contraste de bordas/foco e estender o novo padrão visual às demais telas internas (`manutencoes.php`, `categorias.php`, `usuarios.php`, `conta.php`, `relatorios.php` e `termo.php`).
