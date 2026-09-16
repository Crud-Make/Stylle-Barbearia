<?php

declare(strict_types=1);

use App\Http\Controllers\Agenda\AgendaController;
use Illuminate\Support\Facades\Route;

/*
| Agenda por barbeiro. Ver: equipe ativa. Marcar, dar falta e cancelar: dono e atendente, conferido
| no Form Request.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::post('agenda', [AgendaController::class, 'store'])->name('agenda.marcar');
    Route::put('agenda/{agendamento}/situacao', [AgendaController::class, 'update'])->name('agenda.situacao');
});
