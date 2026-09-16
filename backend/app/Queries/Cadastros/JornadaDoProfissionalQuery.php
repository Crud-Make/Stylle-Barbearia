<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\DiaDeJornadaData;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;

/**
 * Os sete dias da jornada de um profissional, de segunda a domingo, com os que ele não trabalha.
 *
 * Índice usado: horarios_trabalho (profissional_id, dia_semana) unique.
 */
final class JornadaDoProfissionalQuery
{
    /** Segunda primeiro, domingo por último, como na planilha. */
    private const array DIAS = [1, 2, 3, 4, 5, 6, 0];

    /**
     * @return array<int, DiaDeJornadaData>
     */
    public function handle(Profissional $profissional): array
    {
        $horarios = HorarioTrabalho::query()
            ->where('profissional_id', $profissional->id)
            ->get()
            ->keyBy('dia_semana');

        return array_map(function (int $dia) use ($horarios): DiaDeJornadaData {
            $horario = $horarios->get($dia);

            return new DiaDeJornadaData(
                diaSemana: $dia,
                trabalha: $horario !== null,
                inicio: self::hora($horario?->inicio),
                fim: self::hora($horario?->fim),
                almocoInicio: self::hora($horario?->almoco_inicio),
                almocoFim: self::hora($horario?->almoco_fim),
            );
        }, self::DIAS);
    }

    /** "09:00:00" → "09:00". */
    private static function hora(?string $hora): ?string
    {
        return $hora === null ? null : substr($hora, 0, 5);
    }
}
