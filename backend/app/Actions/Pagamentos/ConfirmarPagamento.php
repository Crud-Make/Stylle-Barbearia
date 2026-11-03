<?php

declare(strict_types=1);

namespace App\Actions\Pagamentos;

use App\Actions\Agenda\GarantirVagaNaAgenda;
use App\Actions\Agendar\ExpirarReservasVencidas;
use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\PagamentoDoLink;
use App\Pagamentos\GatewayDePagamento;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Confirma o Pix de uma cobrança e devolve como ficou o pagamento (null se a cobrança não é
 * daqui). O aviso do webhook não basta: só vale o que o gateway responde na consulta.
 *
 * - Horário ainda guardado: fica marcado e o pagamento, pago.
 * - Reserva já vencida e o horário ainda livre: o horário volta a ficar marcado.
 * - Reserva vencida e o horário já pego: "pago sem horário", para a atendente resolver.
 *
 * Idempotente: pagamento já confirmado não muda, então o aviso repetido não faz nada.
 */
final class ConfirmarPagamento
{
    /** Violação da exclusão agendamentos_sem_conflito. */
    private const string SOBREPOSICAO = '23P01';

    public function __construct(
        private readonly GatewayDePagamento $gateway,
        private readonly GarantirVagaNaAgenda $garantirVaga,
        private readonly ExpirarReservasVencidas $expirarReservas,
    ) {}

    public function handle(string $cobrancaId): ?StatusPagamento
    {
        $pagamento = PagamentoDoLink::query()->where('cobranca_id', $cobrancaId)->first();

        if ($pagamento === null || self::jaConfirmado($pagamento) || ! $this->gateway->foiPago($cobrancaId)) {
            return $pagamento?->status;
        }

        return DB::transaction(function () use ($pagamento): StatusPagamento {
            // Mesma ordem de trava de ExpirarReservasVencidas: horário, depois pagamento.
            $agendamento = Agendamento::query()->lockForUpdate()->findOrFail($pagamento->agendamento_id);
            $pagamento = PagamentoDoLink::query()->lockForUpdate()->findOrFail($pagamento->id);

            if (self::jaConfirmado($pagamento)) {
                return $pagamento->status;
            }

            $status = $this->devolverHorario($agendamento, $pagamento) ? StatusPagamento::Pago : StatusPagamento::PagoSemHorario;
            $pagamento->update(['status' => $status, 'pago_em' => now()]);

            return $status;
        });
    }

    private static function jaConfirmado(PagamentoDoLink $pagamento): bool
    {
        return in_array($pagamento->status, [StatusPagamento::Pago, StatusPagamento::PagoSemHorario], true);
    }

    /**
     * Deixa o horário marcado para quem pagou. Devolve false quando ele não pode mais ser dele. Só a
     * reserva que venceu (Pix expirado) volta; horário cancelado por outro motivo fica cancelado.
     */
    private function devolverHorario(Agendamento $agendamento, PagamentoDoLink $pagamento): bool
    {
        return match ($agendamento->status) {
            StatusAgendamento::AguardandoPagamento => $this->marcar($agendamento),
            StatusAgendamento::Cancelado => $pagamento->status === StatusPagamento::Expirado && $this->remarcarSeLivre($agendamento),
            StatusAgendamento::Agendado, StatusAgendamento::Atendido => true,
            StatusAgendamento::Faltou => false,
        };
    }

    private function marcar(Agendamento $agendamento): bool
    {
        $agendamento->update(['status' => StatusAgendamento::Agendado, 'reservado_ate' => null]);

        return true;
    }

    /**
     * A reserva venceu antes do Pix cair. Se ninguém pegou o horário, ele volta; a exclusão do banco
     * é a última barreira contra quem marcou no mesmo instante (savepoint para não perder a transação).
     */
    private function remarcarSeLivre(Agendamento $agendamento): bool
    {
        try {
            // Outra reserva vencida no mesmo horário ainda ocupa a exclusão do banco: libera antes.
            $this->expirarReservas->handle($agendamento->profissional_id);
            $this->garantirVaga->handle($agendamento->profissional_id, $agendamento->inicio, $agendamento->fim, ignorar: $agendamento->id);

            return DB::transaction(fn (): bool => $this->marcar($agendamento));
        } catch (HorarioIndisponivel) {
            return false;
        } catch (QueryException $erro) {
            return $erro->getCode() === self::SOBREPOSICAO ? false : throw $erro;
        }
    }
}
