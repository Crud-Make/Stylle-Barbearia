<?php

declare(strict_types=1);

namespace App\Http\Controllers\Agenda;

use App\Actions\Agenda\RemarcarHorario;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agenda\RemarcarHorarioRequest;
use App\Models\Agendamento;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Remarcação de um horário arrastado na grade da agenda. Permissão na AgendamentoPolicy.
 */
class RemarcacaoController extends Controller
{
    public function update(RemarcarHorarioRequest $request, Agendamento $agendamento, RemarcarHorario $remarcar): RedirectResponse
    {
        $inicio = $remarcar->handle($agendamento, $request->toData())->inicio->setTimezone(Hoje::FUSO);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Horário remarcado para {$inicio->format('H:i')}."]);

        return to_route('agenda.index', ['data' => $inicio->toDateString()]);
    }
}
