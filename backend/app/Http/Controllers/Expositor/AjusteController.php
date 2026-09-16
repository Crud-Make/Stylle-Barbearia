<?php

declare(strict_types=1);

namespace App\Http\Controllers\Expositor;

use App\Actions\Expositor\AjustarExpositor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expositor\AjustarExpositorRequest;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Acerto de contagem de uma bebida. A permissão vem da ExpositorPolicy (ajustar).
 */
class AjusteController extends Controller
{
    public function store(AjustarExpositorRequest $request, Produto $produto, AjustarExpositor $ajustarExpositor): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $dados = $request->toData();
        $movimento = $ajustarExpositor->handle($produto, $dados, $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => $movimento === null
            ? "O estoque de {$produto->nome} já estava em {$dados->estoqueContado}."
            : "Estoque de {$produto->nome} ajustado para {$dados->estoqueContado}."]);

        return to_route('expositor.index');
    }
}
