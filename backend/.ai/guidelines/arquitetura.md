# Arquitetura do Stally's Barbearia

Monólito Laravel + Inertia/React para uma barbearia (agenda, caixa, comissões, planos, fiado). Nada de microsserviço, CQRS, repositório ou fila para o que cabe numa requisição.

## Idioma: só PT-BR

- A aplicação inteira é em português do Brasil: telas, títulos, botões, menus, mensagens de validação, toasts, e-mails, páginas de erro e textos de exceção que chegam ao usuário. Nada de texto em inglês visível para quem usa o sistema.
- `APP_LOCALE=pt_BR`. Mensagens de validação vêm de `lang/pt_BR/validation.php` (regra nova usada num Form Request ganha a tradução e o nome do campo em `attributes`); textos do Laravel e do Fortify que aparecem na tela ganham tradução em `lang/pt_BR/` ou `lang/pt_BR.json`.
- Dinheiro e datas no formato brasileiro na tela (`R$ 30,00`, `16/09/2026`).
- Tela nova ou alterada sai em PT-BR; texto em inglês herdado do starter kit é traduzido quando a tela for tocada.

## Onde fica cada coisa

| Precisa de                                        | Vai em                                                                                                   | Gere com                                                            |
| ------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------- |
| Regra de negócio (um caso de uso)                 | `app/Actions/<Contexto>/<Verbo><Coisa>.php`: `final`, único método público `handle()`, testável sem HTTP | `php artisan make:class Actions/<Contexto>/<Nome> --no-interaction` |
| Entrada de rota que escreve                       | `app/Http/Requests/<Área>/<Nome>Request.php`                                                             | `php artisan make:request`                                          |
| Quem pode fazer o quê                             | `app/Policies/<Model>Policy.php`                                                                         | `php artisan make:policy <Model>Policy --model=<Model>`             |
| DTO de entrada da Action e props do front         | `app/Data/<Nome>Data.php` (`spatie/laravel-data`)                                                        | `php artisan make:class Data/<Nome>Data`                            |
| Tabela                                            | `app/Models/<Nome>.php` + factory + migration                                                            | `php artisan make:model <Nome> -mf`                                 |
| Valor fechado (papel, status, forma de pagamento) | `app/Enums/` (backed enum, chaves em TitleCase)                                                          | `php artisan make:enum`                                             |
| Falha de regra de negócio                         | `app/Exceptions/`                                                                                        | `php artisan make:exception`                                        |
| Regra de validação reutilizável                   | `app/Rules/`                                                                                             | `php artisan make:rule`                                             |
| Utilitário puro (dinheiro, datas)                 | `app/Support/`                                                                                           | `php artisan make:class Support/<Nome>`                             |

- Controller fino: recebe o Form Request, chama `$this->authorize()`/Policy, delega à Action com um Data e devolve `Inertia::render()` ou redirect. Sem regra de negócio e sem query montada no controller: filtro, ordenação e eager loading ficam num escopo `#[Scope]` do Model (ex.: `Servico::paraListagem()->get()`, `Cliente::paraListagem($busca)->paginate(25)`). `tests/Arch/ControllersTest.php` barra `::query()`, `where*`, `orderBy*`, `select*`, `join*`, `load*`, `Model::with()` e `DB::` em `app/Http/Controllers`.
- Action não conhece HTTP: nada de `request()`, `redirect()`, `abort()`, `session()`, `Inertia`. Sinalize falha com exceção de `app/Exceptions/`.
- Operação de dinheiro ou que não pode duplicar (fechar atendimento, venda, baixa de fiado, uso de plano) roda em `DB::transaction()` dentro da Action, com `unique`/`check` no banco que barre o duplo envio.

## Camadas (Deptrac, `backend/deptrac.yaml`)

`composer arch:layers` exige 0 violações, sem baseline e sem `skip_violations`. Toda classe de `app/` precisa cair numa camada (`deptrac debug:unassigned`).

- `Controller` → Request, Query, Action, Job, Data, Model, Enum, Support, Http.
- `Request` → Concern, Rule, Data, Model, Enum, Support, Http.
- `Action` → Pagamento, Data, Model, Enum, Exception, Support. **Nunca Http**: é isso que mantém o domínio testável sem requisição.
- `Model` → Data, Enum, Support. `Policy` → Model, Enum, Support. `Data` → Model, Enum, Support.
- `Enum` e `Support` → nada da aplicação.
- `Job` (`App\Jobs`) → Action, Data, Model, Enum, Support: só embrulha uma Action que chama serviço externo (gerar e confirmar o Pix), com tentativas e a `failed_jobs` como DLQ. Quem despacha é o Controller ou o Console.
- `Pagamento` (`App\Pagamentos`) → Data, Enum, Exception, Support: o contrato `GatewayDePagamento` e quem o implementa (`GatewayFalso`; Appmax depois). Action fala com o gateway pelo contrato, ligado no `AppServiceProvider`.
- `Console` → Action, Job, Data, Model, Enum, Support.
- `Provider` liga tudo; `FortifyAction` (`App\Actions\Fortify`) é contrato do starter kit, não caso de uso.

Namespace novo (ex.: `App\Jobs`, `App\Events`) exige decidir a camada e as dependências em `deptrac.yaml` **antes** de criar a classe. Nunca afrouxe o ruleset para uma violação passar: mova o código para a camada certa.

O que o Deptrac não enxerga fica nos testes de arquitetura do Pest em `tests/Arch/`: helpers HTTP globais fora do domínio, `env()` só em `config/`, Action `final` com `handle()`, toda Action com teste que chama `covers()` e tem asserção, `strict_types` e comparação estrita, presets `php`/`security`/`laravel`, e as válvulas de escape do gate (`ValvulasDeEscapeTest`).

## Autorização só no Laravel

- O banco não tem RLS, policies nem papéis por usuário: toda regra de acesso (dono, atendente, barbeiro) é Policy/Gate no Laravel, com teste de acesso negado (403) além do permitido.
- O vínculo login → equipe é `profissionais.user_id` → `users`.
- Nunca confie em dado do front para decidir permissão; derive do usuário autenticado.
