<?php

declare(strict_types=1);

use Illuminate\Console\Events\CommandStarting;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

/*
|--------------------------------------------------------------------------
| Trava de escrita fora dos Postgres locais
|--------------------------------------------------------------------------
|
| Comando do Artisan que escreve no banco só roda contra os Postgres locais (teste e dev), e o
| RefreshDatabase dos testes só contra o de teste; o resto exige liberação explícita.
| Nos testes o Artisan não reencaminha os eventos do Symfony, então o evento é disparado à mão.
|
*/

const URL_REMOTA_DE_TESTE = 'postgresql://stally_app:segredo@db.stally.com.br:5432/stally';

/**
 * Dispara o evento que o Artisan emite antes de rodar o comando.
 *
 * @param  array<string, string>  $parametros
 */
function iniciarComando(string $comando, array $parametros = []): void
{
    event(new CommandStarting($comando, new ArrayInput($parametros), new NullOutput));
}

it('refuses database writing commands against a remote database', function (string $comando) {
    config(['database.connections.pgsql.url' => URL_REMOTA_DE_TESTE]);

    expect(fn () => iniciarComando($comando))->toThrow(
        RuntimeException::class,
        "\"{$comando}\" recusado: a conexão [pgsql] aponta para pgsql://db.stally.com.br:5432/stally",
    );
})->with(['db', 'db:seed', 'db:wipe', 'migrate', 'migrate:fresh', 'migrate:install', 'migrate:refresh', 'migrate:reset', 'migrate:rollback', 'schema:dump', 'tinker']);

it('checks the connection chosen with --database', function () {
    config(['database.connections.remota' => ['driver' => 'pgsql', 'url' => URL_REMOTA_DE_TESTE]]);

    expect(fn () => iniciarComando('migrate', ['--database' => 'remota']))
        ->toThrow(RuntimeException::class, 'a conexão [remota] aponta para');
});

it('lets database writing commands run against the local test database', function () {
    iniciarComando('migrate');
    iniciarComando('migrate', ['--database' => '']);

    expect(config('database.connections.pgsql.url'))->toContain('127.0.0.1:54329');
});

it('lets database writing commands run against the local dev database', function () {
    config(['database.connections.pgsql.url' => 'postgresql://postgres:postgres@127.0.0.1:54330/stally_dev?sslmode=disable']);

    iniciarComando('migrate:fresh');

    expect(config('database.connections.pgsql.url'))->toContain('127.0.0.1:54330');
});

it('lets other commands run against a remote database', function () {
    config(['database.connections.pgsql.url' => URL_REMOTA_DE_TESTE]);

    iniciarComando('about');
    iniciarComando('db:show');

    expect(config('database.connections.pgsql.url'))->toBe(URL_REMOTA_DE_TESTE);
});

it('lets a remote write run only when explicitly released', function () {
    config([
        'database.connections.pgsql.url' => URL_REMOTA_DE_TESTE,
        'database.liberar_escrita_remota' => true,
    ]);

    iniciarComando('migrate');

    expect(config('database.liberar_escrita_remota'))->toBeTrue();
});

it('refuses to set up tests against a database that is not the local test one', function (string $url, string $destino) {
    config(['database.connections.pgsql.url' => $url]);

    expect(fn () => $this->ensureTestDatabase())->toThrow(
        RuntimeException::class,
        "Testes recusados: a conexão [pgsql] aponta para {$destino}",
    );
})->with([
    'remote' => [URL_REMOTA_DE_TESTE, 'pgsql://db.stally.com.br:5432/stally'],
    'local dev' => ['postgresql://postgres:postgres@127.0.0.1:54330/stally_dev', 'pgsql://127.0.0.1:54330/stally_dev'],
]);

it('ignores a cached configuration while testing', function () {
    expect(app()->configurationIsCached())->toBeFalse()
        ->and(app()->getCachedConfigPath())->not->toBe(base_path('bootstrap/cache/config.php'));
});
