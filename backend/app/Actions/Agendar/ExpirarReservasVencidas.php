<?php

declare(strict_types=1);

namespace App\Actions\Agendar;

use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Models\Agendamento;
use App\Models\PagamentoDoLink;
use Illuminate\Support\Facades\DB;

/**
 * Libera os horários guardados esperando Pix cuja reserva venceu: o horário vira cancelado e o
 * Pix pendente, expirado. Roda antes de marcar ou remarcar (a exclusão do banco ainda veria a
 * reserva vencida como ocupada) e de minuto em minuto pelo agendador. Devolve quantos liberou.
 */
final class ExpirarReservasVencidas
{
    public function handle(?string $profissionalId = null): int
    {
        return DB::transaction(function () use ($profissionalId): int {
            /** @var list<string> $vencidos */
            $vencidos = Agendamento::query()
                ->where('status', StatusAgendamento::AguardandoPagamento)
                ->where('reservado_ate', '<=', now())
                ->when($profissionalId !== null, fn ($consulta) => $consulta->where('profissional_id', $profissionalId))
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id')
                ->all();

            if ($vencidos === []) {
                return 0;
            }

            Agendamento::query()->whereKey($vencidos)->update(['status' => StatusAgendamento::Cancelado, 'reservado_ate' => null]);
            PagamentoDoLink::query()->whereIn('agendamento_id', $vencidos)->where('status', StatusPagamento::Pendente)->update(['status' => StatusPagamento::Expirado]);

            return count($vencidos);
        });
    }
}
