<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Contas do progresso de uma meta de atendimentos: limites do período, dias úteis que restam e
 * quanto falta fazer por dia. Sem banco e sem regra de quem tem meta: isso é da Query.
 */
final class PeriodoDaMeta
{
    /**
     * Segunda a sábado, quando o profissional não tem horário cadastrado (ou é a barbearia).
     *
     * @var non-empty-list<int>
     */
    public const array DIAS_UTEIS_PADRAO = [1, 2, 3, 4, 5, 6];

    /**
     * Início e fim do período que contém o dia: semana de segunda a domingo ou mês inteiro.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function limites(string $periodo, CarbonImmutable $dia): array
    {
        return $periodo === 'mensal'
            ? [$dia->startOfMonth(), $dia->endOfMonth()->startOfDay()]
            : [$dia->startOfWeek(CarbonImmutable::MONDAY), $dia->endOfWeek(CarbonImmutable::SUNDAY)->startOfDay()];
    }

    /**
     * Dias úteis do dia pedido (inclusive) até o fim do período; nunca menos que 1, para a conta
     * de "quanto por dia" não dividir por zero no último dia ou fora do expediente.
     *
     * @param  non-empty-list<int>  $diasUteis  dias da semana como extract(dow): 0 = domingo
     */
    public static function diasUteisRestantes(CarbonImmutable $dia, CarbonImmutable $fim, array $diasUteis): int
    {
        $restantes = 0;

        for ($atual = $dia; $atual->lessThanOrEqualTo($fim); $atual = $atual->addDay()) {
            if (in_array($atual->dayOfWeek, $diasUteis, true)) {
                $restantes++;
            }
        }

        return max(1, $restantes);
    }

    /**
     * O ritmo combinado do período: teto(meta ÷ dias úteis que o período inteiro tem). É a régua
     * fixa que diz se um dia já passado foi bom ou fraco — diferente de metaDeHoje, que muda
     * conforme o que ainda falta.
     *
     * @param  non-empty-list<int>  $diasUteis  dias da semana como extract(dow): 0 = domingo
     */
    public static function metaPorDia(int $meta, CarbonImmutable $inicio, CarbonImmutable $fim, array $diasUteis): int
    {
        return (int) ceil($meta / self::diasUteisRestantes($inicio, $fim, $diasUteis));
    }

    /**
     * Quanto precisa fazer hoje para fechar a meta no ritmo: teto(faltam ÷ dias úteis restantes).
     */
    public static function metaDeHoje(int $faltam, int $diasUteisRestantes): int
    {
        return $faltam === 0 ? 0 : (int) ceil($faltam / max(1, $diasUteisRestantes));
    }
}
