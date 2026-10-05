# Stally's Barbearia

Sistema interno para substituir a planilha de controle da barbearia: agenda, caixa, comissões, planos e fiado.

A pasta e o repositório usam `Stylle` por herança; o nome oficial do negócio, conforme a logo, é **Stally's Barbearia**.

## Layout

| Caminho | O que é |
|---|---|
| `backend/` | Laravel 13 (PHP): rotas, controllers, Actions, Models, migrations e testes. Comandos PHP/Composer rodam aqui. |
| `frontend/` | React 19 + Inertia 3 + Tailwind 4 (TypeScript) em `src/`. Comandos Node/npm rodam aqui. |
| `data/` | CSVs extraídos da planilha — insumo da descoberta. |
| `docs/` | `negocio.md` (descoberta, decisões e MVP), `eda.md` (análise exploratória da planilha) e `arquitetura.md` (mapa de dependências gerado do schema). |
| `scripts/` | Utilitários Python (`extrair_planilha.py`, `mapa_dependencias.py`), rodados com `uv run`. |

Regras de arquitetura, banco, qualidade e validação: `backend/.ai/guidelines/`. Fluxos para agentes (construir feature, corrigir o gate): `backend/.ai/skills/`.

## Pré-requisitos

- PHP 8.5 com `pdo_pgsql`, `redis` (phpredis) e Xdebug (só para cobertura), Composer.
- Node 24 pelo [fnm](https://github.com/Schniz/fnm) (`frontend/.node-version`).
- Docker, para o Postgres e o Redis locais.
- [uv](https://docs.astral.sh/uv/), para os scripts Python.

## Instalar

```bash
cd backend
composer setup   # hooks do git, composer/npm install, .env, key:generate e migrate no Postgres local (Docker)
```

O `composer setup` migra só o Postgres local de teste. Para o de dev: `composer db:dev:up && php artisan migrate:fresh --seed`.

## Postgres e Redis locais

Dois Postgres 17 e um Redis 7 em Docker (`backend/compose.yaml`):

```bash
composer infra:up       # db:dev:up + redis:up: tudo que o backend/.env e o gate precisam
composer db:dev:up      # stally-pg-dev em 127.0.0.1:54330 (banco stally_dev, dados persistentes) — é o do backend/.env
composer redis:up       # stally-redis em 127.0.0.1:63790 (cache, locks e fila do .env; dados persistentes)
composer db:test:up     # stally-pg-test em 127.0.0.1:54329 (banco stally_test, tmpfs) — forçado pelo phpunit.xml
composer db:test:down   # derruba só o de teste
```

O Redis fica na 63790 porque outro projeto pode ocupar a 6379. Cache e fila da aplicação são Redis (`CACHE_STORE=redis`, `QUEUE_CONNECTION=redis`); a sessão fica no banco. Comando pesado vira Job e roda no worker: `php artisan queue:work redis --tries=3`. Job que esgota as tentativas cai em `failed_jobs` (`queue:retry` reprocessa; o agendador apaga os com mais de 30 dias).

Rodar a aplicação:

```bash
php artisan migrate:fresh --seed   # schema + carga da planilha (PlanilhaSeeder) no banco de dev
composer dev                       # php artisan serve + Vite do frontend/ juntos
```

## Testar

```bash
composer test                            # Pest em paralelo (sobe o Postgres local se preciso)
php artisan test --compact --filter=Nome # um teste só
composer test:coverage                   # cobertura do domínio, mínimo 90% (e 90% por arquivo em Actions, Policies e Rules)
composer test:mutate                     # mutation testing do domínio, mínimo 80% (manual)
cd ../frontend && npm run test           # Vitest (schemas Zod e utilitários)
```

O `phpunit.xml` força a conexão do Postgres local: os testes nunca usam o banco do `.env`. Cache e fila da suíte são `array`/`sync`; só `tests/Feature/Infra/RedisTest.php` fala com o Redis local (`composer redis:up`), e o gate falha sem ele.

## Quality gate

```bash
composer gate   # dia a dia (~1-2 min): Pint, PHPStan nível 9 + complexidade cognitiva, Deptrac,
                # tipos TS gerados, Pest em Postgres (com testes de arquitetura), Wayfinder, vp check, tsc, Vitest
composer ci     # gate + cobertura ≥ 90% (o que o GitHub Actions roda)
```

Onde roda:

1. Hooks do Claude Code (`.claude/hooks/`): conferem cada arquivo logo depois de editado.
2. GitHub Actions (`.github/workflows/gate.yml`): `composer ci` com PHP 8.5, Xdebug, `postgres:17` e `redis:7-alpine`.

Manuais, fora do gate: `composer test:mutate` (mutation ≥ 80%), `composer db:schema:check` e `composer docs:mapa:check`.

## Schema

As migrations do Laravel (`backend/database/migrations`) são a fonte da verdade. Mudou migration, regere o snapshot e o mapa de dependências e versione os dois:

```bash
cd backend && composer db:schema                     # migrate:fresh no Postgres local + pg_dump em database/schema/estrutura.sql
cd .. && uv run scripts/mapa_dependencias.py     # reescreve docs/arquitetura.md (--conferir só verifica)
```

O snapshot é o detector de drift: diff nele num PR é mudança de schema. Tipos TypeScript das Data classes e enums: `composer types:generate` (grava `frontend/src/types/generated.ts`).

## Produção

App na [Vercel](https://vercel.com) (projeto `stallys-barbearia`, https://stallys-barbearia.vercel.app) e banco no [Supabase](https://supabase.com) (projeto `barbearia`, região `sa-east-1`). A função roda em `gru1` (São Paulo), perto do banco. Produção só sai depois do gate verde: o deploy automático do `main` fica desligado (`git.deploymentEnabled` no `backend/vercel.json`) e o job `deploy` do `.github/workflows/gate.yml` chama o deploy hook da Vercel (secret `VERCEL_DEPLOY_HOOK`). Branch e PR ganham um preview direto.

**Como o Laravel roda lá.** O runtime da comunidade [`vercel-php`](https://github.com/vercel-community/php) (PHP 8.5) sobe o servidor embutido do PHP com `backend/api/index.php` como router:

- `backend/vercel.json` manda todas as rotas para a função.
- O runtime roda `composer install --no-dev --no-scripts` e depois `composer run vercel` (`backend/composer.json`): `package:discover` e o build do Vite no `frontend/`, com o PHP do próprio runtime, que o Wayfinder precisa para gerar as rotas.
- O build vai para dentro da função, não para a CDN: `api/index.php` serve os arquivos do `public/` (o `/build/` com cache imutável) e passa o resto para o Laravel.
- O disco da função é só leitura, menos o `/tmp`: o storage do Laravel vai para `/tmp/storage`. Log em `stderr` (aparece nos logs da Vercel).
- Não há worker nem scheduler: fila `sync`, cache e sessão no banco.

Configuração:

| Onde | Valor |
|---|---|
| Vercel | repositório `Crud-Make/Stylle-Barbearia`, diretório raiz `backend`, Node 24 |
| Banco | Postgres 17 do Supabase, pelo pooler de sessão (`aws-0-sa-east-1.pooler.supabase.com:5432`, usuário `postgres.<ref>`). A Data API do Supabase fica desligada: o app fala direto com o Postgres e toda autorização é do Laravel |
| Variáveis | `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_LOCALE=pt_BR`, `DB_CONNECTION=pgsql`, `DB_URL`, `DB_SSLMODE=require`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `LOG_CHANNEL=stderr`, `BROADCAST_CONNECTION=log` |
| Fotos | **a configurar**: disco `s3` apontando para o bucket público `fotos` do Supabase Storage (`FILESYSTEM_FOTOS_DISK=s3` + `AWS_*`). Enquanto não houver, gravar foto falha (o disco local da função não guarda nada) |

**App do barbeiro (📱 Meu painel).** Segundo projeto na Vercel, `stallys-barbeiros` (https://stallys-barbeiros.vercel.app), com o mesmo repositório, diretório raiz `backend`, banco e variáveis do projeto principal (inclusive a mesma `APP_KEY`), mais `APP_AREA=barbeiro` e `APP_URL` do endereço dele. Com `APP_AREA=barbeiro`, o middleware `SoMeuPainelNaAreaDoBarbeiro` só abre o Meu painel, o login/cadastro e as configurações da conta; o resto redireciona para `/meu`. O manifest `public/barbeiro.webmanifest` deixa instalar como app no celular. O deploy sai no mesmo job `deploy`, pelo secret `VERCEL_DEPLOY_HOOK_BARBEIROS`; o deploy automático do `main` também fica desligado lá (é o mesmo `vercel.json`).

Variável nova: `vercel env add NOME production` em `backend/` e um redeploy (`vercel redeploy <url>`), porque a função só lê as variáveis do deploy em que nasceu.

**Migrations não rodam no deploy.** Migration nova vai para o Supabase à mão, antes do merge que depende dela, apontando o `DB_URL` para o pooler só no comando:

```bash
DB_URL='postgresql://postgres.<ref>:<senha>@aws-0-sa-east-1.pooler.supabase.com:5432/postgres?sslmode=require' \
DB_SSLMODE=require DB_LIBERAR_ESCRITA_REMOTA=true php artisan migrate --force
```

**Trava de escrita.** `migrate*`, `db:seed`, `db:wipe`, `schema:dump`, `db` e `tinker` recusam rodar se a conexão não for um Postgres local (54329 ou 54330). A liberação vai no próprio comando, como acima, nunca no `.env`. O `DatabaseSeeder` é só de dev (usa factory e cria `test@example.com`): em produção, só `PlanilhaSeeder` e `ExpositorSeeder`, e só num banco vazio.

## Regerar os dados da planilha

```bash
uv run scripts/extrair_planilha.py
```

O script confere os totais extraídos com as fórmulas da planilha e imprime a conferência, reescrevendo `data/*.csv` e `backend/database/seeders/planilha.json` (lido pelo `PlanilhaSeeder`).

## MCP

Configurado em `.mcp.json`: o **Laravel Boost** (documentação, schema e consultas read-only no banco do `.env`, logs). Na primeira sessão do Claude Code, aprove o servidor com `/mcp`.
