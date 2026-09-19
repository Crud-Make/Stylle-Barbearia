<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use Spatie\LaravelData\Data;

/**
 * Cliente na busca do formulário de marcar horário; o aniversário vem como a tela mostra ("22/09" ou
 * "22/09/1995").
 */
final class ClienteParaMarcarData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $telefone,
        public ?string $aniversario,
        public ?string $cidade,
    ) {}
}
