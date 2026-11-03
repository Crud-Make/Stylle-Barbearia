<?php

declare(strict_types=1);

use App\Data\Pagamentos\PedidoDePixData;
use App\Pagamentos\GatewayDePagamento;
use App\Pagamentos\GatewayFalso;
use Carbon\CarbonImmutable;

covers(GatewayFalso::class);

it('usa o gateway falso fora de produção e recusa gateway desconhecido', function () {
    expect(app(GatewayDePagamento::class))->toBeInstanceOf(GatewayFalso::class);

    config(['pagamentos.gateway' => 'desconhecido']);

    expect(fn () => app(GatewayDePagamento::class))->toThrow(RuntimeException::class, 'Gateway de pagamento indisponível neste ambiente: desconhecido.');
});

it('recusa o gateway falso em produção', function () {
    app()->detectEnvironment(fn (): string => 'production');

    expect(fn () => app(GatewayDePagamento::class))->toThrow(RuntimeException::class, 'falso');
});

it('gera um Pix de mentira que só fica pago quando simulado', function () {
    $gateway = new GatewayFalso;
    $cobranca = $gateway->gerarPix(new PedidoDePixData('abc', '45.00', 'Cabelo', 'Thiago', '+5561999998888', CarbonImmutable::now()));

    expect($gateway->nome())->toBe('falso')
        ->and($cobranca->cobrancaId)->toBe('falso_abc')
        ->and($cobranca->copiaECola)->toContain('45.00')
        ->and($gateway->foiPago('falso_abc'))->toBeFalse();

    GatewayFalso::simularPagamento('falso_abc');

    expect($gateway->foiPago('falso_abc'))->toBeTrue()
        ->and($gateway->lerAviso(['evento' => 'pago', 'cobranca_id' => 'falso_abc'])?->dizQuePagou)->toBeTrue();
});
