<?php

declare(strict_types=1);

use App\Http\Controllers\Agendar\AgendarController;
use Illuminate\Support\Facades\Route;

/*
| Link público de agendamento, sem login. Marcar passa pelo limite "agendar-pelo-link"
| (AppServiceProvider): por IP e por telefone.
*/

Route::get('agendar', [AgendarController::class, 'index'])->name('agendar.index');
Route::post('agendar', [AgendarController::class, 'store'])->middleware('throttle:agendar-pelo-link')->name('agendar.marcar');
