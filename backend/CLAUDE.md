<laravel-boost-guidelines>
=== .ai/arquitetura rules ===

# Arquitetura do Stally's Barbearia

Monólito Laravel + Inertia/React para uma barbearia (agenda, caixa, comissões, planos, fiado). Nada de microsserviço, CQRS, repositório ou fila para o que cabe numa requisição.

## Idioma: só PT-BR

- A aplicação inteira é em português do Brasil: telas, títulos, botões, menus, mensagens de validação, toasts, e-mails, páginas de erro e textos de exceção que chegam ao usuário. Nada de texto em inglês visível para quem usa o sistema.
- `APP_LOCALE=pt_BR`. Mensagens de validação vêm de `lang/pt_BR/validation.php` (regra nova usada num Form Request ganha a tradução e o nome do campo em `attributes`); textos do Laravel e do Fortify que aparecem na tela ganham tradução em `lang/pt_BR/` ou `lang/pt_BR.json`.
- Dinheiro e datas no formato brasileiro na tela (`R$ 30,00`, `16/09/2026`).
- Tela nova ou alterada sai em PT-BR; texto em inglês herdado do starter kit é traduzido quando a tela for tocada.

## Onde fica cada coisa

| Precisa de                                        | Vai em                                                                                                   | Gere com                                                            |
| ------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------- |
| Regra de negócio (um caso de uso)                 | `app/Actions/<Contexto>/<Verbo><Coisa>.php`: `final`, único método público `handle()`, testável sem HTTP | `php artisan make:class Actions/<Contexto>/<Nome> --no-interaction` |
| Entrada de rota que escreve                       | `app/Http/Requests/<Área>/<Nome>Request.php`                                                             | `php artisan make:request`                                          |
| Quem pode fazer o quê                             | `app/Policies/<Model>Policy.php`                                                                         | `php artisan make:policy <Model>Policy --model=<Model>`             |
| DTO de entrada da Action e props do front         | `app/Data/<Nome>Data.php` (`spatie/laravel-data`)                                                        | `php artisan make:class Data/<Nome>Data`                            |
| Tabela                                            | `app/Models/<Nome>.php` + factory + migration                                                            | `php artisan make:model <Nome> -mf`                                 |
| Valor fechado (papel, status, forma de pagamento) | `app/Enums/` (backed enum, chaves em TitleCase)                                                          | `php artisan make:enum`                                             |
| Falha de regra de negócio                         | `app/Exceptions/`                                                                                        | `php artisan make:exception`                                        |
| Regra de validação reutilizável                   | `app/Rules/`                                                                                             | `php artisan make:rule`                                             |
| Utilitário puro (dinheiro, datas)                 | `app/Support/`                                                                                           | `php artisan make:class Support/<Nome>`                             |

- Controller fino: recebe o Form Request, chama `$this->authorize()`/Policy, delega à Action com um Data e devolve `Inertia::render()` ou redirect. Sem regra de negócio e sem query montada no controller: filtro, ordenação e eager loading ficam num escopo `#[Scope]` do Model (ex.: `Servico::paraListagem()->get()`, `Cliente::paraListagem($busca)->paginate(25)`). `tests/Arch/ControllersTest.php` barra `::query()`, `where*`, `orderBy*`, `select*`, `join*`, `load*`, `Model::with()` e `DB::` em `app/Http/Controllers`.
- Action não conhece HTTP: nada de `request()`, `redirect()`, `abort()`, `session()`, `Inertia`. Sinalize falha com exceção de `app/Exceptions/`.
- Operação de dinheiro ou que não pode duplicar (fechar atendimento, venda, baixa de fiado, uso de plano) roda em `DB::transaction()` dentro da Action, com `unique`/`check` no banco que barre o duplo envio.

## Camadas (Deptrac, `backend/deptrac.yaml`)

`composer arch:layers` exige 0 violações, sem baseline e sem `skip_violations`. Toda classe de `app/` precisa cair numa camada (`deptrac debug:unassigned`).

