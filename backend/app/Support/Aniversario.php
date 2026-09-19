<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Aniversário do cliente: a atendente digita "22/09" ou "22/09/1995" e o banco guarda "09-22" mais o
 * ano, quando há. O ano é opcional; sem ele, 29/02 vale (confere-se num ano bissexto).
 */
final class Aniversario
{
    /**
     * O aniversário digitado já no formato do banco, ou null quando não é uma data que exista.
     *
     * @return array{aniversario: string, ano: int|null}|null
     */
    public static function ler(string $digitado): ?array
    {
        if (preg_match('/^\s*(\d{1,2})[\/.-](\d{1,2})(?:[\/.-](\d{4}))?\s*$/', $digitado, $partes) !== 1) {
            return null;
        }

        $dia = (int) $partes[1];
        $mes = (int) $partes[2];
        $ano = isset($partes[3]) ? (int) $partes[3] : null;

        if (! checkdate($mes, $dia, $ano ?? 2000) || ($ano !== null && ($ano < 1900 || $ano > Hoje::data()->year))) {
            return null;
        }

        return ['aniversario' => sprintf('%02d-%02d', $mes, $dia), 'ano' => $ano];
    }

    /**
     * "22/09" ou "22/09/1995", como a tela mostra; null sem aniversário.
     */
    public static function paraTela(?string $aniversario, ?int $ano): ?string
    {
        if ($aniversario === null) {
            return null;
        }

        [$mes, $dia] = explode('-', $aniversario);

        return $dia.'/'.$mes.($ano === null ? '' : '/'.$ano);
    }

    /**
     * Se o aniversário cai na semana (segunda a domingo) do dia. Em ano sem 29/02, quem faz
     * aniversário nesse dia comemora em 28/02.
     */
    public static function naSemana(?string $aniversario, CarbonImmutable $dia): bool
    {
        if ($aniversario === null) {
            return false;
        }

        $segunda = $dia->startOfWeek(CarbonImmutable::MONDAY);

        foreach (range(0, 6) as $deslocamento) {
            $data = $segunda->addDays($deslocamento);

            if ($data->format('m-d') === self::noAno($aniversario, $data->year)) {
                return true;
            }
        }

        return false;
    }

    private static function noAno(string $aniversario, int $ano): string
    {
        return $aniversario === '02-29' && ! checkdate(2, 29, $ano) ? '02-28' : $aniversario;
    }
}
