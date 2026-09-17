<?php

declare(strict_types=1);

namespace App\Http\Controllers\Agendar;

use App\Actions\Agendar\AgendarPeloLink;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agendar\AgendarPeloLinkRequest;
use App\Http\Requests\Agendar\VerHorariosDoLinkRequest;
use App\Queries\Agendar\HorariosLivresQuery;
use App\Queries\Agendar\PaginaDeAgendarQuery;
use App\Queries\Agendar\ResumoDoAgendamentoQuery;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Link público de agendamento: o cliente escolhe barbeiro, serviços, dia e horário e marca sem
 * login. Os horários livres só vêm quando a tela pede (recarga parcial).
 */
class AgendarController extends Controller
{
    public function index(VerHorariosDoLinkRequest $request, PaginaDeAgendarQuery $pagina, HorariosLivresQuery $horarios): Response
    {
        return Inertia::render('agendar/index', [
            'pagina' => $pagina->handle(),
            'horarios' => Inertia::optional(fn (): array => $horarios->handle($request->barbeiro(), $request->dia(), $request->servicoIds())),
        ]);
    }

    public function store(AgendarPeloLinkRequest $request, AgendarPeloLink $agendar, ResumoDoAgendamentoQuery $resumo): RedirectResponse
    {
        $agendamento = $agendar->handle($request->toData());

        Inertia::flash('agendado', $resumo->handle($agendamento->id)->toArray());

        return to_route('agendar.index');
    }
}
