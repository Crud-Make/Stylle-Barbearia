<?php

declare(strict_types=1);

use App\Http\Controllers\Expositor\AjusteController;
use App\Http\Controllers\Expositor\ExpositorController;
use App\Http\Controllers\Expositor\PrecoController;
use App\Http\Controllers\Expositor\ReposicaoController;
use App\Http\Controllers\Expositor\VendaDoExpositorController;
use App\Models\MovimentoExpositor;
use Illuminate\Support\Facades\Route;

/*
| Expositor (geladeira de bebidas). Ver: equipe ativa. Repor: dono e atendente. Ajustar e mudar preço: dono.
| Vender no caixa: quem pode lançar no caixa de hoje. Escrita conferida no Form Request.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('expositor', [ExpositorController::class, 'index'])->name('expositor.index')->can('ver', MovimentoExpositor::class);
    Route::post('expositor/reposicoes', [ReposicaoController::class, 'store'])->name('expositor.reposicoes.store');
    Route::post('expositor/{produto}/ajustes', [AjusteController::class, 'store'])->name('expositor.ajustes.store');
    Route::patch('expositor/{produto}/preco', [PrecoController::class, 'update'])->name('expositor.precos.update');
    Route::post('caixa/{caixa}/vendas-expositor', [VendaDoExpositorController::class, 'store'])->name('caixa.vendas-expositor.store');
});
