<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Recorde do dia no cartão "Como foi o dia" do caixa: mais atendimentos que todos os dias anteriores
 * do mês, ou só que os mesmos dias da semana anteriores do mês.
 */
enum RecordeDoDia: string
{
    case Mes = 'mes';
    case DiaDaSemana = 'dia_da_semana';
}
