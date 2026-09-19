<?php

declare(strict_types=1);

use App\Http\Controllers\Caixa\AtendimentoController;
use App\Http\Controllers\Caixa\CaixaController;
use App\Http\Controllers\Caixa\SaidaController;
use App\Http\Controllers\Combos\VendaDeComboController;
use App\Models\Caixa;
use Illuminate\Support\Facades\Route;

/*
| Caixa de hoje. Ver: equipe ativa. Abrir, registrar saída e fechar: dono e atendente, conferido
| no Form Request.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('caixa', [CaixaController::class, 'index'])->name('caixa.index')->can('ver', Caixa::class);
    Route::post('caixa', [CaixaController::class, 'store'])->name('caixa.abrir');
    Route::post('caixa/{caixa}/saidas', [SaidaController::class, 'store'])->name('caixa.saidas.store');
    Route::put('caixa/{caixa}/fechar', [CaixaController::class, 'update'])->name('caixa.fechar');
    Route::post('caixa/{caixa}/atendimentos', [AtendimentoController::class, 'store'])->name('caixa.atendimentos.store');
    Route::post('caixa/{caixa}/combos', [VendaDeComboController::class, 'store'])->name('caixa.combos.store');
    Route::put('caixa/{caixa}/atendimentos/{atendimento}', [AtendimentoController::class, 'update'])->name('caixa.atendimentos.update');
    Route::delete('caixa/{caixa}/atendimentos/{atendimento}', [AtendimentoController::class, 'destroy'])->name('caixa.atendimentos.destroy');
});
