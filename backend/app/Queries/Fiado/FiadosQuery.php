<?php

declare(strict_types=1);

namespace App\Queries\Fiado;

use App\Data\Fiado\FiadoEmAbertoData;
use App\Data\Fiado\FiadoRecebidoData;
use App\Data\Fiado\FiadosData;
use App\Models\Fiado;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Tela do fiado (docs/negocio.md, 27/09). Só leitura, duas consultas com o cliente junto:
 * os abertos (índice parcial fiados_abertos_idx) e os pagos no mês (fiados_quitado_em_idx).
 */
final class FiadosQuery
{
    public function handle(CarbonImmutable $hoje): FiadosData
    {
        $abertos = Fiado::query()
            ->with('cliente:id,nome,telefone')
            ->whereNull('quitado_em')
            ->orderBy('data')
            ->orderBy('criado_em')
            ->get();
        $recebidos = Fiado::query()
            ->with('cliente:id,nome')
            ->whereBetween('quitado_em', [$hoje->startOfMonth()->toDateString(), $hoje->toDateString()])
            ->orderByDesc('quitado_em')
            ->get();

        return new FiadosData(
            emAberto: $abertos->map(fn (Fiado $fiado): FiadoEmAbertoData => $this->emAberto($fiado, $hoje))->all(),
            totalEmAbertoCentavos: $this->soma($abertos),
            clientesDevendo: $abertos->pluck('cliente_id')->unique()->count(),
            recebidosNoMes: $recebidos->map(fn (Fiado $fiado): FiadoRecebidoData => new FiadoRecebidoData(
                id: $fiado->id,
                cliente: $fiado->cliente->nome ?? '',
                valorCentavos: Dinheiro::centavos($fiado->valor),
                recebidoEm: $fiado->quitado_em?->toDateString() ?? '',
                forma: $fiado->forma_pagamento_quitacao,
            ))->all(),
            totalRecebidoNoMesCentavos: $this->soma($recebidos),
        );
    }

    private function emAberto(Fiado $fiado, CarbonImmutable $hoje): FiadoEmAbertoData
    {
        return new FiadoEmAbertoData(
            id: $fiado->id,
            cliente: $fiado->cliente->nome ?? '',
            telefone: $fiado->cliente?->telefone,
            valorCentavos: Dinheiro::centavos($fiado->valor),
            data: $fiado->data->toDateString(),
            diasEmAberto: (int) $fiado->data->startOfDay()->diffInDays($hoje->startOfDay()),
            descricao: $fiado->descricao,
        );
    }

    /**
     * @param  Collection<int, Fiado>  $fiados
     */
    private function soma(Collection $fiados): int
    {
        return $fiados->reduce(fn (int $total, Fiado $fiado): int => $total + Dinheiro::centavos($fiado->valor), 0);
    }
}
