<?php

declare(strict_types=1);

namespace App\Http\Controllers\Expositor;

use App\Actions\Expositor\VenderDoExpositor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expositor\VenderDoExpositorRequest;
use App\Models\Caixa;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Venda de bebida do expositor no caixa de hoje. A permissão vem da CaixaPolicy (lancar).
 */
class VendaDoExpositorController extends Controller
{
    public function store(VenderDoExpositorRequest $request, Caixa $caixa, VenderDoExpositor $venderDoExpositor): RedirectResponse
    {
        $user = $request->user() ?? abort(401);
        $venderDoExpositor->handle($request->toData(), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Venda de bebida registrada.']);

        return to_route('caixa.index');
    }
}
