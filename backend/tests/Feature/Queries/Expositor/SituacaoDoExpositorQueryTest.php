<?php

declare(strict_types=1);

use App\Enums\TipoMovimentoExpositor;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;
use App\Queries\Expositor\SituacaoDoExpositorQuery;
use Carbon\CarbonImmutable;

covers(SituacaoDoExpositorQuery::class);

it('soma as unidades, conta quem pede reposição e traz as 10 movimentações mais recentes', function () {
    $heineken = Produto::factory()->expositor()->create(['nome' => 'Heineken', 'estoque' => 10]);
    Produto::factory()->expositor()->create(['nome' => 'Uva', 'estoque' => 1]);
    Produto::factory()->expositor()->create(['nome' => 'Soda', 'estoque' => 3]);
    $dono = User::factory()->create(['name' => 'Luan']);

    $this->travelTo(CarbonImmutable::parse('2026-09-16 08:00:00', 'America/Sao_Paulo'));
    MovimentoExpositor::factory()->count(10)->for($heineken)->create();
    $this->travelTo(CarbonImmutable::parse('2026-09-16 14:30:00', 'America/Sao_Paulo'));
    MovimentoExpositor::factory()->for($heineken)->create(['tipo' => TipoMovimentoExpositor::Saida, 'quantidade' => 2, 'registrado_por' => $dono->id]);

    $situacao = app(SituacaoDoExpositorQuery::class)->handle();

    expect($situacao->totalDeItens)->toBe(14)
        ->and($situacao->precisamDeReposicao)->toBe(2)
        ->and($situacao->movimentos)->toHaveCount(10)
        ->and($situacao->movimentos[0]->toArray())->toMatchArray([
            'quando' => '16/09 14:30',
            'bebida' => 'Heineken',
            'tipo' => 'saida',
            'quantidade' => -2,
            'quem' => 'Luan',
        ]);
});
