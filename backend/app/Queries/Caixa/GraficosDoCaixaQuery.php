<?php

declare(strict_types=1);

namespace App\Queries\Caixa;

use App\Data\Caixa\BarbeiroNoCaixaData;
use App\Data\Caixa\GraficosDoCaixaData;
use App\Data\Caixa\HoraDoCaixaData;
use App\Models\Atendimento;
use App\Support\Coluna;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use stdClass;

/**
 * Os gráficos do caixa do dia, a partir dos atendimentos lançados: por barbeiro, por hora e os
 * infantis. Duas consultas, sem gravar nada.
 *
 * Índice usado: atendimentos_data_idx.
 */
final class GraficosDoCaixaQuery
{
    public function handle(CarbonImmutable $dia): GraficosDoCaixaData
    {
        $data = $dia->toDateString();
        $barbeiros = Atendimento::query()->toBase()
            ->join('profissionais', 'profissionais.id', '=', 'atendimentos.profissional_id')
            ->where('atendimentos.data', $data)
            ->groupBy('profissionais.id', 'profissionais.nome')
            ->selectRaw('profissionais.nome, count(*) as atendimentos, count(*) filter (where atendimentos.infantil) as infantis')
            ->selectRaw('coalesce(sum(atendimentos.valor) filter (where atendimentos.forma_pagamento is not null), 0) + coalesce(sum(atendimentos.valor_plano), 0) as valor')
            ->orderByDesc('valor')
            ->orderBy('profissionais.nome')
            ->get();
        $horas = Atendimento::query()->toBase()
            ->where('data', $data)
            ->whereNotNull('hora')
            ->groupByRaw('extract(hour from hora)')
            ->selectRaw('extract(hour from hora)::int as hora, count(*) as atendimentos')
            ->pluck('atendimentos', 'hora');

        return new GraficosDoCaixaData(
            porBarbeiro: array_values($barbeiros->map(fn (stdClass $linha): BarbeiroNoCaixaData => new BarbeiroNoCaixaData(
                nome: Coluna::texto($linha->nome),
                atendimentos: Coluna::inteiro($linha->atendimentos),
                valorCentavos: Dinheiro::centavos(Coluna::texto($linha->valor)),
            ))->all()),
            porHora: self::porHora($horas->all()),
            infantis: (int) $barbeiros->sum(fn (stdClass $linha): int => Coluna::inteiro($linha->infantis)),
        );
    }

    /**
     * Uma entrada por hora, com zero onde não houve lançamento; sem nenhum (caixa de dia passado),
     * lista vazia.
     *
     * @param  array<array-key, mixed>  $contagens
     * @return list<HoraDoCaixaData>
     */
    private static function porHora(array $contagens): array
    {
        if ($contagens === []) {
            return [];
        }

        $horas = array_map(fn (int|string $hora): int => (int) $hora, array_keys($contagens));

        return array_map(
            fn (int $hora): HoraDoCaixaData => new HoraDoCaixaData($hora, Coluna::inteiro($contagens[$hora] ?? 0)),
            range(min(8, ...$horas), max(19, ...$horas)),
        );
    }
}
