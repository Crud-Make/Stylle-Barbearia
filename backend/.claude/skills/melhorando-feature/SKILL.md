---
name: melhorando-feature
description: "Mudar, melhorar, renomear ou apagar uma feature que já existe no Stally's Barbearia (agenda, atendimentos, caixa, comissões, planos, fiado, despesas, relatórios), começando por consultar o MCP do Laravel Boost para ver o estado real (schema, dados, rotas, erros, docs) antes de tocar no código. Use quando o pedido for alterar, corrigir comportamento, refatorar, otimizar ou remover algo existente. Para feature nova do zero use construindo-feature; para falha isolada do gate use corrigindo-quality-gate."
---

# Melhorando, mudando ou apagando uma feature

Siga as etapas na ordem. Comandos PHP rodam em `backend/`; Node em `frontend/`. Regras de fundo: guidelines `arquitetura`, `banco`, `qualidade` e `validacao` do `CLAUDE.md`.

## 0. Consultar o Boost primeiro (obrigatório)

Antes de abrir arquivo ou propor mudança, puxe o estado real pelo MCP `laravel-boost`:

- `composer.json` e `package.json` (o `application-info` não existe nesta versão do Boost): versões e pacotes ativos.
- `database-schema` (filtre pela tabela da feature): colunas, índices, FKs, constraints.
- `database-query` (só `SELECT`, com `LIMIT`): quantos registros existem e como os dados estão. Decide se a mudança precisa de migration de dados.
- `last-error` e `read-log-entries`: se o pedido nasceu de um bug, leia o erro antes de chutar a causa.
- `browser-logs`: erro de tela.
- `search-docs` (pacote certo: `laravel/framework`, `pestphp/pest`, `@inertiajs/react`...): API que for usar ou trocar.

Nunca rode escrita (`INSERT/UPDATE/DELETE/DDL`) pelo `database-query`.

## 1. Mapear o alcance

- Localize a cadeia da feature: rota (`php artisan route:list --path=<prefixo>`), Controller, Form Request, Policy, Action, Query, Data, Model, migration, página Inertia, schema Zod, testes.
- `grep -rn` pelo nome da classe/rota/coluna em `backend/` e `frontend/src` para achar todo chamador.
- Regra de negócio muda? Atualize `docs/negocio.md` (seções 6 e 8) **antes** do código. Dúvida de regra: pergunte ao usuário.

## 2. Teste primeiro

- **Mudar/melhorar:** ajuste ou crie o teste Pest que descreve o novo comportamento e veja falhar pelo motivo certo: `php artisan test --compact --filter=<Nome>`.
- **Refatorar/otimizar sem mudar comportamento:** os testes atuais precisam passar antes e depois. N+1: teste com `Model::preventLazyLoading()` ou contagem de queries.
- **Apagar:** remova os testes da parte apagada junto com ela; não deixe teste órfão.

## 3. Banco

- Migration já aplicada é imutável: crie nova (`php artisan make:migration ... --no-interaction`).
- Remover coluna/tabela: confira com `database-query` se há dados; se houver, pergunte ao usuário antes de destruir. FKs que apontam para ela saem primeiro.
- Renomear coluna: migration + `$fillable`, `casts()`, `@property`, Factory, Data, tipos TS.
- Depois: `composer db:schema`, `uv run scripts/mapa_dependencias.py` na raiz e `php artisan test --compact tests/Feature/Database`.
- Confirme o resultado com `database-schema` de novo.

## 4. Código

- Altere na camada certa (CQRS): escrita em Action + Form Request + Policy; leitura em Query/Data. Não espalhe regra no Controller.
- **Apagar:** remova rota, Controller, Request, Policy, Action, Query, Data, página, schema Zod e item de menu. Depois `grep` de novo até não sobrar referência.
- Mudou Data ou rota: `composer types:generate` e `php artisan wayfinder:generate --with-form`.
- Mudou Form Request: espelhe no schema Zod (mesmas mensagens, nunca mais restritivo).

## 5. Verificar

- Na tela: `get-absolute-url` e `browser-logs`. Backend: `last-error` vazio depois do teste manual.
- `vendor/bin/pint --dirty --format agent`, depois `composer gate`. Mexeu em domínio: `composer test:coverage` (≥ 90%).
- Falhou: ative `corrigindo-quality-gate`. Nunca afrouxe meta nem crie baseline.
- Pronto = comportamento novo coberto por teste, nenhuma referência órfã e gate verde.
