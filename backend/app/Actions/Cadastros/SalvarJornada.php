<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Data\Cadastros\DiaDeJornadaData;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use Illuminate\Support\Facades\DB;

/**
 * Troca a jornada semanal inteira de um profissional pelos dias enviados. Horários já marcados
 * na agenda não mudam; a jornada nova vale para as próximas marcações. Repetir o envio dá o mesmo
 * resultado.
 */
final class SalvarJornada
{
    /**
     * @param  list<DiaDeJornadaData>  $dias
     */
    public function handle(Profissional $profissional, array $dias): void
    {
        DB::transaction(function () use ($profissional, $dias): void {
            HorarioTrabalho::query()->where('profissional_id', $profissional->id)->delete();

            foreach (array_filter($dias, fn (DiaDeJornadaData $dia): bool => $dia->trabalha) as $dia) {
                HorarioTrabalho::query()->create([
                    'profissional_id' => $profissional->id,
                    'dia_semana' => $dia->diaSemana,
                    'inicio' => $dia->inicio,
                    'fim' => $dia->fim,
                    'almoco_inicio' => $dia->almocoInicio,
                    'almoco_fim' => $dia->almocoFim,
                ]);
            }
        });
    }
}
