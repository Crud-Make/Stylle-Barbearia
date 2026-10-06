<?php

declare(strict_types=1);

use App\Actions\Fiado\AlterarFiado;
use App\Data\Fiado\AlterarFiadoData;
use App\Exceptions\FiadoNaoAlterado;
use App\Models\Fiado;

covers(AlterarFiado::class);

it('corrige valor, data e descrição do débito em aberto', function () {
    $fiado = Fiado::factory()->create(['valor' => '30.00', 'data' => '2026-09-26', 'descricao' => 'Corte']);

    app(AlterarFiado::class)->handle($fiado, new AlterarFiadoData('25.00', '2026-09-25', null));

    $fiado->refresh();
    expect($fiado->valor)->toBe('25.00')
        ->and($fiado->data->toDateString())->toBe('2026-09-25')
        ->and($fiado->descricao)->toBeNull();
});

it('não altera débito já pago', function () {
    $fiado = Fiado::factory()->quitado()->create(['valor' => '30.00']);

    expect(fn () => app(AlterarFiado::class)->handle($fiado, new AlterarFiadoData('10.00', '2026-09-25', null)))
        ->toThrow(FiadoNaoAlterado::class, 'Esse débito já foi pago e não pode mais ser alterado.')
        ->and($fiado->refresh()->valor)->toBe('30.00');
});
