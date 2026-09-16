---
name: corrigindo-quality-gate
description: "Como ler e corrigir cada falha do quality gate do Stally's Barbearia (composer gate, composer ci, GitHub Actions) sem afrouxar meta: Pint, PHPStan nível 9, complexidade cognitiva, Deptrac, testes de arquitetura do Pest, Form Request em rota de escrita, migrations × Models, tipos TypeScript gerados, cobertura ≥ 90%, vp check, tsc e Vitest. Use quando o gate ou o CI falharem, ou quando surgir a tentação de criar baseline, ignoreErrors ou baixar --min."
---

# Corrigindo o quality gate

O gate existe para ser verde **pelo código**, nunca pela configuração. Comandos PHP rodam em `backend/`; comandos Node em `frontend/` (ou pelo `composer gate`, que chama `npm --prefix ../frontend`).

## Regras que não se negociam

- Proibido: baseline (PHPStan/Deptrac), `ignoreErrors`, `@phpstan-ignore*`, `skip_violations`, `@codeCoverageIgnore`, `@pest-mutate-ignore`, `@ts-ignore`, `eslint-disable`, `->skip()`/`->todo()`, baixar `--min`, tirar diretório ou excluir arquivo do `<source>` do `phpunit.xml`, `->ignoring()` novo, mexer no ruleset do Deptrac para acomodar violação, `git commit --no-verify`, contornar a trava de escrita no banco, editar à mão `generated.ts`, `estrutura.sql` ou `docs/arquitetura.md`. `tests/Arch/ValvulasDeEscapeTest.php` falha com a maioria delas.
- Se nada disso resolve e a correção honesta parece impossível, pare e explique ao usuário.

## Passo 1: achar a etapa que quebrou

`composer gate` para na primeira falha. A ordem é: `lint:check` → `types:check` → `arch:layers` → `types:generate:check` → `test` → `wayfinder:generate` → `npm run check` → `npm run types:check` → `npm run test`. `composer ci` (o que o GitHub Actions roda) acrescenta `test:coverage`. `test:mutate`, `db:schema:check` e `docs:mapa:check` são manuais, fora do gate. Rode só a etapa que falhou até ela passar e depois o gate inteiro.

O hook PostToolUse `.claude/hooks/deptrac.sh` já avisa violação de camada logo após cada edição de `.php` em `backend/app`. O CI (`.github/workflows/gate.yml`) roda `composer ci`. A correção é a mesma.

Exceção da aplicação em qualquer etapa: consulte `last-error` e `read-log-entries` do Boost antes de mudar código.

## Pint (`composer lint:check`)

- Rode `vendor/bin/pint --dirty --format agent` (ou `composer lint`) e versione. Nunca desligue regra do `pint.json`.

## PHPStan nível 9 (`composer types:check`)

- `mixed` não pode ser usado como tipo concreto: tipe a origem (`@return array{...}`, `@var list<Model>`, generics de relação `@return BelongsTo<Cliente, $this>`), use `$request->string()`/`->integer()`/`->date()` em vez de `input()`, `config()` com `is_string` ou `Config::string()`.
- Propriedade de Model desconhecida: `@property` no PHPDoc da classe coerente com o cast.
- `search-docs` só para APIs do Laravel; para Larastan, leia a documentação oficial (github.com/larastan/larastan, pasta `docs/`).

### Complexidade cognitiva (mesma etapa)

- Mensagem `Cognitive complexity for "Classe::metodo()" is N, keep it under 8` (a regra conta a partir de 9): extraia métodos privados com nome de regra de negócio, troque `if/else` aninhado por retorno antecipado ou `match`, mova ramos para um Enum (`$papel->podeFecharCaixa()`).
- `Class cognitive complexity is N, keep it under 30`: a classe faz coisa demais; divida em Actions ou num objeto de `app/Support`.

## Deptrac (`composer arch:layers`)

- `X must not depend on Y`: a dependência está na camada errada. Action usando `Request`/`Inertia`/`redirect` → receba um Data e deixe HTTP no Controller. Model chamando Action → inverta, a Action usa o Model. Controller com regra → mova para Action.
- `debug:unassigned` listou classe: namespace novo sem camada. Decida a camada em `deptrac.yaml` com comentário do porquê, sem abrir dependências a mais, e confirme com o usuário se for um tipo novo de camada.

## Testes (`composer test`)