- `Controller` → Request, Query, Action, Job, Data, Model, Enum, Support, Http.
- `Request` → Concern, Rule, Data, Model, Enum, Support, Http.
- `Action` → Pagamento, Data, Model, Enum, Exception, Support. **Nunca Http**: é isso que mantém o domínio testável sem requisição.
- `Model` → Data, Enum, Support. `Policy` → Model, Enum, Support. `Data` → Model, Enum, Support.
- `Enum` e `Support` → nada da aplicação.
- `Job` (`App\Jobs`) → Action, Data, Model, Enum, Support: só embrulha uma Action que chama serviço externo (gerar e confirmar o Pix), com tentativas e a `failed_jobs` como DLQ. Quem despacha é o Controller ou o Console.
- `Pagamento` (`App\Pagamentos`) → Data, Enum, Exception, Support: o contrato `GatewayDePagamento` e quem o implementa (`GatewayFalso`; Appmax depois). Action fala com o gateway pelo contrato, ligado no `AppServiceProvider`.
- `Console` → Action, Job, Data, Model, Enum, Support.
- `Provider` liga tudo; `FortifyAction` (`App\Actions\Fortify`) é contrato do starter kit, não caso de uso.

Namespace novo (ex.: `App\Jobs`, `App\Events`) exige decidir a camada e as dependências em `deptrac.yaml` **antes** de criar a classe. Nunca afrouxe o ruleset para uma violação passar: mova o código para a camada certa.

O que o Deptrac não enxerga fica nos testes de arquitetura do Pest em `tests/Arch/`: helpers HTTP globais fora do domínio, `env()` só em `config/`, Action `final` com `handle()`, toda Action com teste que chama `covers()` e tem asserção, `strict_types` e comparação estrita, presets `php`/`security`/`laravel`, e as válvulas de escape do gate (`ValvulasDeEscapeTest`).

## Autorização só no Laravel

- O banco não tem RLS, policies nem papéis por usuário: toda regra de acesso (dono, atendente, barbeiro) é Policy/Gate no Laravel, com teste de acesso negado (403) além do permitido.
- O vínculo login → equipe é `profissionais.user_id` → `users`.
- Nunca confie em dado do front para decidir permissão; derive do usuário autenticado.

=== .ai/banco rules ===

# Banco de dados

## Onde roda o Postgres

- Produção: Postgres 17 em container na VPS, na rede interna do Docker Compose, sem porta pública. O app conecta com o papel `stally_app`. Backup diário (`pg_dump`) fora da VPS.
- Não existe Supabase, RLS nem Data API. Autorização é toda no Laravel (Policies e Form Requests).
- Um schema só: `public`, com domínio e infra do Laravel (`users`, `sessions`, `cache`, `jobs`) juntos. O `search_path` fica em `public` (`config/database.php`); não crie outro schema.
- Dev: `backend/.env` aponta para `stally-pg-dev` (127.0.0.1:54330, dados persistentes). Suba com `composer db:dev:up`; recarregue a planilha com `php artisan migrate:fresh --seed`.

## Trava de escrita

- `AppServiceProvider` + `App\Support\DestinoDoBanco`: `db`, `db:seed`, `db:wipe`, `migrate*`, `schema:dump` e `tinker` só rodam contra um Postgres local (54329 teste ou 54330 dev). Liberação só no próprio comando, para o deploy: `DB_LIBERAR_ESCRITA_REMOTA=true php artisan migrate --force`. Nunca grave essa variável no `.env`.
- `Tests\TestCase::setUpTraits` só aceita o Postgres de teste (54329), e o `phpunit.xml` força `APP_CONFIG_CACHE` para que uma config em cache não troque a conexão.
- As ferramentas `database-schema` e `database-query` do Boost leem o banco do `.env` (dev).

## Postgres local de teste

- Container `stally-pg-test` (`backend/compose.yaml`, `postgres:17`, porta 54329, banco `stally_test`, dados em tmpfs). Suba com `composer db:test:up`, derrube com `composer db:test:down`.
- `phpunit.xml` força (`force="true"`) `DB_CONNECTION=pgsql` e o `DB_URL` desse container: testes nunca tocam o `.env`. Não use SQLite, nem em teste: o comportamento do Postgres (constraints, exclusion, tipos) é parte do que se testa.
- O CI roda o mesmo `postgres:17` como service na porta 54329.

## Migrations do Laravel são a fonte da verdade

