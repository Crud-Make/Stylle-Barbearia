<?php

declare(strict_types=1);

/*
| Cada barbearia roda numa instalação própria e MARCA (config/marca.php) escolhe a marca. Uma marca
| sem algum arquivo em public/marcas/<marca>/ quebraria a logo, o favicon ou o app do barbeiro.
*/

/**
 * Lê config/marca.php com MARCA trocado, como uma instalação daquela barbearia leria.
 *
 * @return array<string, mixed>
 */
function marcaCom(?string $escolhida): array
{
    // env() lê $_SERVER antes do putenv(), e o .env (cópia do .env.example) já define MARCA ali.
    [$server, $ambiente] = [$_SERVER, $_ENV];
    $antes = getenv('MARCA');
    unset($_SERVER['MARCA'], $_ENV['MARCA']);
    putenv('MARCA');

    if ($escolhida !== null) {
        $_SERVER['MARCA'] = $escolhida;
    }

    try {
        return require config_path('marca.php');
    } finally {
        [$_SERVER, $_ENV] = [$server, $ambiente];
        $antes === false ? putenv('MARCA') : putenv("MARCA={$antes}");
    }
}

it('falls back to Stally\'s when MARCA is missing or unknown', function (?string $escolhida) {
    expect(marcaCom($escolhida))->toMatchArray(['slug' => 'stallys', 'nome' => "Stally's"]);
})->with(['missing' => [null], 'unknown' => ['outra']]);

it('picks the brand named by MARCA', function () {
    expect(marcaCom('instinto'))->toMatchArray([
        'slug' => 'instinto',
        'nome_completo' => 'Instinto Barbearia',
        'logo_escura' => false,
    ]);
});

it('ships every file each brand needs', function (string $marca, string $arquivo) {
    expect(public_path("marcas/{$marca}/{$arquivo}"))->toBeFile();
})->with(['stallys', 'instinto'])->with([
    'logo.png', 'icone.png', 'favicon.ico', 'apple-touch-icon.png',
    'icone-barbeiro-192.png', 'icone-barbeiro-512.png', 'barbeiro.webmanifest',
]);

it('points each app manifest at its own brand icons', function (string $marca) {
    $manifesto = json_decode((string) file_get_contents(public_path("marcas/{$marca}/barbeiro.webmanifest")), true);

    expect(collect($manifesto['icons'])->pluck('src')->all())
        ->each->toStartWith("/marcas/{$marca}/");
})->with(['stallys', 'instinto']);
