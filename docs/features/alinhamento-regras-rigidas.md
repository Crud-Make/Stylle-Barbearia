# Alinhamento do gate às regras rígidas do CLAUDE.md

**Situação:** rascunho para aprovação. Nada aqui foi implementado.

Em 16/09/2026 o `CLAUDE.md` da raiz passou a exigir CQRS rigoroso, Commands via Jobs em Redis,
idempotência, DLQ, Queries puras com cache protegido por lock, 5 quality gates e Locust. Hoje o gate
(`composer gate`, hooks, CI) impõe outra coisa: `backend/.ai/guidelines/arquitetura.md` diz "nada de
CQRS, repositório ou fila", o `deptrac.yaml` não tem camada para `App\Queries` nem `App\Jobs`, e não há
Redis em lugar nenhum (dev, CI ou produção).

Regra não imposta por máquina é promessa. Esta spec lista o que muda para o gate **barrar** código que
foge do CLAUDE.md. Feature nova (painel, caixa) só nasce depois disto.

## Mapeamento das regras para o código

| Regra do CLAUDE.md | Como fica aqui | Quem barra |
| --- | --- | --- |
| Queries puras, sem efeito colateral, com eager loading e DTO tipado | `App\Queries\<Contexto>\<Nome>Query`: `final`, único método público `handle()`, devolve `App\Data\*Data` (tipos TS gerados) | Deptrac (camada `Query` → Data, Model, Enum, Support) + `tests/Arch/QueriesTest.php` (proíbe `create/update/delete/save/insert/upsert/increment/decrement/DB::statement/dispatch/event/Cache::put` fora do bloco de cache) |
| Commands: Form Request → handler → mutação | Form Request (já obrigatório) → `App\Actions\<Contexto>\<Verbo><Coisa>` é o **Command Handler** (já são `final` + `handle()`, sem HTTP) | já existe (`RotasDeEscritaTest`, `ActionsTest`, `CamadasTest`) |
| Execução assíncrona de comando pesado via Job | `App\Jobs\<Contexto>\<Nome>Job` (`ShouldQueue`), chama a Action; controller responde 202 com o id da operação. Vale para o que é pesado (fechamento de semana, relatório, backup); lançamento de caixa continua síncrono em `DB::transaction()` | Deptrac (camada `Job` → Action, Data, Model, Enum, Exception, Support) + `tests/Arch/JobsTest.php` (todo Job implementa `ShouldQueue`, tem `$tries`, `$backoff` e `uniqueId()`) |
| Chave de idempotência em todo command mutável | Coluna `chave_idempotencia uuid unique` nas tabelas de dinheiro (`atendimentos`, `vendas`, `fiados`, `despesas`, `assinatura_usos`); o front gera o UUID ao abrir o formulário; Form Request exige `uuid` | `tests/Arch/IdempotenciaTest.php`: toda Action em `Caixa/`, `Fiado/`, `Planos/` recebe Data com `chaveIdempotencia`; teste de duplo envio em cada uma |
| DLQ | `failed_jobs` (já existe) + `queue:retry`/`queue:prune-failed` agendados; alerta de job falho no log | teste de Job falho indo para `failed_jobs` |
| Controllers só chamam Query, Command Handler ou Form Request | ruleset `Controller: [Request, Query, Action, Data, Model, Enum, Support, Http]`; `Model` fica só para route model binding | Deptrac + `ControllersTest` (já barra consulta) |
| Cache com `Cache::lock` em chave crítica | `App\Support\CacheComLock::lembrar($chave, $ttl, fn)`; Query que cacheia usa só isso | `QueriesTest` proíbe `Cache::remember` direto |
| Índice em toda consulta de leitura | já é regra do schema; Query nova cita o índice usado no docblock | revisão + `EXPLAIN` no teste da Query quando houver filtro novo |
| Complexidade ciclomática baixa | já: cognitiva ≤ 8/método, ≤ 30/classe (PHPStan) | já existe |
| Cobertura mínima | CLAUDE.md diz 85%; `qualidade.md` diz 90%. **Vale 90%** (o mais rígido) | já existe |
| Deptrac + Pest Arch | já existe; ganha as camadas novas | `composer arch:layers` |
| `docs/architecture.md` com Mermaid de acoplamento | `scripts/mapa_dependencias.py` já reescreve `docs/arquitetura.md`; ganha um bloco Mermaid dos módulos e passa a rodar no `composer ci` (`docs:mapa:check`) | CI |
| Sub-agente `doc-cycle-onboard` audita o diff e atualiza `docs/` | criar `.claude/agents/doc-cycle-onboard.md` (só leitura + escrita em `docs/`) e chamá-lo como último agente de todo workflow de feature | workflow |
| Locust via Docker | `backend/dockerfile.locust` + `scripts/locustfile.py` + serviço `stally-locust` no compose (perfil `carga`); `composer carga` roda 1 min e falha se p95 > 500 ms ou erro > 1% | manual + CI noturno (não no gate de 2 min) |
| Redis para cache, locks e filas | serviço `stally-redis` (`redis:7-alpine`) no `compose.yaml`; `CACHE_STORE=redis`, `QUEUE_CONNECTION=redis`, `SESSION_DRIVER=database`; serviço `redis` no `gate.yml`; worker `queue:work` no compose de produção | CI sobe Redis; `composer gate` falha sem ele |

