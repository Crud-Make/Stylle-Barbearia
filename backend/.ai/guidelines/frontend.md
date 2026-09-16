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
