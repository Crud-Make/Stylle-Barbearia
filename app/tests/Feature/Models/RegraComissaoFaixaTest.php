<?php

declare(strict_types=1);

use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;

covers(RegraComissaoFaixa::class);

it('updates only the tier it was loaded from', function () {
    $regra = RegraComissao::factory()->create();
    $outraRegra = RegraComissao::factory()->create();
    RegraComissaoFaixa::factory()->for($regra)->create(['a_partir_de' => 0, 'percentual' => '30.00']);
    $segunda = RegraComissaoFaixa::factory()->for($regra)->create(['a_partir_de' => 40, 'percentual' => '40.00']);
    RegraComissaoFaixa::factory()->for($outraRegra)->create(['a_partir_de' => 40, 'percentual' => '35.00']);

    $segunda->update(['a_partir_de' => 50, 'percentual' => '45.00']);

    expect($regra->faixas()->orderBy('a_partir_de')->pluck('percentual', 'a_partir_de')->all())
        ->toBe([0 => '30.00', 50 => '45.00'])
        ->and($outraRegra->faixas()->pluck('percentual', 'a_partir_de')->all())
        ->toBe([40 => '35.00']);
});

it('deletes only the tier it was loaded from', function () {
    $regra = RegraComissao::factory()->create();
    $outraRegra = RegraComissao::factory()->create();
    RegraComissaoFaixa::factory()->for($regra)->create(['a_partir_de' => 0]);
    $segunda = RegraComissaoFaixa::factory()->for($regra)->create(['a_partir_de' => 40]);
    RegraComissaoFaixa::factory()->for($outraRegra)->create(['a_partir_de' => 40]);

    $segunda->delete();

    expect($regra->faixas()->pluck('a_partir_de')->all())->toBe([0])
        ->and($outraRegra->faixas()->pluck('a_partir_de')->all())->toBe([40]);
});
