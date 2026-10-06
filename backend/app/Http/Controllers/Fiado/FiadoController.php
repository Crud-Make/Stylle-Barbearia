<?php

declare(strict_types=1);

namespace App\Http\Controllers\Fiado;

use App\Actions\Fiado\AlterarFiado;
use App\Actions\Fiado\LancarFiado;
use App\Http\Controllers\Controller;
use App\Http\Requests\Fiado\AlterarFiadoRequest;
use App\Http\Requests\Fiado\LancarFiadoRequest;
use App\Models\Caixa;
use App\Models\Fiado;
use App\Queries\Agenda\ClientesParaMarcarQuery;
use App\Queries\Fiado\FiadosQuery;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Inadimplentes (o fiado da planilha, docs/negocio.md, 27/09): quem deve, o que foi recebido no
 * mês, lançar e corrigir um débito. Ver: FiadoPolicy::viewAny na rota; lançar e corrigir pela
 * FiadoPolicy nos Form Requests. Os clientes (para lançar) só carregam quando o formulário abre.
 * O "Recebi" fica no RecebimentoDeFiadoController.
 */
class FiadoController extends Controller
{
    public function index(Request $request, FiadosQuery $fiados, ClientesParaMarcarQuery $clientes): Response
    {
        $user = $request->user() ?? abort(401);
        $caixaDeHoje = Caixa::doDia(Hoje::data())->first();

        return Inertia::render('fiado/index', [
            'fiados' => $fiados->handle(Hoje::data()),
            // O "Recebi" só aparece com o caixa de hoje aberto: é nele que o dinheiro entra.
            'podeReceber' => $caixaDeHoje !== null && $user->can('lancar', $caixaDeHoje),
            'hoje' => Hoje::data()->toDateString(),
            'clientes' => Inertia::optional(fn (): array => $clientes->handle()),
        ]);
    }

    public function store(LancarFiadoRequest $request, LancarFiado $lancarFiado): RedirectResponse
    {
        $lancarFiado->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Inadimplente lançado.']);

        return to_route('fiado.index');
    }

    public function update(AlterarFiadoRequest $request, Fiado $fiado, AlterarFiado $alterarFiado): RedirectResponse
    {
        $alterarFiado->handle($fiado, $request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Débito atualizado.']);

        return to_route('fiado.index');
    }
}
