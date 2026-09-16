<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Camadas
|--------------------------------------------------------------------------
|
| O Deptrac (deptrac.yaml, composer arch:layers) guarda as dependências entre classes. O que
| ele não enxerga fica aqui: as funções globais do Laravel que dão acesso a HTTP e o uso de
| env() fora de config/.
|
*/

/**
 * Helpers globais que leem ou escrevem a requisição/resposta HTTP.
 *
 * @var list<string>
 */
const HELPERS_HTTP = [
    'abort', 'abort_if', 'abort_unless', 'back', 'cookie', 'redirect', 'request', 'response',
    'session', 'to_action', 'to_route', 'url', 'route',
];

arch('models know nothing about HTTP')
    ->expect('App\Models')
    ->not->toUse([
        'Illuminate\Http', 'Illuminate\Routing', 'Illuminate\Foundation\Http', 'Inertia',
        'Symfony\Component\HttpFoundation', 'App\Http', 'App\Actions',
        ...HELPERS_HTTP,
    ]);

arch('domain classes do not reach for HTTP helpers')
    ->expect(['App\Actions', 'App\Data', 'App\Enums', 'App\Policies', 'App\Exceptions', 'App\Rules', 'App\Support'])
    ->not->toUse(HELPERS_HTTP);

// Os contratos do Fortify (App\Actions\Fortify) seguem a interface dele (create, reset).
arch('actions are final')
    ->expect('App\Actions')
    ->classes()
    ->toBeFinal()
    ->ignoring('App\Actions\Fortify');

arch('actions run through handle')
    ->expect('App\Actions')
    ->classes()
    ->toHaveMethod('handle')
    ->ignoring('App\Actions\Fortify');

arch('actions expose no public method besides handle')
    ->expect('App\Actions')
    ->classes()
    ->not->toHavePublicMethodsBesides(['__construct', 'handle'])
    ->ignoring('App\Actions\Fortify');

it('calls env() only inside config files', function () {
    $raiz = dirname(__DIR__, 2);
    $arquivos = new RegexIterator(
        new RecursiveIteratorIterator(new RecursiveDirectoryIterator($raiz, FilesystemIterator::SKIP_DOTS)),
        '#^'.preg_quote($raiz, '#').'/(app|bootstrap|database|routes)/.+\.php$#',
    );
    $comEnv = [];

    foreach ($arquivos as $arquivo) {
        if (chamaEnv((string) file_get_contents($arquivo->getPathname()))) {
            $comEnv[] = substr($arquivo->getPathname(), strlen($raiz) + 1);
        }
    }

    expect($comEnv)->toBe([]);
});

/**
 * Diz se o código chama a função global env(), ignorando métodos e funções de mesmo nome.
 */
function chamaEnv(string $codigo): bool
{
    $tokens = array_values(array_filter(
        PhpToken::tokenize($codigo),
        fn (PhpToken $token): bool => ! $token->isIgnorable(),
    ));

    foreach ($tokens as $indice => $token) {
        $anterior = $tokens[$indice - 1] ?? null;
        $proximo = $tokens[$indice + 1] ?? null;

        if (in_array(strtolower(ltrim($token->text, '\\')), ['env'], true)
            && $token->is([T_STRING, T_NAME_FULLY_QUALIFIED])
            && $proximo?->text === '('
            && ! $anterior?->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW])) {
            return true;
        }
    }

    return false;
}
