<?php

declare(strict_types=1);

use App\Actions\Caixa\ApagarAtendimento;
use App\Models\Atendimento;
use App\Models\Servico;
use Illuminate\Support\Facades\DB;

covers(ApagarAtendimento::class);

it('apaga o lançamento e leva junto os serviços dele', function () {
    $atendimento = Atendimento::factory()->create(['valor' => '30.00']);
    $corte = Servico::factory()->create(['preco' => '30.00']);
    $atendimento->servicos()->attach($corte->id, ['preco' => '30.00']);
    $outro = Atendimento::factory()->create(['valor' => '45.00']);

    app(ApagarAtendimento::class)->handle($atendimento);

    expect(Atendimento::query()->whereKey($atendimento->id)->exists())->toBeFalse()
        ->and(DB::table('atendimento_servicos')->where('atendimento_id', $atendimento->id)->count())->toBe(0)
        ->and(Servico::query()->whereKey($corte->id)->exists())->toBeTrue()
        ->and(Atendimento::query()->whereKey($outro->id)->exists())->toBeTrue();
});
