<?php

declare(strict_types=1);

namespace App\Http\Controllers\Caixa;

use App\Actions\Caixa\RegistrarAtendimento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Caixa\RegistrarAtendimentoRequest;
use App\Models\Caixa;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Atendimentos lançados no caixa de hoje. A permissão vem da CaixaPolicy (lancar).
 */
class AtendimentoController extends Controller
{
    public function store(RegistrarAtendimentoRequest $request, Caixa $caixa, RegistrarAtendimento $registrarAtendimento): RedirectResponse
    {
        $registrarAtendimento->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Atendimento registrado.']);

        return to_route('caixa.index');
    }
}
