<?php

declare(strict_types=1);

use App\Http\Controllers\Fiado\FiadoController;
use App\Http\Controllers\Fiado\RecebimentoDeFiadoController;
use App\Models\Fiado;
use Illuminate\Support\Facades\Route;

/*
| Fiado (docs/negocio.md, 27/09): quem deve e o "Recebi". Dono e atendentes (FiadoPolicy); o fiado
| nasce no caixa, como forma de pagamento do atendimento.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('fiado', [FiadoController::class, 'index'])->name('fiado.index')->can('viewAny', Fiado::class);
    Route::post('fiado/{fiado}/receber', [RecebimentoDeFiadoController::class, 'store'])->name('fiado.receber')->whereUuid('fiado');
});
