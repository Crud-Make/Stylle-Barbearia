<?php

declare(strict_types=1);

use App\Actions\Expositor\AjustarExpositor;
use App\Data\Expositor\AjustarExpositorData;
use App\Enums\TipoMovimentoExpositor;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;

covers(AjustarExpositor::class);

it('acerta o estoque para a contagem e registra a diferença com sinal e motivo', function () {
    $guarana = Produto::factory()->expositor()->create(['estoque' => 10]);

    $movimento = app(AjustarExpositor::class)->handle($guarana, new AjustarExpositorData(8, 'Duas latas quebradas'), User::factory()->create());

    expect($guarana->refresh()->estoque)->toBe(8)
        ->and($movimento)->not->toBeNull()
        ->tipo->toBe(TipoMovimentoExpositor::Ajuste)
        ->quantidade->toBe(-2)
        ->motivo->toBe('Duas latas quebradas');
});

it('não registra nada quando a contagem bate com o sistema', function () {
    $agua = Produto::factory()->expositor()->create(['estoque' => 7]);

    $movimento = app(AjustarExpositor::class)->handle($agua, new AjustarExpositorData(7, 'Conferência'), User::factory()->create());

    expect($movimento)->toBeNull()
        ->and(MovimentoExpositor::query()->count())->toBe(0);
});
