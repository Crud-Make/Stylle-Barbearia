<?php

declare(strict_types=1);

use App\Http\Controllers\Fiado\FiadoController;
use App\Http\Controllers\Fiado\RecebimentoDeFiadoController;
use App\Models\Fiado;
use Illuminate\Support\Facades\Route;

/*
| Inadimplentes (o fiado, docs/negocio.md, 27/09): quem deve, lançar, corrigir e o "Recebi". Dono e
| atendentes (FiadoPolicy); o débito nasce no caixa, como forma de pagamento do atendimento, ou é
| lançado à mão na tela.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('fiado', [FiadoController::class, 'index'])->name('fiado.index')->can('viewAny', Fiado::class);
    Route::post('fiado', [FiadoController::class, 'store'])->name('fiado.store');
    Route::put('fiado/{fiado}', [FiadoController::class, 'update'])->name('fiado.update')->whereUuid('fiado');
    Route::post('fiado/{fiado}/receber', [RecebimentoDeFiadoController::class, 'store'])->name('fiado.receber')->whereUuid('fiado');
});
