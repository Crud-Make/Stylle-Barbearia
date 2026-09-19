<?php

declare(strict_types=1);

namespace App\Http\Controllers\Agenda;

use App\Actions\Agenda\TrocarClienteDoHorario;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agenda\TrocarClienteRequest;
use App\Models\Agendamento;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Troca do cliente de um horário marcado, pelo "⋯" da agenda. Permissão na AgendamentoPolicy.
 */
class ClienteDoHorarioController extends Controller
{
    public function update(TrocarClienteRequest $request, Agendamento $agendamento, TrocarClienteDoHorario $trocar): RedirectResponse
    {
        $trocar->handle($agendamento, $request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cliente do horário trocado.']);

        return to_route('agenda.index', ['data' => $agendamento->inicio->setTimezone(Hoje::FUSO)->toDateString()]);
    }
}
