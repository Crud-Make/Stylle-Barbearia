<?php

declare(strict_types=1);

use App\Actions\Planos\AlterarAssinatura;
use App\Data\Planos\AlterarAssinaturaData;
use App\Models\Assinatura;
use App\Models\Cliente;

covers(AlterarAssinatura::class);

it('troca o cliente, o vendedor e a observação sem mexer no valor nem na validade', function () {
    $assinatura = Assinatura::factory()->create(['valor_pago' => '110.00', 'inicio' => '2026-10-05', 'fim' => '2026-11-04', 'observacao' => 'antiga']);
    $pedro = Cliente::factory()->create();

    $alterada = app(AlterarAssinatura::class)->handle($assinatura, new AlterarAssinaturaData(clienteId: $pedro->id, vendedorId: null, observacao: null));

    expect($alterada->cliente_id)->toBe($pedro->id)
        ->and($alterada->vendedor_id)->toBeNull()
        ->and($alterada->observacao)->toBeNull()
        ->and($alterada->refresh()->valor_pago)->toBe('110.00')
        ->and($alterada->fim?->toDateString())->toBe('2026-11-04');
});
