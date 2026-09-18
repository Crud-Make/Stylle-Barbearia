<?php

declare(strict_types=1);

namespace App\Http\Controllers\Caixa;

use App\Actions\Caixa\AbrirCaixa;
use App\Actions\Caixa\FecharCaixa;
use App\Data\Caixa\ProfissionalDoValeData;
use App\Enums\Papel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Caixa\AbrirCaixaRequest;
use App\Http\Requests\Caixa\FecharCaixaRequest;
use App\Models\Caixa;
use App\Models\Profissional;
use App\Queries\Caixa\CaixaDoDiaQuery;
use App\Queries\Caixa\OpcoesDeAtendimentoQuery;
use App\Queries\Expositor\BebidasDoExpositorQuery;
use App\Queries\Loja\OpcoesDaLojaQuery;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Caixa de hoje: mostra, abre e fecha (as saídas ficam no SaidaController). A permissão vem da CaixaPolicy.
 */
class CaixaController extends Controller
{
    public function index(Request $request, CaixaDoDiaQuery $caixaDoDia, OpcoesDeAtendimentoQuery $opcoesDeAtendimento, BebidasDoExpositorQuery $bebidasDoExpositor, OpcoesDaLojaQuery $opcoesDaLoja): Response
    {
        $caixa = $caixaDoDia->handle(Hoje::data());
        $podeOperar = $request->user()?->can('abrir', Caixa::class) === true;
        // Mesma regra da CaixaPolicy::lancar: quem opera e caixa de hoje aberto.
        $podeLancar = $podeOperar && $caixa->caixa !== null && ! $caixa->caixa->fechado;

        return Inertia::render('caixa/index', [
            'caixa' => $request->user()?->papel() === Papel::Dono ? $caixa : $caixa->semLucro(),
            'podeOperar' => $podeOperar,
            'profissionais' => $podeOperar ? ProfissionalDoValeData::collect(Profissional::paraVale()->get()) : [],
            'opcoesDeAtendimento' => $podeLancar ? $opcoesDeAtendimento->handle() : null,
            'bebidas' => $podeLancar ? $bebidasDoExpositor->handle() : null,
            'loja' => $podeLancar ? $opcoesDaLoja->handle() : null,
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
