<?php

declare(strict_types=1);

namespace App\Http\Controllers\Caixa;

use App\Actions\Caixa\AbrirCaixa;
use App\Actions\Caixa\FecharCaixa;
use App\Http\Controllers\Controller;
use App\Http\Requests\Caixa\AbrirCaixaRequest;
use App\Http\Requests\Caixa\FecharCaixaRequest;
use App\Models\Caixa;
use App\Queries\Caixa\CaixaDoDiaQuery;
use App\Queries\Caixa\OpcoesDeAtendimentoQuery;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Caixa de hoje: mostra, abre e fecha. A permissão vem da CaixaPolicy.
 */
class CaixaController extends Controller
{
    public function index(Request $request, CaixaDoDiaQuery $caixaDoDia, OpcoesDeAtendimentoQuery $opcoesDeAtendimento): Response
    {
        $caixa = $caixaDoDia->handle(Hoje::data());
        $podeOperar = $request->user()?->can('abrir', Caixa::class) === true;

        return Inertia::render('caixa/index', [
            'caixa' => $caixa,
            'podeOperar' => $podeOperar,
            'opcoesDeAtendimento' => $podeOperar && $caixa->caixa !== null && ! $caixa->caixa->fechado ? $opcoesDeAtendimento->handle() : null,
        ]);
    }

    public function store(AbrirCaixaRequest $request, AbrirCaixa $abrirCaixa): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $abrirCaixa->handle($request->toData(), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Caixa aberto.']);

        return to_route('caixa.index');
    }

    public function update(FecharCaixaRequest $request, Caixa $caixa, FecharCaixa $fecharCaixa): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $fecharCaixa->handle($request->toData(), $caixa, $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Caixa fechado.']);

        return to_route('caixa.index');
    }
}
