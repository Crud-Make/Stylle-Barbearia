<?php

declare(strict_types=1);

namespace App\Http\Controllers\Indicacoes;

use App\Actions\Indicacoes\ApagarIndicacao;
use App\Actions\Indicacoes\RegistrarIndicacao;
use App\Http\Controllers\Controller;
use App\Http\Requests\Indicacoes\ApagarIndicacaoRequest;
use App\Http\Requests\Indicacoes\RegistrarIndicacaoRequest;
use App\Models\Indicacao;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Indicações de clientes, mostradas no Ranking: a equipe registra, o dono apaga. A permissão vem
 * da IndicacaoPolicy, pelos Form Requests.
 */
class IndicacaoController extends Controller
{
    public function store(RegistrarIndicacaoRequest $request, RegistrarIndicacao $registrarIndicacao): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $registrarIndicacao->handle($request->toData(), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Indicação registrada: +10 pontos.']);

        return back();
    }

    public function destroy(ApagarIndicacaoRequest $request, Indicacao $indicacao, ApagarIndicacao $apagarIndicacao): RedirectResponse
    {
        $apagarIndicacao->handle($indicacao);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Indicação apagada.']);

        return back();
    }
}
