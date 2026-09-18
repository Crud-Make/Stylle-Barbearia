<?php

declare(strict_types=1);

namespace App\Http\Controllers\Loja;

use App\Actions\Loja\MovimentarEstoque;
use App\Enums\TipoMovimentoLoja;
use App\Http\Controllers\Controller;
use App\Http\Requests\Loja\MovimentarEstoqueRequest;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Entrada e saída do estoque da loja, feitas pelo dono. A permissão vem da ProdutoPolicy (update).
 */
class EstoqueDaLojaController extends Controller
{
    public function store(MovimentarEstoqueRequest $request, Produto $produto, MovimentarEstoque $movimentar): RedirectResponse
    {
        $movimento = $movimentar->handle($produto, $request->toData(), $request->user() ?? abort(401));
        $acao = $movimento->tipo === TipoMovimentoLoja::Entrada ? 'Entrada' : 'Saída';

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$acao} de {$movimento->quantidade} {$produto->nome} registrada."]);

        return to_route('loja.index');
    }
}
