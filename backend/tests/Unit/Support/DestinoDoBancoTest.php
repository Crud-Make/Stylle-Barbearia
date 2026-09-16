<?php

declare(strict_types=1);

use App\Support\DestinoDoBanco;

covers(DestinoDoBanco::class);

it('recognizes the local test Postgres from the connection url', function (string $url) {
    $destino = DestinoDoBanco::daConexao(['driver' => 'pgsql', 'url' => $url, 'host' => 'ignorado', 'port' => '5432']);

    expect($destino->ehOPostgresDeTeste())->toBeTrue();
})->with([
    'ipv4' => 'postgresql://postgres:postgres@127.0.0.1:54329/stally_test?sslmode=disable',
    'localhost' => 'postgresql://postgres:postgres@localhost:54329/stally_test_test_3',
    'ipv6' => 'postgresql://postgres:postgres@[::1]:54329/stally_test',
]);

it('recognizes the local test Postgres from host and port without url', function () {
    $destino = DestinoDoBanco::daConexao(['driver' => 'pgsql', 'url' => null, 'host' => '::1', 'port' => 54329, 'database' => 'stally_test']);

    expect($destino->ehOPostgresDeTeste())->toBeTrue();
});

it('treats every other destination as remote', function (array $conexao) {
    expect(DestinoDoBanco::daConexao($conexao)->ehOPostgresDeTeste())->toBeFalse();
})->with([
    'remote production host' => [['driver' => 'pgsql', 'url' => 'postgresql://stally_app:segredo@db.stally.com.br:5432/stally']],
    'remote host on the test port' => [['driver' => 'pgsql', 'host' => 'db.exemplo.com', 'port' => '54329']],
    'another local Postgres on 5432' => [['driver' => 'pgsql', 'url' => '', 'host' => '127.0.0.1', 'port' => '5432']],
    'other driver on the test port' => [['driver' => 'mysql', 'host' => '127.0.0.1', 'port' => '54329']],
    'no host at all' => [['driver' => 'pgsql', 'port' => '54329']],
]);

it('accepts the local test and dev Postgres as local, but only the test one for tests', function (int $porta, bool $ehTeste) {
    $destino = DestinoDoBanco::daConexao(['driver' => 'pgsql', 'host' => '127.0.0.1', 'port' => $porta]);

    expect($destino->ehUmPostgresLocal())->toBeTrue()
        ->and($destino->ehOPostgresDeTeste())->toBe($ehTeste);
})->with([
    'test' => [54329, true],
    'dev' => [54330, false],
]);

it('does not treat other Postgres as local', function (array $conexao) {
    expect(DestinoDoBanco::daConexao($conexao)->ehUmPostgresLocal())->toBeFalse();
})->with([
    'remote host on the dev port' => [['driver' => 'pgsql', 'host' => 'db.exemplo.com', 'port' => '54330']],
    'another local Postgres on 5432' => [['driver' => 'pgsql', 'host' => '127.0.0.1', 'port' => '5432']],
    'other driver on the dev port' => [['driver' => 'mysql', 'host' => '127.0.0.1', 'port' => '54330']],
]);

it('describes the destination without credentials', function () {
    $destino = DestinoDoBanco::daConexao([
        'driver' => 'pgsql',
        'url' => 'postgresql://stally_app:segredo@db.stally.com.br:5432/stally',
    ]);

    expect($destino->descricao())->toBe('pgsql://db.stally.com.br:5432/stally');
});

it('ignores non scalar values in the connection', function () {
    $destino = DestinoDoBanco::daConexao(['driver' => 'pgsql', 'host' => ['127.0.0.1'], 'port' => '54329', 'database' => ['x']]);

    expect($destino->descricao())->toBe('pgsql://:54329/')
        ->and($destino->ehOPostgresDeTeste())->toBeFalse();
});
