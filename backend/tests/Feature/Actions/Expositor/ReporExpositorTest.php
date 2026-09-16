<?php

declare(strict_types=1);

use App\Actions\Expositor\ReporExpositor;
use App\Data\Expositor\ReporExpositorData;
use App\Enums\TipoMovimentoExpositor;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Support\Str;

covers(ReporExpositor::class);

it('soma a reposição no estoque com uma entrada por bebida e não repete com a mesma chave', function () {
    $heineken = Produto::factory()->expositor()->create(['estoque' => 2]);
    $soda = Produto::factory()->expositor()->create(['estoque' => 0]);
    $user = User::factory()->create();
    $dados = new ReporExpositorData((string) Str::uuid(), [$heineken->id => 12, $soda->id => 6]);

    $repostas = app(ReporExpositor::class)->handle($dados, $user);
    $repetidas = app(ReporExpositor::class)->handle($dados, $user);

    expect($repostas)->toBe(2)
        ->and($repetidas)->toBe(0)
        ->and($heineken->refresh()->estoque)->toBe(14)
        ->and($soda->refresh()->estoque)->toBe(6)
        ->and(MovimentoExpositor::query()->where('tipo', TipoMovimentoExpositor::Entrada)->where('registrado_por', $user->id)->count())->toBe(2);
});
