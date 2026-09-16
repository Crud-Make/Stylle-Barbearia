<?php

declare(strict_types=1);

use App\Http\Controllers\Caixa\AtendimentoController;
use App\Http\Controllers\Caixa\CaixaController;
use App\Models\Caixa;
use Illuminate\Support\Facades\Route;

/*
| Caixa de hoje. Ver: equipe ativa. Abrir e fechar: dono e atendente, conferido no Form Request.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('caixa', [CaixaController::class, 'index'])->name('caixa.index')->can('ver', Caixa::class);
    Route::post('caixa', [CaixaController::class, 'store'])->name('caixa.abrir');
    Route::put('caixa/{caixa}/fechar', [CaixaController::class, 'update'])->name('caixa.fechar');
    Route::post('caixa/{caixa}/atendimentos', [AtendimentoController::class, 'store'])->name('caixa.atendimentos.store');
});