- Leia a primeira falha com `php artisan test --compact --filter=<nome>`. Precisa do Postgres local: `composer db:test:up`. `SQLSTATE[08006]` = container parado.
- **`tests/Arch/PresetsTest.php`**: `dd`/`dump`/`var_dump`, `md5`/`rand` ou sufixos de pasta do preset `laravel` → remova ou renomeie. Falta `declare(strict_types=1)` → o Pint adiciona. Comparação não estrita → `===`.
- **`tests/Arch/CamadasTest.php`**: helper HTTP (`request()`, `abort()`, `redirect()`...) no domínio → leve para o Controller. `env()` fora de `config/` → crie chave de config e use `config()`.
- **`tests/Arch/ActionsTest.php`**: Action sem teste → crie `tests/{Feature,Unit}/Actions/<caminho>/<Nome>Test.php` (`php artisan make:test --pest Actions/<caminho>/<Nome>Test`) com `covers(<Nome>::class)` em código (comentário não conta) e um `it()` com `expect()`. Action não final ou com método público além de `handle` → torne privado ou extraia.
- **`tests/Arch/ValvulasDeEscapeTest.php`**: apareceu anotação que silencia ferramenta, teste pulado, parâmetro novo no `phpstan.neon`/`deptrac.yaml`, arquivo excluído do `<source>`, `--min` alterado ou `->ignoring()` novo → desfaça e corrija o código. Não edite as listas do teste para passar.
- **`tests/Feature/Database/SchemaTest.php`** (`indexes every foreign key`): FK sem índice que comece pelas colunas dela → `$table->index(...)` na migration que cria a tabela, depois `composer db:schema`.
- **`Testes recusados: a conexão [...] aponta para ...`**: o teste não está no Postgres local. Rode por `composer test` ou `php artisan test` (que leem o `phpunit.xml`), apague `bootstrap/cache/config.php` e nunca aponte `DB_URL` do `phpunit.xml` para outro banco.
- **`tests/Arch/ControllersTest.php`**: controller montando consulta (`::query()`, `where*`, `orderBy*`, `select*`, `join*`, `load*`, `Model::with()`, `DB::`) → crie um escopo `#[Scope] protected function paraListagem(Builder $query, ...)` no Model e chame `Model::paraListagem(...)->get()`/`->paginate()`. Carregamento de relação para um registro só vai para o Data (`loadMissing`) ou para um método do Model.
- **`tests/Arch/RotasDeEscritaTest.php`**: rota POST/PUT/PATCH/DELETE sem Form Request → `php artisan make:request` e tipe o parâmetro do método. Não use `$request->validate()`.
- **`tests/Feature/Database/ModelosTest.php`**: Model declara coluna/relação que a migration não tem (ou vice-versa), cast não bate com a constraint do enum, estado de factory não persiste → alinhe migration, Model, Enum e factory. A migration é a fonte da verdade.
- **Mensagens de validação**: teste Pest e schema Zod divergindo → ajuste o Zod para o texto do Laravel.

## Tipos gerados (`composer types:generate:check`)

- `generated.ts desatualizado`: rode `composer types:generate` e versione. Se o diff não era esperado, a mudança real está numa Data class ou Enum.

## Snapshot do schema e mapa (manuais: `composer db:schema:check`, `composer docs:mapa:check`)

- `estrutura.sql desatualizado`: migration mudou sem snapshot. Rode `composer db:schema` e, na raiz, `uv run scripts/mapa_dependencias.py`; revise o diff (é a mudança de schema) e versione ambos.
- `falha ao gerar o snapshot`: migration quebra num banco limpo. Rode `DB_CONNECTION=pgsql DB_URL='postgresql://postgres:postgres@127.0.0.1:54329/stally_test?sslmode=disable' php artisan migrate:fresh` para ver o erro. Nunca com o `.env` padrão (produção).

## Front (`npm run check`, `npm run types:check`, `npm run test`, em `frontend/`)

- `vp check`: rode `npm run check:fix`; o que sobrar é lint real, corrija no código.
- `eslint(max-lines)` (arquivo > 150 linhas) ou `eslint(max-lines-per-function)` (função > 80): quebre a tela como descreve a guideline de frontend. Blocos visuais viram componentes em `src/components/<área>/`, estado vira hook em `src/hooks/`, cálculo e formatação viram função pura em `src/lib/` com teste. Nunca suba o limite nem desligue a regra para o arquivo.
- `eslint(no-restricted-imports)`: import fora da camada (página importando `zod` ou outra página, componente importando página, hook importando componente, `lib`/`schemas`/`types` importando React em tempo de execução) → mova o código para a pasta certa; em `lib`/`types`, tipo de React/Inertia entra com `import type`.
- `tsc`: use os tipos de `@/types/generated` e do Wayfinder; nada de `any` ou `@ts-ignore`. Rotas faltando → `php artisan wayfinder:generate --with-form`.
- Vitest: schema Zod diverge do teste → alinhe ao Form Request, nunca mais restritivo.

## Cobertura ≥ 90% (`composer test:coverage`)

- Precisa de Xdebug (`XDEBUG_MODE=coverage`, o script já define). Sem Xdebug: `sudo pacman -S --needed --noconfirm xdebug` e habilite em `/etc/php/conf.d/xdebug.ini`.
- A tabela mostra linhas não cobertas por arquivo do domínio. Escreva o teste do comportamento dessas linhas (ramo de erro, estado de factory, método de Enum). Código morto: apague.
- `Cobertura por arquivo abaixo do mínimo`: um arquivo de `app/Actions`, `app/Policies` ou `app/Rules` ficou abaixo de 90% sozinho, mesmo com o total alto. O teste dele existe mas não exercita o código: chame a Action/Policy/Rule com os casos que faltam.
- O JSON do Pest pode dizer `"result":"passed"` com a cobertura ou a nota abaixo do mínimo: vale o exit code e a linha `FALHOU` do script.

## Mutation ≥ 80% (`composer test:mutate`, manual)

- Cada `UNTESTED ... Line N: <Mutador>` mostra o diff que os testes não perceberam. Acrescente a asserção que o mata: valor exato em vez de `assertOk`, limite (`>=` vs `>`) testado dos dois lados, efeito no banco com `assertDatabaseHas`, exceção esperada.
- Arquivo sem mutante: o gate usa `--everything --covered-only`, então linha não executada não gera mutante (a cobertura é que barra). Lógica encadeada num único `return $a->x()->y()` ou em constante de classe também escapa dos mutadores: uma instrução por chamada e literal dentro do método.
- Para iterar rápido: `XDEBUG_MODE=coverage vendor/bin/pest <arquivo de teste> --mutate --class='App\<Classe>' --covered-only`. O script completo usa `--everything --covered-only --min=80`.
