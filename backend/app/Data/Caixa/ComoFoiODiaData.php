<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use App\Enums\RecordeDoDia;
use Spatie\LaravelData\Data;

/**
 * Placar do cartão "Como foi o dia", mostrado no caixa depois de fechado (docs/negocio.md, 27/09).
 * `realizadosNaMeta` é quanto a barbearia fez no período da meta até o dia; sem meta, `meta` é null e
 * não há sequência. `sequencia` são os dias trabalhados seguidos no ritmo da meta, terminando no dia.
 */
final class ComoFoiODiaData extends Data
{
    public function __construct(
        public string $data,
        public int $atendimentos,
        public int $faturamentoCentavos,
        public ?int $diferencaParaSemanaPassada,
        public ?RecordeDoDia $recorde,
        public ?int $meta,
        public int $realizadosNaMeta,
        public int $sequencia,
    ) {}
}