## Decisões que precisam do seu ok

1. **Cliente Redis.** O PHP daqui não tem a extensão `redis`. Opções: `sudo pacman -S php-redis` (extensão nativa, `REDIS_CLIENT=phpredis`, e a imagem Docker de produção também instala) ou `composer require predis/predis` (dependência nova, puro PHP). Recomendo **php-redis** (é o que o `.env.example` já espera e é mais rápido); no CI, `shivammathur/setup-php` com `extensions: redis`.
2. **Sessão** continua no banco (`SESSION_DRIVER=database`)? Recomendo sim: sessão em Redis sem persistência derruba todo mundo num restart.
3. **Escopo do Job.** Confirmar a regra "síncrono para lançamento de caixa, Job para o que é pesado". A alternativa literal (todo command em Job + 202) faria a atendente esperar o worker para ver o atendimento na lista.
4. **Locust** entra agora (gate 5 do CLAUDE.md) ou quando o caixa existir? Recomendo criar a base agora com um cenário só (`GET /dashboard` autenticado) e crescer por feature.
5. **CLAUDE.md está truncado** no fim ("Utilize `/deep-research"). Completar antes do workflow, porque os agentes leem esse arquivo.

## Ordem de execução (workflow `ultracode`, ≤ 6 agentes, uma etapa por commit)

1. `chore(infra)`: Redis no compose + CI, `.env`, extensão, `CacheComLock` com teste.
2. `chore(arch)`: camadas `Query` e `Job` no `deptrac.yaml`; `QueriesTest`, `JobsTest`, `IdempotenciaTest`; ruleset do Controller; `deptrac debug:unassigned` limpo.
3. `docs(guidelines)`: reescrever `arquitetura.md` (tabela "onde fica cada coisa" ganha Query, Job, chave de idempotência; sai a frase "nada de CQRS"), `qualidade.md` (Locust, DLQ), `validacao.md` (uuid de idempotência no Form Request); `php artisan boost:update`; skill `construindo-feature` ganha os passos de Query/Job.
4. `docs(arquitetura)`: Mermaid de acoplamento no `mapa_dependencias.py`; `docs:mapa:check` no CI; agente `doc-cycle-onboard`.
5. `chore(carga)`: Locust (se aprovado em 4).
6. Revisor adversarial: tenta escrever um controller com consulta, uma Query que grava, um Job sem `uniqueId()`, uma Action de caixa sem chave; cada tentativa tem que quebrar o gate. O que passar vira teste novo.

Guarda: `composer gate` verde em cada commit; nenhum `->skip()`, baseline ou `--min` menor (`ValvulasDeEscapeTest`).

## Fora do escopo

Stripe Cashier, SSE/WebSockets e PWA: o CLAUDE.md os cita, mas nenhuma feature planejada (financeiro → planos → relatórios) precisa deles. Entram quando uma feature exigir, com spec própria. Realtime do painel, por enquanto, é polling do Inertia (ver `painel-do-dia.md`).
