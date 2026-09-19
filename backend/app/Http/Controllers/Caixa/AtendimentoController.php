<?php

declare(strict_types=1);

namespace App\Http\Controllers\Caixa;

use App\Actions\Caixa\AlterarAtendimento;
use App\Actions\Caixa\ApagarAtendimento;
use App\Actions\Caixa\RegistrarAtendimento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Caixa\AlterarAtendimentoRequest;
use App\Http\Requests\Caixa\ApagarAtendimentoRequest;
use App\Http\Requests\Caixa\RegistrarAtendimentoRequest;
use App\Models\Atendimento;
use App\Models\Caixa;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Atendimentos lançados no caixa de hoje: registrar, corrigir (canetinha) e apagar o que entrou por
 * engano. A permissão vem da CaixaPolicy (lancar).
 */
class AtendimentoController extends Controller
{
    public function store(RegistrarAtendimentoRequest $request, Caixa $caixa, RegistrarAtendimento $registrarAtendimento): RedirectResponse
    {
        $registrarAtendimento->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Atendimento registrado.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }

    public function update(AlterarAtendimentoRequest $request, Caixa $caixa, Atendimento $atendimento, AlterarAtendimento $alterarAtendimento): RedirectResponse
    {
        $alterarAtendimento->handle($atendimento, $request->toData(), $request->user() ?? abort(401));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Atendimento alterado.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }

    public function destroy(ApagarAtendimentoRequest $request, Caixa $caixa, Atendimento $atendimento, ApagarAtendimento $apagarAtendimento): RedirectResponse
    {
        $apagarAtendimento->handle($atendimento);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Atendimento apagado.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }
}
