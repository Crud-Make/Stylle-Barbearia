<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Toda Action tem teste
|--------------------------------------------------------------------------
|
| Cada classe em app/Actions (fora os contratos do Fortify, cobertos pelos testes de Auth)
| precisa de um teste no mesmo caminho relativo, em tests/Feature ou tests/Unit, que:
| - chame covers() ou mutates() com a classe (código de verdade: comentário e string solta não
|   contam; o nome é resolvido pelos "use" do arquivo);
| - declare pelo menos um it()/test() com asserção (expect() ou $this->assert*()).
|
| Isto garante que o teste existe. Que ele exercita a Action garante o composer test:coverage,
| que exige ≥ 90% de linhas em cada arquivo de app/Actions, app/Policies e app/Rules.
|
*/

/**
 * Actions de domínio, como caminho relativo a app/Actions sem a extensão.
 *
 * @return list<string>
 */
function actionsDeDominio(): array
{
    $pasta = dirname(__DIR__, 2).'/app/Actions';
    $actions = [];

    if (! is_dir($pasta)) {
        return [];
    }

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($pasta, FilesystemIterator::SKIP_DOTS)) as $arquivo) {
        $relativo = substr($arquivo->getPathname(), strlen($pasta) + 1, -strlen('.php'));

        if ($arquivo->getExtension() === 'php' && ! str_starts_with($relativo, 'Fortify/')) {
            $actions[] = $relativo;
        }
    }

    sort($actions);

    return $actions;
}

/**
 * Tokens do código, sem espaço nem comentário.
 *
 * @return list<PhpToken>
 */
function tokensDeCodigo(string $codigo): array
{
    return array_values(array_filter(
        PhpToken::tokenize($codigo),
        fn (PhpToken $token): bool => ! $token->isIgnorable(),
    ));
}

/**
 * Nome curto (minúsculo) → nome completo, a partir dos "use" de classe do arquivo.
 *
 * @param  list<PhpToken>  $tokens
 * @return array<string, string>
 */
function importacoesDeClasse(array $tokens): array
{
    $importacoes = [];

    foreach ($tokens as $indice => $token) {
        $nome = $tokens[$indice + 1] ?? null;

        if (! $token->is(T_USE) || ! $nome?->is([T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED, T_STRING])) {
            continue;
        }

        $completo = ltrim($nome->text, '\\');
        $apelido = ($tokens[$indice + 2] ?? null)?->is(T_AS) ? $tokens[$indice + 3]->text : substr((string) strrchr('\\'.$completo, '\\'), 1);
        $importacoes[strtolower($apelido)] = $completo;
    }

    return $importacoes;
}

/**
 * Diz se o token abre a chamada de uma das funções globais (e não de método ou declaração).
 *
 * @param  list<PhpToken>  $tokens
 * @param  list<string>  $funcoes
 */
function chamaFuncao(array $tokens, int $indice, array $funcoes): bool
{
    $token = $tokens[$indice];
    $anterior = $tokens[$indice - 1] ?? null;

    return $token->is([T_STRING, T_NAME_FULLY_QUALIFIED])
        && in_array(strtolower(ltrim($token->text, '\\')), $funcoes, true)
        && ($tokens[$indice + 1] ?? null)?->text === '('
        && ! $anterior?->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW]);
}

/**
 * Classes citadas (X::class ou string) entre os parênteses que abrem em $abertura.
 *
 * @param  list<PhpToken>  $tokens
 * @param  array<string, string>  $importacoes
 * @return list<string>
 */
function classesDosArgumentos(array $tokens, int $abertura, array $importacoes): array
{
    $classes = [];
    $profundidade = 0;

    for ($indice = $abertura; $indice < count($tokens); $indice++) {
        $texto = $tokens[$indice]->text;
        $profundidade += match ($texto) {
            '(' => 1,
            ')' => -1,
            default => 0,
        };

        if ($profundidade === 0) {
            break;
        }

        if ($tokens[$indice]->is(T_CONSTANT_ENCAPSED_STRING)) {
            $classes[] = ltrim(trim($texto, '\'"'), '\\');
        } elseif (($tokens[$indice + 1] ?? null)?->is(T_DOUBLE_COLON) && ($tokens[$indice + 2] ?? null)?->is(T_CLASS)) {
            $classes[] = $tokens[$indice]->is(T_STRING)
                ? ($importacoes[strtolower($texto)] ?? $texto)
                : ltrim($texto, '\\');
        }
    }

    return $classes;
}

