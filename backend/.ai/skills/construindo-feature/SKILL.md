---
name: construindo-feature
description: "Fluxo ponta a ponta de uma feature de negócio do Stally's Barbearia (agenda, atendimentos, caixa, comissões, planos, fiado, despesas, relatórios): da especificação em docs/negocio.md ao composer gate verde, passando por teste Pest falhando, migration/Model, Action, Policy, Form Request, Controller, Data com tipos TS gerados e página Inertia com Zod. Use quando o pedido for criar ou mudar uma funcionalidade que atravessa banco, backend e tela, ou quando não souber em que ordem e com que comando make: criar cada peça. Não use para ajuste só visual, só de texto ou para corrigir uma falha isolada do gate (use corrigindo-quality-gate)."
---

# Construindo uma feature de negócio

Siga as etapas na ordem. Cada uma diz o que criar, com que comando e que ferramenta do Boost usar. Comandos PHP rodam em `backend/`; comandos Node em `frontend/` (ou pelo `composer gate`, que chama `npm --prefix ../frontend`). As regras de fundo estão nas guidelines `arquitetura`, `banco`, `qualidade` e `validacao` do `CLAUDE.md`.

Exemplo usado abaixo: **fechar atendimento no caixa** (contexto `Caixa`, Action `FecharAtendimento`, Model `Atendimento`).

## 0. Preparar

- `application-info` do Boost para confirmar versões (Laravel 13, Pest 4, Inertia 3, React 19, Tailwind 4).
- `composer db:test:up` para o Postgres local de teste (porta 54329).
- Ative as skills da etapa: `laravel-best-practices` (backend), `testing-best-practices` (testes), `inertia-react-development` + `wayfinder-development` (tela), `tailwindcss-development` (estilo), `fortify-development` (se tocar autenticação).

## 1. Especificar em `docs/negocio.md`

- Leia as seções 6 (Decisões) e 8 (Perguntas em aberto). Regra nova ou decisão que muda vai para lá **antes** do código, em PT-BR, com exemplo numérico quando houver cálculo (comissão escalonada, validade de plano, bônus, fiado).
- Pergunta em aberto que bloqueia a regra: pare e pergunte ao usuário. Não invente regra de negócio.
- Escreva os critérios de aceite como frases que viram nomes de teste (`it('closes the appointment and records the tip')`).

## 2. Teste Pest que falha

- `search-docs` (packages `pestphp/pest`, `laravel/framework`) para a API de teste que precisar.
- Action: `php artisan make:test --pest Actions/Caixa/FecharAtendimentoTest --no-interaction` (`--unit` se não usa banco nem framework). O arquivo precisa de `covers(FecharAtendimento::class);` em código e de um `it()` com `expect()`, senão `tests/Arch/ActionsTest.php` falha; o `composer test:coverage` ainda exige ≥ 90% das linhas da Action.
- HTTP: `php artisan make:test --pest Caixa/FecharAtendimentoControllerTest --no-interaction` cobrindo sucesso, 422 do Form Request (com as mensagens) e 403 da Policy.
- Rode e **veja falhar pelo motivo certo**: `php artisan test --compact --filter=FecharAtendimento`.

## 3. Migration e Model

- Antes: `database-schema` do Boost (read-only, banco de dev do `.env`) para ver tabelas e FKs existentes. O schema de referência versionado é `database/schema/estrutura.sql`.
- Tabela nova: `php artisan make:model Atendimento -mf --no-interaction`. Mudança em tabela existente: `php artisan make:migration add_<coluna>_to_<tabela>_table --no-interaction` (migration já aplicada é imutável).
- Na migration: PK `uuid` com `gen_random_uuid()`, `foreignUuid()->constrained('<tabela>')` com ação de delete explícita, dinheiro em `decimal(10, 2)`, índices de FK e de filtro, e `DB::statement` para `check`/exclusion/índice parcial.
- No Model: `$fillable`, `casts()` (`decimal:2`, enums de `app/Enums`, datas), relações tipadas com PHPDoc de generics, `@property` para o PHPStan nível 9. Factory com estados que persistem.
- Enum novo: `php artisan make:enum Enums/<Nome> --no-interaction` (backed, chaves TitleCase, valores iguais aos da constraint).
- Snapshot e mapa: `composer db:schema` e, na raiz, `uv run scripts/mapa_dependencias.py`. Rode `php artisan test --compact tests/Feature/Database` (`ModelosTest` confere migration × Model).

