<?php

declare(strict_types=1);

use App\Actions\Pagamentos\RegistrarAvisoDePagamento;
use App\Models\EventoDePagamento;
use App\Models\PagamentoDoLink;

covers(RegistrarAvisoDePagamento::class);

beforeEach(fn () => PagamentoDoLink::factory()->gerado()->create(['cobranca_id' => 'falso_abc']));

it('guarda o aviso uma vez só e devolve a cobrança a conferir quando diz que pagou', function () {
    $aviso = ['evento' => 'pago', 'cobranca_id' => 'falso_abc'];

    expect(app(RegistrarAvisoDePagamento::class)->handle($aviso))->toBe('falso_abc')
        ->and(app(RegistrarAvisoDePagamento::class)->handle($aviso))->toBe('falso_abc')
        ->and(EventoDePagamento::query()->sole()->only(['gateway', 'cobranca_id', 'evento', 'payload']))->toBe([
            'gateway' => 'falso',
            'cobranca_id' => 'falso_abc',
            'evento' => 'pago',
            'payload' => $aviso,
        ]);
});

it('guarda o aviso que não é de pagamento sem mandar conferir', function () {
    expect(app(RegistrarAvisoDePagamento::class)->handle(['evento' => 'gerado', 'cobranca_id' => 'falso_abc']))->toBeNull()
        ->and(EventoDePagamento::query()->sole()->evento)->toBe('gerado');
});

it('ignora o corpo que não é aviso do gateway e o aviso de cobrança que não existe aqui', function () {
    expect(app(RegistrarAvisoDePagamento::class)->handle(['evento' => 'pago', 'cobranca_id' => 'outro_abc']))->toBeNull()
        ->and(app(RegistrarAvisoDePagamento::class)->handle(['evento' => 'pago', 'cobranca_id' => 'falso_inventada']))->toBeNull()
        ->and(app(RegistrarAvisoDePagamento::class)->handle(['qualquer' => 'coisa']))->toBeNull()
        ->and(EventoDePagamento::query()->count())->toBe(0);
});

it('corta o nome do evento comprido em vez de quebrar', function () {
    app(RegistrarAvisoDePagamento::class)->handle(['evento' => str_repeat('x', 80), 'cobranca_id' => 'falso_abc']);

    expect(EventoDePagamento::query()->sole()->evento)->toBe(str_repeat('x', 60));
});
