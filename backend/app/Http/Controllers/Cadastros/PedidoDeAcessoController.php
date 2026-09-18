<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cadastros;

use App\Actions\Cadastros\LiberarAcesso;
use App\Actions\Cadastros\RecusarAcesso;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cadastros\LiberarAcessoRequest;
use App\Http\Requests\Cadastros\RecusarAcessoRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Pedidos de acesso na tela Equipe: store libera (liga a conta a um profissional) e destroy recusa
 * (apaga a conta pendente).
 */
class PedidoDeAcessoController extends Controller
{
    public function store(LiberarAcessoRequest $request, User $conta, LiberarAcesso $liberarAcesso): RedirectResponse
    {
        $profissional = $liberarAcesso->handle($conta, $request->profissional());

        Inertia::flash('toast', ['type' => 'success', 'message' => "Acesso liberado para {$profissional->nome}."]);

        return to_route('profissionais.index');
    }

    public function destroy(RecusarAcessoRequest $request, User $conta, RecusarAcesso $recusarAcesso): RedirectResponse
    {
        $recusarAcesso->handle($conta);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Pedido de {$conta->name} recusado."]);

        return to_route('profissionais.index');
    }
}
