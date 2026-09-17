<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Até quando e com que antecedência o cliente marca sozinho pelo link: de 1 hora antes até o 14º
 * dia contando hoje. Os horários oferecidos andam de 30 em 30 minutos a partir do início da jornada.
 */
final class JanelaDoLink
{
    public const int DIAS = 14;

    public const int ANTECEDENCIA_MIN = 60;

    public const int PASSO_MIN = 30;

    /** O horário mais cedo que ainda dá para marcar agora. */
    public static function primeiroInicio(): CarbonImmutable
    {
        return CarbonImmutable::now()->addMinutes(self::ANTECEDENCIA_MIN);
    }

    /**
     * Os dias abertos, de hoje em diante, no fuso da barbearia.
     *
     * @return list<CarbonImmutable>
     */
    public static function dias(): array
    {
        $hoje = Hoje::data();

        return array_map(fn (int $i): CarbonImmutable => $hoje->addDays($i), range(0, self::DIAS - 1));
    }

    public static function abreNoDia(CarbonImmutable $dia): bool
    {
        $dia = $dia->setTimezone(Hoje::FUSO)->startOfDay();
        $hoje = Hoje::data();

        return $dia >= $hoje && $dia < $hoje->addDays(self::DIAS);
    }

    public static function aceita(CarbonImmutable $inicio): bool
    {
        return $inicio >= self::primeiroInicio() && self::abreNoDia($inicio);
    }
}
