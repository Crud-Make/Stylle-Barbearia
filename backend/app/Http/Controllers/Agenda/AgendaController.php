<?php

declare(strict_types=1);

namespace App\Http\Controllers\Agenda;

use App\Actions\Agenda\AlterarSituacaoDoHorario;
use App\Actions\Agenda\MarcarHorario;
use App\Enums\Papel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agenda\AlterarSituacaoRequest;
use App\Http\Requests\Agenda\MarcarHorarioRequest;
use App\Http\Requests\Agenda\VerAgendaRequest;
use App\Models\Agendamento;
use App\Queries\Agenda\AgendaDoDiaQuery;
use App\Queries\Agenda\ClientesParaMarcarQuery;
use App\Queries\Agenda\SemanaDaAgendaQuery;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Agenda do dia por barbeiro: mostra, marca horário, dá falta e cancela. Permissão na AgendamentoPolicy.
 */
class AgendaController extends Controller
{
    public function index(VerAgendaRequest $request, AgendaDoDiaQuery $agendaDoDia, SemanaDaAgendaQuery $semana, ClientesParaMarcarQuery $clientes): Response
    {
        return Inertia::render('agenda/index', [
            'agenda' => $agendaDoDia->handle($request->dia()),
            'semana' => $semana->handle($request->dia()),
            'podeMarcar' => $request->user()?->can('marcar', Agendamento::class) === true,
            // Barbeiro marca só na própria coluna; null = dono ou atendente, que marcam em todas.
            'soNaColuna' => $request->user()?->papel() === Papel::Barbeiro ? $request->user()->profissional?->id : null,
            'clientes' => Inertia::optional(fn (): array => $clientes->handle()),
        ]);
    }

    public function store(MarcarHorarioRequest $request, MarcarHorario $marcarHorario): RedirectResponse
    {
        $horario = $marcarHorario->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Horário marcado.']);

        return to_route('agenda.index', ['data' => $horario->inicio->setTimezone(Hoje::FUSO)->toDateString()]);
    }

    public function update(AlterarSituacaoRequest $request, Agendamento $agendamento, AlterarSituacaoDoHorario $alterar): RedirectResponse
    {
        $situacao = $request->situacao();
        $alterar->handle($agendamento, $situacao);

        Inertia::flash('toast', ['type' => 'success', 'message' => $situacao->value === 'faltou' ? 'Falta registrada.' : 'Horário cancelado.']);

        return to_route('agenda.index', ['data' => $agendamento->inicio->setTimezone(Hoje::FUSO)->toDateString()]);
    }
}
