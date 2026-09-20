# Painel do dia

**Situação:** spec e desenho **aprovados pelo usuário em 16/09/2026** (prancha "sistema atual"). Depende de `alinhamento-regras-rigidas.md`. Branch `feature/painel-do-dia`.

**Desenho aprovado:** canvas https://claude.ai/artifact/Urvpwwd7LpRptqXKY5wcGZ; o markup de referência (valores exatos de tokens, espaçamentos e textos) está em `docs/features/painel-do-dia/` (`desktop.html`, `celular.html`, `estado-vazio.html`). A tela reaproveita o shell atual (sidebar, cabeçalho, cartões e tabela dos cadastros); a alternativa "premium da logo" foi descartada.

## Objetivo

Tela inicial do sistema (rota `dashboard`, já existente com placeholder do starter kit). Mostra, para o
dia escolhido (padrão hoje): quantos cortes já foram feitos, quanto entrou, o que foi vendido e como
cada barbeiro e a barbearia estão contra a meta. É só leitura: um **Query** (`App\Queries\Painel\ResumoDoDiaQuery`)
devolvendo um `ResumoDoDiaData`. Nenhum Command nesta feature.

## Fontes

- `docs/negocio.md` §1 e §6: metas por barbeiro (Eduardo 30/mês, Neto 12/mês) e da barbearia (300/mês); papéis; "atendentes não veem o financeiro consolidado (a confirmar)".
- Planilha, aba do barbeiro: "uma fórmula soma o dia e a semana, e outra conta os atendimentos da semana contra a meta" (§3 item 2).
- Schema: `metas (profissional_id null = barbearia, periodo semanal|mensal, atendimentos)`, `atendimentos`, `vendas`, índices `atendimentos_data_idx`, `atendimentos_profissional_data_idx`, `vendas_data_idx`, `vendas_vendedor_data_idx`.

## Decisões desta spec (para você aprovar)

- **D1. Meta diária não existe na planilha.** O painel mostra a meta do período de cada um (semana ou mês, conforme `metas.periodo`) e deriva a **"meta de hoje"** = teto(faltam ÷ dias úteis restantes no período, contando hoje). Rótulo na tela: "para bater a meta: N hoje". Dias úteis = dias em que o profissional tem `horarios_trabalho`; sem horário cadastrado, segunda a sábado.
- **D2. "Cabelos cortados" = atendimentos fechados** (`count(atendimentos)`), como a planilha conta. Não conta serviços dentro do atendimento.
- **D3. Sem dado ainda.** O caixa (que grava atendimentos) é a próxima feature. Para a tela não nascer vazia: `DemonstracaoSeeder` (só dev, com factories, 30 dias de atendimentos e vendas) e estado vazio desenhado ("Nenhum atendimento hoje. Feche o primeiro no caixa.").
- **D4. Quem vê o quê** (Policy `PainelPolicy`, derivada do `Papel` do profissional ligado ao usuário):
  - **Dono:** tudo.
  - **Atendente:** contagens, lista do dia e metas; **sem** valores em R$ (faturamento, vendas em R$, caixinha). Segue o "a confirmar" do negocio.md como padrão conservador.
  - **Barbeiro:** só o próprio cartão, a própria lista e a meta da barbearia em contagem; sem R$ dos outros.
  - Usuário sem profissional vinculado: 403.
- **D5. Cache.** Chave `painel:{data}:{papel}:{profissional_id}` por 30 s em Redis, via `CacheComLock` (regra do CLAUDE.md de lock ao reidratar). Invalidada por evento `AtendimentoFechado`/`VendaRegistrada` quando o caixa existir.
- **D6. Atualização.** Polling do Inertia a cada 60 s na página (`usePoll`) só enquanto a aba está visível. SSE/WebSocket ficam fora até haver tarefa longa que justifique.

## Critérios de aceite

Cada critério vira ao menos um teste Pest (feature/unit) ou Vitest antes da implementação.

### Consulta

- **PD-01** `ResumoDoDiaQuery::handle(DataDoPainel $entrada)` devolve `ResumoDoDiaData` com: `data`, `barbearia` (atendimentos hoje, faturamento em centavos, vendas hoje qtd e centavos, caixinha centavos, progresso da meta), `barbeiros[]` (id, nome, atendimentos hoje, progresso da meta, produtos vendidos hoje, faturamento hoje centavos) e `atendimentos[]` (hora, cliente ou "sem cadastro", barbeiro, valor centavos, forma de pagamento). Dinheiro sempre `int` em centavos.
- **PD-02** Só entram atendimentos com `data` igual ao dia pedido; venda idem. Teste com registro no dia anterior e no seguinte.
- **PD-03** `progresso` = `{periodo, inicio, fim, meta, realizados, faltam, metaDeHoje, diasUteisRestantes}`. Período semanal começa na segunda; mensal no dia 1. Realizados contam do início do período até o dia pedido, inclusive.
- **PD-04** Barbeiro sem meta cadastrada: `progresso` nulo, cartão mostra "sem meta". Barbearia sem meta: idem.
- **PD-05** `metaDeHoje` = teto(faltam ÷ dias úteis restantes); zero quando a meta já foi batida; `diasUteisRestantes` nunca é zero no cálculo (último dia útil ⇒ 1).
- **PD-06** Só profissionais **ativos** que atendem aparecem em `barbeiros[]` (papel `barbeiro` ou `faz_atendimento`, como o dono que corta); ordem alfabética.
- **PD-07** A Query faz no máximo 4 consultas SQL para qualquer volume (agregados por `group by`, sem N+1). Teste com `expectsDatabaseQueryCount`/`DB::listen`.
- **PD-08** A Query não grava nada (`assertDatabaseCount` inalterado) e não dispara evento.
- **PD-09** Resultado vem do cache por 30 s; duas chamadas seguidas fazem uma ida ao banco (`Cache::spy`).

