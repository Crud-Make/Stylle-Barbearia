# Stally's Barbearia

Sistema interno que substitui a planilha da barbearia. O nome oficial do negócio é **Stally's Barbearia** (conforme a logo); a pasta e o repositório usam `Stylle` por herança.

## Layout do repositório

| Caminho | O que é |
|---|---|
| `backend/` | Laravel 13 (PHP): rotas, controllers, Actions, Models, migrations, testes Pest. **Todo comando PHP/Composer/Artisan roda aqui dentro.** |
| `frontend/` | React 19 + Inertia 3 + Tailwind 4 (TypeScript) em `src/`. **Todo comando Node/npm roda aqui dentro.** O Vite publica o build em `backend/public/build`. |
| `data/` | CSVs extraídos da planilha original — insumo da descoberta, não fixture de teste. |
| `docs/` | `negocio.md` (regras de negócio e decisões), `eda.md` (análise exploratória) e `arquitetura.md` (mapa gerado do schema, não editar à mão). |
| `scripts/` | Utilitários Python (`extrair_planilha.py`, `mapa_dependencias.py`), rodados com `uv run`. |
| `.claude/hooks/`, `.github/workflows/` | Hooks do Claude Code a cada edição e CI (`composer ci`). Não há pre-commit. |

## Onde estão as regras

As regras do projeto vivem no formato do Laravel Boost, que sobrevive às regenerações:

- **Guidelines** em `backend/.ai/guidelines/`: `arquitetura.md` (camadas do Deptrac, onde fica cada coisa, autorização só no Laravel), `banco.md` (Postgres em Docker, migrations como fonte, trava de escrita, Postgres de teste e dev), `qualidade.md` (metas, gates, teste primeiro) e `validacao.md` (Form Request, Data → TS, Zod).
- **Skills** em `backend/.ai/skills/`: `construindo-feature` (fluxo ponta a ponta de uma feature) e `corrigindo-quality-gate` (como corrigir cada falha do gate sem afrouxar meta).

O Boost compõe tudo isso em `backend/CLAUDE.md` e copia as skills para `backend/.claude/skills/` (a raiz tem `.claude/skills` como symlink para lá). **Nunca edite `backend/CLAUDE.md` nem `backend/.claude/skills/` à mão**: mude o arquivo em `backend/.ai/` e regenere com

```bash
cd backend && php artisan boost:update --no-interaction
```

(`boost.json` lista `agents: ["claude_code"]`, sem o que o `boost:update` recusa rodar.) Confira com `php artisan boost:list-skills`.

## Ambiente

- Node vem do **fnm**; `frontend/.node-version` fixa a 24. Nunca instalar Node pelo pacman.
- Scripts do front rodam em `frontend/` via `vp` (vite-plus): `npm run dev`, `npm run build`, `npm run check`, `npm run types:check`, `npm run test`. O `composer gate` do backend chama esses scripts com `npm --prefix ../frontend`.
- Ponte entre os dois: `composer types:generate` grava `frontend/src/types/generated.ts` (Data classes e enums do PHP) e o Wayfinder gera `frontend/src/actions` e `frontend/src/routes` a partir das rotas do backend.
- Postgres em Docker (`backend/compose.yaml`): dev em `stally-pg-dev` (54330, usado pelo `backend/.env`, `composer db:dev:up`) e teste em `stally-pg-test` (54329, forçado pelo `phpunit.xml`, `composer db:test:up`).
- Gate: `composer gate` (dia a dia, ~1-2 min); `composer ci` acrescenta cobertura (o que o GitHub Actions roda). Mutation (`composer test:mutate`) é manual. Não há hook Stop.

## Banco

Não há Supabase: produção será Postgres 17 em container na VPS (infra ainda não feita). O `backend/.env` aponta para o Postgres local de dev. Comandos que escrevem no banco (`migrate*`, `db:seed`, `db:wipe`, `schema:dump`, `db`, `tinker`) são recusados fora dos Postgres locais (54329/54330); a liberação `DB_LIBERAR_ESCRITA_REMOTA=true` é só para o deploy.

## Laravel Boost: deploy não é Laravel Cloud

O projeto não usa Laravel Cloud: `boost.json` tem `cloud: false`, o que evita a skill `deploying-to-cloud`. Mas o Boost injeta a seção `=== deployments rules ===` **incondicionalmente** a cada `boost:install`/`boost:update`; por isso `backend/config/boost.php` a exclui (`guidelines.exclude`, e `skills.exclude` para a skill, por garantia). Se a seção ou a skill reaparecerem após uma regeneração, remova-as de novo de `backend/CLAUDE.md`/`backend/.claude/skills` e confira aquela exclusão.

## Laravel Boost com o front em outra pasta

O Boost (via Roster) só procura pacotes JS e skills de terceiros dentro de `backend/`. Por isso `backend/package.json`, `backend/package-lock.json` e `backend/node_modules` são **symlinks** para `../frontend/`. Servem só para o `boost:update` detectar React, Inertia e Tailwind e copiar as skills deles; nunca rode `npm` dentro de `backend/`. Se as skills `inertia-react-development` ou `tailwindcss-development` sumirem numa regeneração, confira esses symlinks (e rode `npm install` em `frontend/`).

@backend/CLAUDE.md
