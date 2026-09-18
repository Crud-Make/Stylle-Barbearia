<?php

declare(strict_types=1);

namespace App\Http\Controllers\Caixa;

use App\Actions\Caixa\RegistrarSaida;
use App\Http\Controllers\Controller;
use App\Http\Requests\Caixa\RegistrarSaidaRequest;
use App\Models\Caixa;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Saídas de dinheiro do caixa do dia (hoje, ou dia passado aberto pelo dono). A permissão vem da
 * CaixaPolicy (registrarSaida).
 */
class SaidaController extends Controller
{
    public function store(RegistrarSaidaRequest $request, Caixa $caixa, RegistrarSaida $registrarSaida): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $registrarSaida->handle($request->toData(), $caixa, $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Saída registrada.']);

        return to_route('caixa.index', $caixa->parametrosDaTela());
    }
}
