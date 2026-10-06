<?php

declare(strict_types=1);

namespace App\Queries\Planos;

use App\Data\Planos\AssinaturaAtivaData;
use App\Data\Planos\SaldoDoServicoData;
use App\Models\Assinatura;
use App\Support\Hoje;
use Illuminate\Database\Eloquent\Builder;

/**
 * Clientes do plano: os combos e planos ativos (dentro da validade e com saldo), por nome do
 * cliente, com o saldo de cada serviço. Três consultas: as assinaturas (com plano, cliente,
 * vendedor e a contagem de usos), os serviços dos planos e os saldos dos planos mensais.
 *
 * Índices usados: assinaturas_cliente_idx, assinatura_usos_assinatura_idx, plano_servicos (pk).
 */
final class PlanosAtivosQuery
{
    /**
     * @return list<AssinaturaAtivaData>
     */
    public function handle(): array
    {
        $assinaturas = Assinatura::query()
            ->with(['plano.servicos:id,nome', 'cliente:id,nome', 'vendedor:id,nome'])
            ->withCount('usos')
            ->where(fn (Builder $q) => $q->whereNull('fim')->orWhere('fim', '>=', Hoje::data()->toDateString()))
            ->get();

        $saldos = Assinatura::saldosPorServico(array_values($assinaturas->map(fn (Assinatura $a): string => $a->id)->all()));

        return array_values($assinaturas
            ->map(fn (Assinatura $a): AssinaturaAtivaData => $this->ativa($a, $saldos[$a->id] ?? null))
            ->filter(fn (AssinaturaAtivaData $a): bool => array_sum(array_map(fn (SaldoDoServicoData $s): int => $s->restam, $a->saldos)) > 0)
            ->sortBy(fn (AssinaturaAtivaData $a): string => mb_strtolower($a->cliente))
            ->all());
    }

    /**
     * @param  list<SaldoDoServicoData>|null  $saldosMensais
     */
    private function ativa(Assinatura $assinatura, ?array $saldosMensais): AssinaturaAtivaData
    {
        $plano = $assinatura->plano;
        $mensal = $plano?->ehMensal() === true;
        $total = $plano->quantidade_usos ?? 0;

        return new AssinaturaAtivaData(
            id: $assinatura->id,
            clienteId: $assinatura->cliente_id,
            cliente: $assinatura->cliente->nome ?? '—',
            plano: $plano->nome ?? '—',
            mensal: $mensal,
            saldos: $mensal ? ($saldosMensais ?? []) : [new SaldoDoServicoData(
                servicoId: null,
                servico: $plano?->servicos->pluck('nome')->sort()->implode(' ou ') ?: '—',
                restam: max(0, $total - (int) $assinatura->usos_count),
                total: $total,
            )],
            validoAte: $assinatura->fim?->toDateString(),
            vendedorId: $assinatura->vendedor_id,
            vendedor: $assinatura->vendedor?->nome,
            observacao: $assinatura->observacao,
        );
    }
}
