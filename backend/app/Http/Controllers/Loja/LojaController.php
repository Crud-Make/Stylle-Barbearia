<?php

declare(strict_types=1);

namespace App\Http\Controllers\Loja;

use App\Actions\Loja\SalvarProduto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Loja\SalvarProdutoRequest;
use App\Models\Produto;
use App\Queries\Loja\LojaQuery;
use App\Queries\Loja\MovimentosDaLojaQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Stally's Shop: produtos da loja e o que cada um vendeu no mês. A permissão vem da ProdutoPolicy.
 */
class LojaController extends Controller
{
    public function index(Request $request, LojaQuery $loja, MovimentosDaLojaQuery $movimentos): Response
    {
        return Inertia::render('loja/index', [
            'produtos' => $loja->handle(),
            'movimentos' => $movimentos->handle(),
            'podeGerenciar' => $request->user()?->can('create', Produto::class) === true,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('loja/form', ['produto' => null]);
    }

    public function store(SalvarProdutoRequest $request, SalvarProduto $salvarProduto): RedirectResponse
    {
        $salvarProduto->handle($request->toData());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Produto cadastrado.']);

        return to_route('loja.index');
    }

    public function edit(Produto $produto): Response
    {
        return Inertia::render('loja/form', ['produto' => LojaQuery::paraData($produto)]);
    }

    public function update(SalvarProdutoRequest $request, Produto $produto, SalvarProduto $salvarProduto): RedirectResponse
    {
        $salvarProduto->handle($request->toData(), $produto);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Produto atualizado.']);

        return to_route('loja.index');
    }
}
