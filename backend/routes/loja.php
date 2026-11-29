<?php

declare(strict_types=1);

use App\Http\Controllers\Loja\EstoqueDaLojaController;
use App\Http\Controllers\Loja\LojaController;
use App\Http\Controllers\Loja\VendaDaLojaController;
use App\Models\Produto;
use Illuminate\Support\Facades\Route;

/*
| A loja da barbearia. Leitura: a equipe ativa (can na rota GET). Escrita: só o dono, pelo authorize()
| do SalvarProdutoRequest e do MovimentarEstoqueRequest (entrada e saída de estoque). A venda é do caixa aberto (VenderDaLojaRequest, CaixaPolicy::lancar).
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('loja', [LojaController::class, 'index'])->name('loja.index')->can('viewAny', Produto::class);
    Route::get('loja/novo', [LojaController::class, 'create'])->name('loja.create')->can('create', Produto::class);
    Route::post('loja', [LojaController::class, 'store'])->name('loja.store');
    Route::get('loja/{produto}/editar', [LojaController::class, 'edit'])->name('loja.edit')->can('update', 'produto');
    Route::put('loja/{produto}', [LojaController::class, 'update'])->name('loja.update');
    Route::post('loja/{produto}/estoque', [EstoqueDaLojaController::class, 'store'])->name('loja.estoque.store');
    Route::post('caixa/{caixa}/vendas-loja', [VendaDaLojaController::class, 'store'])->name('caixa.vendas-loja.store');
});
