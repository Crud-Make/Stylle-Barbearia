<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use App\Enums\OrigemAgendamento;
use App\Enums\StatusAgendamento;
use Spatie\LaravelData\Data;

/**
 * Um horário na grade: barbeiro, começo e fim em "HH:MM" no fuso da barbearia, cliente, serviços e se
 * foi o próprio cliente quem marcou pelo link. aniversarioNaSemana liga o 🎂 da grade. pagoNoLink liga
 * o 💳 Pago; reservadoAte (ISO 8601) é até quando o horário fica guardado esperando o Pix.
 */
final class HorarioMarcadoData extends Data
{
    public function __construct(
        public string $id,
        public string $profissionalId,
        public string $inicio,
        public string $fim,
        public StatusAgendamento $status,
        public OrigemAgendamento $origem,
        public ?string $clienteId,
        public ?string $cliente,
        public ?string $telefone,
        public bool $aniversarioNaSemana,
        public string $servicos,
        public ?string $observacao,
        public ?string $corte,
        public ?string $corteFotoUrl,
        public bool $pagoNoLink = false,
        public ?string $reservadoAte = null,
    ) {}
}
