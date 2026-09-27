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
use App\Http\Requests\Caixa\VerCaixaRequest;
use App\Models\Caixa;
use App\Models\Profissional;
use App\Queries\Caixa\CaixaDoDiaQuery;
use App\Queries\Caixa\ComoFoiODiaQuery;
use App\Queries\Caixa\GraficosDoCaixaQuery;
use App\Queries\Caixa\OpcoesDeAtendimentoQuery;
use App\Queries\Combos\CombosAVendaQuery;
use App\Queries\Expositor\BebidasDoExpositorQuery;
use App\Queries\Loja\OpcoesDaLojaQuery;
use App\Support\Hoje;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Caixa do dia: mostra, abre e fecha (as saídas ficam no SaidaController). Hoje por padrão; o dono
 * escolhe um dia passado do mês (?data=). A permissão vem da CaixaPolicy.
 */
class CaixaController extends Controller
{
    public function index(VerCaixaRequest $request, CaixaDoDiaQuery $caixaDoDia, OpcoesDeAtendimentoQuery $opcoesDeAtendimento, BebidasDoExpositorQuery $bebidasDoExpositor, OpcoesDaLojaQuery $opcoesDaLoja, CombosAVendaQuery $combos, GraficosDoCaixaQuery $graficos, ComoFoiODiaQuery $comoFoiODia): Response
    {
        $user = $request->user() ?? abort(401);
        $dia = $request->dia();
        $caixa = $caixaDoDia->handle($dia);
        $aberto = Caixa::doDia($dia)->first();
        $ehHoje = $dia->toDateString() === Hoje::data()->toDateString();
        $podeOperar = $user->can('abrirNoDia', [Caixa::class, $dia]);
        $podeLancar = $aberto !== null && $user->can('lancar', $aberto);

        return Inertia::render('caixa/index', [
            'caixa' => $user->papel() === Papel::Dono ? $caixa : $caixa->semLucro(),
            'ehHoje' => $ehHoje,
            'podeEscolherDia' => $user->can('escolherDia', Caixa::class),
            'podeOperar' => $podeOperar,
            'profissionais' => $podeOperar ? ProfissionalDoValeData::collect(Profissional::paraVale()->get()) : [],
            'opcoesDeAtendimento' => $podeLancar ? $opcoesDeAtendimento->handle() : null,
            // Bebida só no caixa de hoje: o estoque do expositor é o de agora.
            'bebidas' => $podeLancar && $ehHoje ? $bebidasDoExpositor->handle() : null,
            'loja' => $podeLancar ? $opcoesDaLoja->handle() : null,
            'combos' => $podeLancar ? $combos->handle() : null,
            'graficos' => $graficos->handle($dia),
            // Placar do dia: só vem com o caixa fechado (a Query devolve null antes disso).
            'comoFoiODia' => $comoFoiODia->handle($dia),
        ]);
    }

    public function store(AbrirCaixaRequest $request, AbrirCaixa $abrirCaixa): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $caixa = $abrirCaixa->handle($request->toData(), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Caixa aberto.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }

    public function update(FecharCaixaRequest $request, Caixa $caixa, FecharCaixa $fecharCaixa): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $fecharCaixa->handle($request->toData(), $caixa, $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Caixa fechado.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }
}
