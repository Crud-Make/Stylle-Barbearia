<?php

declare(strict_types=1);

namespace App\Queries\Indicacoes;

use App\Data\Indicacoes\ClienteNoRankingData;
use App\Data\Indicacoes\IndicacaoDoMesData;
use App\Data\Indicacoes\IndicacoesDoMesData;
use App\Models\Indicacao;
use Carbon\CarbonImmutable;

/**
 * O ranking de indicação do mês: 10 pontos por pessoa trazida, do cliente com mais pontos no mês
 * para o com menos (empate divide a posição e segue a ordem de nome), com o total acumulado de
 * cada um; e as indicações do mês, da mais nova para a mais antiga.
 *
 * Índices usados: indicacoes (data) e (cliente_id, data).
 */
final class IndicacoesDoMesQuery
{
    public function handle(CarbonImmutable $mes): IndicacoesDoMesData
    {
        $periodo = [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()];

        return new IndicacoesDoMesData(
            mes: $mes->format('Y-m'),
            ranking: $this->ranking($periodo),
            indicacoes: Indicacao::query()
                ->with('cliente:id,nome')
                ->whereBetween('data', $periodo)
                ->orderByDesc('data')
                ->orderByDesc('criado_em')
                ->get()
                ->map(fn (Indicacao $indicacao): IndicacaoDoMesData => new IndicacaoDoMesData(
                    id: $indicacao->id,
                    clienteNome: $indicacao->cliente->nome,
                    indicadoNome: $indicacao->indicado_nome,
                    data: $indicacao->data->toDateString(),
                ))
                ->all(),
        );
    }

    /**
     * @param  array{string, string}  $periodo
     * @return array<int, ClienteNoRankingData>
     */
    private function ranking(array $periodo): array
    {
        $linhas = Indicacao::query()
            ->toBase()
            ->join('clientes', 'clientes.id', '=', 'indicacoes.cliente_id')
            ->groupBy('indicacoes.cliente_id', 'clientes.nome')
            ->selectRaw('indicacoes.cliente_id, clientes.nome, count(*) filter (where indicacoes.data between ? and ?) as do_mes, count(*) as total', $periodo)
            ->havingRaw('count(*) filter (where indicacoes.data between ? and ?) > 0', $periodo)
            ->orderByDesc('do_mes')
            ->orderBy('clientes.nome')
            ->get();

        $ranking = [];
        foreach ($linhas->values() as $indice => $linha) {
            $doMes = self::inteiro($linha->do_mes ?? 0);
            $anterior = $ranking[$indice - 1] ?? null;
            $ranking[] = new ClienteNoRankingData(
                posicao: $anterior !== null && $anterior->indicacoes === $doMes ? $anterior->posicao : $indice + 1,
                id: (string) ($linha->cliente_id ?? ''),
                nome: (string) ($linha->nome ?? ''),
                indicacoes: $doMes,
                pontos: $doMes * 10,
                pontosTotais: self::inteiro($linha->total ?? 0) * 10,
            );
        }

        return $ranking;
    }

    /** O count(*) da linha, que o Postgres devolve como número. */
    private static function inteiro(mixed $valor): int
    {
        return is_numeric($valor) ? (int) $valor : 0;
    }
}