- Toda mudança de schema é migration em `backend/database/migrations`, criada com `php artisan make:migration` (ou `make:model -mf`). As regras de `laravel-best-practices/rules/migrations.md` valem integralmente.
- Migration já aplicada em produção é imutável: mudança nova é migration nova. Até o primeiro deploy nenhuma foi aplicada lá.
- Chave primária `uuid` com `default(new Expression('gen_random_uuid()'))` nas tabelas de domínio; FK com `foreignUuid(...)->constrained('<tabela>')` e ação de delete explícita.
- Dinheiro é `decimal(10, 2)` (`numeric` no Postgres), nunca `float`/`double`; no Model, cast `decimal:2`.
- O que o Blueprint não expressa vai em `DB::statement` na mesma migration: `check` (valor ≥ 0, fim > início), exclusion constraint (agenda sem sobreposição), índice parcial, views.
- Índice em toda FK e nas colunas de filtro de agenda e relatório (data, profissional), declarado na migration que cria a tabela. O índice precisa começar pelas colunas da FK e não pode ser parcial; `tests/Feature/Database/SchemaTest.php` confere.
- Enum de coluna casa com `app/Enums`: `tests/Feature/Database/ModelosTest.php` confere tabela, colunas de `$fillable`/casts, FK de cada relação, cast × constraint e estados de factory. Model novo entra sozinho.
- Sem N+1: `with()` nas listagens e nas props montadas para o Inertia.

## Snapshot e mapa de dependências

- `backend/database/schema/estrutura.sql` é o snapshot versionado do schema (detector de drift). Mudou migration: `composer db:schema` (migrate:fresh no Postgres local + `pg_dump`) e versione o diff.
- Em seguida, na raiz: `uv run scripts/mapa_dependencias.py` regenera `docs/arquitetura.md`.
- Não estão no gate (ficaram lentos para o dia a dia). Depois de mudar migration, rode `composer db:schema:check` e `composer docs:mapa:check`. Nunca edite esses arquivos à mão.

=== .ai/frontend rules ===

# Frontend (frontend/)

React 19 + Inertia 3 + Tailwind 4 em `frontend/src`, servido pelo Laravel de `backend/`. Comandos Node rodam em `frontend/` (`npm run check`, `npm run types:check`, `npm run test`); o `composer gate` os chama com `npm --prefix ../frontend`.

## Onde fica cada coisa

| Pasta              | Responsabilidade                                                                  | Pode importar                                        |
| ------------------ | --------------------------------------------------------------------------------- | ---------------------------------------------------- |
| `src/pages/`       | Tela do Inertia: só compõe (Head, título, `<Form>`, componentes). Sem regra.      | components, layouts, hooks, lib, schemas, types, Wayfinder |
| `src/components/`  | Peças visuais reutilizáveis; as de uma área ficam em subpasta (`cadastros/`, `auth/`, `settings/`, `two-factor/`) | components, hooks, lib, types, Wayfinder |
| `src/layouts/`     | Casca das páginas (menu, cabeçalho, breadcrumbs)                                  | components, hooks, lib, types                        |
| `src/hooks/`       | Estado e efeitos (`useX`), sem JSX de tela                                        | hooks, lib, schemas, types, Wayfinder                |
| `src/lib/`         | Funções puras (formatação, cálculo), com teste Vitest ao lado                     | lib, types (React/Inertia só `import type`)          |
| `src/schemas/`     | Zod que espelha o Form Request (veja a guideline de validação)                    | lib, types, zod                                      |
| `src/types/`       | Tipos; `generated.ts` sai do PHP (`composer types:generate`), nunca à mão         | types (React/Inertia só `import type`)               |
| `src/actions`, `src/routes`, `src/wayfinder` | Gerados pelo Wayfinder, fora do git                     | —                                                    |

## Regras travadas pelo linter

Configuradas no oxlint de `frontend/vite.config.ts` e conferidas por `tests/Arch/ValvulasDeEscapeTest.php` (afrouxar é decisão do usuário):

