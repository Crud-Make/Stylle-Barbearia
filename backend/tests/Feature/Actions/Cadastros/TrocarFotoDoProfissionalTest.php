<?php

declare(strict_types=1);

use App\Actions\Cadastros\TrocarFotoDoProfissional;
use App\Data\FotoEnviadaData;
use App\Models\Profissional;

covers(TrocarFotoDoProfissional::class);

/** Foto num arquivo temporário que dura o teste todo, como o upload deixa para a Action. */
function fotoParaTrocar(): FotoEnviadaData
{
    $caminho = (string) tempnam(sys_get_temp_dir(), 'foto');
    file_put_contents($caminho, (string) fotoDeTeste()->get());

    return new FotoEnviadaData(caminhoTemporario: $caminho, extensao: 'png');
}

it('grava a foto nova e apaga a antiga do disco', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/antiga.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/antiga.png']);

    app(TrocarFotoDoProfissional::class)->handle($profissional, fotoParaTrocar());

    $nova = (string) $profissional->refresh()->foto_path;
    expect($nova)->toStartWith('profissionais/')->not->toBe('profissionais/antiga.png');
    $disco->assertExists($nova);
    $disco->assertMissing('profissionais/antiga.png');
});

it('põe a primeira foto em quem só tinha as iniciais', function () {
    $disco = discoDeFotosFalso();
    $profissional = Profissional::factory()->create(['foto_path' => null]);

    app(TrocarFotoDoProfissional::class)->handle($profissional, fotoParaTrocar());

    $disco->assertExists((string) $profissional->refresh()->foto_path);
});

it('apaga a foto nova e mantém a antiga quando o salvar falha', function () {
    $disco = discoDeFotosFalso();
    $disco->put('profissionais/antiga.png', 'x');
    $profissional = Profissional::factory()->create(['foto_path' => 'profissionais/antiga.png']);
    Profissional::updating(fn () => throw new RuntimeException('banco caiu'));

    expect(fn () => app(TrocarFotoDoProfissional::class)->handle($profissional, fotoParaTrocar()))
        ->toThrow(RuntimeException::class, 'banco caiu');

    $disco->assertExists('profissionais/antiga.png');
    expect($disco->allFiles('profissionais'))->toBe(['profissionais/antiga.png']);
});
