<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Os gráficos do caixa do dia: por barbeiro (de quem mais faturou para quem menos), movimento por
 * hora (das 8h às 19h, ou mais se houve lançamento fora disso; caixa de dia passado não tem hora)
 * e quantos atendimentos foram infantis.
 */
final class GraficosDoCaixaData extends Data
{
    /**
     * @param  list<BarbeiroNoCaixaData>  $porBarbeiro
     * @param  list<HoraDoCaixaData>  $porHora
     */
    public function __construct(
        public array $porBarbeiro,
        public array $porHora,
        public int $infantis,
    ) {}
}
