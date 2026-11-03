<?php

declare(strict_types=1);

namespace App\Actions\Pagamentos;

use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Models\Agendamento;
use App\Models\PagamentoDoLink;
use Illuminate\Support\Facades\DB;

/**
 * O gateway não gerou o Pix depois de todas as tentativas: o pagamento fica como falho e o horário
 * guardado é liberado na hora, para outro cliente poder marcar.
 */
final class RegistrarFalhaNoPix
{
    public function handle(string $pagamentoId): void
    {
        DB::transaction(function () use ($pagamentoId): void {
            $pagamento = PagamentoDoLink::query()->findOrFail($pagamentoId);
            $agendamento = Agendamento::query()->lockForUpdate()->findOrFail($pagamento->agendamento_id);
            $pagamento = PagamentoDoLink::query()->lockForUpdate()->findOrFail($pagamentoId);

            if ($pagamento->status !== StatusPagamento::Pendente) {
                return;
            }

            $pagamento->update(['status' => StatusPagamento::Falhou]);

            if ($agendamento->status === StatusAgendamento::AguardandoPagamento) {
                $agendamento->update(['status' => StatusAgendamento::Cancelado, 'reservado_ate' => null]);
            }
        });
    }
}
