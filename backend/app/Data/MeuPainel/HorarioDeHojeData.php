<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use App\Enums\StatusAgendamento;
use Spatie\LaravelData\Data;

/**
 * Um horário marcado para o barbeiro hoje ("14:00" às "14:30"). Sem cliente cadastrado, mostra a
 * observação do horário, como a agenda.
 */
final class HorarioDeHojeData extends Data
{
    /**
     * @param  list<string>  $servicos
     */
    public function __construct(
        public string $id,
        public string $inicio,
        public string $fim,
        public ?string $cliente,
        public array $servicos,
        /** O corte escolhido no cardápio, quando houver. */
        public ?string $corte,
        public StatusAgendamento $status,
    ) {}
}