- **Arquivo `.ts`/`.tsx` com no máximo 150 linhas** e **função com no máximo 80** (sem contar linhas em branco e comentários). Testes `*.test.ts` ficam fora. Passou do limite: extraia componente (`src/components/<área>/`), hook (`src/hooks/`) ou função pura (`src/lib/`), nunca junte tudo num arquivo.
- **Imports por camada** (`no-restricted-imports`): página não importa `zod` nem outra página; componente e layout não importam página; hook não importa página, componente nem layout; `lib`, `schemas` e `types` não importam React/Inertia em tempo de execução nem nada de tela.
- Sem `oxlint-disable`/`eslint-disable`, `@ts-ignore` ou `@ts-expect-error`.

## Como quebrar uma tela grande

- Formulário: a página monta o `<Form>` e passa `errors` para componentes de campos (`campos-do-<coisa>.tsx`); blocos dinâmicos (ex.: faixas de comissão) viram componente + hook de estado.
- Lista: a página compõe cabeçalho, busca, tabela e paginação; cada linha da tabela é um componente.
- Nomes de arquivo em kebab-case; componentes novos do domínio com nome em português, como os de `src/components/cadastros/`.
- Textos visíveis sempre em PT-BR (guideline de arquitetura, seção Idioma).

=== .ai/qualidade rules ===

# Qualidade garantida por máquina

O gate do dia a dia é rápido de propósito; cobertura roda no CI e mutation é manual.

## Metas (nunca afrouxar)

| Métrica                        | Meta                                                                | Onde                                                                          |
| ------------------------------ | ------------------------------------------------------------------- | ----------------------------------------------------------------------------- |
| PHPStan (Larastan)             | nível 9                                                             | `phpstan.neon`                                                                |
| Complexidade cognitiva         | ≤ 8 por método, ≤ 30 por classe                                     | `phpstan.neon` (`cognitive_complexity`)                                       |
| Camadas                        | 0 violações, nenhuma classe sem camada                              | `deptrac.yaml`                                                                |
| Cobertura de linhas no domínio | ≥ 90% no total                                                      | `composer test:coverage` (`pest --coverage --min=90 --parallel`)              |
| Cobertura por arquivo          | ≥ 90% em cada arquivo de `app/Actions`, `app/Policies`, `app/Rules` | `composer test:coverage` (`tests/cobertura-por-arquivo.php`)                  |
| Mutation score no domínio      | ≥ 80% (manual)                                                      | `composer test:mutate` (`pest --mutate --everything --covered-only --min=80`) |
| Tamanho no front               | arquivo ≤ 150 linhas, função ≤ 80 (`frontend/src`)                  | oxlint em `frontend/vite.config.ts` (`max-lines`, `max-lines-per-function`)    |

- **Domínio** é o `<source>` do `phpunit.xml`: `app/Actions`, `app/Concerns`, `app/Data`, `app/Enums`, `app/Exceptions`, `app/Http`, `app/Jobs`, `app/Models`, `app/Pagamentos`, `app/Policies`, `app/Rules`, `app/Support`. Fora só os arquivos do starter kit listados lá (`app/Actions/Fortify`, `User`, os controllers/requests/middleware de Settings e os dois `*ValidationRules`). Form Request, controller e regra de validação de feature nova entram na meta sozinhos.
- `--covered-only`: a mutação só muta linhas executadas pelos testes. Sem a flag, atributos (`#[Fillable]`, `#[Table]`) e constantes viram mutantes "uncovered" que nenhum teste consegue matar (a nota cai para ~38% com a suíte atual). O que não é executado fica barrado pela cobertura (≥ 90% no total e por arquivo nas pastas de regra). Consequência prática: lógica em constante de classe não é mutada; prefira o literal dentro do método.
- Proibido: baseline (PHPStan ou Deptrac), `ignoreErrors`, `skip_violations`, `@phpstan-ignore`, `@codeCoverageIgnore`, `@pest-mutate-ignore`, `@ts-ignore`/`@ts-expect-error`, `eslint-disable`/`oxlint-disable`, `->skip()`/`->todo()` em teste, baixar `--min`, tirar diretório do `<source>` ou excluir arquivo novo dele, parâmetro novo no `phpstan.neon` ou no `deptrac.yaml`, `->ignoring()` novo em teste de arquitetura, `--no-verify`. `tests/Arch/ValvulasDeEscapeTest.php` barra tudo isso, menos o `--no-verify` (o CI cobre). Mudar a lista daquele teste é mudar a regra: só com decisão do usuário.
- PHPStan analisa `app/`, `bootstrap/app.php`, `config/`, `database/` e `routes/`. `tests/` fica fora: a API dinâmica do Pest (`arch()->expect()`, `$this` nas closures) daria ~140 erros no nível 9 sem uma extensão do Pest para PHPStan, que não está entre as dependências aprovadas.
- Se a meta parece impossível, o código está errado: quebre o método, extraia uma Action, escreva o teste que falta. Se ainda assim for inviável, pare e pergunte ao usuário.

