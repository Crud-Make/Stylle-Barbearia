# Stally's Barbearia

Monorepo de descoberta + aplicação. O nome oficial do negócio é **Stally's Barbearia** (conforme a logo); a pasta e o repositório usam `Stylle` por herança.

## Layout do repositório

| Caminho | O que é |
|---|---|
| `app/` | Aplicação Laravel 13 + Inertia/React 19 + Tailwind 4. **Todo comando de PHP/Node roda aqui dentro**, não na raiz. |
| `supabase/` | Fonte da verdade do schema: `migrations/` e `seed.sql`. Postgres no projeto `syhgsghfamjnwgvzhova`. |
| `data/` | CSVs extraídos da planilha original — insumo da descoberta, não fixture de teste. |
| `docs/` | `negocio.md` (regras de negócio) e `eda.md` (análise exploratória dos CSVs). |
| `scripts/` | Utilitários Python avulsos (`extrair_planilha.py`, `mapa_dependencias.py`). |

## Banco de dados: um Postgres, dois schemas

O Laravel conecta no **mesmo Postgres do Supabase** — não há mais SQLite. `app/.env` usa
`DB_CONNECTION=pgsql` com `DB_URL` apontando para o Session pooler (porta 5432) e
`DB_SEARCH_PATH=laravel,public`:

- `laravel` — infra do framework (`users`, `sessions`, `cache`, `jobs`, `passkeys`, `migrations`).
  Criado em `supabase/migrations/20260911000000_schema_laravel.sql`, fora dos schemas expostos
  pela Data API de propósito.
- `public` — o domínio do produto, definido nas outras migrations com RLS por papel.

`DB_URL` vazio derruba qualquer comando que toque o banco (`SQLSTATE[08006]`): sem URL ele tenta
`127.0.0.1:5432` com `sslmode=require`. A URI sai em Dashboard > Project Settings > Database.

Os testes não dependem disso — `phpunit.xml` força `sqlite :memory:`.

`app/database/database.sqlite` é resíduo da fase anterior e não é lido por ninguém.

## Ambiente

- Node vem do **fnm**; `app/.node-version` fixa a 24. Nunca instalar Node pelo pacman.
- Scripts do front rodam via `vp` (vite-plus): `npm run dev`, `npm run build`, `npm run check`, `npm run types:check`.
- Python dos `scripts/` roda com `uv run`.

## Contexto do Laravel Boost

### Deploy não é Laravel Cloud

A skill `deploying-to-cloud` e a seção "Deployment" das diretrizes foram removidas de propósito (`boost.json` tem `cloud: false`). Este projeto não usa Laravel Cloud. Atenção: o Boost injeta a seção `=== deployments rules ===` incondicionalmente, então **rodar `php artisan boost:install` de novo a traz de volta** — removê-la outra vez após qualquer regeneração.

### Schema não é migration do Laravel

As regras de `laravel-best-practices/rules/migrations.md` (usar `make:migration`, `constrained()`, etc.) não valem aqui. Alterações de schema vão em `supabase/migrations/` como SQL.

As diretrizes do Boost para a aplicação Laravel vivem em `app/CLAUDE.md`, geradas por `php artisan boost:install` (não existe `boost:update`). Esse comando **sobrescreve o arquivo**, então qualquer ajuste manual feito lá se perde — regras próprias do projeto vão neste arquivo aqui, que o Boost nunca toca. As skills do Boost estão em `.claude/skills/` (symlink para `app/.claude/skills/`).

@app/CLAUDE.md
