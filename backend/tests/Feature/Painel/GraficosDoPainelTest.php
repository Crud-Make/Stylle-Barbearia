<?php

declare(strict_types=1);

use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Models\Atendimento;
use App\Models\Profissional;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

/*
|--------------------------------------------------------------------------
| Gráficos na tela do painel: props por papel (PD-26 a PD-28)
|--------------------------------------------------------------------------
*/

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-19 12:00:00', 'America/Sao_Paulo'));

    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    $this->usuarioDoEduardo = User::factory()->create();
    $this->eduardo->update(['user_id' => $this->usuarioDoEduardo->id]);

    Atendimento::factory()->for($this->eduardo, 'profissional')->create([
        'data' => '2026-09-19', 'hora' => '10:00', 'valor' => '45.00', 'forma_pagamento' => FormaPagamento::Pix,
    ]);
    Atendimento::factory()->create([
        'data' => '2026-09-18', 'hora' => '15:00', 'valor' => '35.00', 'forma_pagamento' => FormaPagamento::Dinheiro,
    ]);
});

it('manda ao dono os três gráficos com os valores em R$', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->get(route('dashboard', ['data' => '2026-09-19']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('graficos.porDia', 14)
            ->where('graficos.porDia.13.data', '2026-09-19')
            ->where('graficos.porDia.13.atendimentos', 1)
            ->where('graficos.porDia.13.faturamentoCentavos', 4500)
            ->has('graficos.formasDePagamento', 1)
            ->where('graficos.formasDePagamento.0.forma', 'pix')
            ->where('graficos.formasDePagamento.0.valorCentavos', 4500)
            ->has('graficos.horarios')
            ->etc());
});

it('omite da atendente os valores em R$ dos gráficos, sem zerá-los', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->get(route('dashboard', ['data' => '2026-09-19']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('graficos.porDia.13.atendimentos', 1)
            ->missing('graficos.porDia.13.faturamentoCentavos')
            ->where('graficos.formasDePagamento.0.atendimentos', 1)
            ->missing('graficos.formasDePagamento.0.valorCentavos')
            ->etc());
});

it('entrega ao barbeiro só os gráficos dos cortes dele', function () {
    Atendimento::factory()->create([
        'data' => '2026-09-19', 'hora' => '16:00', 'valor' => '60.00', 'forma_pagamento' => FormaPagamento::Cartao,
    ]);

    $this->actingAs($this->usuarioDoEduardo)
        ->get(route('dashboard', ['data' => '2026-09-19']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('graficos.porDia.13.atendimentos', 1)
            ->has('graficos.formasDePagamento', 1)
            ->where('graficos.formasDePagamento.0.forma', 'pix')
            ->etc());
});
