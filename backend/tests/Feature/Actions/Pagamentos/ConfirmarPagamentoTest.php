<?php

declare(strict_types=1);

use App\Actions\Agendar\ExpirarReservasVencidas;
use App\Actions\Pagamentos\ConfirmarPagamento;
use App\Data\Pagamentos\CobrancaPixData;
use App\Data\Pagamentos\PedidoDePixData;
use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Models\Agendamento;
use App\Models\HorarioTrabalho;
use App\Models\PagamentoDoLink;
use App\Models\Profissional;
use App\Pagamentos\GatewayDePagamento;
use App\Pagamentos\GatewayFalso;
use Carbon\CarbonImmutable;

covers(ConfirmarPagamento::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 4]);
});

it('confirma o horário guardado quando o gateway diz que pagou', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);
    GatewayFalso::simularPagamento((string) $pagamento->cobranca_id);

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::Pago)
        ->and($pagamento->refresh()->pago_em?->equalTo(now()))->toBeTrue()
        ->and($pagamento->agendamento->refresh()->status)->toBe(StatusAgendamento::Agendado)
        ->and($pagamento->agendamento->reservado_ate)->toBeNull();
});

it('não confirma duas vezes o mesmo Pix', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);
    GatewayFalso::simularPagamento((string) $pagamento->cobranca_id);
    app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id);
    $this->travel(5)->minutes();

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::Pago)
        ->and($pagamento->refresh()->pago_em?->equalTo(now()->subMinutes(5)))->toBeTrue();
});

it('ignora o aviso que o gateway não confirma na consulta', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::Pendente)
        ->and($pagamento->agendamento->refresh()->status)->toBe(StatusAgendamento::AguardandoPagamento)
        ->and(app(ConfirmarPagamento::class)->handle('falso_desconhecida'))->toBeNull();
});

it('devolve o horário a quem pagou depois do prazo se ninguém pegou', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro, minutos: -1);
    app(ExpirarReservasVencidas::class)->handle();
    GatewayFalso::simularPagamento((string) $pagamento->cobranca_id);

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::Pago)
        ->and($pagamento->agendamento->refresh()->status)->toBe(StatusAgendamento::Agendado);
});

it('deixa como pago sem horário quando outro cliente já pegou o horário', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro, minutos: -1);
    app(ExpirarReservasVencidas::class)->handle();
    Agendamento::factory()->for($this->barbeiro)->create(['inicio' => $pagamento->agendamento->inicio, 'fim' => $pagamento->agendamento->fim]);
    GatewayFalso::simularPagamento((string) $pagamento->cobranca_id);

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::PagoSemHorario)
        ->and($pagamento->refresh()->pago_em)->not->toBeNull()
        ->and($pagamento->agendamento->refresh()->status)->toBe(StatusAgendamento::Cancelado);
});

it('deixa como pago sem horário o pagamento de quem já faltou', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);
    $pagamento->agendamento->update(['status' => StatusAgendamento::Faltou, 'reservado_ate' => null]);
    GatewayFalso::simularPagamento((string) $pagamento->cobranca_id);

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::PagoSemHorario);
});

it('dá o horário a quem pagou quando a outra reserva no mesmo horário já venceu sem Pix', function () {
    $pagou = horarioGuardadoPeloLink($this->barbeiro, minutos: -2);
    app(ExpirarReservasVencidas::class)->handle();
    $naoPagou = horarioGuardadoPeloLink($this->barbeiro, minutos: 10);
    $this->travel(11)->minutes();
    GatewayFalso::simularPagamento((string) $pagou->cobranca_id);

    expect(app(ConfirmarPagamento::class)->handle((string) $pagou->cobranca_id))->toBe(StatusPagamento::Pago)
        ->and($pagou->agendamento->refresh()->status)->toBe(StatusAgendamento::Agendado)
        ->and($naoPagou->agendamento->refresh()->status)->toBe(StatusAgendamento::Cancelado);
});

it('não confirma de novo quando outro job confirmou no meio da consulta', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);
    // A consulta demora; enquanto isso, outro job confirma o mesmo Pix.
    app()->instance(GatewayDePagamento::class, new class($pagamento) implements GatewayDePagamento
    {
        public function __construct(private readonly PagamentoDoLink $pagamento) {}

        public function nome(): string
        {
            return 'falso';
        }

        public function gerarPix(PedidoDePixData $pedido): CobrancaPixData
        {
            throw new LogicException('não usado');
        }

        public function foiPago(string $cobrancaId): bool
        {
            $this->pagamento->update(['status' => StatusPagamento::Pago, 'pago_em' => now()->subMinute()]);

            return true;
        }

        public function lerAviso(array $payload): null
        {
            return null;
        }
    });

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::Pago)
        ->and($pagamento->refresh()->pago_em?->equalTo(now()->subMinute()))->toBeTrue();
});

it('não ressuscita horário cancelado que não foi por reserva vencida', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);
    $pagamento->agendamento->update(['status' => StatusAgendamento::Cancelado, 'reservado_ate' => null]);
    GatewayFalso::simularPagamento((string) $pagamento->cobranca_id);

    expect(app(ConfirmarPagamento::class)->handle((string) $pagamento->cobranca_id))->toBe(StatusPagamento::PagoSemHorario)
        ->and($pagamento->agendamento->refresh()->status)->toBe(StatusAgendamento::Cancelado);
});
