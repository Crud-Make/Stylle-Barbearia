<?php

declare(strict_types=1);

namespace App\Http\Controllers\Financeiro;

use App\Actions\Financeiro\DefinirSenhaDoFinanceiro;
use App\Http\Controllers\Controller;
use App\Http\Requests\Financeiro\EntrarNoFinanceiroRequest;
use App\Http\Requests\Financeiro\TrocarSenhaDoFinanceiroRequest;
use App\Models\FechamentoMensal;
use App\Support\LiberacaoDoFinanceiro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * A senha própria do Financeiro (docs/negocio.md, 28/09): a tela da senha (link direto ou página
 * atualizada), a entrada, que cria a senha na primeira vez, e a troca, de dentro do Financeiro.
 */
class SenhaDoFinanceiroController extends Controller
{
    public function create(): Response
    {
        Gate::authorize('ver', FechamentoMensal::class);

        return Inertia::render('financeiro/senha');
    }

    public function store(EntrarNoFinanceiroRequest $request, DefinirSenhaDoFinanceiro $definir): RedirectResponse
    {
        if ($request->criandoASenha()) {
            $definir->handle($request->toData());
        }

        $request->session()->put(LiberacaoDoFinanceiro::CHAVE, true);

        return redirect()->intended(route('financeiro.index'));
    }

    public function update(TrocarSenhaDoFinanceiroRequest $request, DefinirSenhaDoFinanceiro $definir): RedirectResponse
    {
        $definir->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Senha do Financeiro trocada.']);

        return back();
    }
}
