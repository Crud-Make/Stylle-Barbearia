<?php

declare(strict_types=1);

use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Http\Requests\Caixa\ApagarAtendimentoRequest;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Profissional;
use App\Models\Servico;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(ApagarAtendimentoRequest::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-18 10:40:00', 'America/Sao_Paulo'));
    $this->caixa = Caixa::factory()->create(['data' => '2026-09-18']);
    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    $this->corte = Servico::factory()->create(['nome' => 'Cabelo', 'preco' => '30.00']);
    $this->atendimento = Atendimento::factory()->create([
        'data' => '2026-09-18', 'profissional_id' => $this->eduardo->id, 'valor' => '30.00',
        'forma_pagamento' => FormaPagamento::Pix, 'caixinha' => '0.00',
    ]);
    $this->atendimento->servicos()->attach($this->corte->id, ['preco' => '30.00']);
});

it('apaga o lançamento errado e tira o valor do caixa do dia', function () {
    $ariele = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($ariele)
        ->delete(route('caixa.atendimentos.destroy', [$this->caixa, $this->atendimento]))
        ->assertRedirect(route('caixa.index'))
        ->assertInertiaFlash('toast.message', 'Atendimento apagado.');

    $this->actingAs($ariele)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.totalCentavos', 0)
            ->has('caixa.atendimentosDeHoje', 0));

    expect(Atendimento::query()->whereKey($this->atendimento->id)->exists())->toBeFalse();
});

it('não apaga com o caixa fechado, por barbeiro, corte de plano nem atendimento de outro dia', function () {
    $dono = usuarioDaEquipe();
    $rota = fn (Atendimento $a) => route('caixa.atendimentos.destroy', [$this->caixa, $a]);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->delete($rota($this->atendimento))->assertForbidden();

    $plano = Atendimento::factory()->doPlano()->create(['data' => '2026-09-18']);
    $this->actingAs($dono)->delete($rota($plano))->assertForbidden();

    $ontem = Atendimento::factory()->create(['data' => '2026-09-17', 'forma_pagamento' => FormaPagamento::Pix]);
    $this->actingAs($dono)->delete($rota($ontem))->assertForbidden();

    $this->caixa->update(['fechado_em' => now(), 'fechado_por' => $dono->id, 'valor_contado' => '0.00']);
    $this->actingAs($dono)->delete($rota($this->atendimento))->assertForbidden();

    expect(Atendimento::query()->whereKey($this->atendimento->id)->exists())->toBeTrue()
        ->and(Atendimento::query()->whereKey($plano->id)->exists())->toBeTrue()
        ->and(Atendimento::query()->whereKey($ontem->id)->exists())->toBeTrue();
});
