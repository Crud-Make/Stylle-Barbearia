<?php

declare(strict_types=1);

namespace App\Http\Controllers\Planos;

use App\Actions\Planos\AlterarAssinatura;
use App\Http\Controllers\Controller;
use App\Http\Requests\Planos\AlterarAssinaturaRequest;
use App\Models\Assinatura;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Plano de um cliente, corrigido na aba Do plano dos Clientes. A permissão vem da AssinaturaPolicy.
 */
class AssinaturaController extends Controller
{
    public function update(AlterarAssinaturaRequest $request, Assinatura $assinatura, AlterarAssinatura $alterarAssinatura): RedirectResponse
    {
        $alterada = $alterarAssinatura->handle($assinatura, $request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Plano de '.($alterada->cliente->nome ?? 'cliente').' alterado.']);

        return to_route('clientes.index', ['aba' => 'plano']);
    }
}
