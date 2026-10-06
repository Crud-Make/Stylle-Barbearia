<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\ClienteDoBarbeiroData;
use App\Data\Cadastros\CortesDoBarbeiroData;
use App\Models\Atendimento;
use App\Models\Profissional;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;

/**
 * Quantos atendimentos o barbeiro fechou no caixa no mês, quanto faturou em serviços e para quais clientes, somados por cliente
 * numa consulta só. Atendimento sem cliente cadastrado entra só na contagem.
 *
 * Índice usado: atendimentos (profissional_id, data).
 */
final class CortesDoBarbeiroQuery
{
    public function handle(Profissional $profissional, CarbonImmutable $mes): CortesDoBarbeiroData
    {
        $porCliente = Atendimento::query()
            ->toBase()
            ->leftJoin('clientes', 'clientes.id', '=', 'atendimentos.cliente_id')
            ->where('atendimentos.profissional_id', $profissional->id)
            ->whereBetween('atendimentos.data', [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()])
            ->groupBy('atendimentos.cliente_id', 'clientes.nome')
            ->selectRaw('atendimentos.cliente_id, clientes.nome, count(*) as vezes, max(atendimentos.data) as ultima, sum(atendimentos.valor + atendimentos.valor_plano) as valor')
            ->orderByDesc('vezes')
            ->orderBy('clientes.nome')
            ->get();

        $semCadastro = $porCliente->filter(fn (object $linha): bool => ! is_string($linha->cliente_id ?? null));
        $cadastrados = $porCliente->diffKeys($semCadastro);

        return new CortesDoBarbeiroData(
            mes: $mes->format('Y-m'),
            cortes: $porCliente->sum(self::vezes(...)),
            semCadastro: $semCadastro->sum(self::vezes(...)),
            faturadoCentavos: $porCliente->sum(fn (object $linha): int => Dinheiro::centavos(is_string($linha->valor ?? null) ? $linha->valor : '0')),
            clientes: $cadastrados->map(fn (object $linha): ClienteDoBarbeiroData => new ClienteDoBarbeiroData(
                id: (string) $linha->cliente_id,
                nome: (string) $linha->nome,
                vezes: self::vezes($linha),
                ultimaVisita: substr((string) $linha->ultima, 0, 10),
            ))->values()->all(),
        );
    }

    /** O count(*) da linha, que o Postgres devolve como número. */
    private static function vezes(object $linha): int
    {
        $vezes = $linha->vezes ?? 0;

        return is_numeric($vezes) ? (int) $vezes : 0;
    }
}
