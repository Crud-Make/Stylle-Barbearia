<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Papel de um profissional na equipe (profissionais.papel).
 */
enum Papel: string
{
    case Dono = 'dono';
    case Atendente = 'atendente';
    case Barbeiro = 'barbeiro';
}
