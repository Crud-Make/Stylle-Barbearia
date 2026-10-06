<?php

declare(strict_types=1);

use App\Actions\Fiado\ReceberFiado;
use App\Data\Fiado\ReceberFiadoData;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Exceptions\FiadoNaoRecebido;
use App\Models\Caixa;
use App\Models\Fiado;
use Carbon\CarbonImmutable;

covers(ReceberFiado::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-29 10:00:00', 'America/Sao_Paulo')));

it('dá baixa total no fiado hoje, com a forma e quem recebeu', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->create(['data' => '2026-09-29', 'aberto_por' => $atendente->id]);
    $fiado = Fiado::factory()->create(['data' => '2026-09-26', 'valor' => '30.00']);

    app(ReceberFiado::class)->handle($fiado, new ReceberFiadoData(FormaPagamento::Pix), $atendente);

    $fiado->refresh();
    expect($fiado->quitado_em?->toDateString())->toBe('2026-09-29')
        ->and($fiado->forma_pagamento_quitacao)->toBe(FormaPagamento::Pix)
        ->and($fiado->quitado_por)->toBe($atendente->id);
});

it('não recebe duas vezes o mesmo fiado', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->create(['data' => '2026-09-29', 'aberto_por' => $atendente->id]);
    $fiado = Fiado::factory()->quitado()->create();

    app(ReceberFiado::class)->handle($fiado, new ReceberFiadoData(FormaPagamento::Dinheiro), $atendente);
})->throws(FiadoNaoRecebido::class, 'Esse débito já foi recebido.');

it('só recebe com o caixa de hoje aberto', function (?string $situacao) {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    match ($situacao) {
        'fechado' => Caixa::factory()->fechado()->create(['data' => '2026-09-29', 'aberto_por' => $atendente->id]),
        'de ontem' => Caixa::factory()->create(['data' => '2026-09-28', 'aberto_por' => $atendente->id]),
        default => null,
    };
    $fiado = Fiado::factory()->create();

    expect(fn () => app(ReceberFiado::class)->handle($fiado, new ReceberFiadoData(FormaPagamento::Pix), $atendente))
        ->toThrow(FiadoNaoRecebido::class, 'Abra o caixa de hoje para receber o pagamento.')
        ->and($fiado->refresh()->estaQuitado())->toBeFalse();
})->with(['sem caixa' => null, 'fechado' => 'fechado', 'de ontem' => 'de ontem']);
