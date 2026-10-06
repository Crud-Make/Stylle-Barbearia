<?php

declare(strict_types=1);

use App\Actions\Fiado\LancarFiado;
use App\Data\Fiado\LancarFiadoData;
use App\Models\Cliente;
use App\Models\Fiado;
use Illuminate\Support\Str;

covers(LancarFiado::class);

it('lança o débito em aberto e não duplica no segundo envio', function () {
    $cliente = Cliente::factory()->create();
    $dados = new LancarFiadoData((string) Str::uuid(), $cliente->id, '45.50', '2026-09-20', 'Corte de agosto');

    $primeiro = app(LancarFiado::class)->handle($dados);
    $segundo = app(LancarFiado::class)->handle($dados);

    expect($segundo->id)->toBe($primeiro->id)
        ->and(Fiado::query()->count())->toBe(1)
        ->and($primeiro->refresh()->valor)->toBe('45.50')
        ->and($primeiro->data->toDateString())->toBe('2026-09-20')
        ->and($primeiro->descricao)->toBe('Corte de agosto')
        ->and($primeiro->cliente_id)->toBe($cliente->id)
        ->and($primeiro->estaQuitado())->toBeFalse();
});
