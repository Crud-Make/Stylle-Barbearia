<?php

declare(strict_types=1);

use App\Actions\Painel\SalvarMeta;
use App\Data\Painel\SalvarMetaData;
use App\Enums\Periodo;
use App\Models\Meta;
use App\Models\Profissional;

covers(SalvarMeta::class, SalvarMetaData::class);

function salvarMeta(?string $profissionalId, Periodo $periodo, int $atendimentos): Meta
{
    return app(SalvarMeta::class)->handle(new SalvarMetaData(
        profissionalId: $profissionalId,
        periodo: $periodo,
        atendimentos: $atendimentos,
    ));
}

it('cria a meta do barbeiro que ainda não tinha', function () {
    $luan = Profissional::factory()->dono()->create(['nome' => 'Luan']);

    $meta = salvarMeta($luan->id, Periodo::Semanal, 55);

    expect($meta->atendimentos)->toBe(55)
        ->and($meta->periodo)->toBe(Periodo::Semanal)
        ->and($meta->profissional_id)->toBe($luan->id)
        ->and(Meta::query()->count())->toBe(1);
});

it('troca o número sem criar meta nova', function () {
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    Meta::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 30]);

    $meta = salvarMeta($eduardo->id, Periodo::Semanal, 40);

    expect($meta->atendimentos)->toBe(40)
        ->and(Meta::query()->where('profissional_id', $eduardo->id)->count())->toBe(1);
});

it('troca o período e apaga a meta do período antigo', function () {
    $neto = Profissional::factory()->create(['nome' => 'Neto']);
    Meta::factory()->for($neto, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 12]);

    salvarMeta($neto->id, Periodo::Mensal, 50);

    $metas = Meta::query()->where('profissional_id', $neto->id)->get();

    expect($metas)->toHaveCount(1)
        ->and($metas->first()?->periodo)->toBe(Periodo::Mensal)
        ->and($metas->first()?->atendimentos)->toBe(50);
});

it('salva a meta da barbearia sem tocar na dos barbeiros', function () {
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    Meta::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 30]);
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);

    $meta = salvarMeta(null, Periodo::Mensal, 350);

    expect($meta->profissional_id)->toBeNull()
        ->and($meta->atendimentos)->toBe(350)
        ->and(Meta::query()->whereNull('profissional_id')->count())->toBe(1)
        ->and(Meta::query()->where('profissional_id', $eduardo->id)->first()?->atendimentos)->toBe(30);
});

it('salvar a mesma meta duas vezes dá no mesmo', function () {
    $luan = Profissional::factory()->dono()->create(['nome' => 'Luan']);

    salvarMeta($luan->id, Periodo::Semanal, 55);
    $meta = salvarMeta($luan->id, Periodo::Semanal, 55);

    expect($meta->atendimentos)->toBe(55)
        ->and(Meta::query()->count())->toBe(1);
});
