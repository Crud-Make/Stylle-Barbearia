<?php

declare(strict_types=1);

use App\Actions\Fotos\GuardarFoto;
use App\Data\FotoEnviadaData;
use App\Exceptions\FotoNaoGravada;
use App\Support\Fotos;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

covers(GuardarFoto::class);

it('grava na pasta pedida com nome único e a extensão do conteúdo', function () {
    $disco = discoDeFotosFalso();
    $arquivo = fotoDeTeste('webp');

    $caminho = app(GuardarFoto::class)->handle(new FotoEnviadaData($arquivo->getPathname(), 'webp'), Fotos::CARDAPIO);
    $outro = app(GuardarFoto::class)->handle(new FotoEnviadaData($arquivo->getPathname(), 'webp'), Fotos::CARDAPIO);

    expect($caminho)->toMatch('#^cardapio/[0-9a-f-]{36}\.webp$#')->not->toBe($outro);
    expect($disco->exists($caminho))->toBeTrue();
});

it('avisa quando o disco recusa a gravação', function () {
    $disco = Mockery::mock(Filesystem::class);
    $disco->shouldReceive('putFileAs')->once()->andReturnFalse();
    Storage::set(Config::string('filesystems.fotos'), $disco);

    expect(fn () => app(GuardarFoto::class)->handle(new FotoEnviadaData(fotoDeTeste()->getPathname(), 'png'), Fotos::EQUIPE))
        ->toThrow(FotoNaoGravada::class, 'Não foi possível guardar a foto. Tente de novo.');
});
