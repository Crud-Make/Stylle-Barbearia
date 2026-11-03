<?php

declare(strict_types=1);

use App\Http\Controllers\Pagamentos\AvisoDePagamentoController;
use App\Http\Requests\Pagamentos\AvisoDePagamentoRequest;
use App\Jobs\ConfirmarPagamentoDoLink;
use App\Models\EventoDePagamento;
use App\Models\PagamentoDoLink;
use Illuminate\Support\Facades\Queue;

covers(AvisoDePagamentoController::class, AvisoDePagamentoRequest::class);

beforeEach(function () {
    config(['pagamentos.no_link' => true]);
    Queue::fake();
    PagamentoDoLink::factory()->gerado()->create(['cobranca_id' => 'falso_abc']);
});

it('recebe o aviso sem login nem CSRF, guarda e manda conferir na fila', function () {
    $this->post(route('pagamentos.aviso', 'falso'), ['evento' => 'pago', 'cobranca_id' => 'falso_abc'])
        ->assertOk()
        ->assertExactJson(['recebido' => true]);

    expect(EventoDePagamento::query()->sole()->payload)->toBe(['evento' => 'pago', 'cobranca_id' => 'falso_abc']);
    Queue::assertPushed(ConfirmarPagamentoDoLink::class, fn (ConfirmarPagamentoDoLink $job): bool => $job->cobrancaId === 'falso_abc');
});

it('responde ok ao aviso que não é de pagamento, sem mandar conferir', function () {
    $this->post(route('pagamentos.aviso', 'falso'), ['evento' => 'gerado', 'cobranca_id' => 'falso_abc'])->assertOk();

    Queue::assertNothingPushed();
});

it('recusa o gateway que não é o configurado e o aviso com o pagamento desligado', function () {
    $this->post(route('pagamentos.aviso', 'appmax'), ['evento' => 'pago'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('gateway');

    config(['pagamentos.no_link' => false]);
    $this->post(route('pagamentos.aviso', 'falso'), ['evento' => 'pago', 'cobranca_id' => 'falso_abc'])->assertForbidden();

    Queue::assertNothingPushed();
});
