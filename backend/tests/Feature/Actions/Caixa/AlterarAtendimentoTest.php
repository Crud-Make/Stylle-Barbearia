<?php

declare(strict_types=1);

use App\Actions\Caixa\AlterarAtendimento;
use App\Data\Caixa\AlterarAtendimentoData;
use App\Enums\FormaPagamento;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Models\Servico;
use App\Models\User;
use Carbon\CarbonImmutable;

covers(AlterarAtendimento::class, AlterarAtendimentoData::class);

function alteracao(array $campos = []): AlterarAtendimentoData
{
    return new AlterarAtendimentoData(...[
        'profissionalId' => Profissional::factory()->create()->id,
        'servicoIds' => [Servico::factory()->create(['preco' => '30.00'])->id],
        'valor' => '45.00',
        'formaPagamento' => FormaPagamento::Dinheiro,
        'caixinha' => '5.00',
        'clienteId' => null,
        'clienteNovo' => null,
        'observacao' => null,
        ...$campos,
    ]);
}

it('troca valor, serviços, barbeiro, forma e caixinha e registra quem alterou', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-18 13:40:00'));
    $atendimento = Atendimento::factory()->create(['valor' => '30.00', 'caixinha' => '0.00']);
    $antigo = Servico::factory()->create();
    $atendimento->servicos()->attach($antigo->id, ['preco' => '30.00']);
    $corte = Servico::factory()->create(['preco' => '30.00']);
    $barba = Servico::factory()->create(['preco' => '15.00']);
    $ariele = User::factory()->create();
    $dados = alteracao(['servicoIds' => [$corte->id, $barba->id]]);

    app(AlterarAtendimento::class)->handle($atendimento, $dados, $ariele);

    $atendimento->refresh();
    expect($atendimento->valor)->toBe('45.00')
        ->and($atendimento->caixinha)->toBe('5.00')
        ->and($atendimento->forma_pagamento)->toBe(FormaPagamento::Dinheiro)
        ->and($atendimento->profissional_id)->toBe($dados->profissionalId)
        ->and($atendimento->alterado_por)->toBe($ariele->id)
        ->and($atendimento->alterado_em?->toDateTimeString())->toBe('2026-09-18 13:40:00')
        ->and($atendimento->servicos()->pluck('atendimento_servicos.preco', 'servicos.id')->all())
        ->toEqual([$corte->id => '30.00', $barba->id => '15.00']);
});

it('cadastra o cliente digitado na alteração', function () {
    $atendimento = Atendimento::factory()->create(['cliente_id' => null]);

    app(AlterarAtendimento::class)->handle($atendimento, alteracao(['clienteNovo' => 'Rikelme']), User::factory()->create());

    expect($atendimento->refresh()->cliente_id)->toBe(Cliente::query()->where('nome', 'Rikelme')->value('id'));
});
