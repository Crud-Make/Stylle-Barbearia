<?php

declare(strict_types=1);

namespace App\Http\Controllers\Agendar;

use App\Actions\Agendar\AgendarPeloLink;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agendar\AgendarPeloLinkRequest;
use App\Http\Requests\Agendar\VerHorariosDoLinkRequest;
use App\Jobs\GerarPixDoLink;
use App\Queries\Agendar\HorariosLivresQuery;
use App\Queries\Agendar\PaginaDeAgendarQuery;
use App\Queries\Agendar\PixDoLinkQuery;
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

    /**
     * Com o pagamento no link ligado, o horário fica guardado e a tela passa a mostrar o Pix
     * (gerado na fila); desligado, mostra a confirmação, como antes.
     */
    public function store(AgendarPeloLinkRequest $request, AgendarPeloLink $agendar, ResumoDoAgendamentoQuery $resumo, PixDoLinkQuery $pix): RedirectResponse
    {
        $agendamento = $agendar->handle($request->toData());
        $pagamento = $agendamento->pagamento;

        if ($pagamento === null) {
            Inertia::flash('agendado', $resumo->handle($agendamento->id)->toArray());
        } else {
            GerarPixDoLink::dispatch($pagamento->id);
            Inertia::flash('pix', $pix->handle($pagamento->id)->toArray());
        }

        return to_route('agendar.index');
    }
}