/**
 * Diz se o código de um arquivo de teste chama covers()/mutates() com a classe e tem um teste com asserção.
 */
function testaAClasse(string $codigo, string $classe): bool
{
    $tokens = tokensDeCodigo($codigo);
    $importacoes = importacoesDeClasse($tokens);
    $cobre = false;
    $temTeste = false;
    $temAssercao = false;

    foreach (array_keys($tokens) as $indice) {
        if (chamaFuncao($tokens, $indice, ['covers', 'mutates'])) {
            $cobre = $cobre || in_array($classe, classesDosArgumentos($tokens, $indice + 1, $importacoes), true);
        }

        $temTeste = $temTeste || chamaFuncao($tokens, $indice, ['it', 'test']);
        $temAssercao = $temAssercao
            || chamaFuncao($tokens, $indice, ['expect'])
            || (str_starts_with($tokens[$indice]->text, 'assert') && ($tokens[$indice - 1] ?? null)?->is(T_OBJECT_OPERATOR));
    }

    return $cobre && $temTeste && $temAssercao;
}

it('pairs every domain action with a test that covers it', function () {
    $raiz = dirname(__DIR__, 2);
    $semTeste = [];

    foreach (actionsDeDominio() as $action) {
        $classe = 'App\\Actions\\'.str_replace('/', '\\', $action);
        $testes = array_filter(
            ["{$raiz}/tests/Feature/Actions/{$action}Test.php", "{$raiz}/tests/Unit/Actions/{$action}Test.php"],
            is_file(...),
        );
        $cobre = array_filter($testes, fn (string $teste): bool => testaAClasse((string) file_get_contents($teste), $classe));

        if ($cobre === []) {
            $semTeste[] = "app/Actions/{$action}.php";
        }
    }

    expect($semTeste)->toBe([]);
});

it('accepts a test that covers the action by import, full name or string', function (string $codigo) {
    expect(testaAClasse($codigo, 'App\Actions\Agenda\CriarAgendamento'))->toBeTrue();
})->with([
    'import' => "<?php use App\\Actions\\Agenda\\CriarAgendamento;\ncovers(CriarAgendamento::class);\nit('x', fn () => expect(1)->toBe(1));",
    'alias' => "<?php use App\\Actions\\Agenda\\CriarAgendamento as Criar;\nmutates(Criar::class);\ntest('x', function () { \$this->assertTrue(true); });",
    'full name' => "<?php covers(\\App\\Actions\\Agenda\\CriarAgendamento::class, \\App\\Models\\Cliente::class);\nit('x', fn () => expect(1)->toBe(1));",
    'string' => "<?php covers('App\\Actions\\Agenda\\CriarAgendamento');\nit('x', fn () => expect(1)->toBe(1));",
]);

it('rejects a test file that only pretends to cover the action', function (string $codigo) {
    expect(testaAClasse($codigo, 'App\Actions\Agenda\CriarAgendamento'))->toBeFalse();
})->with([
    'covers in a line comment' => "<?php use App\\Actions\\Agenda\\CriarAgendamento;\n// TODO: covers(CriarAgendamento::class);\nit('x', fn () => expect(1)->toBe(1));",
    'covers in a block comment' => "<?php /* covers(App\\Actions\\Agenda\\CriarAgendamento::class); */\nit('x', fn () => expect(1)->toBe(1));",
    'covers in a string' => "<?php \$x = 'covers(App\\Actions\\Agenda\\CriarAgendamento::class)';\nit('x', fn () => expect(1)->toBe(1));",
    'another class with the same short name' => "<?php use App\\Actions\\Caixa\\CriarAgendamento;\ncovers(CriarAgendamento::class);\nit('x', fn () => expect(1)->toBe(1));",
    'a method named covers' => "<?php \$teste->covers(\\App\\Actions\\Agenda\\CriarAgendamento::class);\nit('x', fn () => expect(1)->toBe(1));",
    'no test' => '<?php covers(\\App\\Actions\\Agenda\\CriarAgendamento::class);',
    'test without assertion' => "<?php covers(\\App\\Actions\\Agenda\\CriarAgendamento::class);\nit('x', function () {});",
]);
