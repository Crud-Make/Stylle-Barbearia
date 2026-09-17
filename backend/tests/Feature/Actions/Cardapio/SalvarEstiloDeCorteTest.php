<?php

declare(strict_types=1);

use App\Actions\Cardapio\SalvarEstiloDeCorte;
use App\Data\Cardapio\SalvarEstiloDeCorteData;
use App\Data\FotoEnviadaData;
use App\Enums\CategoriaDeCorte;
use App\Models\EstiloDeCorte;
use App\Models\Servico;
use Illuminate\Database\UniqueConstraintViolationException;

covers(SalvarEstiloDeCorte::class);

function dadosDoEstilo(Servico $servico, ?FotoEnviadaData $foto = null, bool $removerFoto = false, string $nome = 'Low fade'): SalvarEstiloDeCorteData
{
    return new SalvarEstiloDeCorteData($nome, 'Degradê baixo', CategoriaDeCorte::Degrade, $servico->id, true, $foto, $removerFoto);
}

function fotoDoEstilo(string $tipo = 'png'): FotoEnviadaData
{
    // O arquivo temporário some quando o UploadedFile sai de escopo: guarda até o fim do teste.
    static $vivos = [];
    $arquivo = $vivos[] = fotoDeTeste($tipo);

    return new FotoEnviadaData($arquivo->getPathname(), $tipo);
}

beforeEach(function () {
    $this->disco = discoDeFotosFalso();
    $this->servico = Servico::factory()->create();
});

it('cadastra com foto e, ao editar sem foto nova, mantém a atual', function () {
    $estilo = app(SalvarEstiloDeCorte::class)->handle(dadosDoEstilo($this->servico, fotoDoEstilo()));
    $foto = $estilo->foto_path;

    app(SalvarEstiloDeCorte::class)->handle(dadosDoEstilo($this->servico), $estilo);

    expect($foto)->toStartWith('cardapio/')->toEndWith('.png')
        ->and($estilo->refresh()->foto_path)->toBe($foto)
        ->and($estilo->descricao)->toBe('Degradê baixo')
        ->and($this->disco->allFiles())->toBe([$foto]);
});

it('troca a foto apagando a antiga e remove a foto quando pedido', function () {
    $estilo = app(SalvarEstiloDeCorte::class)->handle(dadosDoEstilo($this->servico, fotoDoEstilo()));

    app(SalvarEstiloDeCorte::class)->handle(dadosDoEstilo($this->servico, fotoDoEstilo('webp')), $estilo);
    expect($this->disco->allFiles())->toBe([$estilo->refresh()->foto_path])->and($estilo->foto_path)->toEndWith('.webp');

    app(SalvarEstiloDeCorte::class)->handle(dadosDoEstilo($this->servico, removerFoto: true), $estilo);
    expect($estilo->refresh()->foto_path)->toBeNull()->and($this->disco->allFiles())->toBe([]);
});

it('apaga a foto nova e mantém a antiga quando salvar falha', function () {
    $estilo = app(SalvarEstiloDeCorte::class)->handle(dadosDoEstilo($this->servico, fotoDoEstilo()));
    EstiloDeCorte::factory()->create(['nome' => 'Mid fade']);

    expect(fn () => app(SalvarEstiloDeCorte::class)->handle(dadosDoEstilo($this->servico, fotoDoEstilo('jpg'), nome: 'Mid fade'), $estilo))
        ->toThrow(UniqueConstraintViolationException::class)
        ->and($this->disco->allFiles())->toBe([$estilo->refresh()->foto_path]);
});