## Teste primeiro

- Regra de negócio nova começa por um teste Pest que falha (`php artisan make:test --pest <Nome>Test`, `--unit` para lógica sem framework e sem banco).
- Toda Action tem teste em `tests/{Feature,Unit}/Actions/<Contexto>/<Nome>Test.php` que chama `covers(<Action>::class)` (em código, não em comentário) e tem ao menos um `it()`/`test()` com asserção; sem isso `tests/Arch/ActionsTest.php` falha. O `covers()` não muda o alvo do `test:mutate` (ele usa `--everything`); quem garante que o teste exercita a Action é a cobertura por arquivo.
- Toda Policy tem teste do caso negado. Todo Form Request tem teste das mensagens de erro que o Zod espelha.
- Mutante sobrevivente é asserção faltando: reforce o teste, não desligue o mutador.

## Gate

- `composer gate` (dia a dia, ~1-2 min): Pint `--test`, PHPStan, Deptrac, tipos TS gerados em dia, Pest em paralelo no Postgres local (inclui `tests/Arch`), Wayfinder, `vp check`, `tsc`, Vitest.
- `composer ci`: `gate:estatico` + `test:coverage` (a suíte roda uma vez só, com cobertura; PCOV no CI). É o que o GitHub Actions roda (`.github/workflows/gate.yml`, PHP 8.5, `postgres:17`).
- Manuais, fora do gate: `composer test:mutate` (mutation ≥ 80%), `composer db:schema:check` e `composer docs:mapa:check` (snapshot e mapa depois de mudar migration).
- Hooks PostToolUse do Claude Code (`.claude/settings.json`), rodam a cada arquivo editado e devolvem o erro na hora; corrija antes de continuar:
  - `.php`: Pint no arquivo; em `backend/app`, `.claude/hooks/deptrac.sh` (camadas e classe sem camada, ~1 s); em `backend/app/Http/Controllers`, `.claude/hooks/controllers.sh` (`tests/Arch/ControllersTest.php`: controller sem consulta).
  - `.ts`/`.tsx` em `frontend/src`: `.claude/hooks/frontend.sh` (`vp check --fix`: formatação, tamanho de arquivo e de função, imports por camada).
- Não há pre-commit do git: a barreira é o hook do Claude Code, o `composer gate` e o CI. Não existe hook Stop (removido em 16/09/2026 por deixar cada resposta lenta).
- Antes de dar uma tarefa como pronta, rode `composer gate` em `backend/`; mexeu em domínio, rode também `composer test:coverage`. A suíte completa é sua: não peça ao usuário para rodá-la.
- No `test:coverage` e no `test:mutate`, vale o exit code. O JSON do Pest pode dizer `"result":"passed"` (os testes passaram) com a nota abaixo do mínimo; os scripts imprimem `FALHOU` nesse caso.
- Para corrigir uma falha do gate, ative a skill `corrigindo-quality-gate`.

=== .ai/validacao rules ===

# Validação de ponta a ponta

## Servidor: Form Request obrigatório

