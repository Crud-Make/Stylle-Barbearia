<?php

declare(strict_types=1);

namespace App\Queries\MeuPainel;

use App\Data\MeuPainel\AtendimentosNoDiaData;
use App\Data\MeuPainel\ProducaoDoPeriodoData;
use App\Support\Coluna;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * A produção de um barbeiro num período, somada por dia numa consulta: atendimentos, serviços feitos
 * (cada linha de atendimento_servicos), faturado em serviços (como a tela Barbeiros) e caixinha
 * (só de atendimento pago, como o Acerto).
 *
 * Índices usados: atendimentos_profissional_data_idx e a PK de atendimento_servicos.
 */
final class ProducaoDoBarbeiroQuery
{
    public function handle(string $profissionalId, CarbonImmutable $inicio, CarbonImmutable $fim): ProducaoDoPeriodoData
    {
        $dias = array_values(array_filter(DB::select(<<<'SQL'
            select a.data, count(*) as atendimentos, coalesce(sum(s.servicos), 0) as servicos,
              coalesce(sum(a.valor + a.valor_plano), 0) as faturado,
              coalesce(sum(a.caixinha) filter (where a.forma_pagamento is not null), 0) as caixinha
            from atendimentos a
            left join lateral (
              select count(*) as servicos from atendimento_servicos x where x.atendimento_id = a.id
            ) s on true
            where a.profissional_id = ? and a.data between ? and ?
            group by a.data
            order by a.data
            SQL, [$profissionalId, $inicio->toDateString(), $fim->toDateString()]), fn (mixed $linha): bool => $linha instanceof stdClass));

        return new ProducaoDoPeriodoData(
            inicio: $inicio->toDateString(),
            fim: $fim->toDateString(),
            atendimentos: self::soma($dias, 'atendimentos'),
            servicos: self::soma($dias, 'servicos'),
            faturadoCentavos: array_sum(array_map(fn (stdClass $dia): int => Dinheiro::centavos(Coluna::texto($dia->faturado)), $dias)),
            caixinhaCentavos: array_sum(array_map(fn (stdClass $dia): int => Dinheiro::centavos(Coluna::texto($dia->caixinha)), $dias)),
            porDia: array_map(fn (stdClass $dia): AtendimentosNoDiaData => new AtendimentosNoDiaData(
                data: substr(Coluna::texto($dia->data), 0, 10),
                atendimentos: Coluna::inteiro($dia->atendimentos),
            ), $dias),
        );
    }

    /**
     * @param  list<stdClass>  $dias
     */
    private static function soma(array $dias, string $coluna): int
    {
        return array_sum(array_map(fn (stdClass $dia): int => Coluna::inteiro($dia->{$coluna}), $dias));
    }
}
