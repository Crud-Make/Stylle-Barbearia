# Qualidade garantida por máquina

O gate do dia a dia é rápido de propósito; cobertura roda no CI e mutation é manual.

## Metas (nunca afrouxar)

| Métrica                        | Meta                                                                | Onde                                                                          |
| ------------------------------ | ------------------------------------------------------------------- | ----------------------------------------------------------------------------- |
| PHPStan (Larastan)             | nível 9                                                             | `phpstan.neon`                                                                |
| Complexidade cognitiva         | ≤ 8 por método, ≤ 30 por classe                                     | `phpstan.neon` (`cognitive_complexity`)                                       |
| Camadas                        | 0 violações, nenhuma classe sem camada                              | `deptrac.yaml`                                                                |
| Cobertura de linhas no domínio | ≥ 90% no total                                                      | `composer test:coverage` (`pest --coverage --min=90 --parallel`)              |
| Cobertura por arquivo          | ≥ 90% em cada arquivo de `app/Actions`, `app/Policies`, `app/Rules` | `composer test:coverage` (`tests/cobertura-por-arquivo.php`)                  |
| Mutation score no domínio      | ≥ 80% (manual)                                                      | `composer test:mutate` (`pest --mutate --everything --covered-only --min=80`) |
| Tamanho no front               | arquivo ≤ 150 linhas, função ≤ 80 (`frontend/src`)                  | oxlint em `frontend/vite.config.ts` (`max-lines`, `max-lines-per-function`)    |

- **Domínio** é o `<source>` do `phpunit.xml`: `app/Actions`, `app/Concerns`, `app/Data`, `app/Enums`, `app/Exceptions`, `app/Http`, `app/Jobs`, `app/Models`, `app/Pagamentos`, `app/Policies`, `app/Rules`, `app/Support`. Fora só os arquivos do starter kit listados lá (`app/Actions/Fortify`, `User`, os controllers/requests/middleware de Settings e os dois `*ValidationRules`). Form Request, controller e regra de validação de feature nova entram na meta sozinhos.
- `--covered-only`: a mutação só muta linhas executadas pelos testes. Sem a flag, atributos (`#[Fillable]`, `#[Table]`) e constantes viram mutantes "uncovered" que nenhum teste consegue matar (a nota cai para ~38% com a suíte atual). O que não é executado fica barrado pela cobertura (≥ 90% no total e por arquivo nas pastas de regra). Consequência prática: lógica em constante de classe não é mutada; prefira o literal dentro do método.
- Proibido: baseline (PHPStan ou Deptrac), `ignoreErrors`, `skip_violations`, `@phpstan-ignore`, `@codeCoverageIgnore`, `@pest-mutate-ignore`, `@ts-ignore`/`@ts-expect-error`, `eslint-disable`/`oxlint-disable`, `->skip()`/`->todo()` em teste, baixar `--min`, tirar diretório do `<source>` ou excluir arquivo novo dele, parâmetro novo no `phpstan.neon` ou no `deptrac.yaml`, `->ignoring()` novo em teste de arquitetura, `--no-verify`. `tests/Arch/ValvulasDeEscapeTest.php` barra tudo isso, menos o `--no-verify` (o CI cobre). Mudar a lista daquele teste é mudar a regra: só com decisão do usuário.
- PHPStan analisa `app/`, `bootstrap/app.php`, `config/`, `database/` e `routes/`. `tests/` fica fora: a API dinâmica do Pest (`arch()->expect()`, `$this` nas closures) daria ~140 erros no nível 9 sem uma extensão do Pest para PHPStan, que não está entre as dependências aprovadas.
- Se a meta parece impossível, o código está errado: quebre o método, extraia uma Action, escreva o teste que falta. Se ainda assim for inviável, pare e pergunte ao usuário.

## Teste primeiro

- Regra de negócio nova começa por um teste Pest que falha (`php artisan make:test --pest <Nome>Test`, `--unit` para lógica sem framework e sem banco).
- Toda Action tem teste em `tests/{Feature,Unit}/Actions/<Contexto>/<Nome>Test.php` que chama `covers(<Action>::class)` (em código, não em comentário) e tem ao menos um `it()`/`test()` com asserção; sem isso `tests/Arch/ActionsTest.php` falha. O `covers()` não muda o alvo do `test:mutate` (ele usa `--everything`); quem garante que o teste exercita a Action é a cobertura por arquivo.
- Toda Policy tem teste do caso negado. Todo Form Request tem teste das mensagens de erro que o Zod espelha.
- Mutante sobrevivente é asserção faltando: reforce o teste, não desligue o mutador.

## Gate

- `composer gate` (dia a dia, ~1-2 min): Pint `--test`, PHPStan, Deptrac, tipos TS gerados em dia, Pest em paralelo no Postgres local (inclui `tests/Arch`), Wayfinder, `vp check`, `tsc`, Vitest.
- `composer ci`: `gate:estatico` + `test:coverage` (a suíte roda uma vez só, com cobertura; PCOV no CI). É o que o GitHub Actions roda (`.github/workflows/gate.yml`, PHP 8.5, `postgres:17`).
- Manuais, fora do gate: `composer test:mutate` (mutation ≥ 80%), `composer db:schema:check` e `composer docs:mapa:check` (snapshot e mapa depois de mudar migration).
- Hooks PostToolUse do Claude Code (`.claude/settings.json`), rodam a cada arquivo editado e devolvem o erro na hora; corrija antes de continuar:
  - `.php`: Pint no arquivo; em `backend/app`, `.claude/hooks/deptrac.sh` (camadas e classe sem camada, ~1 s); em `backend/app/Http/Controllers`, `.claude/hooks/controllers.sh` (`tests/Arch/ControllersTest.php`: controller sem consulta).
  - `.ts`/`.tsx` em `frontend/src`: `.claude/hooks/frontend.sh` (`vp check --fix`: formatação, tamanho de arquivo e de função, imports por camada).
- Não há pre-commit do git: a barreira é o hook do Claude Code, o `composer gate` e o CI. Não existe hook Stop (removido em 16/09/2026 por deixar cada resposta lenta).
- Antes de dar uma tarefa como pronta, rode `composer gate` em `backend/`; mexeu em domínio, rode também `composer test:coverage`. A suíte completa é sua: não peça ao usuário para rodá-la.
- No `test:coverage` e no `test:mutate`, vale o exit code. O JSON do Pest pode dizer `"result":"passed"` (os testes passaram) com a nota abaixo do mínimo; os scripts imprimem `FALHOU` nesse caso.
- Para corrigir uma falha do gate, ative a skill `corrigindo-quality-gate`.
