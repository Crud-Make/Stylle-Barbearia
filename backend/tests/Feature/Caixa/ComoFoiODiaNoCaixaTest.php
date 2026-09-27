<?php

declare(strict_types=1);

use App\Data\Caixa\ComoFoiODiaData;
use App\Enums\Papel;
use App\Models\Atendimento;
use App\Models\Caixa;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(ComoFoiODiaData::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-26 19:30:00', 'America/Sao_Paulo')));

it('mostra o placar do dia no caixa depois de fechado', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->fechado()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id]);
    Atendimento::factory()->count(3)->create(['data' => '2026-09-19', 'valor' => '30.00']);
    Atendimento::factory()->count(4)->create(['data' => '2026-09-26', 'valor' => '30.00']);

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('comoFoiODia.data', '2026-09-26')
            ->where('comoFoiODia.atendimentos', 4)
            ->where('comoFoiODia.faturamentoCentavos', 12000)
            ->where('comoFoiODia.diferencaParaSemanaPassada', 1)
            ->where('comoFoiODia.recorde', 'mes'));
});

it('não mostra o placar com o caixa do dia aberto', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id]);

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page->where('comoFoiODia', null));
});
