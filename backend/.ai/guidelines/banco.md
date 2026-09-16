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
