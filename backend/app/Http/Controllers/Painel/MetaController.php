<?php

declare(strict_types=1);

namespace App\Http\Controllers\Painel;

use App\Actions\Painel\SalvarMeta;
use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\SalvarMetaRequest;
use App\Models\Profissional;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Meta de cortes editada no painel: do barbeiro, quando a rota traz um profissional; da barbearia,
 * quando não traz. A permissão vem da MetaPolicy (salvar), conferida no Form Request.
 */
class MetaController extends Controller
{
    public function update(SalvarMetaRequest $request, SalvarMeta $salvarMeta, ?Profissional $profissional = null): RedirectResponse
    {
        $salvarMeta->handle($request->toData());

        $de = $profissional instanceof Profissional ? "de {$profissional->nome}" : 'da barbearia';

        Inertia::flash('toast', ['type' => 'success', 'message' => "Meta {$de} salva."]);

        return back();
    }
}
