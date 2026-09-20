<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Meta de atendimentos do período (semana ou mês) e o que falta para bater. `metaPorDia` é o ritmo
 * combinado (meta ÷ dias úteis do período) e serve de régua para pintar de verde o dia que bateu e
 * de vermelho o que ficou abaixo; `metaDeHoje` é o ritmo que ainda dá para fechar.
 */
final class ProgressoDaMetaData extends Data
{
    public function __construct(
        public string $periodo,
        public string $inicio,
        public string $fim,
        public int $meta,
        public int $realizados,
        public int $faltam,
        public int $metaDeHoje,
        public int $diasUteisRestantes,
        public int $metaPorDia,
    ) {}
}
