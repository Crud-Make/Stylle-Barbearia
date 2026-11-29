<?php

declare(strict_types=1);

namespace App\Http\Controllers\Planos;

use App\Actions\Planos\AlterarPlano;
use App\Actions\Planos\ApagarPlano;
use App\Http\Controllers\Controller;
use App\Http\Requests\Planos\AlterarPlanoRequest;
use App\Http\Requests\Planos\ApagarPlanoRequest;
use App\Models\Plano;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Editar ou apagar um plano à venda, na aba Planos. Só o dono (PlanoPolicy, no Form Request).
 */
class PlanoAVendaController extends Controller
{
    public function update(AlterarPlanoRequest $request, Plano $plano, AlterarPlano $alterarPlano): RedirectResponse
    {
        $alterarPlano->handle($plano, $request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$plano->nome} atualizado."]);

        return to_route('planos.index');
    }

    public function destroy(ApagarPlanoRequest $request, Plano $plano, ApagarPlano $apagarPlano): RedirectResponse
    {
        $apagou = $apagarPlano->handle($plano);

        Inertia::flash('toast', ['type' => 'success', 'message' => $apagou
            ? "{$plano->nome} apagado."
            : "{$plano->nome} saiu da venda; quem comprou segue com ele."]);

        return to_route('planos.index');
    }
}
