# Stally's Barbearia

Sistema interno para substituir a planilha de controle da barbearia: agenda, caixa, comissões, planos e fiado.

A pasta e o repositório usam `Stylle` por herança; o nome oficial do negócio, conforme a logo, é **Stally's Barbearia**.

## Layout

| Caminho | O que é |
|---|---|
| `app/` | A aplicação: Laravel 13 + Inertia/React 19 + Tailwind 4. Todo comando de PHP e Node roda aqui dentro. |
| `supabase/` | Fonte da verdade do schema: `migrations/` e `seed.sql` (Postgres, RLS por papel). |
| `data/` | CSVs extraídos da planilha — insumo da descoberta. |
| `docs/` | `negocio.md` (descoberta, decisões e MVP) e `eda.md` (análise exploratória da planilha). |
| `scripts/` | Utilitários Python (`extrair_planilha.py`, `mapa_dependencias.py`). |

## Rodar a aplicação

Node vem do [fnm](https://github.com/Schniz/fnm) e `app/.node-version` fixa a versão 24.

```bash
cd app
composer install
npm install
cp .env.example .env && php artisan key:generate
```

Preencha `DB_URL` no `.env` (veja abaixo) antes de seguir — sem ele qualquer comando que toque o
banco falha com `SQLSTATE[08006]`. Depois:

```bash
php artisan migrate
composer dev          # servidor, fila, logs e Vite juntos
```

Verificações:

```bash
composer test         # Pint, PHPStan e PHPUnit
npm run check         # lint do front (vite-plus)
npm run types:check   # tsc --noEmit
```

Os testes não precisam do Postgres: `phpunit.xml` força `sqlite :memory:`.

## Banco no Supabase

O Laravel e o domínio dividem o mesmo Postgres, em schemas separados:

- `laravel` — infra do framework (`users`, `sessions`, `cache`, `jobs`, `passkeys`). Fica fora dos
  schemas expostos pela Data API de propósito, então não é alcançável por `/rest/v1/`.
- `public` — o domínio do produto, com RLS por papel.

A conexão usa a URI do **Session pooler** (porta 5432), em Dashboard > Project Settings > Database:

```dotenv
DB_CONNECTION=pgsql
DB_URL=postgresql://postgres.<ref>:<senha>@<host>.pooler.supabase.com:5432/postgres
DB_SEARCH_PATH=laravel,public
DB_SSLMODE=require
```

Local (precisa de Docker):

```bash
supabase start
supabase db reset        # aplica as migrations e o seed.sql
```

Projeto na nuvem:

```bash
supabase login
supabase link --project-ref <ref-do-projeto>
supabase db push --include-seed
```

### Primeiro acesso

O RLS só libera dados para quem está em `profissionais` com `auth_user_id` preenchido. Depois de
criar o usuário do Luan em Authentication, vincule-o no SQL Editor:

```sql
update profissionais set auth_user_id = '<uuid do usuário>' where nome = 'Luan';
```

Faça o mesmo para as atendentes e os barbeiros.

| Papel | Cadastros e regras | Operação (agenda, caixa, fiado...) |
|---|---|---|
| dono | lê e altera | lê, cria, edita e exclui |
| atendente, barbeiro | lê | lê, cria e edita |

## Regerar os dados da planilha

```bash
uv run scripts/extrair_planilha.py
```

O script confere os totais extraídos com as fórmulas da planilha e imprime a conferência,
reescrevendo `data/*.csv` e `supabase/seed.sql`.

## MCP

Configurado em `.mcp.json`: o servidor do **Supabase** (limitado ao projeto pelo `project_ref` na
URL) e o **Laravel Boost**. Na primeira sessão do Claude Code, aprove os servidores e autentique
com `/mcp`.
