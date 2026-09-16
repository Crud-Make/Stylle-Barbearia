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