- Toda rota POST, PUT, PATCH ou DELETE da aplicação recebe uma subclasse de `FormRequest` (`php artisan make:request <Área>/<Nome>Request --no-interaction`). `$request->validate()` inline não conta.
- `tests/Arch/RotasDeEscritaTest.php` percorre as rotas e falha quando um controller `App\` ou closure do projeto não recebe Form Request.
- Regras em array (não string com `|`), reaproveitando `app/Concerns/*ValidationRules` e `app/Rules`. O Form Request é a fonte da verdade da entrada; unicidade e o que depende do banco ficam só nele.
- `authorize()` do Form Request delega à Policy quando a regra é de permissão.

## PHP → TypeScript: Data classes e tipos gerados

- Props que vão para o front saem de Data classes (`spatie/laravel-data`) em `app/Data/`, nunca de Model ou array solto. Props compartilhadas vêm de `SharedPropsData`, que tipa o `sharedPageProps` do Inertia em `frontend/src/types/global.d.ts`.
- `composer types:generate` grava `frontend/src/types/generated.ts` (Data classes + enums de `app/Enums`). É versionado e **nunca editado à mão**; `composer types:generate:check` (no gate) falha se estiver defasado.
- Mudou Data ou Enum: rode `composer types:generate` e versione o resultado. Rotas e actions do front vêm do Wayfinder (`@/actions`, `@/routes`), nunca URL escrita à mão.

## Front: Zod espelha o Form Request

- Schema em `frontend/src/schemas/<área>/<form>.ts`, espelho do Form Request: mesmos campos, mesmas mensagens do Laravel, **nunca mais restritivo** que o servidor.
- Ligue ao `<Form>` do Inertia com `useSchemaValidation(schema)` (`@/hooks/use-schema-validation`): cancela o envio e mostra os erros no mesmo `errors` do servidor.
- Teste do schema ao lado (`<form>.test.ts`, `npm run test`) e teste Pest que fixa as mensagens do servidor, para os dois não divergirem.

=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.5. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Framework and package guidelines that only apply to specific paths (testing, frontend, components) also live there, under `.ai/rules/boost` — this is not just recorded decisions, it is load-bearing guidance you have not seen inline. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.
- Record a rule with `record-rule` only when the user explicitly asks for one. Instructions for the work at hand are not rules, no matter how emphatic: "remove this typo", "use X here" are work to do, not rules to record. Never record a rule on your own initiative, as a byproduct of a change, or to summarize what you just did. When the user does ask, pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Use `record-rule` rather than your native memory or notes tool, because native memory is personal and session-scoped, while only `.ai/rules` is shared with the team and persists in the repo.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== inertia-laravel/core rules ===

# Inertia

- Inertia creates fully client-side rendered SPAs without modern SPA complexity, leveraging existing server-side patterns.
- Components live in `resources/js/Pages` (unless specified in `vite.config.js`). Use `Inertia::render()` for server-side routing instead of Blade views.
- ALWAYS use `search-docs` tool for version-specific Inertia documentation and updated code examples.
- IMPORTANT: Activate `inertia-react-development` when working with Inertia client-side patterns.

# Inertia v3

- Use all Inertia features from v1, v2, and v3. Check the documentation before making changes to ensure the correct approach.
- New v3 features: standalone HTTP requests (`useHttp` hook), optimistic updates with automatic rollback, layout props (`useLayoutProps` hook), instant visits, simplified SSR via `@inertiajs/vite` plugin, custom exception handling for error pages.
- Carried over from v2: deferred props, infinite scroll, merging props, polling, prefetching, once props, flash data.
- When using deferred props, add an empty state with a pulsing or animated skeleton.
- Axios has been removed. Use the built-in XHR client with interceptors, or install Axios separately if needed.
- `Inertia::lazy()` / `LazyProp` has been removed. Use `Inertia::optional()` instead.
- Prop types (`Inertia::optional()`, `Inertia::defer()`, `Inertia::merge()`) work inside nested arrays with dot-notation paths.
- SSR works automatically in Vite dev mode with `@inertiajs/vite` - no separate Node.js server needed during development.
- Event renames: `invalid` is now `httpException`, `exception` is now `networkError`.
- `router.cancel()` replaced by `router.cancelAll()`.
- The `future` configuration namespace has been removed - all v2 future options are now always enabled.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== wayfinder/core rules ===

# Laravel Wayfinder

Use Wayfinder to generate TypeScript functions for Laravel routes. Import from `@/actions/` (controllers) or `@/routes/` (named routes).

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.
- After the affected tests pass, run the complete suite yourself with `composer test` (Pest in parallel against the local test Postgres) and, before finishing, `composer gate`. Never hand the full run to the user: quality here is checked by machine.

=== inertia-react/core rules ===

# Inertia + React

- IMPORTANT: Activate `inertia-react-development` when working with Inertia React client-side patterns.

</laravel-boost-guidelines>
