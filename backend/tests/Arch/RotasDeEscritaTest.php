<?php

declare(strict_types=1);

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as Rota;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Rota que escreve valida com Form Request
|--------------------------------------------------------------------------
|
| Toda rota da aplicação com POST, PUT, PATCH ou DELETE precisa receber uma subclasse de
| FormRequest no método do controller (ou na closure). Validação inline ($request->validate())
| não conta: o Form Request é o contrato de entrada que o front espelha em Zod.
|
| "Da aplicação" é o handler escrito aqui: controller em App\ ou closure definida dentro do
| projeto (fora de vendor/). Rotas de pacote (Fortify, Passkeys) e controllers do framework
| registrados pelas rotas (Route::redirect, Route::inertia) ficam de fora: não são código nosso
| e não leem a entrada.
|
*/

pest()->extend(TestCase::class);

/**
 * Métodos HTTP que alteram estado.
 *
 * @var list<string>
 */
const METODOS_DE_ESCRITA = ['POST', 'PUT', 'PATCH', 'DELETE'];

/**
 * Rotas de escrita da aplicação cujo handler não recebe um FormRequest, como "MÉTODO uri → handler".
 *
 * @return list<string>
 */
function rotasDeEscritaSemFormRequest(): array
{
    $violacoes = [];

    foreach (Route::getRoutes()->getRoutes() as $rota) {
        $metodos = array_values(array_intersect($rota->methods(), METODOS_DE_ESCRITA));
        $handler = handlerDaAplicacao($rota);

        if ($metodos === [] || $handler === null || recebeFormRequest($handler)) {
            continue;
        }

        $violacoes[] = implode('|', $metodos).' '.$rota->uri().' → '.$rota->getActionName();
    }

    sort($violacoes);

    return $violacoes;
}

/**
 * Reflexão do método de controller ou da closure que atende a rota, se o código for da aplicação.
 */
function handlerDaAplicacao(Rota $rota): ?ReflectionFunctionAbstract
{
    $uses = $rota->getAction('uses');

    if ($uses instanceof Closure) {
        $closure = new ReflectionFunction($uses);
        $arquivo = (string) $closure->getFileName();

        return str_starts_with($arquivo, base_path().'/') && ! str_starts_with($arquivo, base_path('vendor').'/')
            ? $closure
            : null;
    }

    [$controller, $metodo] = array_pad(explode('@', $rota->getActionName(), 2), 2, '__invoke');

    return str_starts_with($controller, 'App\\') ? new ReflectionMethod($controller, $metodo) : null;
}

function recebeFormRequest(ReflectionFunctionAbstract $handler): bool
{
    foreach ($handler->getParameters() as $parametro) {
        $tipo = $parametro->getType();

        if ($tipo instanceof ReflectionNamedType && is_subclass_of($tipo->getName(), FormRequest::class)) {
            return true;
        }
    }

    return false;
}

it('validates every application write route with a form request', function () {
    expect(rotasDeEscritaSemFormRequest())->toBe([]);
});

it('flags an application write route that validates without a form request', function () {
    Route::patch('rota-de-teste/{id}', fn (Request $request, int $id) => $id);
    Route::delete('rota-de-teste/{id}', fn (int $id) => $id);

    expect(rotasDeEscritaSemFormRequest())->toBe([
        'DELETE rota-de-teste/{id} → Closure',
        'PATCH rota-de-teste/{id} → Closure',
    ]);
});

it('ignores read-only routes and handlers outside the application', function () {
    Route::get('rota-de-leitura', fn (Request $request) => 'ok');
    Route::post('redireciona-de-teste', '\Illuminate\Routing\RedirectController')
        ->defaults('destination', '/')
        ->defaults('status', 302);

    expect(rotasDeEscritaSemFormRequest())->toBe([]);
});