## 4. Action

- `php artisan make:class Actions/Caixa/FecharAtendimento --no-interaction`, depois torne `final` com um único `public function handle(<Nome>Data $dados): <Retorno>`.
- Dependências pelo construtor (property promotion). Nada de HTTP. Falha de regra → exceção em `app/Exceptions/` (`php artisan make:exception <Nome>Exception --no-interaction`).
- Dinheiro ou operação que não pode duplicar: `DB::transaction()` + constraint no banco.
- Métodos pequenos: complexidade cognitiva ≤ 8. Se passar, extraia método privado ou outra Action.
- Rode o teste da etapa 2 até passar.

## 5. Policy

- `php artisan make:policy AtendimentoPolicy --model=Atendimento --no-interaction`. Regra por papel (`App\Enums\Papel`) a partir de `$user` → `profissionais.user_id`. Nada de RLS: a autorização é só aqui.
- `search-docs` (`laravel/framework`: `policies`, `authorization`) se precisar de auto-discovery ou `before()`.
- Teste do permitido e do negado.

## 6. Form Request

- `php artisan make:request Caixa/FecharAtendimentoRequest --no-interaction`. Regras em array; reaproveite `app/Concerns` e `app/Rules`. `authorize()` delega à Policy.
- Converta a entrada validada num Data (`FecharAtendimentoData::from($this->validated())`) para a Action.

## 7. Controller e rota

- `php artisan make:controller Caixa/AtendimentoController --no-interaction`. Método recebe o Form Request, chama `$this->authorize()` se o Request não o fizer, delega à Action e responde com redirect/`Inertia::render()` + flash.
- Rota nomeada em `routes/web.php` (ou arquivo de área), com middleware `auth`/`verified`. Confira com `php artisan route:list --path=<prefixo>`.
- `tests/Arch/RotasDeEscritaTest.php` falha se a rota de escrita não receber Form Request.

## 8. Data e tipos TypeScript

- Props para a tela: `php artisan make:class Data/<Nome>Data --no-interaction`, estendendo `Spatie\LaravelData\Data`, `final`, com `#[MapName(SnakeCaseMapper::class)]` se as chaves seguem as colunas. Nunca mande Model cru para o front.
- `composer types:generate` → `frontend/src/types/generated.ts` (não edite à mão). Importe os tipos gerados na página.
- `php artisan wayfinder:generate --with-form` para as funções de rota em `@/actions` e `@/routes`.

## 9. Página Inertia com Zod

- `search-docs` (`@inertiajs/react`, `inertiajs/inertia-laravel`: `form component`, `validation`) antes de montar o formulário.
- Página em `frontend/src/pages/<área>/<nome>.tsx`, reaproveitando componentes de `frontend/src/components` e o layout existente.
- Schema em `frontend/src/schemas/<área>/<form>.ts`: espelho do Form Request, mesmas mensagens do Laravel, nunca mais restritivo. Teste ao lado em `<form>.test.ts`.
- `<Form {...AtendimentoController.store.form()} {...useSchemaValidation(schema)}>`.
- Veja no navegador: `get-absolute-url` para a URL e `browser-logs` para erros do console. Exceção do backend: `last-error` e `read-log-entries` antes de chutar correção.

## 10. Gate verde

- `vendor/bin/pint --dirty --format agent`.
- `composer gate` em `backend/` (~1-2 min). Mexeu em domínio: `composer test:coverage` (≥ 90%). `composer test:mutate` é opcional, para Actions com regra de cálculo.
- Falhou? Ative `corrigindo-quality-gate`. Nunca afrouxe meta, nunca crie baseline.
- Feature pronta = critérios de aceite da etapa 1 cobertos por teste e gate verde.
