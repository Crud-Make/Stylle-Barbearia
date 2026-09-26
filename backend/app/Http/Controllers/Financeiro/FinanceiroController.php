<?php

declare(strict_types=1);

namespace App\Http\Controllers\Financeiro;

use App\Actions\Financeiro\FecharMes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Financeiro\FecharMesRequest;
use App\Http\Requests\Financeiro\VerFinanceiroRequest;
use App\Queries\Cadastros\BarbeirosDoMesQuery;
use App\Queries\Financeiro\AcertoDosBarbeirosQuery;
use App\Queries\Financeiro\FinanceiroDoMesQuery;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Financeiro (menu "Financeiro", só do dono): o mês do dia 1 ao último dia, com o relatório dia a
 * dia, o faturado e o acerto (quanto recebe) de cada barbeiro, e o fechamento do mês que já terminou. A permissão vem da FechamentoMensalPolicy.
 */
class FinanceiroController extends Controller
{
    public function index(VerFinanceiroRequest $request, FinanceiroDoMesQuery $financeiro, BarbeirosDoMesQuery $barbeiros, AcertoDosBarbeirosQuery $acertos): Response
    {
        $mes = $request->mes();

        return Inertia::render('financeiro/index', [
            'financeiro' => $financeiro->handle($mes),
            // Só o dono chega aqui (FechamentoMensalPolicy), e ele vê o faturado de todos.
            'barbeiros' => $barbeiros->handle($mes),
            'acertos' => $acertos->handle($mes),
        ]);
    }

    public function store(FecharMesRequest $request, FinanceiroDoMesQuery $financeiro, FecharMes $fecharMes): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $fecharMes->handle($request->toData(), $financeiro->handle($request->mes()), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Mês fechado.']);

        return to_route('financeiro.index', ['mes' => $request->toData()->mes]);
    }
}
