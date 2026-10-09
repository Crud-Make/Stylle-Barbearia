<?php

declare(strict_types=1);

namespace App\Http\Controllers\Planos;

use App\Actions\Planos\AlterarPrazoDoPlano;
use App\Http\Controllers\Controller;
use App\Http\Requests\Planos\AlterarPrazoDoPlanoRequest;
use App\Models\Assinatura;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Editar prazo, na aba Planos. A permissão vem da AssinaturaPolicy (update), no Form Request.
 */
class PrazoDoPlanoController extends Controller
{
    public function update(AlterarPrazoDoPlanoRequest $request, Assinatura $assinatura, AlterarPrazoDoPlano $alterarPrazo): RedirectResponse
    {
        $alterarPrazo->handle($assinatura, $request->string('fim')->value());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Prazo do plano de '.($assinatura->cliente->nome ?? 'cliente').' alterado.']);

        return to_route('planos.index');
    }
}
