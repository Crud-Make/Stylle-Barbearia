<?php

declare(strict_types=1);

use App\Actions\Pagamentos\GerarPixDoPagamento;
use App\Data\Pagamentos\CobrancaPixData;
use App\Data\Pagamentos\PedidoDePixData;
use App\Exceptions\GatewayIndisponivel;
use App\Models\Cliente;
use App\Models\PagamentoDoLink;
use App\Models\Profissional;
use App\Models\Servico;
use App\Pagamentos\GatewayDePagamento;
use App\Pagamentos\GatewayFalso;
use Carbon\CarbonImmutable;

covers(GerarPixDoPagamento::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create(['nome' => 'Eduardo']);
});

it('pede o Pix ao gateway com o resumo do horário e guarda o copia-e-cola', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro, '2026-11-06 15:00', pagamento: ['cobranca_id' => null, 'pix_copia_e_cola' => null]);
    $pagamento->agendamento->update(['cliente_id' => Cliente::factory()->create(['nome' => 'Thiago', 'telefone' => '+5561999998888'])->id]);
    $pagamento->agendamento->servicos()->attach([Servico::factory()->create(['nome' => 'Cabelo'])->id, Servico::factory()->create(['nome' => 'Barba'])->id]);
    $gateway = new class extends stdClass implements GatewayDePagamento
    {
        public ?PedidoDePixData $pedido = null;

        public function nome(): string
        {
            return 'espiao';
        }

        public function gerarPix(PedidoDePixData $pedido): CobrancaPixData
        {
            $this->pedido = $pedido;

            return new CobrancaPixData('cob_1', '000201...', 'iVBORw0KGgo=');
        }

        public function foiPago(string $cobrancaId): bool
        {
            return false;
        }

        public function lerAviso(array $payload): null
        {
            return null;
        }
    };
    app()->instance(GatewayDePagamento::class, $gateway);

    $gerado = app(GerarPixDoPagamento::class)->handle($pagamento->id);

    expect($gerado->cobranca_id)->toBe('cob_1')
        ->and($gerado->pix_copia_e_cola)->toBe('000201...')
        ->and($gerado->pix_qr_code)->toBe('iVBORw0KGgo=')
        ->and($gateway->pedido?->valor)->toBe('45.00')
        ->and($gateway->pedido?->clienteNome)->toBe('Thiago')
        ->and($gateway->pedido?->clienteTelefone)->toBe('+5561999998888')
        ->and($gateway->pedido?->descricao)->toContain('com Eduardo em 06/11 às 15:00')
        ->and($gateway->pedido?->expiraEm->equalTo($pagamento->expira_em))->toBeTrue();
});

it('não pede de novo o Pix já gerado nem o de pagamento que não está pendente', function () {
    $gerado = horarioGuardadoPeloLink($this->barbeiro, '2026-09-17 10:00');
    $pago = PagamentoDoLink::factory()->pago()->create();
    GatewayFalso::simularForaDoAr();

    expect(app(GerarPixDoPagamento::class)->handle($gerado->id)->cobranca_id)->toBe($gerado->cobranca_id)
        ->and(app(GerarPixDoPagamento::class)->handle($pago->id)->cobranca_id)->toBe($pago->cobranca_id);
});

it('deixa a falha do gateway subir para o job tentar de novo', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro, pagamento: ['cobranca_id' => null]);
    GatewayFalso::simularForaDoAr();

    expect(fn () => app(GerarPixDoPagamento::class)->handle($pagamento->id))->toThrow(GatewayIndisponivel::class)
        ->and($pagamento->refresh()->cobranca_id)->toBeNull();
});
