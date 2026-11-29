<?php

declare(strict_types=1);

namespace App\Actions\Pagamentos;

use App\Data\Pagamentos\PedidoDePixData;
use App\Enums\StatusPagamento;
use App\Models\PagamentoDoLink;
use App\Pagamentos\GatewayDePagamento;
use App\Support\Hoje;

/**
 * Pede ao gateway o Pix de um pagamento pendente e guarda o copia-e-cola e o QR. Roda na fila
 * (GerarPixDoLink). Pix já gerado, ou pagamento que não está mais pendente, não pede de novo.
 */
final class GerarPixDoPagamento
{
    public function __construct(private readonly GatewayDePagamento $gateway) {}

    public function handle(string $pagamentoId): PagamentoDoLink
    {
        $pagamento = PagamentoDoLink::query()
            ->with(['agendamento.cliente:id,nome,telefone', 'agendamento.profissional:id,nome', 'agendamento.servicos:id,nome'])
            ->findOrFail($pagamentoId);

        if ($pagamento->status !== StatusPagamento::Pendente || $pagamento->cobranca_id !== null) {
            return $pagamento;
        }

        $cobranca = $this->gateway->gerarPix($this->pedido($pagamento));
        $pagamento->update([
            'cobranca_id' => $cobranca->cobrancaId,
            'pix_copia_e_cola' => $cobranca->copiaECola,
            'pix_qr_code' => $cobranca->qrCode,
        ]);

        return $pagamento;
    }

    private function pedido(PagamentoDoLink $pagamento): PedidoDePixData
    {
        $agendamento = $pagamento->agendamento;
        $inicio = $agendamento->inicio->setTimezone(Hoje::FUSO);

        return new PedidoDePixData(
            pagamentoId: $pagamento->id,
            valor: $pagamento->valor,
            descricao: sprintf(
                '%s com %s em %s',
                $agendamento->servicos->pluck('nome')->implode(' + '),
                $agendamento->profissional->nome ?? '',
                $inicio->format('d/m \à\s H:i'),
            ),
            clienteNome: $agendamento->cliente->nome ?? '',
            clienteTelefone: $agendamento->cliente->telefone ?? '',
            expiraEm: $pagamento->expira_em,
        );
    }
}