### Autorização e rota

- **PD-10** `GET /dashboard?data=2026-09-16` responde 200 com a página `painel/index` e as props tipadas; `data` inválida ou ausente cai em hoje (fuso `America/Sao_Paulo`).
- **PD-11** Dono recebe `barbearia` completo e todos os `barbeiros`.
- **PD-12** Atendente recebe `barbearia` e `barbeiros` **sem** os campos em centavos (omitidos, não zerados), e a lista sem `valor`.
- **PD-13** Barbeiro recebe `barbeiros` só com ele mesmo, lista só dele, `barbearia` só com contagem e progresso.
- **PD-14** Usuário autenticado sem profissional vinculado recebe 403. Não autenticado, redirect para login.
- **PD-15** Controller tem um método (`__invoke`), chama `authorize`, a Query e `Inertia::render`. Sem consulta, sem regra.
- **PD-23** `PUT /metas/{profissional?}` salva a meta de cortes: com profissional, a dele; sem, a da barbearia. Número de 1 a 999 e período (`semanal` ou `mensal`) validados no Form Request. Só o dono (MetaPolicy); barbeiro e atendente recebem 403, e a prop `podeEditarMeta` diz à tela se o lápis aparece.
- **PD-24** Cada um tem **uma** meta: trocar o período apaga a do período antigo. Salvar a mesma meta duas vezes dá o mesmo resultado.
- **PD-25** Meta salva invalida o painel em cache (`PainelEmCache`): a próxima abertura já mostra o número novo, sem esperar os 30 s do PD-09.

### Gráficos

- **PD-26** `GraficosDoPainelQuery` devolve `porDia[]` (14 dias, do mais antigo ao dia pedido, dia parado zerado), `formasDePagamento[]` (do dia, da que mais rendeu para a que menos; corte de combo entra como `combo` com valor zero) e `horarios[]` (dia da semana ISO × faixa de 2 h, últimos 30 dias; atendimento sem hora fica de fora).
- **PD-27** Três consultas agregadas para qualquer volume, nada gravado, resultado em cache como o resumo.
- **PD-28** Dono vê os valores em R$; atendente recebe os mesmos gráficos **sem** os campos em centavos (omitidos, não zerados); barbeiro vê só os próprios cortes.
- **PD-30** `progresso.metaPorDia` = teto(meta ÷ dias úteis do período **inteiro**) — a régua fixa do ritmo combinado, diferente de `metaDeHoje`, que muda com o que ainda falta. É ela que decide a cor de um dia passado.
- **PD-31** Cor por desempenho, não por enfeite: dia que bateu `metaPorDia` fica **verde**, dia abaixo fica **vermelho**, dia sem movimento fica **cinza** (é dia fechado, não fracasso). Sem meta cadastrada, as barras voltam ao azul. Como verde e vermelho somem no daltonismo, todo gráfico que os usa mostra o número na barra e a legenda diz a régua.
- **PD-29** Na tela, quatro gráficos: cortes por dia (hoje destacado), como pagaram hoje (barra repartida + lista com nome e número), cortes por barbeiro (barra com a marca da meta, todos na mesma régua) e horários mais cheios (mapa de calor). Cada um tem estado vazio próprio; cor nunca carrega sentido sozinha.

### Tela (só depois do desenho aprovado)

- **PD-16** Página `frontend/src/pages/painel/index.tsx` ≤ 150 linhas, composta por `components/painel/`: `seletor-de-data`, `cartao-de-indicador`, `progresso-da-meta`, `cartao-do-barbeiro`, `lista-do-dia`, `estado-vazio`. Cada componente ≤ 80 linhas de função.
- **PD-17** Formatação em `lib/formatacao.ts`: `dinheiro(centavos)` → `R$ 1.234,56`; `dataCurta(iso)` → `16/09/2026`; `hora(hh:mm:ss)` → `14:30`. Vitest para cada.
- **PD-18** Query string `?data=` validada com Zod em `schemas/painel.ts` (único uso de Zod: query string).
- **PD-19** Estado vazio (nenhum atendimento no dia) e estado "sem meta" desenhados; sem placeholder cinza.
- **PD-20** Polling a cada 60 s, pausado com a aba oculta; seletor de data navega com `router.get` preservando scroll.
- **PD-21** Tudo em PT-BR; título "Painel"; breadcrumb mantido.

### Carga

- **PD-22** Cenário Locust `painel_do_dia`: 20 usuários, 1 min, `GET /dashboard` autenticado como dono; p95 < 500 ms com o `DemonstracaoSeeder`.

## Perguntas ao Luan (para `docs/negocio.md` §8)

- Atendente pode ver o faturamento do dia? (padrão desta spec: não)
- Barbeiro pode ver a contagem dos colegas? (padrão: só a própria e o total da barbearia)
- A meta é sobre a semana da planilha ou sobre o mês? (o cadastro suporta os dois; padrão da carga: mensal)

## Fora do escopo

Fechar atendimento e registrar venda (feature "caixa do dia"), comissão em R$ no painel (feature "comissões"), gráficos de histórico (feature "relatórios"), agenda do dia (feature "agenda").
