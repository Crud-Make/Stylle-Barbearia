<?php

declare(strict_types=1);

namespace App\Http\Controllers\Planos;

use App\Actions\Caixa\RegistrarAtendimento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Planos\UsarPlanoRequest;
use App\Models\Caixa;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Vinda marcada na aba Planos ("+ Cabelo", "+ Barba"): um atendimento no caixa de hoje pago pelo
 * plano, como no lançamento do Caixa. A permissão vem da CaixaPolicy (lancar), no Form Request.
 */
class VindaDoPlanoController extends Controller
{
    public function store(UsarPlanoRequest $request, Caixa $caixa, RegistrarAtendimento $registrarAtendimento): RedirectResponse
    {
        $atendimento = $registrarAtendimento->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Vinda de '.($atendimento->cliente->nome ?? 'cliente').' marcada no plano.']);

        return to_route('planos.index');
    }
}
