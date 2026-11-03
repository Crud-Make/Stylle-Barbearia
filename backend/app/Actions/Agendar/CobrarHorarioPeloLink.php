<?php

declare(strict_types=1);

namespace App\Actions\Agendar;

use App\Enums\StatusPagamento;
use App\Models\Agendamento;
use App\Models\PagamentoDoLink;
use App\Models\Servico;
use App\Support\Dinheiro;

/**
 * Abre o Pix de um horário guardado pelo link: o valor total dos serviços, pelo preço da tabela
 * agora (congelado aqui), e o mesmo prazo da reserva. O Pix em si é gerado depois, na fila
 * (GerarPixDoLink). Um pagamento por horário: o reenvio do formulário devolve o mesmo.
 */
final class CobrarHorarioPeloLink
{
    public function handle(Agendamento $agendamento): PagamentoDoLink
    {
        $centavos = $agendamento->servicos()->get(['servicos.preco'])->sum(fn (Servico $servico): int => Dinheiro::centavos($servico->preco));

        return PagamentoDoLink::query()->firstOrCreate(['agendamento_id' => $agendamento->id], [
            'gateway' => config()->string('pagamentos.gateway'),
            'valor' => Dinheiro::decimal($centavos),
            'status' => StatusPagamento::Pendente,
            'expira_em' => $agendamento->reservado_ate ?? now(),
        ]);
    }
}
