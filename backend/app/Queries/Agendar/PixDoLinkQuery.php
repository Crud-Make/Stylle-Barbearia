<?php

declare(strict_types=1);

namespace App\Queries\Agendar;

use App\Data\Agendar\PixDoLinkData;
use App\Enums\StatusPagamento;
use App\Models\PagamentoDoLink;

/**
 * Situação do Pix de um horário marcado pelo link. Só lê: o pendente com o prazo vencido já sai
 * como expirado, mesmo que o agendador ainda não tenha liberado a reserva.
 */
final class PixDoLinkQuery
{
    public function __construct(private readonly ResumoDoAgendamentoQuery $resumo) {}

    public function handle(string $pagamentoId): PixDoLinkData
    {
        $pagamento = PagamentoDoLink::query()->findOrFail($pagamentoId);
        $vencido = $pagamento->status === StatusPagamento::Pendente && $pagamento->expira_em->isPast();

        return new PixDoLinkData(
            id: $pagamento->id,
            status: $vencido ? StatusPagamento::Expirado : $pagamento->status,
            valor: $pagamento->valor,
            copiaECola: $pagamento->pix_copia_e_cola,
            qrCode: $pagamento->pix_qr_code,
            expiraEm: $pagamento->expira_em->toIso8601String(),
            horario: $this->resumo->handle($pagamento->agendamento_id),
        );
    }
}
