<?php

declare(strict_types=1);

use App\Http\Controllers\Agenda\AgendaController;
use App\Http\Controllers\Agenda\ClienteDaAgendaController;
use App\Http\Controllers\Agenda\ClienteDoHorarioController;
use App\Http\Controllers\Agenda\RemarcacaoController;
use Illuminate\Support\Facades\Route;

/*
| Agenda por barbeiro. Ver: equipe ativa. Marcar, remarcar, trocar o cliente, dar falta e cancelar: dono e
| atendente, conferido no Form Request. Corrigir o cliente pela agenda também é de quem marca.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::post('agenda', [AgendaController::class, 'store'])->name('agenda.marcar');
    Route::put('agenda/{agendamento}/situacao', [AgendaController::class, 'update'])->name('agenda.situacao');
    Route::put('agenda/{agendamento}/horario', [RemarcacaoController::class, 'update'])->name('agenda.remarcar');
    Route::put('agenda/{agendamento}/cliente', [ClienteDoHorarioController::class, 'update'])->name('agenda.trocar-cliente');
    Route::put('agenda/clientes/{cliente}', [ClienteDaAgendaController::class, 'update'])->name('agenda.corrigir-cliente');
});
