<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use App\Data\Cardapio\OpcaoDeCorteData;
use Spatie\LaravelData\Data;

/**
 * Tela da agenda: o dia, a jornada de cada barbeiro, os horários marcados e os serviços que dá
 * para escolher ao marcar.
 */
final class AgendaDoDiaData extends Data
{
    /**
     * @param  array<int, BarbeiroNaAgendaData>  $barbeiros
     * @param  array<int, HorarioMarcadoData>  $horarios
     * @param  array<int, ServicoParaMarcarData>  $servicos
     * @param  array<int, OpcaoDeCorteData>  $cortes
     */
    public function __construct(
        public string $data,
        public array $barbeiros,
        public array $horarios,
        public array $servicos,
        public array $cortes,
    ) {}
}
