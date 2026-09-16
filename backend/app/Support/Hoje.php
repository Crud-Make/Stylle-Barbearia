<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * O dia de hoje no fuso da barbearia (o servidor roda em UTC).
 */
final class Hoje
{
    public const string FUSO = 'America/Sao_Paulo';

    public static function data(): CarbonImmutable
    {
        return CarbonImmutable::today(self::FUSO);
    }
}
