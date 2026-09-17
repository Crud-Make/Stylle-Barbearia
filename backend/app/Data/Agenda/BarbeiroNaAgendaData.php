<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use Spatie\LaravelData\Data;

/**
 * Coluna de um barbeiro na agenda. Jornada nula quando ele não trabalha no dia; horas em "HH:MM".
 * fotoUrl nula sem foto: o cabeçalho mostra as iniciais.
 */
final class BarbeiroNaAgendaData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $inicio,
        public ?string $fim,
        public ?string $almocoInicio,
        public ?string $almocoFim,
        public ?string $fotoUrl,
    ) {}
}
